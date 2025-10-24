@extends('layout')

@section('title', $article->title)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">{{ $article->title }}</h4>
                        <div>
                            @can('update', $article)
                            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            @endcan
                            <a href="{{ route('articles.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <p class="card-text">{{ $article->content }}</p>
                    </div>
                    <div class="text-muted">
                        <p><strong>Author:</strong> {{ $article->author }}</p>
                        <p><strong>Created:</strong> {{ $article->created_at->format('d.m.Y H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $article->updated_at->format('d.m.Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection