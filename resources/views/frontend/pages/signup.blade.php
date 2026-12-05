@extends('frontend.master')

@section('title', 'Create Reader Account — Druk Gi Khabar')

@section('main_content')
<main class="druk-container" style="padding-block:3rem;">
    <div style="max-width:540px;margin-inline:auto;" class="druk-panel-white">
        <div class="druk-kicker">JOIN DRUK GI KHABAR</div>
        <h2 class="druk-sec-title" style="font-size:1.8rem;">Create your account</h2>
        <div class="druk-sec-dz">ཐོ་བཀོད།</div>

        @if(session('message'))
            <div class="druk-alert-error" style="margin-top:1rem;">{{ session('message') }}</div>
        @endif

        <form action="{{ route('signup') }}" method="POST" style="display:grid;gap:0.85rem;margin-top:1.25rem;">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                <div>
                    <label for="firstName" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">First Name</label>
                    <input id="firstName" type="text" name="first_name" value="{{ old('first_name') }}" required class="druk-input" placeholder="First Name">
                    @error('first_name')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="lastName" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Last Name</label>
                    <input id="lastName" type="text" name="last_name" value="{{ old('last_name') }}" required class="druk-input" placeholder="Last Name">
                    @error('last_name')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
            </div>
            <div>
                <label for="signupPhone" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Phone Number</label>
                <input id="signupPhone" type="tel" name="phone" value="{{ old('phone') }}" required class="druk-input" placeholder="Phone">
                @error('phone')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
            </div>
            <div>
                <label for="signupEmail" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Email Address</label>
                <input id="signupEmail" type="email" name="email" value="{{ old('email') }}" required class="druk-input" placeholder="Email">
                @error('email')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
            </div>
            <div>
                <label for="signupPass" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Password</label>
                <input id="signupPass" type="password" name="password" required minlength="6" class="druk-input" placeholder="Minimum 6 characters">
                @error('password')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
            </div>
            <div>
                <label for="signupPassConf" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Confirm Password</label>
                <input id="signupPassConf" type="password" name="password_confirmation" required minlength="6" class="druk-input" placeholder="Confirm password">
                @error('password_confirmation')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="druk-btn-maroon" style="width:100%;">Create Account</button>
        </form>

        <p style="font-size:0.84rem;color:var(--muted);margin:1.15rem 0 0;text-align:center;">
            Already registered? <a href="{{ route('signin') }}" style="color:var(--maroon);font-weight:800;text-decoration:underline;">Sign In</a>
        </p>
    </div>
</main>
@endsection
