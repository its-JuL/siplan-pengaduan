<?php

namespace Database\Seeders;

use App\Models\ComplaintCategory;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Infrastruktur' => 'Jalan rusak, jembatan, drainase, penerangan jalan, dan sarana fisik lainnya.',
            'Pelayanan Publik' => 'Keluhan terkait pelayanan administrasi, antrean, dan sikap petugas layanan.',
            'Fasilitas Umum' => 'Taman, toilet umum, halte, tempat ibadah, dan fasilitas bersama lainnya.',
            'Kebersihan' => 'Sampah menumpuk, saluran tersumbat, dan pencemaran lingkungan.',
            'Keamanan' => 'Gangguan ketertiban, tindak kriminal, dan potensi bahaya di lingkungan.',
            'Lainnya' => 'Pengaduan yang tidak termasuk dalam kategori lain.',
        ];

        foreach ($categories as $name => $description) {
            ComplaintCategory::updateOrCreate(['name' => $name], ['description' => $description]);
        }
    }
}
