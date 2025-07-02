<?php

namespace App\Console\Commands;

use App\Enums\RolesEnum;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SetupUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setup:users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set up predefined users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = $this->predefinedUsers();
        $this->generateUsers($users);
    }

    private function predefinedUsers(): array
    {
        return [
            RolesEnum::ADMIN->value => [
                [
                    'name' => 'Auriel James Fernandez',
                    'email' => 'aurieljames11@gmail.com',
                    'password' => 'password',
                ],
                [
                    'name' => 'Ashley Lastname',
                    'email' => 'ashleylastname@gmail.com',
                    'password' => 'password',
                ],
                [
                    'name' => 'Jhay Lastname',
                    'email' => 'jhaylastname@gmail.com',
                    'password' => 'password',
                ],
            ],

            RolesEnum::DISTRIBUTOR->value => [
                [
                    'name' => 'Tyzer Lastname',
                    'email' => 'tyzerlastname@gmail.com',
                    'password' => 'password',
                ],
                [
                    'name' => 'Chriszel Lastname',
                    'email' => 'chriszellastname@gmail.com',
                    'password' => 'password',
                ],
            ],

            RolesEnum::ARTIST->value => [
                [
                    'name' => 'Ed Sheeran',
                    'email' => 'edsheeran@gmail.com',
                    'password' => 'password',
                ],
                [
                    'name' => 'Taylor Swift',
                    'email' => 'taylorswift@gmail.com',
                    'password' => 'password',
                ],
                [
                    'name' => 'Ariana Grande',
                    'email' => 'arianagrande@gmail.com',
                    'password' => 'password',
                ],
            ],

            RolesEnum::USER->value => [
                [
                    'name' => 'Forencio Lastname',
                    'email' => 'florencio@gmail.com',
                    'password' => 'password',
                ],
                [
                    'name' => 'Alfred Lastname',
                    'email' => 'alfredlastname@gmail.com',
                    'password' => 'password',
                ],
                [
                    'name' => 'Erickson Lastname',
                    'email' => 'ericksonlastname@gmail.com',
                    'password' => 'password',
                ],
            ],
        ];

    }

    private function generateUsers($users)
    {
        foreach ($users as $roleName => $userDatas) {
            foreach ($userDatas as $userData) {
                $user = User::updateOrCreate([
                    'email' => $userData['email'],
                    'name' => $userData['name'],
                ], [
                    'password' => Hash::make($userData['password']),
                ]);

                $role = \Spatie\Permission\Models\Role::where('name', $roleName)->first();
                if ($role) {
                    $user->roles()->sync($role->id);
                }
            }
        }
    }
}
