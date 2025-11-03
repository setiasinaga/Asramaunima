<?php
function encryptFile($file_path, $encrypted_file, $password) {
    $key = substr(hash('sha256', $password, true), 0, 16); // Buat kunci dari password
    $iv = openssl_random_pseudo_bytes(16); // IV random untuk keamanan lebih baik
    
    $file_data = file_get_contents($file_path);
    $encrypted_data = openssl_encrypt($file_data, 'aes-128-cbc', $key, OPENSSL_RAW_DATA, $iv);
    
    // Simpan dalam format Base64 agar bisa disimpan dengan aman
    $encrypted_content = base64_encode($iv . $encrypted_data);
    
    // Simpan hasil enkripsi ke file
    return file_put_contents($encrypted_file, $encrypted_content) !== false;
}

function decryptFile($encrypted_file, $decrypted_file, $password) {
    $key = substr(hash('sha256', $password, true), 0, 16);
    $data = file_get_contents($encrypted_file);
    
    if (!$data) {
        return false;
    }

    $decoded_data = base64_decode($data);
    
    // Ambil IV dan ciphertext dari data yang sudah didecode
    $iv = substr($decoded_data, 0, 16);
    $ciphertext = substr($decoded_data, 16);
    
    $decrypted_data = openssl_decrypt($ciphertext, 'aes-128-cbc', $key, OPENSSL_RAW_DATA, $iv);

    // Simpan hasil dekripsi ke dalam file
    return file_put_contents($decrypted_file, $decrypted_data) !== false;
}
?>
