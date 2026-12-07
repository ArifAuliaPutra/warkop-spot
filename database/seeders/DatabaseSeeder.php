<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Report;
use App\Models\User;
use App\Models\Warkop;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin WarkopSpot',
            'email' => 'admin@warkopspot.com',
        ]);

        $facilities = collect([
            'Wi-Fi Kencang',
            'Banyak Colokan',
            'Ruang AC',
            'Mushalla',
            'Buka 24 Jam',
            'Area Outdoor',
        ])->mapWithKeys(fn (string $name) => [
            $name => Facility::firstOrCreate(['name' => $name]),
        ]);

        $warkops = [
            [
                'name' => 'Warkop Solong Darussalam',
                'area' => 'Darussalam',
                'address' => 'Jl. Teuku Nyak Arief No. 12, Darussalam, Banda Aceh',
                'outlet_estimate' => 12,
                'open_hours' => '08:00 - 24:00',
                'current_status' => 'sedang',
                'facilities' => ['Wi-Fi Kencang', 'Banyak Colokan', 'Ruang AC', 'Mushalla'],
                'reports' => [
                    ['reporter_name' => 'Rina', 'status' => 'sedang', 'note' => 'Meja dalam hampir penuh, colokan di dinding masih ada 2.', 'hours_ago' => 2],
                    ['reporter_name' => 'Dedi', 'status' => 'sepi', 'note' => 'Jam 4 sore lumayan sepi, cocok buat nugas.', 'hours_ago' => 9],
                ],
            ],
            [
                'name' => 'Kupie Khop Lamnyong',
                'area' => 'Lamnyong',
                'address' => 'Jl. Lamnyong No. 8, Lamnyong, Banda Aceh',
                'outlet_estimate' => 18,
                'open_hours' => '07:00 - 22:00',
                'current_status' => 'sepi',
                'facilities' => ['Banyak Colokan', 'Area Outdoor', 'Wi-Fi Kencang'],
                'reports' => [
                    ['reporter_name' => 'Sari', 'status' => 'sepi', 'note' => 'Banyak kursi kosong di area outdoor, colokan lega.', 'hours_ago' => 3],
                    ['reporter_name' => 'Fajar', 'status' => 'sedang', 'note' => 'Siang agak ramai, tapi colokan masih tersedia.', 'hours_ago' => 14],
                ],
            ],
            [
                'name' => 'Warkop Chek Yuke',
                'area' => 'Ulee Kareng',
                'address' => 'Jl. Teuku Cik Layus No. 45, Ulee Kareng, Banda Aceh',
                'outlet_estimate' => 8,
                'open_hours' => '10:00 - 23:00',
                'current_status' => 'penuh',
                'facilities' => ['Ruang AC', 'Buka 24 Jam'],
                'reports' => [
                    ['reporter_name' => 'Maya', 'status' => 'penuh', 'note' => 'Penuh banget, semua meja keisi. Colokan habis dipakai.', 'hours_ago' => 1],
                    ['reporter_name' => 'Rizal', 'status' => 'sedang', 'note' => 'Mulai ramai menjelang malam.', 'hours_ago' => 6],
                ],
            ],
            [
                'name' => 'Ruang Nugas Coffee',
                'area' => 'Darussalam',
                'address' => 'Jl. Panglima Polem No. 3, Darussalam, Banda Aceh',
                'outlet_estimate' => 25,
                'open_hours' => '08:00 - 24:00',
                'current_status' => 'sepi',
                'facilities' => ['Wi-Fi Kencang', 'Banyak Colokan', 'Ruang AC', 'Mushalla', 'Buka 24 Jam'],
                'reports' => [
                    ['reporter_name' => 'Ayu', 'status' => 'sepi', 'note' => 'Sempurna buat nugas, Wi-Fi stabil dan colokan banyak.', 'hours_ago' => 4],
                    ['reporter_name' => 'Ilham', 'status' => 'sepi', 'note' => 'Jam 2 siang sepi, ada mushalla di belakang.', 'hours_ago' => 12],
                ],
            ],
            [
                'name' => 'Warkop Cut Nun',
                'area' => 'Rukoh',
                'address' => 'Jl. Rukoh Meu Ruep No. 21, Rukoh, Banda Aceh',
                'outlet_estimate' => 10,
                'open_hours' => '09:00 - 23:00',
                'current_status' => 'sedang',
                'facilities' => ['Wi-Fi Kencang', 'Area Outdoor', 'Mushalla'],
                'reports' => [
                    ['reporter_name' => 'Nadia', 'status' => 'sedang', 'note' => 'Lumayan ramai, colokan outdoor masih ada yang kosong.', 'hours_ago' => 5],
                    ['reporter_name' => 'Bagas', 'status' => 'sepi', 'note' => 'Pagi hari sepi banget.', 'hours_ago' => 20],
                ],
            ],
            [
                'name' => 'Teras Kopi Kopelma',
                'area' => 'Kopelma Darussalam',
                'address' => 'Jl. Teuku Umar No. 77, Kopelma Darussalam, Banda Aceh',
                'outlet_estimate' => 15,
                'open_hours' => '07:00 - 22:00',
                'current_status' => 'sepi',
                'facilities' => ['Area Outdoor', 'Banyak Colokan', 'Wi-Fi Kencang'],
                'reports' => [
                    ['reporter_name' => 'Zahra', 'status' => 'sepi', 'note' => 'Teras sejuk, cocok sore hari. Colokan tersedia.', 'hours_ago' => 7],
                    ['reporter_name' => 'Wildan', 'status' => 'sedang', 'note' => 'Akhir pekan agak ramai, tapi masih ada kursi.', 'hours_ago' => 26],
                ],
            ],
        ];

        foreach ($warkops as $data) {
            $reports = $data['reports'];
            $facilityIds = collect($data['facilities'])->map(fn (string $name) => $facilities[$name]->id)->all();

            unset($data['facilities'], $data['reports']);

            $warkop = Warkop::create($data);
            $warkop->facilities()->attach($facilityIds);

            foreach ($reports as $reportData) {
                $timestamp = now()->subHours($reportData['hours_ago']);

                $report = new Report([
                    'warkop_id' => $warkop->id,
                    'reporter_name' => $reportData['reporter_name'],
                    'status' => $reportData['status'],
                    'note' => $reportData['note'],
                ]);
                $report->created_at = $timestamp;
                $report->updated_at = $timestamp->copy();
                $report->save();
            }
        }
    }
}
