@extends('layouts.app')

@section('content')
<style>
    /* Main container styling to match Home */
    .glass-box {
        background: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        border: 1px solid #eee;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    /* Section Headers with blue accent */
    h3 {
        color: #222;
        font-weight: 700;
        margin-top: 40px;
        margin-bottom: 25px;
        border-left: 5px solid #007bff;
        padding-left: 15px;
        text-transform: capitalize;
    }

    /* Skill Card Styling matching Education/Hobby cards */
    .skill-card {
        background: #fcfdfe;
        border: 1px solid #e3eefd;
        border-radius: 15px;
        padding: 25px;
        height: 100%;
        transition: all 0.3s ease;
        border-bottom: 4px solid #007bff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .skill-card:hover {
        transform: translateY(-5px);
        background: #ffffff;
        box-shadow: 0 10px 20px rgba(0, 123, 255, 0.1);
    }

    .skill-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 10px;
    }

    .skill-desc {
        font-size: 0.9rem;
        color: #636e72;
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Status Pill matching Home */
    .header-group {
        text-align: center;
        margin-bottom: 2rem;
    }
</style>

<div class="glass-box">
    <div class="header-group">
        <h1 class="display-6 fw-bold mb-2">Professional Skills</h1>
        <p class="text-muted">A showcase of my technical, soft, and personal capabilities.</p>
    </div>

    <hr class="opacity-10">

    {{-- Safety check: Only proceed if $skills is not empty --}}
    @if(isset($skills) && $skills->isNotEmpty())
        @foreach($skills->groupBy('category') as $category => $group)
            {{-- Category Header (Technical, Soft, etc.) --}}
            <h3>{{ $category }} Skills</h3>
            
            <div class="row g-4">
                @foreach($group as $skill)
                    @if($skill)
                        <div class="col-md-6 col-lg-3">
                            <div class="skill-card">
                                <h5 class="skill-name">{{ $skill->name }}</h5>
                                <p class="skill-desc">{{ $skill->description }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endforeach
    @else
        <div class="text-center py-5">
            <div class="alert alert-info d-inline-block px-5">
                No skills found. Please run: <code>php artisan db:seed --class=SkillSeeder</code>
            </div>
        </div>
    @endif
</div>
@endsection