@extends('web.layout.master')

@section('title', 'Career')

@section('content')
<style>
    .section-heading {
        text-align: center;
        color: #c40000;
        font-weight: 700;
        margin: 60px 0 40px;
        letter-spacing: 1px;
    }

    /* ================= SEARCH BAR ================= */
    .search-wrapper {
        max-width: 600px;
        margin: 0 auto 40px auto;
        display: flex;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-radius: 30px;
    }

    .search-input {
        flex: 1;
        border: 1px solid #ddd;
        border-right: none;
        padding: 12px 25px;
        outline: none;
        font-size: 15px;
        border-radius: 30px 0 0 30px;
        transition: border-color 0.3s;
    }

    .search-input:focus {
        border-color: #c40000;
    }

    .search-btn {
        background: #c40000;
        color: #fff;
        border: none;
        padding: 0 30px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        border-radius: 0 30px 30px 0;
    }

    .search-btn:hover {
        background: #a00000;
    }

    .no-results {
        text-align: center;
        color: #666;
        padding: 40px 0;
        font-size: 18px;
    }

    /* ================= JOB CARD ================= */
    .job-card {
        background: #f7f7f7;
        padding: 20px 25px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        position: relative;
        transition: 0.3s;
    }

    .job-card:hover {
        transform: translateY(-5px);
    }

    .job-title {
        font-weight: 700;
        font-size: 18px;
    }

    .job-type {
        position: absolute;
        right: 20px;
        top: 20px;
        font-size: 13px;
        color: #555;
    }

    .job-exp {
        font-size: 13px;
        color: #777;
        margin-top: 5px;
    }

    .job-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
    }

    .job-location {
        font-size: 14px;
        color: #444;
    }

    .job-location i {
        color: #c40000;
        margin-right: 6px;
    }

    .apply-btn {
        border: 1px solid #c40000;
        color: #c40000;
        padding: 4px 15px;
        font-size: 13px;
        border-radius: 20px;
        background: transparent;
        transition: 0.3s;
    }

    .apply-btn:hover {
        background: #c40000;
        color: #fff;
    }

    /* ================= TEAM SECTION ================= */
    .team-section {
        margin: 100px 0 60px;
    }

    .team-title-wrapper {
        display: flex;
        align-items: center;
        height: 100%;
        justify-content: space-around;
    }

    .team-title {
        color: #c40000;
        font-weight: 700;
        font-size: 32px;
        line-height: 1.4;
    }

    .team-stats-wrapper {
        padding-left: 80px;
    }

    .team-number {
        font-size: 48px;
        font-weight: 800;
        color: #111;
    }

    .team-label {
        font-size: 12px;
        letter-spacing: 3px;
        color: #666;
        margin-top: 5px;
    }

    /* ================= HERO SECTION ================= */
    .about-hero-section {
        background-size: cover;
        background-position: center;
        position: relative;
        min-height: 400px;
    }

    .about-hero-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .hero-title {
        font-size: 60px;
        font-weight: 700;
        color: #fff;
        letter-spacing: 3px;
        margin-bottom: 25px;
    }

    .hero-btn {
        display: inline-block;
        background: #c40000;
        color: #fff;
        padding: 10px 28px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 1px;
        text-decoration: none;
        transition: 0.3s ease;
    }

    /* ================= MODAL & FORM ================= */
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,600&display=swap');

    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        font-family: 'Playfair Display', serif;
    }

    .popup-card {
        background: #ffffff;
        width: 90%;
        max-width: 550px;
        padding: 30px 40px;
        border-radius: 25px;
        position: relative;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .close-btn {
        position: absolute;
        top: 20px;
        right: 25px;
        font-size: 28px;
        cursor: pointer;
        color: #333;
    }

    .input-group {
        margin-bottom: 25px;
        text-align: left;
    }

    .input-group input {
        width: 100%;
        border: none;
        border-bottom: 1px solid #d1d1d1;
        padding: 8px 0;
        font-size: 18px;
        outline: none;
        font-family: 'Playfair Display', serif;
    }

    .input-group input:focus {
        border-bottom: 1px solid #b30000;
    }

    /* CENTERED SUBMIT BUTTON */
    .submit-btn {
        background-color: #bc0000;
        color: #ffffff;
        border: none;
        padding: 12px 60px;
        font-size: 22px;
        font-family: 'Playfair Display', serif;
        font-weight: 500;
        letter-spacing: 1px;
        border-radius: 8px;
        cursor: pointer;
        transition: transform 0.1s ease, background 0.3s ease;
        display: block;
        margin: 30px auto 10px;
    }

    .submit-btn:hover {
        background-color: #a00000;
        transform: scale(1.02);
    }

    /* ================= RESPONSIVE ================= */
    @media(max-width:992px) {
        .team-stats-wrapper { padding-left: 0; margin-top: 30px; text-align: center; }
        .team-title, .team-title-wrapper { text-align: center; justify-content: center; }
    }

    @media(max-width:768px) {
        .hero-title { font-size: 40px; }
        .job-card { margin-bottom: 20px; }
        .submit-btn { 
            padding: 12px 40px !important; 
            font-size: 18px !important; 
            display: block;
            margin: 20px auto;
        }
    }
</style>

<section class="about-hero-section" style="background-image: url('{{ asset('public/storage/'.$career->banner_image) }}');">
    <div class="about-hero-overlay"></div>
    <div class="about-hero-content text-center">
        <h1 class="hero-title">{{ $career->hero_title ?? 'CAREER' }}</h1>
    </div>
</section>

<div class="container py-5">
    <h2 class="section-heading mb-4">Current Openings</h2>

    <form action="{{ route('careerpage') }}" method="GET">
        <div class="search-wrapper">
            <input type="text" name="search" class="search-input" placeholder="Search by Job Title, Location, or Type..." value="{{ request('search') }}">
            <button type="submit" class="search-btn"><i class="fas fa-search"></i> Search</button>
        </div>
    </form>
    <div class="row g-4">
        @if($jobs->count() > 0)
            @foreach($jobs as $job)
            <div class="col-lg-6">
                <div class="job-card">
                    <div class="job-title">{{ $job->title }}</div>
                    <div class="job-type">{{ $job->job_type }}</div>
                    <div class="job-exp"><b>Experience:</b> {{ $job->experience }}</div>
                    <div class="description-content mt-3">
                        {!! $job->description !!}
                    </div>

                    <div class="job-footer">
                        <div class="job-location">
                            <i class="fas fa-map-marker-alt"></i> {{ $job->location }}
                        </div>
                        <button class="apply-btn" onclick="openApplyModal('{{ $job->id }}', '{{ $job->title }}')">
                            APPLY NOW
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="no-results">
                    <i class="fas fa-search mb-3" style="font-size: 40px; color: #ddd;"></i>
                    <h4>No job openings found.</h4>
                    <p>Try adjusting your search criteria or check back later.</p>
                    @if(request('search'))
                        <a href="{{ route('careerpage') }}" class="apply-btn text-decoration-none mt-2 d-inline-block">Clear Search</a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<div id="applyModal" class="modal-overlay">
    <div class="popup-card">
        <span class="close-btn" onclick="closeApplyModal()">&times;</span>
        <h3 class="mb-4 text-center">Apply for <span id="displayJobTitle" style="color:#bc0000"></span></h3>
        
        <form id="applyJobForm" class="apply-form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="job_opening_id" id="modal_job_id">
            
            <div class="input-group">
                <input type="text" name="name" placeholder="Name" required>
            </div>
            
            <div class="input-group">
                <input type="tel" name="phone" placeholder="Mobile No." required>
            </div>
            
            <div class="input-group">
                <input type="email" name="email" placeholder="E-Mail" required>
            </div>

            <div class="input-group">
                <label style="font-size: 14px; color: #666;">Upload CV (PDF/DOC)</label>
                <input type="file" name="resume" required style="font-size: 14px; border-bottom: none; padding-top: 10px;">
            </div>
            
            <div class="input-group">
                <input type="text" name="message" placeholder="Brief about yourself (Optional)">
            </div>
            
            <button type="submit" id="applySubmitBtn" class="submit-btn">APPLY NOW</button>
        </form>
    </div>
</div>

<div class="container team-section">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="team-title-wrapper">
                <h2 class="team-title">
                    {!! $career->team_title ?? 'OUR TEAM IS EVER <br> GROWING' !!}
                </h2>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="team-stats-wrapper">
                <div class="team-stat">
                    <div class="team-number">{{ $career->office_count ?? '0' }}</div>
                    <div class="team-label">OFFICES</div>
                </div>
                <div class="team-stat mt-5">
                    <div class="team-number">{{ $career->employee_count ?? '0' }}</div>
                    <div class="team-label">EMPLOYEES</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openApplyModal(id, title) {
        $('#modal_job_id').val(id);
        $('#displayJobTitle').text(title);
        $('#applyModal').fadeIn().css('display', 'flex');
    }

    function closeApplyModal() {
        $('#applyModal').fadeOut();
    }

    // Close modal if clicked outside the card
    $(window).on('click', function(event) {
        if ($(event.target).is('#applyModal')) {
            closeApplyModal();
        }
    });

    $('#applyJobForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let btn = $('#applySubmitBtn');
        
        btn.prop('disabled', true).text('Processing...');

        $.ajax({
            url: "{{ route('careers.apply') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                Swal.fire({
                    title: 'Success!',
                    text: res.message,
                    icon: 'success',
                    confirmButtonColor: '#bc0000'
                });
                closeApplyModal();
                $('#applyJobForm')[0].reset();
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON.message || 'Something went wrong.';
                Swal.fire('Error!', errorMsg, 'error');
            },
            complete: function() {
                btn.prop('disabled', false).text('APPLY NOW');
            }
        });
    });
</script>
@endsection
