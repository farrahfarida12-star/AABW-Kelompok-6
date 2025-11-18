<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAccount1 extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'ID_Account1' => [
                'type'           => 'INT',
                'constraint'     => 6,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'KODE_Account1' => [
                'type'       => 'VARCHAR',
                'constraint' => 6,
            ],
            'NAMA_Account1' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
        ]);
        $this->forge->addKey('ID_Account1', true);
        $this->forge->createTable('Account1s');
    }

    public function down()
    {
        $this->forge->dropTable('Account1s');
    }
}
