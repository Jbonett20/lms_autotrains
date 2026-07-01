<?php
// Clave secreta 
define("SECRET_KEY", "clave_super_secreta_123456789");
define("SECRET_IV", "vector_inicial_123");

// Algoritmo AES
define("ENCRYPT_METHOD", "AES-256-CBC");

// Cifrar
function cifrar($string) {
    $key = hash("sha256", SECRET_KEY);
    $iv = substr(hash("sha256", SECRET_IV), 0, 16);
    $output = openssl_encrypt($string, ENCRYPT_METHOD, $key, 0, $iv);
    return base64_encode($output);
}

// Descifrar
function descifrar($string) {
    $key = hash("sha256", SECRET_KEY);
    $iv = substr(hash("sha256", SECRET_IV), 0, 16);
    return openssl_decrypt(base64_decode($string), ENCRYPT_METHOD, $key, 0, $iv);
}
?>