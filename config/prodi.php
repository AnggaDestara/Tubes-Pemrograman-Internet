<?php

/*
 * Identitas program studi yang dikelola sistem ini.
 * Ubah lewat berkas .env (PRODI_NAMA, PRODI_SINGKATAN) atau langsung di sini.
 */
return [
    'nama' => env('PRODI_NAMA', 'Pendidikan Ilmu Komputer'),
    'singkatan' => env('PRODI_SINGKATAN', 'PILKOM'),
];
