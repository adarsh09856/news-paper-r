@extends('frontend.master')

@section('title', 'Contact the Newsroom — Druk Gi Khabar')

@section('main_content')
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;">Home</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">Contact</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <div class="druk-section-head">
        <div>
            <div class="druk-kicker">THIMPHU DESK &amp; ADVERTISING</div>
            <h2 class="druk-sec-title">Write to Druk Gi Khabar</h2>
            <div class="druk-sec-dz">འབྲེལ་བ་འཐབ་ས།</div>
        </div>
    </div>

    @if(session('message'))
        <div class="druk-alert-success" role="status">{{ session('message') }}</div>
    @endif

    <div class="druk-grid-2" style="align-items:start;">
        <div class="druk-panel-maroon">
            <div style="font-size:0.72rem;font-weight:900;letter-spacing:0.16em;color:var(--gold-light);">EDITORIAL BUREAUS</div>
            <h3 class="font-display" style="font-size:1.6rem;margin:0.4rem 0 1rem;color:#FFFFFF;">
                {{ optional($company)->name ?: 'Druk Gi Khabar' }}
            </h3>
            <p style="font-size:0.9rem;color:rgba(255,255,255,0.8);line-height:1.6;">
                {{ optional($company)->message ?: 'Reach our Thimphu editors for news tips, public announcements, print subscriptions, and national advertising.' }}
            </p>
            <div style="display:grid;gap:0.85rem;margin-top:1.25rem;font-size:0.88rem;color:rgba(255,255,255,0.88);">
                <div><strong>Address:</strong> {{ optional($company)->address_line1 ?: 'Norzin Lam, Thimphu, Bhutan' }} {{ optional($company)->address_line2 }}</div>
                <div><strong>Phone:</strong> {{ optional($company)->phone ?: '+975 2 000 000' }}</div>
                <div><strong>Email:</strong> {{ optional($company)->email ?: 'newsroom@drukgikhabar.bt' }}</div>
            </div>
        </div>

        <div class="druk-panel-white" style="padding:1.65rem;">
            <h3 class="font-display" style="font-size:1.4rem;margin:0 0 1rem;">Send a Message or Advertising Inquiry</h3>
            <form action="{{ route('contactus.store') }}" method="POST" style="display:grid;gap:0.9rem;">
                @csrf
                <div>
                    <label for="contact-name" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Full Name</label>
                    <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required class="druk-input" placeholder="Your name">
                    @error('name')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="contact-email" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Email Address</label>
                    <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required class="druk-input" placeholder="you@example.bt">
                    @error('email')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="contact-website" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Organization / Website (optional)</label>
                    <input type="text" id="contact-website" name="website" value="{{ old('website') }}" class="druk-input" placeholder="Organization or website">
                </div>
                <div>
                    <label for="contact-message" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;">Message</label>
                    <textarea id="contact-message" name="message" required class="druk-input" style="min-height:120px;padding-top:0.65rem;" placeholder="How can our newsroom assist you?">{{ old('message') }}</textarea>
                    @error('message')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="druk-btn-maroon">Send Message</button>
            </form>
        </div>
    </div>
</main>
@endsection
