<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HashAdminPasswords extends Command
{
    protected $signature = 'admin:hash-passwords';

    protected $description = 'Hash all plain-text passwords in the admin table (safe to run again)';

    public function handle(): int
    {
        $converted = 0;

        // One transaction: if anything fails, no account is changed.
        DB::transaction(function () use (&$converted) {
            foreach (DB::table('admin')->get() as $admin) {
                $stored = (string) $admin->password;

                if ($stored === '' || password_get_info($stored)['algo'] !== null) {
                    continue; // empty or already hashed
                }

                $hash = Hash::make($stored);
                $account = DB::table('admin')->where('username', $admin->username);

                (clone $account)->where('password', $stored)->update(['password' => $hash]);

                // A column that is too short would cut the hash and lock the user out.
                if (!(clone $account)->where('password', $hash)->exists()) {
                    throw new \RuntimeException(
                        'The hash was not stored completely. Change admin.password to VARCHAR(255) and run this again.'
                    );
                }

                $converted++;
            }
        });

        $this->info("Hashed {$converted} password(s).");

        return self::SUCCESS;
    }
}
