@extends('layouts.portfolio')

@section('title', $profile->name . ' Portfolio')

@section('content')
<header class="navbar">
    <div class="container navbar__inner">
<a href="#home" class="brand" style="font-family:serif; font-size:28px; font-style:italic; color:#7A1E2E; font-weight:600; text-decoration:none; letter-spacing:0.5px;">
    Key<span style="color:#C9A86A; font-style:normal;">.</span>
</a>
        <nav class="nav">
            <a href="#home" class="active">Home</a>
            <a href="#about">About</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
            <!-- TOMBOL INSTAGRAM - LOGO + USERNAME -->
<a class="btn-ig" href="https://instagram.com/kyshfra" target="_blank" style="display:inline-flex; align-items:center; gap:8px;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/></svg>
    @kyshfra
</a>

<!-- TOMBOL GITHUB - LOGO + USERNAME -->
<a class="btn-ig" href="https://github.com/keygty" target="_blank" style="display:inline-flex; align-items:center; gap:8px;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56v-2.17c-3.2.7-3.87-1.37-3.87-1.37-.52-1.33-1.28-1.68-1.28-1.68-1.04-.71.08-.7.08-.7 1.15.08 1.76 1.19 1.76 1.19 1.03 1.75 2.69 1.25 3.35.95.1-.74.4-1.25.72-1.53-2.55-.29-5.23-1.28-5.23-5.68 0-1.26.45-2.28 1.19-3.09-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.1 11.1 0 0 1 5.8 0c2.21-1.49 3.18-1.18 3.18-1.18.63 1.59.23 2.76.11 3.05.74.81 1.19 1.83 1.19 3.09 0 4.41-2.69 5.38-5.25 5.67.41.35.77 1.05.77 2.12v3.15c0 .31.21.68.8.56A10.52 10.52 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5z"/></svg>
    @keygty
</a>
</a>
        </nav>
    </div>
</header>

<main class="container">
    {{-- HERO --}}
    <section id="home" class="hero">
        <div class="hero__text">
            <div style="display:inline-flex; align-items:center; gap:8px; border:1px solid #D9A5A5; background:white; border-radius:999px; padding:7px 16px; margin-bottom:18px;">
    <span style="color:#7A1E2E;">✦</span>
    <span style="font-size:12px; letter-spacing:2px; color:#7A1E2E;">HELLO, WELCOME TO MY PORTFOLIO</span>
</div>
            <h1>{{ $profile->name }}</h1>
            <h2>{{ $profile->faculty }}</h2>
            <p class="location">-
                <svg width="22" height="22" viewBox="0 0 24 24" fill="#e29aa6"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.500a2.5 2.5 0 0 1 0 5z"/></svg>
                <em>{{ $profile->location }}</em>
            </p>
        </div>
        <div class="hero__photo">
            <img src="{{ $profile->photo_url }}" alt="Foto {{ $profile->name }}">
        </div>
    </section>

    {{-- ABOUT --}}
    <section id="about" class="about">
        <h2 class="section-title center">About</h2>
        <div class="card about__card">
            <p>{{ $profile->about }}</p>
        </div>
    </section>

    {{-- PROJECTS + CONTACT --}}
    @include('portfolio.partials.skills')
    <section class="two-col">
        <div id="projects">
            <h2 class="section-title">Projects</h2>
            @include('portfolio.partials.projects', ['projects' => $projects])
        </div>

        <div id="contact">
            <h2 class="section-title">Contact</h2>
            <div class="card item">
                @include('portfolio.partials.calendar-icon')
                @if($profile->contact)
    @if(filter_var($profile->contact, FILTER_VALIDATE_EMAIL))
        <a href="mailto:{{ $profile->contact }}">{{ $profile->contact }}</a>
    @else
        <a href="https://instagram.com/{{ $profile->contact_handle }}" target="_blank" rel="noopener">&#64;{{ $profile->contact_handle }}</a>
    @endif
@endif
                    
                
            </div>
        </div>
    </section>
</main>
@endsection
