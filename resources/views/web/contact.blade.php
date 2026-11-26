@extends('web.layout.master')

@section('title', 'Contact')

@section('content')
<style>
.contact-wrapper {
        margin-top: 40px;
    }

    .map-section {
        background: #e5e5e5;
        padding: 0; /* Removed padding to let image stretch edge-to-edge */
        position: relative;
        height: 100%; /* Stretches to match the form height */
    }

    .map-section img {
        width: 100%;
        height: 100%; /* Stretches the image */
        object-fit: cover; /* Keeps proportions correct */
        opacity: 0.6;
    }

    .map-location-box {
        position: absolute;
        bottom: 30px;
        left: 40px;
        background: #fff;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        font-size: 14px;
    }

    .red-form-section {
        background: #c40000;
        color: #fff;
        padding: 50px 40px;
        height: 100%; /* Stretches to match the map height */
        display: flex; /* Flexbox used for vertical centering */
        flex-direction: column;
        justify-content: center;
    }

    .red-form-section h2 {
        font-weight: 700;
    }

    .red-form-section p {
        font-size: 14px;
        margin-bottom: 30px;
    }

    .red-form-section label {
        font-size: 13px;
        margin-bottom: 5px;
    }

    .red-form-section .form-control {
        border: none;
        border-radius: 6px;
        padding: 10px;
    }

    .red-form-section textarea {
        resize: none;
    }

    .send-btn {
        background: transparent;
        border: 1px solid #fff;
        color: #fff;
        padding: 6px 18px;
        border-radius: 6px;
        margin-top: 15px;
        transition: 0.3s;
    }

    .send-btn:hover {
        background: #fff;
        color: #c40000;
    }

    /* ================= OUR LOCATION ================= */

    .section-title {
        text-align: center;
        margin: 70px 0 40px;
        font-weight: 700;
        color: #c40000;
    }

    .location-card {
        background: #f7f7f7;
        padding: 40px 20px;
        border-radius: 18px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        transition: 0.3s;
    }

    .location-card:hover {
        transform: translateY(-5px);
    }

    .location-card i {
        font-size: 30px;
        color: #c40000;
        margin-bottom: 15px;
    }

    .location-card h6 {
        font-weight: 700;
        margin-bottom: 10px;
    }

    .location-card p {
        font-size: 13px;
        color: #555;
    }

    /* ================= GET IN TOUCH ================= */

    .get-touch {
        text-align: center;
        margin: 70px 0 40px;
    }

    .contact-info {
        text-align: center;
    }

    .contact-info .icon-circle {
        width: 50px;
        height: 50px;
        background: #c40000;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        margin-bottom: 10px;
    }

    .contact-info h6 {
        font-weight: 600;
        margin-bottom: 3px;
    }

    .contact-info p {
        font-size: 14px;
        color: #333;
    }

    /* ================= RESPONSIVE ================= */

    @media(max-width:992px) {
        .map-section {
            padding: 0; /* Kept at 0 for tablet to maintain edge-to-edge look */
        }

        .map-location-box {
            left: 20px;
        }

        .red-form-section {
            padding: 30px;
        }
    }

    @media(max-width:768px) {
        .map-location-box {
            position: relative;
            bottom: 0;
            left: 0;
            margin-top: 20px;
        }

        .red-form-section {
            margin-top: 20px;
        }

        .section-title {
            margin-top: 50px;
        }
    }

</style>

<!-- banner section start  -->
<section class="about-hero-section" style="background-image: url('{{ asset('public/storage/'.$contact->banner_image) }}');">
  <div class="about-hero-overlay"></div>
  <div class="about-hero-content">
    <h1>{{ $contact->banner_title ?? 'Contact us' }}</h1>
  </div>
</section>
<!-- banner section end  -->
<!-- first section start  -->
<div class="container contact-wrapper">
    <div class="row g-0">

        <!-- MAP SIDE -->
        <div class="col-lg-7">
            <div class="map-section">

                <img src="{{ asset('public/images/contactmap.jpeg') }}" alt="Map">
                {{-- <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/80/World_map_-_low_resolution.svg/1200px-World_map_-_low_resolution.svg.png" alt="Map"> --}}

                {{-- <div class="map-location-box">
                    <strong>John Bucarest St. 199</strong>
                </div> --}}
            </div>
        </div>

        <!-- FORM SIDE -->
        <div class="col-lg-5">
            <div class="red-form-section">
                <h2 class="text-white">Let’s Talk</h2>
                <p>Fill up the form our team will get back to you within 24 hours</p>

                <form id="contactForm">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="text-white">First Name</label>
            <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="text-white">Last Name</label>
            <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="text-white">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
    </div>
    <div class="mb-3">
        <label class="text-white">Messages</label>
        <textarea name="message" rows="4" class="form-control" placeholder="Enter your Messages" required></textarea>
    </div>
    <button type="submit" id="contactBtn" class="send-btn">Send Message</button>
</form>

            </div>
        </div>

    </div>
</div>

<div class="container mt-5">
    <h3 class="section-title">Our Location</h3>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="location-card">
                <i class="fas fa-map-marker-alt"></i>
                <h6>{{ $contact->loc1_name }}</h6>
                <p>{{ $contact->loc1_address }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="location-card">
                <i class="fas fa-map-marker-alt"></i>
                <h6>{{ $contact->loc2_name }}</h6>
                <p>{{ $contact->loc2_address }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="location-card">
                <i class="fas fa-map-marker-alt"></i>
                <h6>{{ $contact->loc3_name }}</h6>
                <p>{{ $contact->loc3_address }}</p>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="get-touch">
        <h3 class="section-title">Get in Touch</h3>
        <p>{{ $contact->touch_desc }}</p>
    </div>
    <div class="row text-center mb-5">
        <div class="col-md-4 contact-info">
            <div class="icon-circle"><i class="fas fa-phone"></i></div>
            <h6>Phone Number</h6>
            <p>{{ $contact->phone }}</p>
        </div>
        <div class="col-md-4 contact-info">
            <div class="icon-circle"><i class="fas fa-envelope"></i></div>
            <h6>Email</h6>
            <p>{{ $contact->email }}</p>
        </div>
        <div class="col-md-4 contact-info">
            <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
            <h6>Address</h6>
            <p>{{ $contact->main_address }}</p>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        
        let btn = $('#contactBtn');
        let originalText = btn.text();
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Sending...');

        $.ajax({
            url: "{{ route('contact.store') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                Swal.fire({
                    title: 'Thank You!',
                    text: res.message,
                    icon: 'success',
                    confirmButtonColor: '#be1e2d'
                });
                $('#contactForm')[0].reset();
            },
            error: function() {
                Swal.fire('Error!', 'Something went wrong.', 'error');
            },
            complete: function() {
                btn.prop('disabled', false).text(originalText);
            }
        });
    });
});
</script>
@endsection

