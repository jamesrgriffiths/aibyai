@extends('layouts.app')

@include('dashboard.posts._editor_assets')

@section('content')
<div class="card" style="max-width:900px;margin:0 auto">
  <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
    <h2 style="margin:0">Edit Post</h2>
    <div>
      <button form="post-form" class="btn primary" type="submit">Save Post</button>
      <a class="btn" href="{{ route('dashboard.posts.index') }}">Cancel</a>
    </div>
  </div>
  <form id="post-form" method="POST" action="{{ route('dashboard.posts.update', $post) }}">
    @csrf
    @method('PUT')
    <div style="display:grid;gap:12px">
      <div>
        <label>Title</label>
        <input name="title" value="{{ old('title', $post->title) }}" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:inherit" />
        @error('title')<div class="muted">{{ $message }}</div>@enderror
      </div>
      <div>
        <label>Author (optional)</label>
        <input name="author_name" value="{{ old('author_name', $post->author_name) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:inherit" />
      </div>
      <div>
        <label>Slug</label>
        <input name="slug" value="{{ old('slug', $post->slug) }}" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:inherit" />
        @error('slug')<div class="muted">{{ $message }}</div>@enderror
      </div>
      <div>
        <label>Excerpt (optional)</label>
        <textarea name="excerpt" style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:inherit" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
      </div>
      <div>
        <label>Content</label>
        <div id="editor"></div>
        <textarea id="html" name="html" style="display:none">{{ old('html', $post->html) }}</textarea>
        @error('html')<div class="muted">{{ $message }}</div>@enderror
      </div>
      <div style="display:flex;gap:8px">
        <button class="btn primary" type="submit">Save Post</button>
        <a class="btn" href="{{ route('dashboard.posts.index') }}">Cancel</a>
      </div>
    </div>
  </form>
</div>
@endsection


