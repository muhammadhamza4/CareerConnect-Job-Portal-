@extends('layouts.app')

@section('title', 'CareerConnect | Home')

@section('content')

<!-- Hero Section -->
<div class="hero text-center p-5" style="background-color: #E9F6FF; border-bottom:2px solid #ddd;">
    <h1 id="bannerText">Empowering Your Career Growth</h1>
    <p>Connecting talented professionals with leading employers worldwide.</p>
    <a href="{{ url('/jobs') }}" class="btn btn-primary mt-3">Browse Jobs</a>
    <img src="https://www.aihr.com/wp-content/uploads/career-page-examples-cover.jpg" alt="Career Connect Banner" class="img-fluid mt-3 rounded shadow">
</div>

<!-- Under Banner Image -->
<div class="under-banner text-center my-5">
    <img src="https://explorecareers.co.nz/wp-content/uploads/sites/3/2025/02/what-career-is-right-for-me-1.jpg" class="img-fluid rounded shadow">
</div>

<!-- Features Section -->
<div class="section bg-light py-5 text-center">
    <div class="container">
        <h2>Why <span style="color:#00B4D8; font-weight:600;">CareerConnect</span>?</h2>
        <p class="mb-4">
            CareerConnect is designed to simplify the way people find opportunities and how employers discover talent.
            Our intelligent platform helps you match your skills with the right job in just a few clicks.
        </p>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box bg-white p-4 rounded shadow">
                    <img src="https://www.shutterstock.com/image-vector/career-decision-choosing-direction-choices-600nw-2421936593.jpg" width="120" class="mb-2 rounded">
                    <h4>Verified Listings</h4>
                    <p>All job posts are verified to ensure authenticity and transparency for every applicant.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box bg-white p-4 rounded shadow">
                    <img src="https://media.istockphoto.com/id/1281220412/vector/searching-the-best-candidate-or-job-human-resources-head-hunt-choosing-talent-for-job.jpg?s=612x612&w=0&k=20&c=_xUkZWXInkXGFXP9GeG09GeX_25b3Z13v7JgdYxOniA=" width="120" class="mb-2 rounded">
                    <h4>Smart Matching</h4>
                    <p>Our algorithm pairs you with opportunities that match your experience and career goals.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box bg-white p-4 rounded shadow">
                    <img src="https://media.istockphoto.com/id/1349094945/photo/human-using-a-computer-laptop-for-searching-for-job-and-fill-out-personal-data-on-job-website.jpg?s=612x612&w=0&k=20&c=nVCY302pin29eP1rN0eBGstQN3WF4YQTWvZ4TvAs21g=" width="120" class="mb-2 rounded">
                    <h4>Easy Applications</h4>
                    <p>Apply to multiple roles with just one profile — no repetitive forms or lengthy steps.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Who is CareerConnect For Section -->
<div class="section py-5 text-center">
    <div class="container">
        <h2>Who is <span style="color:#00B4D8; font-weight:600;">CareerConnect</span> for?</h2>
        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <div class="feature-box bg-white p-4 rounded shadow">
                    <h4>For Job Seekers</h4>
                    <p>Explore thousands of openings across various industries. Build your profile, showcase your skills, and connect directly with recruiters.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="feature-box bg-white p-4 rounded shadow">
                    <h4>For Employers</h4>
                    <p>Post job openings, filter applicants using smart criteria, and hire top talent faster than ever before.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Available Jobs Section -->
<div class="section bg-light py-5 text-center">
    <h2>Currently Available Jobs</h2>
    <p style="font-size: 22px;">There are <span id="jobCount" style="color:#00B4D8; font-weight:600;">0</span> live opportunities waiting for you.</p>
</div>

@endsection
