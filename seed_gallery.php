<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\GalleryAlbum;
use App\Models\Gallery;

$album = GalleryAlbum::firstOrCreate(
    ['title' => 'Kegiatan Santri'],
    [
        'slug' => \Illuminate\Support\Str::slug('Kegiatan Santri'),
        'description' => 'Dokumentasi kegiatan harian dan pendidikan pesantren', 
        'is_active' => true
    ]
);

// Clear old
Gallery::truncate();

Storage::disk('public')->makeDirectory('galleries');

for ($i = 1; $i <= 6; $i++) {
    $filename = 'gallery-0' . $i . '.jpg';
    // Fallback to thumb if full doesn't exist
    $source = public_path('frontend/assets/images/gallery/' . $filename);
    if (!File::exists($source)) {
        $filename = 'gallery-thumb-0' . $i . '.jpg';
        $source = public_path('frontend/assets/images/gallery/' . $filename);
    }
    
    $dest = 'galleries/seed-' . $filename;

    if (File::exists($source)) {
        Storage::disk('public')->put($dest, File::get($source));
    } else {
        echo "Source image not found: " . $source . "\n";
        continue;
    }

    Gallery::create([
        'gallery_album_id' => $album->id,
        'title' => 'Dokumentasi ' . $i,
        'image' => $dest,
        'is_active' => true,
    ]);
}

echo "Database Galeri telah diisi dengan contoh gambar.";
