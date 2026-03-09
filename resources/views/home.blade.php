@extends('layouts.app')

@section('content')
<style>
    /* Main container styling */
    .glass-box {
        background: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        border: 1px solid #eee;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    /* Section Headers */
    h3 {
        color: #222;
        font-weight: 700;
        margin-top: 45px;
        margin-bottom: 25px;
        border-left: 5px solid #007bff;
        padding-left: 15px;
    }

    /* Profile Image Container */
    .img-box {
        width: 220px;
        height: 220px;
        border-radius: 50%;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        border: 6px solid white;
    }

    /* General Card Styling */
    .custom-card {
        background: #ffffff;
        border: 1px solid #eaeaea;
        border-radius: 15px;
        transition: all 0.3s ease;
        border-bottom: 4px solid #007bff;
        height: 100%;
    }

    .custom-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    /* Education Cards */
    .edu-card {
        background: #fcfdfe;
        border: 1px solid #e3eefd;
        border-radius: 15px;
        padding: 20px;
        height: 100%;
        transition: all 0.3s ease;
        border-top: 4px solid #007bff;
    }

    .edu-year {
        font-size: 0.8rem;
        font-weight: 800;
        color: #007bff;
        text-transform: uppercase;
        display: block;
        margin-bottom: 8px;
    }

    /* Online Status Pill */
    #status-pill {
        background: #eef6ff;
        color: #007bff;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
        margin-bottom: 15px;
        text-transform: uppercase;
    }

    /* Hobby Image wrapper for consistency */
    .hobby-img-wrapper {
        overflow: hidden;
        height: 180px;
        background: #f8f9fa;
    }

    .hobby-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<div class="glass-box">
    
    <div class="row align-items-center mb-5">
        <div class="col-md-4 d-flex justify-content-center mb-4 mb-md-0">
            <div class="img-box">
                {{-- Hardcoded to the file you moved to public/images/ --}}
                <img src="{{ asset('images/me.jpg') }}" 
                     alt="John Paul Tuhao" 
                     style="width:100%; height:100%; object-fit:cover;">
            </div>
        </div>
        <div class="col-md-8 text-center text-md-start">
            <h1 class="display-5 fw-bold mb-2">{{ $profile->name }}</h1>
            <p class="text-primary fw-bold mb-3" style="letter-spacing: 1px;">{{ $profile->title }}</p>
            <p style="font-size: 1.1rem; line-height: 1.7; color: #555;">
                {!! nl2br(e($profile->bio)) !!}
            </p>
        </div>
    </div>

    <hr class="opacity-10">

    <h3>🎓 Education Journey</h3>
    <div class="row g-3">
        @foreach($profile->education as $edu)
        <div class="col-md-6 col-lg-3">
            <div class="edu-card text-center text-lg-start">
                <span class="edu-year">{{ $edu['year'] }}</span>
                <h6 class="fw-bold mb-1 text-dark">{{ $edu['level'] }}</h6>
                <p class="mb-2 text-secondary" style="font-size: 0.9rem;">{{ $edu['school'] }}</p>
                
                @if(isset($edu['extra_val']))
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2" style="font-size: 0.75rem;">
                        {{ $edu['extra_val'] }}
                    </span>
                @endif
                
                <p class="small text-muted mb-0" style="font-style: italic; font-size: 0.8rem;">
                    "{{ $edu['note'] }}"
                </p>
            </div>
        </div>
        @endforeach
    </div>

    <h3>🎯 My Hobbies</h3>
    <div class="row g-4">
        @foreach($profile->hobbies as $hobby)
        <div class="col-md-4">
            <div class="card custom-card overflow-hidden">
                <div class="hobby-img-wrapper">
                    {{-- This still uses dynamic names from your Seeder --}}
                    <img src="{{ asset('images/' . $hobby['image']) }}" alt="{{ $hobby['name'] }}" onerror="this.src='https://placehold.co/400x300?text=Hobby'">
                </div>
                <div class="p-3 text-center">
                    <h6 class="fw-bold m-0">{{ $hobby['name'] }}</h6>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <h3>🏆 My Achievements</h3>
    <div class="row g-4">
        @foreach($profile->achievements as $ach)
        <div class="col-md-6 col-lg-3">
            <div class="card custom-card text-center p-3">
                <div class="mb-2"><span style="font-size: 1.8rem;">🏅</span></div>
                <h6 class="fw-bold" style="font-size: 0.95rem;">{{ $ach['title'] }}</h6>
                <p class="small text-secondary mb-0">{{ $ach['description'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <h3>👥 Seminars & Workshops</h3>
    <div class="row g-4 mb-4">
        @foreach($profile->seminars as $sem)
        <div class="col-md-4">
            <div class="card custom-card p-4">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; min-width: 30px;">
                        <span style="font-size: 0.8rem;">✔</span>
                    </div>
                    <h6 class="fw-bold m-0">{{ $sem['title'] }}</h6>
                </div>
                <p class="small text-secondary mb-0" style="padding-left: 45px;">{{ $sem['description'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection