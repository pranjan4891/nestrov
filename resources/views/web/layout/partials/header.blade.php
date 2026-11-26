<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nestrov Landing</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('public/CSS/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('public/CSS/responsives.css') }}" />
   <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Owl Carousel CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>
</head>
<body>

  <!-- Navbar -->
  <style>
  /* ================= MAIN HEADER ================= */

.main-header {
    position: absolute;
    width: 100%;
    top: 0;
    z-index: 1000;
    padding-top:0px;
}

/* ================= DESKTOP STYLE ================= */

@media (min-width: 992px) {

    .navbar {
        background: rgb(12 38 54 / 35%);
        border-bottom-left-radius: 25px;
        border-bottom-right-radius: 25px;
        padding: 20px 35px;
        position: relative;
        backdrop-filter: blur(15px);
    }

    .nav-link {
        color: #fff;
        font-size: 12px;
        letter-spacing: 1px;
        margin: 0 15px;
        font-weight: 500;
        transition: 0.3s;
    }

    .nav-link:hover {
        color: #c40000;
    }

    /* Center Floating Logo */
    .desktop-logo {
        position: absolute;
        left: 50%;
        top: 18px;
        transform: translate(-50%, -30%);
        background: #fff;
        padding: 25px 40px;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    }

    .desktop-logo img {
        height: 55px;
    }

}

/* ================= MOBILE STYLE ================= */

@media (max-width: 991px) {
        .navbar {
        background: rgb(12 38 54 / 35%);
        border-bottom-left-radius: 25px;
        border-bottom-right-radius: 25px;
        padding: 8px 36px;
        position: relative;
        backdrop-filter: blur(15px);
    }

    .mobile-logo img {
        height: 35px;
    }

    .navbar-toggler {
        border: none;
        width: 30px;
        height: 22px;
        position: relative;
    }

    .navbar-toggler span {
        position: absolute;
        width: 100%;
        height: 3px;
        background: #fff;
        left: 0;
        transition: 0.3s;
    }

    .navbar-toggler span:nth-child(1) { top: 0; }
    .navbar-toggler span:nth-child(2) { top: 9px; }
    .navbar-toggler span:nth-child(3) { bottom: 0; }

    .nav-link {
        color: #fff;
        text-align: center;
        padding: 12px 0;
        font-size: 14px;
    }

    .nav-link:hover {
        color: #c40000;
    }

    .navbar-collapse {
        margin-top: 15px;
    }

}

/* Default Header */

/* Header on Scroll */
.main-header.header-fixed{
    position:fixed;
    top:0;
    left:0;
}

</style>
<body>

  <!-- Navbar -->


  <div id="enquireModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        
        <h2 class="popupbtn mb-4">Find Your Perfect Property with NESTROV</h2>

       <form id="enquiryForm" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="name" class="form-control border-0 border-bottom" placeholder="Name" required>
            </div>
            <div class="mb-3">
                <input type="text" name="phone" class="form-control border-0 border-bottom" placeholder="Mobile No." required>
            </div>
            <div class="mb-4">
                <input type="email" name="email" class="form-control border-0 border-bottom" placeholder="E-Mail" required>
            </div>
            <div class="text-center">
                <button type="submit" id="submitBtn" class="btn enquirebtn">Get Expert Consultation</button>
            </div>
        </form>
        
        {{-- <form>
            <div class="mb-3">
                <input type="text" class="form-control border-0 border-bottom" placeholder="Name">
            </div>
            <div class="mb-3">
                <input type="text" class="form-control border-0 border-bottom" placeholder="Mobile No.">
            </div>
            <div class="mb-4">
                <input type="email" class="form-control border-0 border-bottom" placeholder="E-Mail">
            </div>
            <div class="text-center">
                <a href="#" class="btn enquirebtn">Enquire Now</a>
            </div>
        </form> --}}
    </div>
</div>
<!-- HEADER -->
<header class="main-header">

  <div class="container px-lg-5">
    <nav class="navbar navbar-expand-lg align-items-center">

      <!-- MOBILE LOGO -->
     <a class="navbar-brand mobile-logo d-lg-none" href="{{ route('home') }}">
      {{--  @php
        $settings = \App\Models\SiteSetting::first();
        @endphp
        <img src="{{ $settings->header_logo ? asset('public/storage/'.$settings->header_logo) : asset('public/images/neslogo2.png') }}" alt="Header Logo">
        --}}
        
        <img src="{{asset('public/images/neslogo2.png') }}" alt="Logo">
    </a>

      <!-- TOGGLER -->
      <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <!-- MENU -->
      <div class="collapse navbar-collapse justify-content-between" id="mainNavbar">

        <!-- LEFT MENU -->
        <ul class="navbar-nav left-menu">
          <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">HOME</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('property') }}">PROPERTIES</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">ABOUT US</a></li>
        </ul>

        <!-- RIGHT MENU -->
        <ul class="navbar-nav right-menu">
          <li class="nav-item"><a class="nav-link" href="{{ route('service') }}">SERVICES</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('careerpage') }}">CAREERS</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">CONTACT US</a></li>
        </ul>

      </div>

      <!-- DESKTOP CENTER LOGO -->
      <div class="desktop-logo d-none d-lg-block">
        <a href="{{ route('home') }}">
        <img src="{{ asset('public/images/neslogo.png') }}" alt="Logo">
        </a>
      </div>

    </nav>
  </div>

</header>
<script>
window.addEventListener("scroll", function () {

  const header = document.querySelector(".main-header");

  if (window.scrollY > 100) {
    header.classList.add("header-fixed");
  } else {
    header.classList.remove("header-fixed");
  }

});
</script>
<script>
  function openModal() {
    document.getElementById('enquireModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('enquireModal').style.display = 'none';
}

// Optional: Close modal if user clicks outside the form
window.onclick = function(event) {
    let modal = document.getElementById('enquireModal');
    if (event.target == modal) {
        closeModal();
    }
}

</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#enquiryForm').on('submit', function(e) {
        e.preventDefault(); // Default submission ko rokne ke liye

        let btn = $('#submitBtn');
        btn.prop('disabled', true).text('Sending...');

        $.ajax({
            url: "{{ route('enquiry.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(res) {
    // 1. Sabse pehle popup ko turant gayab karein
    // Aapke modal ki ID 'enquireModal' hai
    $('#enquireModal').hide(); 
    $('#enquireModal').css('display', 'none'); // Double safety ke liye

    // 2. Agar koi overlay class use kar rahe hain toh use bhi remove karein
    $('.modal-overlay').hide(); 

    // 3. Ab SweetAlert dikhayein (Ye ab front par dikhega)
    Swal.fire({
        title: 'Thank You!',
        text: res.message || 'Your enquiry has been submitted successfully.',
        icon: 'success',
        confirmButtonText: 'OK',
        confirmButtonColor: '#be1e2d', // Aapke button ka red color
    }).then((result) => {
        // Alert band hone ke baad form saaf karein
        $('#enquiryForm')[0].reset();
    });
},
            error: function(xhr) {
                alert('Error: ' + xhr.responseText);
            },
            complete: function() {
                btn.prop('disabled', false).text('Enquire Now');
            }
        });
    });
});



</script>

