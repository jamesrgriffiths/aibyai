@extends('layouts.app')

@section('content')
<div class="list-header">
  <h2 style="margin:0">Posts</h2>
  <a class="btn primary" href="{{ route('dashboard.posts.create') }}">New Post</a>
</div>

@if (session('status'))
  <div class="card">{{ session('status') }}</div>
@endif

<div class="grid">
  @forelse ($posts as $post)
    <div class="card">
      <div class="muted" style="font-size:12px">{{ $post->created_at?->format('M j, Y') }}</div>
      <h3 style="margin:6px 0">{{ $post->title }}</h3>
      <div class="muted">/{{ $post->slug }}</div>
      <div style="margin-top:10px;display:flex;gap:8px">
        <a class="btn" href="{{ route('blogs.show', $post->slug) }}" target="_blank">View</a>
        <a class="btn" href="{{ route('dashboard.posts.edit', $post) }}">Edit</a>
        <form method="POST" action="{{ route('dashboard.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
          @csrf @method('DELETE')
          <button class="btn" type="submit">Delete</button>
        </form>
      </div>
    </div>
  @empty
    <div class="card">No posts yet.</div>
  @endforelse
</div>

<div style="margin-top:12px">{{ $posts->links() }}</div>
@endsection


