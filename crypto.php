<?php

function getEncryptionConfig(): array {
    return [
        'key' => 'my_secret_key_123',
        'cipher' => 'AES-128-CTR',
        'iv' => '1234567891011121',
    ];
}

function encryptValue(string $plaintext): string {
    $config = getEncryptionConfig();
    return openssl_encrypt($plaintext, $config['cipher'], $config['key'], 0, $config['iv']) ?: '';
}

function decryptValue(string $encryptedText): string {
    $config = getEncryptionConfig();
    $decrypted = openssl_decrypt($encryptedText, $config['cipher'], $config['key'], 0, $config['iv']);
    return $decrypted === false ? '' : $decrypted;
}