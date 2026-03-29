<?php
$urls = ['http://127.0.0.1:8888/', 'http://127.0.0.1:8888/shop', 'http://127.0.0.1:8888/shop/buku-panduan-belajar-bahasa-arab'];
foreach($urls as $url){
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "URL: $url -> Status: $code\n";
    if($code == 500) {
        $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $body = substr($response, $header_size);
        file_put_contents('error_output.html', $body);
        echo "Saved 500 error body to error_output.html\n";
    }
}
