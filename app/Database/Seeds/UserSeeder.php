<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds the default accounts used to log into KopiTeras.
 *
 * Run with:
 *   php spark db:seed UserSeeder
 *
 * IMPORTANT: change these passwords (or delete/replace the rows)
 * before deploying to a real, public server.
 */
class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Admin KopiTeras',
                'role'         => 'admin',
                'login_attempts' => 0,
            ],
            [
                'username'     => 'owner',
                'password'     => password_hash('owner123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Pemilik Coffeeshop',
                'role'         => 'owner',
                'login_attempts' => 0,
            ],
        ];

        foreach ($users as $user) {
            $exists = $this->db->table('users')->where('username', $user['username'])->get()->getRow();

            if (!$exists) {
                $this->db->table('users')->insert($user);
                continue;
            }

            $storedPassword = (string) $exists->password;
            if (!str_starts_with($storedPassword, '$2y$') && !str_starts_with($storedPassword, '$argon2')) {
                $this->db->table('users')
                    ->where('id', $exists->id)
                    ->update(['password' => password_hash($storedPassword, PASSWORD_DEFAULT)]);
            }
        }
    }
}
