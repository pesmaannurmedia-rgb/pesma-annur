<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$page = App\Models\Page::where('slug', 'beranda')->first();
if ($page) {
    if (!App\Models\PageSection::where('page_id', $page->id)->where('type', 'shop')->exists()) {
        App\Models\PageSection::create([
            'page_id' => $page->id,
            'section_name' => 'Shop Catalog', // Required field
            'type' => 'shop',
            'title' => 'Katalog <span class="theme-gradient">Produk & Layanan</span>',
            'subtitle' => 'PRODUK KAMI',
            'order' => 45,
            'is_active' => true,
        ]);
        echo "Shop section added to beranda.\n";
    } else {
        echo "Shop section already exists on beranda.\n";
    }
} else {
    echo "Page 'beranda' not found.\n";
}
