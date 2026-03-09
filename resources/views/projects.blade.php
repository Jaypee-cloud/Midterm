@extends('layouts.app')

@section('content')
<style>
    /* Main container styling - Matches Home & Experience */
    .main-container {
        background: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        border: 1px solid #eee;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    /* Individual Project Card Styling */
    .project-card {
        background: #fcfdfe;
        border: 1px solid #e3eefd;
        border-radius: 15px;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        border-top: 4px solid #007bff; /* Blue accent matching your sport/minimalist theme */
    }

    .project-card:hover {
        background: #ffffff;
        box-shadow: 0 10px 25px rgba(0, 123, 255, 0.1);
        transform: translateY(-5px);
    }

    .header-group {
        text-align: center;
        margin-bottom: 3rem;
    }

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
</style>

<div class="main-container">
    <div class="header-group">
        <h1 class="display-6 fw-bold mb-2">Projects & Creations</h1>
        <p class="text-muted">A detailed look at my software development and 3D design projects.</p>
    </div>

    <div class="row g-4">
        @if(isset($projects) && $projects->isNotEmpty())
            @foreach($projects as $project)
                <div class="col-md-6 col-lg-4">
                    <div class="project-card p-4">
                        <h4 class="fw-bold mb-3" style="color: #2d3436;">{{ $project->title }}</h4>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">
                            {{ $project->description }}
                        </p>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center py-5">
                <div class="alert alert-light border d-inline-block px-5">
                    No projects found. Please run: <code>php artisan db:seed --class=ProjectSeeder</code>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection