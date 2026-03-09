@extends('layouts.app')

@section('content')
<style>
    /* Main container styling - Matching Home Glass Box */
    .glass-box {
        background: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        border: 1px solid #eee;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    /* The PORTFOLIO style pill */
    .category-pill {
        background: #eef6ff;
        color: #007bff;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Section Headers - Matching Home Style */
    h3 {
        color: #222;
        font-weight: 700;
        margin-top: 20px;
        margin-bottom: 25px;
        border-left: 5px solid #007bff;
        padding-left: 15px;
    }

    /* Experience Card Styling - Matching home card aesthetics */
    .exp-card {
        background: #fcfdfe;
        border: 1px solid #e3eefd;
        border-radius: 15px;
        padding: 25px;
        transition: all 0.3s ease;
        position: relative;
        margin-bottom: 25px;
        border-bottom: 4px solid #007bff; /* Sporty blue accent */
    }

    .exp-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        background: #ffffff;
    }

    .duration-text {
        font-size: 0.8rem;
        font-weight: 800;
        color: #007bff;
        text-transform: uppercase;
        display: block;
        margin-bottom: 8px;
    }

    .location-tag {
        font-size: 0.9rem;
        color: #6c757d;
        font-weight: normal;
    }

    /* Active Status Badge */
    .status-badge {
        background: #e6fffa;
        color: #047857;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        border: 1px solid #b2f5ea;
        display: inline-block;
    }
</style>

<div class="glass-box text-center text-md-start">
    {{-- Header Section - Matching Projects & Creations Design --}}
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold mb-2">Experience</h1>
        <p class="text-muted mx-auto" style="max-width: 600px; font-size: 1.1rem;">
            A detailed look at my professional journey, leadership roles, and contributions within the university community.
        </p>
    </div>

    <hr class="opacity-10 mb-5">
    
    <h3>Professional & Leadership Journey</h3>
    
    <div class="row">
        @forelse($experiences as $exp)
            <div class="col-12 text-start">
                <div class="exp-card">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <span class="duration-text">{{ $exp->duration }}</span>
                            <h4 class="fw-bold mb-1 text-dark">{{ $exp->position }}</h4>
                            <h6 class="text-primary fw-bold mb-2">
                                {{ $exp->company }} 
                                <span class="mx-2 text-muted fw-normal">|</span> 
                                <span class="location-tag">📍 {{ $exp->location }}</span>
                            </h6>
                        </div>
                        
                        @if($exp->is_current)
                            <div class="mt-2 mt-md-0">
                            </div>
                        @endif
                    </div>

                    <hr class="my-3 opacity-10">

                    <p class="mb-0 text-secondary" style="line-height: 1.8; font-size: 1.05rem;">
                        {{ $exp->description }}
                    </p>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted italic">No experience data found. Run <code>php artisan db:seed --class=ExperienceSeeder</code></p>
            </div>
        @endforelse
    </div>
</div>
@endsection