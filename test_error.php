<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$slugs = ['/', '/beranda', '/tentang', '/program', '/kegiatan', '/galeri', '/artikel', '/faq', '/kontak'];
foreach ($slugs as $slug) {
    try {
        $response = $kernel->handle(
            Illuminate\Http\Request::create($slug, 'GET')
        );
        echo "Route $slug -> Status: " . $response->getStatusCode() . "\n";
    } catch(Throwable $e) {
        echo "Route $slug -> FATAL: " . $e->getMessage() . "\n";
    }
}
