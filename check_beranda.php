<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$page = App\Models\Page::where('slug', 'beranda')->first();
if ($page) {
    echo "Sections for 'beranda':\n";
    foreach($page->sections as $s) {
        echo "- " . $s->type . " (active: " . ($s->is_active ? 'yes' : 'no') . ")\n";
    }
} else {
    echo "Page 'beranda' not found.\n";
}
