<?php
$f = 'resources/views/components/frontend/header.blade.php';
file_put_contents($f, preg_replace('/\{\{\s*route\([^}]+\)\s*\}\}/', '{{ url(\'#\') }}', file_get_contents($f)));
$f2 = 'resources/views/frontend/sections/articles.blade.php';
if (file_exists($f2)) { file_put_contents($f2, preg_replace('/\{\{\s*route\([^}]+\)\s*\}\}/', '{{ url(\'#\') }}', file_get_contents($f2))); }
echo 'Done';
?>
