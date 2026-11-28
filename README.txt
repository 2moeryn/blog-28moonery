CARA PASANG (3 langkah)

1. Buat project Laravel baru:
   composer create-project laravel/laravel blog-ery

2. Salin isi folder ini (routes, app, resources, public) ke dalam folder blog-ery,
   pilih "Replace / Timpa" jika ditanya.

3. Jalankan:
   cd blog-ery
   php artisan serve
   Buka http://127.0.0.1:8000

Tidak perlu database dan tidak perlu npm. Cukup PHP 8.2+ dan Composer.

Tambah artikel baru:
 - Tambahkan satu item di BlogController::posts()
 - Buat file resources/views/posts/{slug}.blade.php berisi isi artikel
