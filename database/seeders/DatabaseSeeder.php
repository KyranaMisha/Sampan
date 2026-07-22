<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // USERS (Admin)
        // =============================================
        DB::table('users')->insert([
            [
                'name'       => 'Admin Sampan',
                'username'   => 'admin',
                'email'      => 'admin@sampan.id',
                'password'   => Hash::make('password123'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Petugas Boarding',
                'username'   => 'petugas',
                'email'      => 'petugas@sampan.id',
                'password'   => Hash::make('petugas123'),
                'role'       => 'petugas',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // =============================================
        // RUTE
        // =============================================
        DB::table('rute')->insert([
            [
                'pelabuhan_asal'    => 'Sleko (Cilacap)',
                'pelabuhan_tujuan'  => 'Kampung Laut',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'pelabuhan_asal'    => 'Kampung Laut',
                'pelabuhan_tujuan'  => 'Sleko (Cilacap)',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);

        // =============================================
        // KAPAL
        // =============================================
        DB::table('kapal')->insert([
            [
                'nama_kapal'          => 'KM Sleko Jaya',
                'kapasitas_penumpang' => 50,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'nama_kapal'          => 'KM Kampung Laut 1',
                'kapasitas_penumpang' => 40,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'nama_kapal'          => 'KM Citanduy',
                'kapasitas_penumpang' => 60,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
        ]);

        // =============================================
        // TARIF — berdasarkan KAPAL (bukan rute)
        // =============================================
        // Tarif per KAPAL
        DB::table('tarif')->insert([
            ['kapal_id' => 1, 'harga_tiket' => 15000, 'created_at' => now(), 'updated_at' => now()],
            ['kapal_id' => 2, 'harga_tiket' => 15000, 'created_at' => now(), 'updated_at' => now()],
            ['kapal_id' => 3, 'harga_tiket' => 20000, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // =============================================
        // JADWAL — 7 hari ke depan
        // =============================================
        $jadwalData = [];
        for ($i = 0; $i <= 6; $i++) {
            $tanggal = now()->addDays($i)->format('Y-m-d');

            // Rute Sleko → Kampung Laut (rute_id = 1)
            $jadwalData[] = [
                'kapal_id'          => 1,
                'rute_id'           => 1,
                'tanggal'           => $tanggal,
                'jam_keberangkatan' => '07:00:00',
                'kursi_tersedia'    => 50,
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
            $jadwalData[] = [
                'kapal_id'          => 2,
                'rute_id'           => 1,
                'tanggal'           => $tanggal,
                'jam_keberangkatan' => '10:00:00',
                'kursi_tersedia'    => 40,
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
            $jadwalData[] = [
                'kapal_id'          => 3,
                'rute_id'           => 1,
                'tanggal'           => $tanggal,
                'jam_keberangkatan' => '13:00:00',
                'kursi_tersedia'    => 60,
                'created_at'        => now(),
                'updated_at'        => now(),
            ];

            // Rute Kampung Laut → Sleko (rute_id = 2)
            $jadwalData[] = [
                'kapal_id'          => 1,
                'rute_id'           => 2,
                'tanggal'           => $tanggal,
                'jam_keberangkatan' => '09:00:00',
                'kursi_tersedia'    => 50,
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
            $jadwalData[] = [
                'kapal_id'          => 2,
                'rute_id'           => 2,
                'tanggal'           => $tanggal,
                'jam_keberangkatan' => '14:00:00',
                'kursi_tersedia'    => 40,
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        }

        DB::table('jadwal')->insert($jadwalData);
    }
}
