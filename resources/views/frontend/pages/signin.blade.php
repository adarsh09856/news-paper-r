@extends('frontend.master')

@section('title', 'Reader Sign In — Druk Gi Khabar')

@section('main_content')
<main class="druk-container" style="padding-block:3rem;">
    <div style="max-width:480px;margin-inline:auto;" class="druk-panel-white">
        <div class="druk-kicker">READER PORTAL</div>
        <h2 class="druk-sec-title" style="font-size:1.8rem;">Sign In</h2>
        <div class="druk-sec-dz">ནང་འཛུལ།</div>

        @if(session('message'))
            <div class="{{ session('type') === 'success' ? 'druk-alert-success' : 'druk-alert-error' }}" style="margin-top:1rem;">
                {{ session('message') }}
            </div>
        @endif

        <form action="{{ route('signin') }}" method="POST" style="display:grid;gap:0.9rem;margin-top:1.25rem;">
            @csrf
            <div>
                <label for="reader-email" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Email Address</label>
                <input id="reader-email" type="email" name="email" value="{{ old('email') }}" required class="druk-input" placeholder="you@example.bt">
                @error('email')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
            </div>
            <div>
                <label for="reader-password" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Password</label>
                <input id="reader-password" type="password" name="password" required class="druk-input" placeholder="Password">
                @error('password')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="druk-btn-maroon" style="width:100%;">Sign In</button>
        </form>

        <p style="font-size:0.84rem;color:var(--muted);margin:1.15rem 0 0;text-align:center;">
            Don’t have a reader account? <a href="{{ route('signup') }}" style="color:var(--maroon);font-weight:800;text-decoration:underline;">Create an account</a>
        </p>
        <p style="font-size:0.78rem;color:var(--muted);margin:0.5rem 0 0;text-align:center;">
            Editorial staff? <a href="{{ route('login') }}" style="color:var(--gold-ink);font-weight:700;">Go to Newsroom Admin Console →</a>
        </p>
    </div>
</main>
@endsection
