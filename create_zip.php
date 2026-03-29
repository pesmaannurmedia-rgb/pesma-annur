<?php
$zipFile = 'pesma-annur-deploy.zip';
if (file_exists($zipFile)) {
    unlink($zipFile);
}

$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Gagal membuka file <$zipFile>\n");
}

$rootPath = realpath(__DIR__);
$excludeDirs = [
    'node_modules', 
    'vendor', 
    '.git', 
    '.env', 
    '.idea', 
    '.vscode',
    'tests',
    '.github'
];

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootPath, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

$count = 0;
foreach ($files as $name => $file) {
    $relativePath = substr($file->getRealPath(), strlen($rootPath) + 1);
    
    // Check exclusions
    $exclude = false;
    foreach ($excludeDirs as $dir) {
        if (strpos($relativePath, $dir . DIRECTORY_SEPARATOR) === 0 || $relativePath === $dir || strpos($relativePath, '.log') !== false || $relativePath === 'create_zip.zip' || $relativePath === 'create_zip.php' || $relativePath === 'Deployment Guide.md') {
            $exclude = true;
            break;
        }
    }
    
    if (!$exclude) {
        if ($file->isDir()) {
            $zip->addEmptyDir($relativePath);
        } else {
            $zip->addFile($file->getRealPath(), $relativePath);
            $count++;
        }
    }
}

$zip->close();
echo "Berhasil membuat file $zipFile dengan $count file.\n";
