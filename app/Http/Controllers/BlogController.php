<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    // Daftar artikel. Isi lengkap tiap artikel ada di resources/views/posts/{slug}.blade.php
    private function posts(): array
    {
        return [
            [
                'slug'    => 'belajar-fisher-yates-dari-ujian-online',
                'title'   => 'Dari Soal yang Itu-Itu Saja ke Fisher-Yates: Cerita Membangun Ujian Online untuk Skripsi',
                'excerpt' => 'Awalnya saya pikir mengacak soal itu cukup pakai sort(). Ternyata tidak sesederhana itu.',
                'date'    => '2026-11-20',
                'tag'     => 'Algoritma',
                'emoji'   => '🔀',
                'read'    => 5,
            ],
            [
                'slug'    => 'rbac-bukan-sekadar-if-admin',
                'title'   => 'RBAC Ternyata Bukan Sekadar if (role == "admin")',
                'excerpt' => 'Admin, guru, dan mahasiswa punya dunia masing-masing. Begini cara saya memisahkannya.',
                'date'    => '2026-11-22',
                'tag'     => 'Keamanan',
                'emoji'   => '🔐',
                'read'    => 3,
            ],
            [
                'slug'    => 'auto-finish-saat-pindah-tab',
                'title'   => 'Ujian Otomatis Selesai Saat Pindah Tab: Mekanismenya',
                'excerpt' => 'Satu event browser kecil yang ternyata jadi penjaga ujian online saya.',
                'date'    => '2026-11-25',
                'tag'     => 'JavaScript',
                'emoji'   => '🕵️',
                'read'    => 3,
            ],
        ];
    }

    public function index()
    {
        return view('blog.index', ['posts' => $this->posts()]);
    }

    public function show(string $slug)
    {
        $post = collect($this->posts())->firstWhere('slug', $slug);
        abort_if(! $post, 404);

        return view('blog.show', ['post' => $post]);
    }
}
