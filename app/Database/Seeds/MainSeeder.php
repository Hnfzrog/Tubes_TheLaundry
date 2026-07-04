<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
     {
        // Default Admin User
        $this->db->table('users')->insert([
            'username'   => 'admin',
            'email'      => 'admin@thelaundry.com',
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'role'       => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Default Layanan
        $layanan = [
            [
                'nama_layanan'  => 'Cuci Komplit Reguler',
                'deskripsi'     => 'Cuci dan setrika reguler (3 hari)',
                'harga_per_kg'  => 6000,
                'estimasi_hari' => 3,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_layanan'  => 'Cuci Komplit Express',
                'deskripsi'     => 'Cuci dan setrika cepat (1 hari)',
                'harga_per_kg'  => 10000,
                'estimasi_hari' => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_layanan'  => 'Setrika Saja',
                'deskripsi'     => 'Hanya setrika pakaian (2 hari)',
                'harga_per_kg'  => 4000,
                'estimasi_hari' => 2,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('layanan')->insertBatch($layanan);
    }
}
