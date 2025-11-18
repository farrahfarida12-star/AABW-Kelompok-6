<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederAccount1 extends Seeder
{
    public function run()
    {
        $data = [
            [
                'KODE_Account1' => 1,
                'NAMA_Account1'    => 'Aktiva',
            ],
            [
                'KODE_Account1' => 2,
                'NAMA_Account1'    => 'Kewajiban',
            ],
            [
                'KODE_Account1' => 3,
                'NAMA_Account1'    => 'Modal',
            ],
            [
                'KODE_Account1' => 4,
                'NAMA_Account1'    => 'Pendapatan',
            ],
            [
                'KODE_Account1' => 5,
                'NAMA_Account1'    => 'Beban',
            ],
        ];

        // Simple Queries
        //$this->db->query('INSERT INTO users (username, email) VALUES(:username:, :email:)', $data);

        // Using Query Builder
        //$this->db->table('Account1s')->insert($data);
        $this->db->table('Account1s')->insertBatch($data);
    }
}
