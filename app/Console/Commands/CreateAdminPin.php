<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use App\Models\AdminAccount;

class CreateAdminPin extends Command
{
    protected $signature = 'admin:create-pin';

    protected $description = 'Create Divine Water admin account';

    public function handle()
    {
        if (AdminAccount::exists()) {
            $this->error('An admin account already exists!');
            return self::FAILURE;
        }

        $this->info('Divine Water - Admin Setup');

        // Read visible input
        $pin = $this->ask('Enter your 4-digit PIN');

        if ($pin === null || !preg_match('/^[0-9]{4}$/', $pin)) {
            $this->error('PIN must contain exactly 4 digits.');
            return self::FAILURE;
        }

        $confirmPin = $this->ask('Confirm your 4-digit PIN');

        if ($confirmPin === null || $pin !== $confirmPin) {
            $this->error('PIN confirmation does not match.');
            return self::FAILURE;
        }

        AdminAccount::create([
            'name' => 'Divine Water Admin',
            'pin_hash' => Hash::make($pin),
            'is_active' => true,
        ]);

        $this->newLine();

        $this->info('Admin account created successfully!');

        return self::SUCCESS;
    }
}
