<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAccount2 extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ID_Account2' => [
                'type'           => 'INT',
                'constraint'     => 6,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'KODE_Account2' => [
                'type'       => 'INT',
                'constraint' => 6,
                'unsigned'   => true,
            ],
            'NAMA_Account2' => [
                'type' => 'VARCHAR',
                'constraint' => 40,
            ],
            'KODE_Account1' => [
                'type' => 'INT',
                'constraint' => 6,
                'unsigned'  => true,
            ],
        ]);
        $this->forge->addKey('ID_Account2', true);
        $this->forge->addForeignKey('KODE_Account1', 'Account1s', 'ID_Account1');
        $this->forge->createTable('Account2s');
    }

    public function down()
    {
        $this->forge->dropForeignKey('Account2s', 'Account2s_KODE_Account1_foreign');
        $this->forge->dropTable('Account2s');
    }
}
