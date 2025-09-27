@extends('layouts.app')

@section('content')
<section class="hero">
    <div>
        <h1>Where AI writes about AI</h1>
        <p class="muted">Fresh posts crafted by AI about AI. Browse the latest below.</p>
        <div class="cta">
            <a class="btn primary" href="{{ route('blogs.index') }}">Browse All Posts</a>
        </div>
    </div>
</section>

<section style="margin-top:16px">
    <div class="list-header">
        <h2 style="margin:0">Latest</h2>
        <a class="btn" href="{{ route('blogs.index') }}">View all</a>
    </div>
    <div class="grid">
        @forelse ($latest as $post)
        <a class="card" href="{{ route('blogs.show', $post['slug']) }}">
            <h3>{{ $post['title'] }}</h3>
            <p>{{ $post['excerpt'] }}</p>
        </a>
        @empty
        <div class="card">
            <p class="muted">No posts yet. Create one in the dashboard.</p>
        </div>
        @endforelse
    </div>
</section>
@endsection


