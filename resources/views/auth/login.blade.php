@extends('layouts.app')

@section('content')
<div class="card" style="max-width:520px;margin:0 auto">
    <h2 style="margin-top:0">Sign in</h2>
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div style="display:grid;gap:12px">
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:inherit" />
                @error('email')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Password</label>
                <input type="password" name="password" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:inherit" />
                @error('password')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div>
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="remember" /> Remember me
                </label>
            </div>
            <div>
                <button class="btn primary" type="submit">Sign in</button>
            </div>
        </div>
    </form>
</div>
@endsection


