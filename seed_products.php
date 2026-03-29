<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Support\Str;

$products = [
    [
        'name' => 'Buku Panduan Belajar Bahasa Arab',
        'slug' => Str::slug('Buku Panduan Belajar Bahasa Arab'),
        'description' => '<p>Buku ini dirancang khusus untuk pemula yang ingin menguasai dasar-dasar bahasa Arab dengan cepat dan mudah. Dilengkapi dengan contoh dan latihan praktis.</p><ul><li>Cocok untuk segala usia.</li><li>Materi disusun secara sistematis.</li></ul>',
        'price' => 75000,
        'discount_price' => 50000,
        'sku' => 'BK-ARAB-001',
        'is_active' => true,
        'meta_title' => 'Buku Panduan Belajar Bahasa Arab untuk Pemula',
        'meta_keywords' => 'bahasa arab, buku edukasi, buku panduan',
        'external_link_wa' => 'https://wa.me/6281234567890',
        'external_link_marketplace' => 'https://tokopedia.com',
    ],
    [
        'name' => 'Baju Seragam Edukasi Anak',
        'slug' => Str::slug('Baju Seragam Edukasi Anak'),
        'description' => '<p>Seragam harian yang nyaman dan menyerap keringat. Tersedia dalam berbagai ukuran dari S hingga XL.</p><p>Cocok untuk kegiatan di luar ruangan.</p>',
        'price' => 120000,
        'discount_price' => 0,
        'sku' => 'SRG-EDU-002',
        'is_active' => true,
        'meta_title' => 'Baju Seragam Edukasi Anak Berkualitas',
        'meta_keywords' => 'seragam, baju anak, merchandise',
        'external_link_wa' => 'https://wa.me/6281234567890',
        'external_link_marketplace' => '',
    ],
    [
        'name' => 'Flashcard Hijaiyah Interaktif',
        'slug' => Str::slug('Flashcard Hijaiyah Interaktif'),
        'description' => '<p>Flashcard interaktif berukuran 10x15cm untuk membantu anak cepat menghafal huruf hijaiyah. Gambar menarik dan penuh warna.</p>',
        'price' => 45000,
        'discount_price' => 35000,
        'sku' => 'FC-HIJ-003',
        'is_active' => true,
        'meta_title' => 'Flashcard Hijaiyah Interaktif Anak',
        'meta_keywords' => 'flashcard, hijaiyah, mainan edukasi',
        'external_link_wa' => '',
        'external_link_marketplace' => 'https://shopee.co.id',
    ],
    [
        'name' => 'Paket Video Pembelajaran Tahsin Premium',
        'slug' => Str::slug('Paket Video Pembelajaran Tahsin Premium'),
        'description' => '<p>Akses 50+ video eksklusif perbaikan bacaan Al-Quran secara tartil dan benar. Dapat diakses seumur hidup.</p>',
        'price' => 350000,
        'discount_price' => 299000,
        'sku' => 'VID-TAH-004',
        'is_active' => true,
        'meta_title' => 'Paket Video Tahsin Premium',
        'meta_keywords' => 'video tahsin, belajar mengaji, video premium',
        'external_link_wa' => 'https://wa.me/6281234567890',
        'external_link_marketplace' => '',
    ]
];

foreach ($products as $p) {
    if (!Product::where('slug', $p['slug'])->exists()) {
        Product::create($p);
        echo "Created product: " . $p['name'] . "\n";
    } else {
        echo "Product already exists: " . $p['name'] . "\n";
    }
}
echo "Done seeding dummy products.\n";
