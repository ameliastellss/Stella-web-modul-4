@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article>
    <h1>{{ $post->title }}</h1>
    <p class="text-muted">Status: {{ $post->status }} | Dibuat: {{ $post->created_at->format('d-m-Y H:i') }}</p>

    @if($post->image)
        <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid rounded mb-3" alt="{{ $post->title }}">
    @endif

    <div class="card mb-3">
        <div class="card-body">
            {!! nl2br(e($post->body)) !!}
        </div>
    </div>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Kembali</a>
</article>

<hr>
<h3>Komentar</h3>

@forelse($post->comments as $comment)
    <div class="card mb-2">
        <div class="card-body">
            <strong>{{ $comment->author }}</strong>
            <p class="mb-0">{{ $comment->body }}</p>
            <small class="text-muted">{{ $comment->created_at->format('d-m-Y H:i') }}</small>
        </div>
    </div>
@empty
    <p>Belum ada komentar.</p>
@endforelse

<h4 class="mt-4">Tambah Komentar</h4>
<form method="POST" action="{{ route('comments.store', $post) }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Komentar</label>
        <textarea name="body" class="form-control" rows="4" required>{{ old('body') }}</textarea>
    </div>
    <button class="btn btn-primary">Kirim Komentar</button>
</form>
@endsection
