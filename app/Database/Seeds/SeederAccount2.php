<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederAccount2 extends Seeder
{
    public function run()
    {
        $data = [
            [
                'KODE_Account2' => 11,
                'NAMA_Account2'    => 'Aktiva Lancar',
                'KODE_Account1'    => '1'
            ],
            [
                'KODE_Account2' => 12,
                'NAMA_Account2'    => 'Aktiva Tetap',
                'KODE_Account1'    => '1'
            ],
            [
                'KODE_Account2' => 21,
                'NAMA_Account2'    => 'Utang Jangka Pendek',
                'KODE_Account1'    => '2'
            ],
            [
                'KODE_Account2' => 22,
                'NAMA_Account2'    => 'Utang Jangka Panjang',
                'KODE_Account1'    => '2'
            ],
            [
                'KODE_Account2' => 31,
                'NAMA_Account2'    => 'Modal Pemilik',
                'KODE_Account1'    => '3'
            ],
            [
                'KODE_Account2' => 32,
                'NAMA_Account2'    => 'Prive Pemilik',
                'KODE_Account1'    => '3'
            ],
            [
                'KODE_Account2' => 41,
                'NAMA_Account2'    => 'Pendapatan Usaha',
                'KODE_Account1'    => '4'
            ],
            [
                'KODE_Account2' => 42,
                'NAMA_Account2'    => 'Pendapatan di Luar Usaha',
                'KODE_Account1'    => '4'
            ],
            [
                'KODE_Account2' => 51,
                'NAMA_Account2'    => 'Beban Usaha',
                'KODE_Account1'    => '5'
            ],
            [
                'KODE_Account2' => 52,
                'NAMA_Account2'    => 'Beban di Luar Usaha',
                'KODE_Account1'    => '5'
            ],
        ];

        // Simple Queries
        //$this->db->query('INSERT INTO users (username, email) VALUES(:username:, :email:)', $data);
        // Using Query Builder
        //$this->db->table('Account1s')->insert($data);
        $this->db->table('Account2s')->insertBatch($data);
    }
}
