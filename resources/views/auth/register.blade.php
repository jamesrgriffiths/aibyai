@extends('layouts.app')

@section('content')
<div class="card" style="max-width:520px;margin:0 auto">
    <h2 style="margin-top:0">Create Admin Account</h2>
    <p class="muted">Registration is only available before any users exist.</p>
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div style="display:grid;gap:12px">
            <div>
                <label>Name</label>
                <input name="name" value="{{ old('name') }}" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:inherit" />
                @error('name')<div class="muted">{{ $message }}</div>@enderror
            </div>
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
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);background:transparent;color:inherit" />
            </div>
            <div>
                <button class="btn primary" type="submit">Register</button>
            </div>
        </div>
    </form>
</div>
@endsection


