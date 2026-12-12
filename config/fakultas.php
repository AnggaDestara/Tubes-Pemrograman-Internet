<?php

/*
 * Identitas fakultas yang dikelola sistem ini.
 * Ubah lewat berkas .env (FAKULTAS_NAMA, FAKULTAS_SINGKATAN) atau langsung di sini.
 */
return [
    'nama' => env('FAKULTAS_NAMA', 'Fakultas Teknologi Informasi'),
    'singkatan' => env('FAKULTAS_SINGKATAN', 'FTI'),
];
