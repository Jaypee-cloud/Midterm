@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .glass-box {
        background: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        border: 1px solid #eee;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    h3 {
        color: #222;
        font-weight: 700;
        margin-top: 30px;
        margin-bottom: 20px;
        border-left: 5px solid #007bff;
        padding-left: 15px;
    }

    .contact-card {
        background: #fcfdfe;
        border: 1px solid #e3eefd;
        border-radius: 15px;
        padding: 20px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        text-decoration: none;
        color: inherit;
    }

    .contact-card:hover {
        background: #ffffff;
        box-shadow: 0 10px 20px rgba(0, 123, 255, 0.1);
        transform: translateY(-3px);
    }

    .contact-icon {
        font-size: 1.5rem;
        color: #007bff;
        width: 50px;
        text-align: center;
        margin-right: 15px;
    }

    .label-text {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: #636e72;
        text-transform: uppercase;
    }

    .info-text {
        font-weight: 600;
        color: #2d3436;
    }
</style>

<div class="glass-box">
    <div class="text-center mb-5">
        <h1 class="display-6 fw-bold">Contact Information</h1>
        <p class="text-muted">Reach out to me through any of these platforms.</p>
    </div>

    <div class="row">
        <div class="col-md-6">
            <h3>Communication</h3>
            <div class="contact-card">
                <div class="contact-icon"><i class="fas fa-phone"></i></div>
                <div>
                    <span class="label-text">Phone (TNT)</span>
                    <span class="info-text">{{ $contact->phone }}</span>
                </div>
            </div>
            <a href="mailto:{{ $contact->personal_email }}" class="contact-card">
                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                <div>
                    <span class="label-text">Personal Email</span>
                    <span class="info-text">{{ $contact->personal_email }}</span>
                </div>
            </a>
            <a href="mailto:{{ $contact->school_email }}" class="contact-card">
                <div class="contact-icon"><i class="fas fa-graduation-cap"></i></div>
                <div>
                    <span class="label-text">School Email</span>
                    <span class="info-text">{{ $contact->school_email }}</span>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <h3>Social Medias</h3>
            <div class="contact-card">
                <div class="contact-icon"><i class="fab fa-facebook"></i></div>
                <div>
                    <span class="label-text">Facebook</span>
                    <span class="info-text">{{ $contact->facebook }}</span>
                </div>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="fab fa-facebook-messenger"></i></div>
                <div>
                    <span class="label-text">Messenger</span>
                    <span class="info-text">{{ $contact->messenger }}</span>
                </div>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="fab fa-instagram"></i></div>
                <div>
                    <span class="label-text">Instagram</span>
                    <span class="info-text">{{ $contact->instagram }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection