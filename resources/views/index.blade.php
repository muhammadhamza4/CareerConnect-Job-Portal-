@extends('layouts.app')

@section('title', 'CareerConnect | Home')

@section('content')

<style>
body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f8f9fa; }

/* HERO Section */
.hero { padding: 80px 20px; background: #ffffff; }

/* FEATURE BOXES */
.feature-box {
    background: white;
    border-radius: 14px;
    padding: 30px 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: transform 0.3s;
    height: 100%;
}
.feature-box:hover { transform: translateY(-6px); }
.feature-box .icon { width: 40px; height: 40px; margin-bottom: 15px; } /* 50% smaller */

/* FOOTER */
.footer { background-color: #002B5B; color: white; text-align: center; padding: 20px; margin-top: 70px; }
</style>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1 class="fw-bold text-primary">Build Your Career With Confidence</h1>
        <p class="mt-3 fs-5">
          CareerConnect is a professional job portal that connects job seekers
          with verified employers using a secure and reliable system.
        </p>
        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg mt-3">Explore Jobs</a>
      </div>
      <div class="col-md-6 text-center mt-4 mt-md-0">
        <svg width="300" height="300" viewBox="0 0 24 24" fill="#0077b6">
          <path d="M10 2h4v2h5a1 1 0 011 1v15a2 2 0 01-2 2H6a2 2 0 01-2-2V5a1 1 0 011-1h5V2zm-3 6v2h10V8H7zm0 4v2h10v-2H7z"/>
        </svg>
        <p class="fw-semibold mt-2">Professional Job Platform</p>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="container my-5">
  <div class="row g-4">

    <div class="col-md-4">
      <div class="feature-box text-center">
        <svg class="icon" viewBox="0 0 24 24" fill="#0096C7">
          <path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-4 0-8 2-8 6v2h16v-2c0-4-4-6-8-6z"/>
        </svg>
        <h5>Verified Employers</h5>
        <p>All employers are verified to ensure genuine job listings.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="feature-box text-center">
        <svg class="icon" viewBox="0 0 24 24" fill="#0096C7">
          <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
        </svg>
        <h5>Smart Matching</h5>
        <p>Jobs are matched based on skills, role, and location.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="feature-box text-center">
        <svg class="icon" viewBox="0 0 24 24" fill="#0096C7">
          <path d="M19 3H5c-1.1 0-2 .9-2 2v14l4-4h12c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/>
        </svg>
        <h5>Easy Applications</h5>
        <p>Apply to multiple jobs using one simple profile.</p>
      </div>
    </div>

  </div>
</section>



@endsection
