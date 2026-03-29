<?php
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && $error['type'] === E_ERROR) {
        file_put_contents('kontak_error.txt', print_r($error, true));
    }
});
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    Illuminate\Http\Request::create('/kontak', 'GET')
);
echo "Done\n";
