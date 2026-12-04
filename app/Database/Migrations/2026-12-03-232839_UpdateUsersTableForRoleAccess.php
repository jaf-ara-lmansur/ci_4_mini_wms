<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateUsersTableForRoleAccess extends Migration
{
    public function up()
    {
        // menambahkan role superadmin ke tabel users
        $this->forge->modifyColumn('users', [
            'role' => [
                'type' => 'ENUM',
                'constraint' => ['checker', 'spv', 'super_admin'],
                'default' => 'checker',
            ],
        ]);

        //menambahkan is active ke tabel users
        $this->forge->addColumn('users', [
            'is_active' => [
                'type' => 'BOOLEAN',
                'default' => true,
                'null' => false,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'is_active');
        
        $this->forge->modifyColumn('users', [
            'role' => [
                'type' => 'ENUM',
                'constraint' => ['checker', 'spv'],
                'default' => 'checker',
            ],
        ]);
    }
}
