<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
       
        $existing=$this->db->table('users')->
            where('username', 'admin')
            ->get()
            ->getRowArray();
            if($existing){
                echo "User 'admin' already exists. Skipping seeding.";
                return;
            }
            $this->db->table('users')->insert([
                'username' => 'admin',
                'password_hash' => password_hash('adminxnxx', PASSWORD_DEFAULT),
                'role' => 'super_admin',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            echo "User 'admin' seeded successfully.";

            $this->db->table('users')->insert([
                'username' => 'checker',
                'password_hash' => password_hash('checkerjavhihi', PASSWORD_DEFAULT),
                'role' => 'checker',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);
            echo "User 'checker' seeded successfully.";

            $this->db->table('users')->insert([
                'username' => 'spv',
                'password_hash' => password_hash('spvjavhihi', PASSWORD_DEFAULT),
                'role' => 'spv',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);
            echo "User 'spv' seeded successfully.";

        $this->db->table('users')->insertBatch($data);

    }
}
