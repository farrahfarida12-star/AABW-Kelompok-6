<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAccount3 extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ID_Account3' => [
                'type'           => 'INT',
                'constraint'     => 6,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'KODE_Account3' => [
                'type'       => 'INT',
                'constraint' => 6,
                'unsigned'   => true,
            ],
            'NAMA_Account3' => [
                'type' => 'VARCHAR',
                'constraint' => 70,
            ],
            'KODE_Account2' => [
                'type' => 'INT',
                'constraint' => 6,
                'unsigned'  => true,
            ],
            'KODE_Account1' => [
                'type' => 'INT',
                'constraint' => 6,
                'unsigned'  => true,
            ],
        ]);
        $this->forge->addKey('ID_Account3', true);
        $this->forge->addForeignKey('KODE_Account1', 'Account1s', 'ID_Account1');
        $this->forge->createTable('Account3s');
    }

    public function down()
    {
        $this->forge->dropForeignKey('Account3s', 'Account3s_KODE_Account1_foreign');
        $this->forge->dropTable('Account3s');
    }
}
