<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

ini_set('display_errors', 0);

function check_url($kernel, $method, $url) {
    $request = Illuminate\Http\Request::create($url, $method);
    if(strpos($url, '/admin') === 0 || $url === '/admin') {
        $user = \App\Models\User::where('email', 'admin@pesma.net')->first();
        if ($user) {
            auth()->login($user);
        }
    }
    try {
        $response = $kernel->handle($request);
        $status = $response->status();
        if ($status >= 400 && $status != 404 && $status != 401 && $status != 403) {
            echo "ERROR on [$method] $url : STATUS $status\n";
            if (isset($response->exception) && $response->exception) {
                echo "Exception: " . $response->exception->getMessage() . "\n";
            }
        }
    } catch (\Throwable $e) {
        echo "EXCEPTION on [$method] $url: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine() . "\n";
    }
}

$urls = [
    '/',
    '/articles',
    '/articles/sample-article',
    '/contact',
    '/admin',
    '/admin/programs',
    '/admin/posts',
    '/admin/categories',
    '/admin/pages',
    '/admin/page-sections',
    '/admin/galleries',
    '/admin/testimonials',
    '/admin/faqs',
    '/admin/banners',
    '/admin/activities',
    '/admin/contacts',
    '/admin/users',
    '/admin/settings'
];

foreach ($urls as $url) {
    check_url($kernel, 'GET', $url);
}
echo "Check Complete.\n";
