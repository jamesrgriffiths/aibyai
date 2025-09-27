@extends('layouts.app')

@section('content')
<article class="prose">
    <div class="muted" style="font-size:14px">{{ date('M j, Y', $post['updated_at']) }}</div>
    <h1 style="margin:8px 0 16px">{{ $post['title'] }}</h1>
    {!! $post['content'] !!}
</article>

<div style="margin-top:24px">
    @php($author = $post['author_name'] ?? null)
    @if($author)
        <div class="muted" style="margin-bottom:12px">Written by {{ $author }}</div>
    @endif
    <a class="btn" href="{{ route('blogs.index') }}">← Back to all posts</a>
    <a class="btn" href="/" style="margin-left:8px">Home</a>
  </div>
@endsection


