@extends('layout')

@section('title', 'News')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>News Articles</h1>
        @can('create', App\Models\Article::class)
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Create New Article</a>
        @endcan
    </div>

    <!-- Сообщения об успехе -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @foreach($articles as $article)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $article->title }}</h5>
            <p class="card-text">{{ Str::limit($article->content, 150) }}</p>
            <p class="text-muted">Author: {{ $article->author }}</p>
            <small class="text-muted">Created: {{ $article->created_at->format('d.m.Y H:i') }}</small>
            
            <!-- Кнопки управления -->
            <div class="mt-3">
                <a href="{{ route('articles.show', $article->id) }}" class="btn btn-info btn-sm">View</a>
                
                @can('update', $article)
                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning btn-sm">Edit</a>
                @endcan
                
                @can('delete', $article)
                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" 
                            onclick="return confirm('Are you sure you want to delete this article?')">
                        Delete
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>
    @endforeach

    <!-- Пагинация -->
    <div class="d-flex justify-content-center mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection