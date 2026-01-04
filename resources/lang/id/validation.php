<?php

// resources/lang/id/validation.php

return [
    'required' => 'Kolom ":attribute" tidak boleh kosong.',
    'numeric' => 'Pastikan kolom ":attribute" diisi dengan format angka.',
    'unique' => '":attribute" yang Anda masukkan sudah terdaftar.',
    'email' => 'Kolom ":attribute" harus berisi alamat email yang valid.',
    'min' => [
        'numeric' => 'Kolom ":attribute" harus memiliki setidaknya :min karakter.',
        'file' => 'Kolom ":attribute" harus memiliki setidaknya :min kilobyte.',
        'string' => 'Kolom ":attribute" harus memiliki setidaknya :min karakter.',
        'array' => 'Kolom ":attribute" harus memiliki setidaknya :min item.',
    ],
    'max' => [
        'numeric' => 'Kolom ":attribute" tidak boleh lebih dari :max.',
        'file' => 'Kolom ":attribute" tidak boleh lebih dari :max kilobyte.',
        'string' => 'Kolom ":attribute" tidak boleh lebih dari :max karakter.',
        'array' => 'Kolom ":attribute" tidak boleh lebih dari :max item.',
    ],
];

