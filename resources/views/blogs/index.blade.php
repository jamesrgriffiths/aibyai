@extends('layouts.app')

@section('content')
<div class="list-header">
    <h2 style="margin:0">All Posts</h2>
    <span class="muted">{{ count($posts) }} posts</span>
  </div>

<div class="grid">
    @forelse ($posts as $post)
        <a class="card" href="{{ route('blogs.show', $post['slug']) }}">
            <div class="muted" style="font-size:12px">{{ date('M j, Y', $post['updated_at']) }}</div>
            <h3>{{ $post['title'] }}</h3>
            <p>{{ $post['excerpt'] }}</p>
        </a>
    @empty
        <div class="card">
            <p class="muted">No posts yet. Add an HTML file to <code>blogs/</code>.</p>
        </div>
    @endforelse
</div>
@endsection


