<?php

$headerMenu = \App\Models\Menu::where('location', 'header')->first();

if ($headerMenu) {
    // Clear existing to recreate the perfect default list
    $headerMenu->items()->delete();

    $items = [
        ['title' => 'Beranda', 'url' => '/'],
        ['title' => 'Tentang', 'url' => '/tentang'],
        ['title' => 'Program', 'url' => '/program'],
        ['title' => 'Galeri', 'url' => '/galeri'],
        ['title' => 'Artikel', 'url' => '/artikel'],
        ['title' => 'Kirim Tulisan', 'url' => '/kirim-tulisan'],
        ['title' => 'Kontak', 'url' => '/kontak'],
    ];

    $order = 1;
    foreach ($items as $item) {
        $headerMenu->items()->create(array_merge($item, ['menu_id' => $headerMenu->id, 'order' => $order]));
        $order++;
    }
    echo "Default items injected.";
} else {
    echo "Menu not found.";
}
