@extends('layout')

@section('title', 'News')

@section('content')
<div class="container">
    <h1>News Articles</h1>
    
    @foreach($articles as $article)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $article->title }}</h5>
            <p class="card-text">{{ $article->content }}</p>
            <p class="text-muted">Author: {{ $article->author }}</p>
            <small class="text-muted">Created: {{ $article->created_at->format('d.m.Y H:i') }}</small>
        </div>
    </div>
    @endforeach
</div>
@endsection