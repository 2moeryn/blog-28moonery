@extends('layouts.app')
@section('title', 'Catatan Ery — Belajar di Depan Umum')

@section('content')
<section class="hero">
    <p class="eyebrow">Blog Pengembangan Diri</p>
    <h1>Catatan belajar, <em>salah jalan</em>, dan akhirnya paham.</h1>
    <p class="lead">Saya menulis apa yang saya pelajari saat membangun aplikasi ujian online untuk skripsi. Bukan teori yang rapi, tapi cerita aslinya.</p>
</section>

<section class="grid">
    @foreach ($posts as $i => $post)
        <a href="{{ route('blog.show', $post['slug']) }}" class="card {{ $i === 0 ? 'card-featured' : '' }}">
            <div class="card-emoji">{{ $post['emoji'] }}</div>
            <div class="card-body">
                <span class="tag">{{ $post['tag'] }}</span>
                <h2>{{ $post['title'] }}</h2>
                <p>{{ $post['excerpt'] }}</p>
                <small>{{ \Carbon\Carbon::parse($post['date'])->locale('id')->translatedFormat('d F Y') }} · {{ $post['read'] }} menit baca</small>
            </div>
        </a>
    @endforeach
</section>
@endsection
