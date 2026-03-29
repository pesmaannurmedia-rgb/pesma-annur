<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$defaults = [
    'site_name' => 'Pesantren Mahasiswa An-Nur',
    'contact_phone' => '+62 812 3456 789',
    'contact_email' => 'info@annur.id',
    'contact_address' => "Jl. Pesantren No.1, Kota Santri\nIndonesia",
    'site_description' => 'Pusat Pendidikan Islami dan Karakter Mahasiswa.',
    'footer_copyright' => 'Pesantren Mahasiswa An-Nur. All Rights Reserved.',
];

foreach ($defaults as $key => $value) {
    App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => 'text']);
}

echo "Settings updated.";
