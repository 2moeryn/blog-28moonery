@extends('layouts.app')
@section('title', $post['title'])

@section('content')
<article class="post">
    <a href="{{ route('blog.index') }}" class="back">← Semua artikel</a>
    <span class="tag">{{ $post['tag'] }}</span>
    <h1>{{ $post['title'] }}</h1>
    <p class="meta">Febry Dian // 28moonery · {{ \Carbon\Carbon::parse($post['date'])->locale('id')->translatedFormat('d F Y') }} · {{ $post['read'] }} menit baca</p>

    <div class="content">
        @include('posts.' . $post['slug'])
    </div>
</article>
@endsection
