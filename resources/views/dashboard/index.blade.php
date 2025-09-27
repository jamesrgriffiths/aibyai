@extends('layouts.app')

@section('content')
<div class="list-header">
    <h2 style="margin:0">Dashboard</h2>
</div>

<div class="grid">
    <a class="card" href="{{ route('dashboard.posts.index') }}" style="text-decoration:none">
        <h3>Posts</h3>
        <p class="muted">{{ $stats['posts'] }}</p>
    </a>
    <div class="card">
        <h3>Comments</h3>
        <p class="muted">{{ $stats['comments'] }}</p>
    </div>
    <a class="card" href="{{ route('dashboard.visits.index') }}" style="text-decoration:none">
        <h3>Visits</h3>
        <p class="muted">{{ $stats['visits'] }}</p>
    </a>
</div>

<div class="card" style="margin-top:18px">
    <h3 style="margin-top:0">Top Pages</h3>
    <div style="display:grid;gap:8px">
        @forelse ($stats['topPaths'] as $row)
            <div style="display:flex;justify-content:space-between">
                <span>{{ $row->path }}</span>
                <span class="muted">{{ $row->cnt }}</span>
            </div>
        @empty
            <div class="muted">No data yet.</div>
        @endforelse
    </div>
  </div>
@endsection


