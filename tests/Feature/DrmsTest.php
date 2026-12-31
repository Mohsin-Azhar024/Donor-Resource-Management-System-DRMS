<?php

namespace Tests\Feature;

use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DrmsTest extends TestCase
{
    use RefreshDatabase;

    private array $uploads = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoSeeder::class);
    }

    protected function tearDown(): void
    {
        foreach ($this->uploads as $file) {
            @unlink(public_path('upload/' . $file));
        }
        parent::tearDown();
    }

    private function signedIn(): static
    {
        return $this->withSession(['loginId' => 'demo']);
    }

    public function test_login_and_logout(): void
    {
        $this->get('/')->assertRedirect('login');
        $this->post('/user_login', ['username' => 'demo', 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->post('/user_login', ['username' => 'demo', 'password' => 'demo1234'])->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Dashboard');
        $this->post('/logout')->assertRedirect('login');
        $this->get('/')->assertRedirect('login');
    }

    public function test_plain_text_passwords_are_refused_until_converted(): void
    {
        DB::table('admin')->insert(['username' => 'old', 'password' => 'secret-1']);
        $this->post('/user_login', ['username' => 'old', 'password' => 'secret-1'])->assertSessionHasErrors('username');

        $this->artisan('admin:hash-passwords')->expectsOutput('Hashed 1 password(s).')->assertSuccessful();
        $this->artisan('admin:hash-passwords')->expectsOutput('Hashed 0 password(s).');
        $this->post('/user_login', ['username' => 'old', 'password' => 'secret-1'])->assertRedirect('/');
    }

    public function test_login_is_rate_limited(): void
    {
        foreach (range(1, 10) as $try) {
            $this->post('/user_login', ['username' => 'demo', 'password' => 'wrong'])->assertRedirect();
        }
        $this->post('/user_login', ['username' => 'demo', 'password' => 'wrong'])->assertStatus(429);
    }

    public function test_every_page_opens(): void
    {
        $first = fn ($table) => DB::table($table)->min('id');
        $pages = [
            '/', '/donnors', '/add_donnor', '/edit/' . $first('donnor'), '/payment/' . $first('donnor'), '/payments', '/admission', '/add_admission',
            '/admission_edit/' . $first('admission'), '/stationary/' . $first('admission'), '/staff', '/add_staff', '/staff_edit/' . $first('staff'), '/staff_details/' . $first('staff'),
            '/expence', '/add_expense', '/expense_edit/' . $first('expense'),
        ];
        foreach ($pages as $page) {
            $this->signedIn()->get($page)->assertOk();
            $this->flushSession();
            $this->get($page)->assertRedirect('login');
        }
    }

    public function test_donors_can_be_added_changed_and_deleted(): void
    {
        $donor = ['donor_type' => 'permanent', 'name' => 'New Donor', 'email' => 'new@example.org', 'address' => 'Road 1', 'mobile' => '0000000000', 'fixed_donation' => 500, 'sno' => null, 'received_by' => null, 'date' => '2026-01-05'];
        $this->signedIn()->post('/store_donors', $donor)->assertSessionHasNoErrors()->assertSessionHas('success');
        $id = DB::table('donnor')->where('email', 'new@example.org')->value('id');

        $this->signedIn()->post('/store_donors', $donor)->assertSessionHasErrors('email');
        $this->signedIn()->post('/store_donors', ['donor_type' => 'temporary', 'date' => '2026-01-05'])->assertSessionHasErrors(['payment_amount', 'received_by']);
        $this->signedIn()->post('/store_donors', ['donor_type' => 'temporary', 'name' => 'Once', 'email' => null, 'address' => null, 'mobile' => null, 'sno' => null, 'fixed_donation' => null, 'date' => '2026-01-05', 'payment_amount' => 700, 'payment_type' => 'By Hand', 'received_by' => 'Hina Demo'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payment', ['donnor_id' => $id + 1, 'amount' => 700]);

        $this->signedIn()->post('/update', ['id' => $id, 'donor_type' => 'temporary', 'name' => 'Renamed'] + $donor)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('donnor', ['id' => $id, 'name' => 'Renamed', 'donnor_type' => 'temporary']);

        $this->signedIn()->get("/delete/{$id}")->assertStatus(405);
        $this->signedIn()->delete("/delete/{$id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('donnor', ['id' => $id]);
    }

    public function test_payments(): void
    {
        $this->signedIn()->post('/create_payment', ['id' => DB::table('donnor')->min('id'), 'amount' => 900, 'payment_type' => 'Card', 'received_by' => 'Hina Demo', 'date' => '2026-02-01', 'transaction_id' => null, 'invoice_id' => null])->assertSessionHas('success');
        $id = DB::table('payment')->max('id');

        $this->signedIn()->post('/payment/update', ['id' => $id, 'amount' => 950, 'payment_type' => 'Card', 'received_by' => 'Hina Demo'])->assertOk();
        $this->assertDatabaseHas('payment', ['id' => $id, 'amount' => 950]);
        $this->signedIn()->postJson('/payment/update', ['id' => $id, 'amount' => ''])->assertStatus(422);
        $this->signedIn()->delete("/payment_delete/{$id}");
        $this->assertDatabaseMissing('payment', ['id' => $id]);
    }

    public function test_a_payment_is_kept_when_the_email_fails(): void
    {
        Mail::shouldReceive('send')->once()->andThrow(new \RuntimeException('mail server down'));
        $this->signedIn()->post('/create_payment', ['id' => DB::table('donnor')->min('id'), 'amount' => 123, 'payment_type' => 'Card', 'received_by' => 'Hina Demo', 'date' => '2026-02-01', 'transaction_id' => null, 'invoice_id' => null])
            ->assertSessionHas('success', 'Payment added successfully. The email could not be sent.');
        $this->assertDatabaseHas('payment', ['amount' => 123]);
    }

    public function test_admissions_pictures_stationery_and_report(): void
    {
        $student = ['name' => 'New Student', 'father_name' => 'F', 'bform' => '1', 'father_cnic' => '2', 'mother_name' => 'M', 'student_case' => 'orphan', 'address' => 'Road', 'mobile' => '0000000000', 'class' => '3', 'date' => '2026-01-01', 'email' => 'student@example.org'];
        $empty = array_fill_keys(['mother_cnic', 'institution', 'tutor', 'house', 'section', 'attendance', 'monthly_scholarship', 'test_report'], null);
        $files = ['student_image' => UploadedFile::fake()->image('a.jpg'), 'certificate_image' => UploadedFile::fake()->image('b.jpg')];

        $this->signedIn()->post('/store_admissions', $student + $empty + $files)->assertSessionHasNoErrors()->assertSessionHas('success');
        $row = DB::table('admission')->where('name', 'New Student')->first();
        $this->uploads = [$row->student_image, $row->certificate_image];
        $this->assertNotSame($row->student_image, $row->certificate_image);
        $this->assertFileExists(public_path('upload/' . $row->student_image));

        $this->signedIn()->post('/admission_update', ['id' => $row->id, 'class' => '4'] + $student + $empty)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('admission', ['id' => $row->id, 'class' => '4', 'student_image' => $row->student_image]);

        $this->signedIn()->post('/create_stationary', ['id' => $row->id, 'amount' => 50, 'stationary_product' => 'Pens', 'date' => '2026-01-02'] + ['transaction_id' => null, 'invoice_id' => null])->assertSessionHas('success');
        $this->signedIn()->get("/stationary/{$row->id}")->assertSee('Pens');
        $this->signedIn()->delete('/stationary_delete/' . DB::table('stationary')->max('id'))->assertSessionHas('success');
        $this->signedIn()->post("/send_report/{$row->id}")->assertSessionHas('success');
        $this->signedIn()->delete("/admission_delete/{$row->id}")->assertSessionHas('success');
    }

    public function test_staff_and_expenses(): void
    {
        $this->signedIn()->post('/store_staff', ['name' => 'New Person', 'email' => null, 'mobile' => '0000000000'])->assertSessionHas('success');
        $id = DB::table('staff')->max('id');
        $this->signedIn()->post('/staff_update', ['id' => $id, 'name' => 'Other Person', 'email' => null, 'mobile' => '0000000000'])->assertSessionHas('success');
        $this->signedIn()->get("/staff_details/{$id}")->assertSee('Other Person');
        $this->signedIn()->delete("/staff_delete/{$id}");
        $this->assertDatabaseMissing('staff', ['id' => $id]);

        $expense = ['expense_name' => 'Rent', 'expense_desc' => null, 'amount' => 300, 'payment_type' => 'Card', 'transaction_id' => null, 'bill_no' => null, 'expensed_by' => 'Hina Demo'];
        $this->signedIn()->post('/store_expense', $expense + ['expense_date' => '2026-01-03'])->assertSessionHas('success');
        $id = DB::table('expense')->max('id');
        $this->signedIn()->post('/expense_update', ['id' => $id, 'amount' => 350] + $expense)->assertSessionHas('success');
        $this->assertDatabaseHas('expense', ['id' => $id, 'amount' => 350]);
        $this->signedIn()->delete("/expence_delete/{$id}");
        $this->assertDatabaseMissing('expense', ['id' => $id]);
    }

    public function test_filters_and_exports(): void
    {
        $range = '?start_date=2000-01-01&end_date=2100-01-01';
        $this->signedIn()->getJson("/donnor/filter{$range}&donnor_type=permanent")->assertOk()->assertJsonCount(8, 'donnors');
        $this->signedIn()->getJson("/staff/filter{$range}")->assertOk()->assertJsonCount(4, 'staffs');
        $this->signedIn()->getJson("/expense/filter{$range}")->assertOk()->assertJsonCount(24, 'expenses');

        foreach (['donnor', 'admission', 'staff', 'expense'] as $list) {
            foreach (['xlsx', 'xls', 'csv'] as $type) {
                $this->signedIn()->get("/{$list}/export{$range}&type={$type}")->assertOk()->assertDownload("{$list}-" . date('d-m-Y') . ".{$type}");
            }
        }
    }

    public function test_demo_visitors_are_separated_and_uploads_are_ignored(): void
    {
        $directory = storage_path('app/demo');
        @mkdir($directory);
        $template = "{$directory}/template.sqlite";
        $backup = is_file($template) ? file_get_contents($template) : null;
        file_put_contents($template, '');
        config(['database.connections.template' => ['driver' => 'sqlite', 'database' => $template, 'prefix' => '']]);
        $this->artisan('migrate', ['--database' => 'template', '--force' => true]);
        config(['drms.demo' => true]);

        $first = str_repeat('a', 32);
        $second = str_repeat('b', 32);
        $visitor = fn ($key) => $this->withSession(['loginId' => 'demo', 'demo_key' => $key]);
        $visitor($first)->post('/store_staff', ['name' => 'Only Visitor One', 'email' => null, 'mobile' => '0000000000'])->assertSessionHas('success');
        $visitor($first)->get('/staff')->assertSee('Only Visitor One');
        $visitor($second)->get('/staff')->assertOk()->assertDontSee('Only Visitor One');

        $before = glob(public_path('upload/*'));
        $visitor($first)->post('/store_admissions', ['name' => 'S', 'father_name' => 'F', 'bform' => '1', 'father_cnic' => '2', 'mother_name' => 'M', 'mother_cnic' => null, 'student_case' => 'orphan', 'institution' => null, 'tutor' => null, 'house' => null, 'email' => null, 'address' => 'R', 'mobile' => '0000000000', 'class' => '1', 'section' => null, 'attendance' => null, 'monthly_scholarship' => null, 'test_report' => null, 'date' => '2026-01-01', 'student_image' => UploadedFile::fake()->image('x.jpg')])->assertSessionHas('success');
        $this->assertSame($before, glob(public_path('upload/*')));

        array_map('unlink', ["{$directory}/visitor-{$first}.sqlite", "{$directory}/visitor-{$second}.sqlite"]);
        $backup === null ? unlink($template) : file_put_contents($template, $backup);
    }
}
