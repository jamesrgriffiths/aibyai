@extends('layouts.app')

@section('content')
<div class="list-header">
  <h2 style="margin:0">Visits</h2>
  <form method="GET" action="" style="display:flex;gap:8px;align-items:end">
    <div>
      <label>From</label>
      <input type="date" name="date_from" value="{{ request('date_from') }}" />
    </div>
    <div>
      <label>To</label>
      <input type="date" name="date_to" value="{{ request('date_to') }}" />
    </div>
    <div>
      <label>Device</label>
      <select name="device">
        <option value="">All</option>
        @foreach (['desktop','mobile','tablet'] as $d)
          <option value="{{ $d }}" @selected(request('device') === $d)>{{ ucfirst($d) }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label>Country</label>
      <input name="country" value="{{ request('country') }}" placeholder="US" />
    </div>
    <button class="btn">Filter</button>
  </form>
</div>

<div class="grid">
  <div class="card">
    <h3 style="margin:0 0 8px 0">By Date</h3>
    @forelse ($summaryByDate as $row)
      <div style="display:flex;justify-content:space-between"><span>{{ $row->day }}</span><span class="muted">{{ $row->cnt }}</span></div>
    @empty <div class="muted">No data</div> @endforelse
  </div>
  <div class="card">
    <h3 style="margin:0 0 8px 0">By Device</h3>
    @forelse ($summaryByDevice as $row)
      <div style="display:flex;justify-content:space-between"><span>{{ $row->device_type ?? 'Unknown' }}</span><span class="muted">{{ $row->cnt }}</span></div>
    @empty <div class="muted">No data</div> @endforelse
  </div>
  <div class="card">
    <h3 style="margin:0 0 8px 0">By Country</h3>
    @forelse ($summaryByCountry as $row)
      <div style="display:flex;justify-content:space-between"><span>{{ $row->country ?? '—' }}</span><span class="muted">{{ $row->cnt }}</span></div>
    @empty <div class="muted">No data</div> @endforelse
  </div>
</div>

<div class="card" style="margin-top:18px">
  <h3 style="margin-top:0">Recent Visits</h3>
  <div style="display:grid;gap:8px">
    @forelse ($visits as $v)
      <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:8px;align-items:center">
        <div><strong>{{ $v->path }}</strong><div class="muted" style="font-size:12px">{{ $v->visited_at }}</div></div>
        <div class="muted">{{ $v->device_type ?? 'Unknown' }} / {{ $v->browser ?? '—' }}</div>
        <div class="muted">{{ $v->country ?? '—' }} {{ $v->region ? '· '.$v->region : '' }}</div>
        <div class="muted">{{ $v->ip }}</div>
      </div>
    @empty
      <div class="muted">No visits yet.</div>
    @endforelse
    <div style="margin-top:8px">{{ $visits->withQueryString()->links() }}</div>
  </div>
</div>
@endsection


