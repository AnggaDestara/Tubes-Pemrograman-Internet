# Sistem karyawan

Sistem yang ada sekarang terkendala informasi terkait kenaikan jabatan tenaga kerja
pendidik dan dosen, sistem belum sepenuhnya memberikan informasi terkait persyaratan
kenaikan jabatan, hal ini dapat menjadi masalah ketika dosen yang sudah memenuhi syarat
tidak diberikan informasi.

Dengan sistem karyawan dosen dan tenaga pendidik dapat secara mudah mengetahui
informasi terkait kenaikan jabatan dan presentasi kelayakan naik jabatan dengan satu sistem
yang dapat dibuka dimana saja dan kapan saja.

# Instalasi
php -v
composer -V
node -v

**Buat Projeknya**
composer create-project laravel/laravel sistem-karyawan
cd sistem-karyawan

**Buat Databasenya**
buat databasenya di laragon dengan sistem-karaywan
lalu hubungkan ke laravelnya. edit di .env

[DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_karyawan
DB_USERNAME=root
DB_PASSWORD=]

setelah selesai jangan lupa
php artisan migrate
php artisan serve

Buka http://127.0.0.1:8000.
