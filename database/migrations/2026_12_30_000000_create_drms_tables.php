<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The application tables, rebuilt from the queries in the code.
 * Tables that already exist are left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->createIfMissing('admin', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password'); // bcrypt hash
        });

        $this->createIfMissing('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('mobile', 20);
            $table->dateTime('added_on')->useCurrent();
        });

        $this->createIfMissing('donnor', function (Blueprint $table) {
            $table->id();
            $table->string('donnor_type');
            $table->string('sno')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('mobile', 20)->nullable();
            $table->decimal('fixed_donation', 12, 2)->nullable();
            $table->dateTime('added_on')->useCurrent();
        });

        $this->createIfMissing('payment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donnor_id')->index();
            $table->decimal('amount', 12, 2);
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('invoice_id')->nullable();
            $table->string('received_by')->nullable();
            $table->dateTime('added_on')->useCurrent()->index();
        });

        $this->createIfMissing('admission', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('bform', 50);
            $table->string('father_name');
            $table->string('father_cnic', 50);
            $table->string('mother_name');
            $table->string('mother_cnic', 50)->nullable();
            $table->string('student_image')->nullable();
            $table->string('student_case');
            $table->string('certificate_image')->nullable();
            $table->string('institution')->nullable();
            $table->string('tutor')->nullable();
            $table->string('house')->nullable();
            $table->string('email')->nullable();
            $table->string('address');
            $table->string('mobile', 20);
            $table->string('class', 50);
            $table->string('section', 50)->nullable();
            $table->string('attendance')->nullable();
            $table->string('monthly_scholarship')->nullable();
            $table->string('test_result')->nullable();
            $table->dateTime('added_on')->useCurrent();
        });

        $this->createIfMissing('stationary', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admission_id')->index();
            $table->string('stationary_product');
            $table->decimal('amount', 12, 2);
            $table->string('transaction_id')->nullable();
            $table->string('invoice_id')->nullable();
            $table->dateTime('added_on')->useCurrent();
        });

        $this->createIfMissing('expense', function (Blueprint $table) {
            $table->id();
            $table->string('expense_name');
            $table->text('expense_desc')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('payment_type');
            $table->string('transaction_id')->nullable();
            $table->string('bill_no')->nullable();
            $table->string('expensed_by');
            $table->dateTime('added_on')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        // Intentionally empty: these tables can hold data from before this migration.
    }

    private function createIfMissing(string $table, Closure $columns): void
    {
        if (! Schema::hasTable($table)) {
            Schema::create($table, $columns);
        }
    }
};
