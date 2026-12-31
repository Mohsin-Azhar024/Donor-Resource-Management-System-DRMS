<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Invented records for the public demo. No real person is described here:
 * emails use example.org, and phone and ID numbers are placeholders.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'donnor', 'admission', 'staff', 'payment', 'expense'] as $table) {
            if (DB::table($table)->exists()) {
                throw new \RuntimeException("Table {$table} already has data. The demo seeder runs only on an empty database.");
            }
        }

        mt_srand(2026); // the same demo every time
        $now = Carbon::now()->startOfDay();

        DB::table('admin')->insert(['username' => 'demo', 'password' => Hash::make('demo1234')]);

        $staff = ['Sana Example', 'Bilal Sample', 'Hina Demo', 'Omar Muster'];
        foreach ($staff as $i => $name) {
            DB::table('staff')->insert([
                'name' => $name,
                'email' => strtolower(strtok($name, ' ')) . '@example.org',
                'mobile' => '0000000010' . $i,
                'added_on' => $now->copy()->subMonths(14 - $i),
            ]);
        }

        $donors = [
            ['Amber Sample', 'permanent', 12000], ['Green Valley Demo Store', 'permanent', 25000],
            ['Daniel Muster', 'temporary', null], ['Farah Example', 'permanent', 8000],
            ['Demo Textiles Ltd', 'permanent', 40000], ['Imran Sample', 'temporary', null],
            ['Julia Muster', 'permanent', 15000], ['Kamran Example', 'temporary', null],
            ['Laila Demo', 'permanent', 6000], ['Sample Bakery', 'permanent', 10000],
            ['Noor Example', 'temporary', null], ['Peter Muster', 'permanent', 20000],
        ];
        $methods = ['Bank transfer', 'By Hand', 'Mobile wallet'];
        $invoice = 1001;

        foreach ($donors as $i => [$name, $type, $fixed]) {
            $id = DB::table('donnor')->insertGetId([
                'donnor_type' => $type,
                'sno' => sprintf('D-%03d', $i + 1),
                'name' => $name,
                'email' => 'donor' . ($i + 1) . '@example.org',
                'address' => ($i + 3) . ' Sample Street, Demo City',
                'mobile' => sprintf('00000001%02d', $i),
                'fixed_donation' => $fixed,
                'added_on' => $now->copy()->subMonths(12)->addDays($i * 9),
            ]);

            $months = $type === 'permanent' ? range(5, 0) : [mt_rand(1, 4), 0];
            foreach ($months as $back) {
                if ($type === 'permanent' && mt_rand(1, 10) === 1) {
                    continue; // a missed month
                }
                $month = $now->copy()->startOfMonth()->subMonths($back);
                $lastDay = $back === 0 ? $now->day : 27;
                DB::table('payment')->insert([
                    'donnor_id' => $id,
                    'amount' => $fixed ?? mt_rand(3, 18) * 1000,
                    'payment_method' => $methods[mt_rand(0, 2)],
                    'transaction_id' => (string) mt_rand(100000, 999999),
                    'invoice_id' => 'INV-' . $invoice++,
                    'received_by' => $staff[mt_rand(0, 3)],
                    'added_on' => $month->addDays(mt_rand(0, max(0, $lastDay - 1))),
                ]);
            }
        }

        $students = ['Ali Sample', 'Zara Example', 'Yusuf Demo', 'Maryam Muster', 'Hamza Example', 'Ayla Sample', 'Rayan Demo', 'Emma Muster', 'Sami Example'];
        $products = ['Notebooks and pens', 'School bag', 'Geometry set', 'Textbooks', 'Art supplies'];
        foreach ($students as $i => $name) {
            $id = DB::table('admission')->insertGetId([
                'name' => $name,
                'bform' => sprintf('00000000000%02d', $i),
                'father_name' => 'Parent ' . chr(65 + $i) . ' Sample',
                'father_cnic' => sprintf('00000000001%02d', $i),
                'mother_name' => 'Parent ' . chr(65 + $i) . ' Example',
                'mother_cnic' => null,
                'student_case' => ['orphan', 'sepration', 'orphan'][$i % 3],
                'institution' => ['Demo Public School', 'Sample Grammar School'][$i % 2],
                'tutor' => ['Ms. Example', 'Mr. Sample'][$i % 2],
                'house' => ['Blue', 'Green', 'Red'][$i % 3],
                'email' => 'family' . ($i + 1) . '@example.org',
                'address' => ($i + 20) . ' Example Road, Demo City',
                'mobile' => sprintf('00000002%02d', $i),
                'class' => (string) ($i % 8 + 1),
                'section' => ['A', 'B'][$i % 2],
                'attendance' => mt_rand(84, 99) . '%',
                'monthly_scholarship' => (string) (mt_rand(4, 9) * 500),
                'test_result' => ['A', 'B+', 'A-', 'B'][$i % 4],
                'added_on' => $now->copy()->subMonths(8)->addDays($i * 17),
            ]);
            foreach (range(1, mt_rand(1, 3)) as $n) {
                DB::table('stationary')->insert([
                    'admission_id' => $id,
                    'stationary_product' => $products[mt_rand(0, 4)],
                    'amount' => mt_rand(6, 40) * 50,
                    'transaction_id' => (string) mt_rand(100000, 999999),
                    'invoice_id' => 'ST-' . mt_rand(100, 999),
                    'added_on' => $now->copy()->subDays(mt_rand(3, 160)),
                ]);
            }
        }

        $costs = [
            ['School fees', 'Monthly fees for sponsored students', 42000, 52000], ['Transport', 'School van and fuel', 9000, 15000],
            ['Food parcels', 'Monthly support for families', 18000, 30000], ['Office supplies', 'Paper, printing and phone', 2000, 6000],
        ];
        foreach (range(5, 0) as $back) {
            foreach ($costs as [$name, $desc, $min, $max]) {
                $month = $now->copy()->startOfMonth()->subMonths($back);
                $lastDay = $back === 0 ? $now->day : 27;
                DB::table('expense')->insert([
                    'expense_name' => $name,
                    'expense_desc' => $desc,
                    'amount' => intdiv(mt_rand($min, $max), 500) * 500,
                    'payment_type' => $methods[mt_rand(0, 1)],
                    'transaction_id' => (string) mt_rand(100000, 999999),
                    'bill_no' => 'B-' . mt_rand(1000, 9999),
                    'expensed_by' => $staff[mt_rand(0, 3)],
                    'added_on' => $month->addDays(mt_rand(0, max(0, $lastDay - 1))),
                ]);
            }
        }
    }
}
