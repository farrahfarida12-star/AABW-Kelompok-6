<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeederAccount3 extends Seeder
{
    public function run()
    {
        $data = [
            [
                'KODE_Account3' => 1101,
                'NAMA_Account3'    => 'Kas',
                'KODE_Account1'    => '1',
                'KODE_Account2'    => '11',
            ],
            [
                'KODE_Account3' => 1102,
                'NAMA_Account3'    => 'Piutang Usaha',
                'KODE_Account1'    => '1',
                'KODE_Account2'    => '11',
            ],
            [
                'KODE_Account3' => 1103,
                'NAMA_Account3'    => 'Perlengkapan Kantor',
                'KODE_Account1'    => '1',
                'KODE_Account2'    => '11',
            ],
            [
                'KODE_Account3' => 1104,
                'NAMA_Account3'    => 'Sewa Dibayar di Muka',
                'KODE_Account1'    => '1',
                'KODE_Account2'    => '11',
            ],
            [
                'KODE_Account3' => 1105,
                'NAMA_Account3'    => 'Asuransi Dibayar di Muka',
                'KODE_Account1'    => '1',
                'KODE_Account2'    => '11',
            ],
            [
                'KODE_Account3' => 1201,
                'NAMA_Account3'    => 'Peralatan Kantor',
                'KODE_Account1'    => '1',
                'KODE_Account2'    => '12',
            ],
            [
                'KODE_Account3' => 1202,
                'NAMA_Account3'    => 'Akumulasi Penyusutan - Peralatan Kantor',
                'KODE_Account1'    => '1',
                'KODE_Account2'    => '12',
            ],
            [
                'KODE_Account3' => 1203,
                'NAMA_Account3'    => 'Tanah',
                'KODE_Account1'    => '1',
                'KODE_Account2'    => '12',
            ],
            [
                'KODE_Account3' => 2101,
                'NAMA_Account3'    => 'Utang Usaha',
                'KODE_Account1'    => '2',
                'KODE_Account2'    => '21',
            ],
            [
                'KODE_Account3' => 2102,
                'NAMA_Account3'    => 'Utang Gaji',
                'KODE_Account1'    => '2',
                'KODE_Account2'    => '21',
            ],
            [
                'KODE_Account3' => 2103,
                'NAMA_Account3'    => 'Pendapatan Diterima di Muka',
                'KODE_Account1'    => '2',
                'KODE_Account2'    => '21',
            ],
            [
                'KODE_Account3' => 2201,
                'NAMA_Account3'    => 'Utang Hipotek',
                'KODE_Account1'    => '2',
                'KODE_Account2'    => '22',
            ],
            [
                'KODE_Account3' => 2202,
                'NAMA_Account3'    => 'Utang Obligasi',
                'KODE_Account1'    => '2',
                'KODE_Account2'    => '22',
            ],
            [
                'KODE_Account3' => 3101,
                'NAMA_Account3'    => 'Modal Pemilik',
                'KODE_Account1'    => '3',
                'KODE_Account2'    => '31',
            ],
            [
                'KODE_Account3' => 3201,
                'NAMA_Account3'    => 'Prive Tuan Najwan',
                'KODE_Account1'    => '3',
                'KODE_Account2'    => '32',
            ],
            [
                'KODE_Account3' => 4101,
                'NAMA_Account3'    => 'Pendapatan Jasa',
                'KODE_Account1'    => '4',
                'KODE_Account2'    => '41',
            ],
            [
                'KODE_Account3' => 4102,
                'NAMA_Account3'    => 'Pendapatan Diterima di Muka',
                'KODE_Account1'    => '4',
                'KODE_Account2'    => '41',
            ],
            [
                'KODE_Account3' => 4201,
                'NAMA_Account3'    => 'Pendapatan di Luar Usaha',
                'KODE_Account1'    => '4',
                'KODE_Account2'    => '42',
            ],
            [
                'KODE_Account3' => 5101,
                'NAMA_Account3'    => 'Beban Gaji Karyawan',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '51',
            ],
            [
                'KODE_Account3' => 5102,
                'NAMA_Account3'    => 'Beban Iklan',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '51',
            ],
            [
                'KODE_Account3' => 5103,
                'NAMA_Account3'    => 'Beban Asuransi',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '51',
            ],
            [
                'KODE_Account3' => 5104,
                'NAMA_Account3'    => 'Beban Telepon',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '51',
            ],
            [
                'KODE_Account3' => 5105,
                'NAMA_Account3'    => 'Beban Listrik',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '51',
            ],
            [
                'KODE_Account3' => 5106,
                'NAMA_Account3'    => 'Beban Sewa',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '51',
            ],
            [
                'KODE_Account3' => 5107,
                'NAMA_Account3'    => 'Beban Penyusutan - Peralatan Kantor',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '51',
            ],
            [
                'KODE_Account3' => 5108,
                'NAMA_Account3'    => 'Beban Perlengkapan kantor',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '51',
            ],
            [
                'KODE_Account3' => 5201,
                'NAMA_Account3'    => 'Beban Bunga',
                'KODE_Account1'    => '5',
                'KODE_Account2'    => '52',
            ],
        ];

        $this->db->table('Account3s')->insertBatch($data);
    }
}
