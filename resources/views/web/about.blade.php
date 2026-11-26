@extends('web.layout.master')

@section('title', 'About')

@section('content')
<style>
    /* POPUP */
.gallery-modal {
  display: none;
  position: fixed;
  z-index: 9999;
  padding-top: 60px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.9);
}

.gallery-content {
  display: block;
  margin: auto;
  max-width: 80%;
  max-height: 80vh;
  border-radius: 10px;
}

.close-btns {
  position: absolute;
  top: 20px;
  right: 40px;
  color: white;
  font-size: 35px;
  cursor: pointer;
}

.nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(255,255,255,0.2);
  border: none;
  color: white;
  font-size: 30px;
  padding: 10px 15px;
  cursor: pointer;
}

.prev { left: 20px; }
.next { right: 20px; }

.new-added {
  margin-top: 30px; /* adjust as needed */
}
    
    @media (max-width: 768px) {
      .gallery-modal {
  display: none;
  position: fixed;
  z-index: 9999;
  padding-top: 155px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.9);
}
      
}
</style>

<!-- banner section start -->
<section class="about-hero-section" style="background-image: url('{{ asset('public/storage/'.$about_banner->banner_image) }}'); background-size: cover; background-position: center;">
  <div class="about-hero-overlay"></div>
  <div class="about-hero-content">
    <h1>{{ $about_banner->banner_title ?? 'About Us' }}</h1>
  </div>
</section>
<!-- banner section end  -->
<!-- about content section start  -->
<section>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="aboutnestrov text-center">
                    <h2>{{ $about->title }}</h2>
                  {!! $about->para1 !!}
                    {{-- <p>{{ $about->para1 }}</p>
                    <p>{{ $about->para2 }}</p>
                    <p>{{ $about->para3 }}</p> --}}
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Leadership Section Start -->
<section class="leadership-section py-5">
  <div class="container">

    <!-- Heading -->
    <div class="text-center mb-5">
      <h2 class="leadership-title">About our Leadership</h2>
      <p class="leadership-subtitle">
        {{$leadership->heading ?? 'Lets Connect and Grow Together, Building Relationships that Last.'}}
      </p>
    </div>

    <div class="row align-items-center">

      <!-- LEFT SIDE CARD -->
      <div class="col-lg-4">
        <div class="leader-card">
          <div class="leader-img">
            <img src="{{ asset('public/storage/'.$leadership->image1) }}"
                 class="img-fluid" alt="Leader">
          </div>

          <div class="leader-info">
            <h4>{{ $leadership->name1 ?? '' }}</h4>
            <p>{{ $leadership->designation1 ?? '' }}</p>
          </div>
        </div>
      </div>

      <!-- RIGHT SIDE TEXT -->
      <div class="col-lg-8">
        <p class="leader-desc">
          {{ $leadership->description ?? '' }}
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Leadership Section end -->



 <!-- about banner section end  -->



<!-- about content section end  -->
<!-- Leadership Section Start -->
 <!--
<section class="leader-section container py-5">
  <div class="leader-heading text-center">
    <h2>{{ $leadership->heading ?? 'About our Leadership' }}</h2>
    <p>{{ $leadership->description ?? 'Lets Connect and Grow Together, Building Relationships that Last.' }}</p>
  </div>

  <div class="row justify-content-center">
    
    <div class="col-md-5 col-sm-10">
      <div class="leader-card">
        <div class="leader-img">
          <img src="{{ !empty($leadership->image1) ? asset('public/storage/'.$leadership->image1) : asset('public/images/image2.png') }}" 
               alt="{{ $leadership->name1 ?? 'Leader 1' }}">
        </div>
        <div class="leader-info">
          <h4>{{ $leadership->name1 ?? 'Leader 1' }}</h4>
          <span>{{ $leadership->designation1 ?? '' }}</span>
        </div>
      </div>
    </div>

   
    <div class="col-md-5 col-sm-10">
      <div class="leader-card">
        <div class="leader-img">
          <img src="{{ !empty($leadership->image2) ? asset('public/storage/'.$leadership->image2) : asset('public/images/image.png') }}" 
               alt="{{ $leadership->name2 ?? 'Leader 2' }}">
        </div>
        <div class="leader-info">
          <h4>{{ $leadership->name2 ?? 'Leader 2' }}</h4>
          <span>{{ $leadership->designation2 ?? '' }}</span>
        </div>
      </div>
    </div>
  </div>
</section>   -->

@if($members->count() > 0)
<!-- team image section start -->
<!--<div class="container text-center py-4">-->
<!--    <button id="toggleTeamBtn" class="btn btn-primary btn-lg" onclick="toggleFullTeam()">-->
<!--        View Team-->
<!--    </button>-->
<!--</div>-->





<div id="fullTeamWrapper" style="display: visible;">

     @if(!empty($about_banner->team_image))
        <section class="team-image-section py-5">
          <div class="container">
            <div class="team-image-wrapper">
              <img src="{{ asset('public/storage/'.$about_banner->team_image) }}" 
                   class="team-img" 
                   alt="Our Team">
              <div class="team-overlay"></div>
            </div>
          </div>
        </section>
     @endif

    <section class="team-section container py-5">
      <div class="team-heading text-center">
        <h2>{{ $section->title ?? 'Our Dedicated Team' }}</h2>
        <p>
          {{ $section->description ?? 'As our frontline warriors, you embody the spirit of our organization...' }}
        </p>
      </div>

      <div class="row">
        @foreach($members as $member)
          <div class="col-md-3 col-sm-6 mb-4">
            <div class="team-card">
              <img src="{{ $member->image ? asset('public/storage/'.$member->image) : asset('public/images/default.png') }}" 
                   alt="{{ $member->name }}">
              <div class="team-info">
                <h4>{{ $member->name }}</h4>
              </div>
              <div class="team-overlay">
                <div class="overlay-content">
                  <h4>{{ $member->name }}</h4>
                  <span>{{ $member->designation }}</span>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>
</div>
@endif

<!-- Dedicated Team Section end -->
<!-- proud partner section start  -->
{{-- <section class="partner-section">
  <div class="partner-overlay">
    <div class="partner-box container text-center">
      <h2 class="partner-heading">Proud Partners</h2>
      <div class="row">
        @foreach($partners as $partner)
          @if($partner->is_active)
            <div class="col-md-4">
              <div class="partner-logo">
                <img src="{{ asset('public/storage/' . $partner->logo) }}" 
                     alt="{{ $partner->alt_text }}">
              </div>
            </div>
          @endif
        @endforeach
      </div>
    </div>
  </div>
</section> --}}

@if($partners->where('is_active', true)->count() > 0)
<section class="partner-section">
  <div class="partner-overlay">
    <div class="partner-box container text-center">
      <h2 class="partner-heading">Proud Partners</h2>
      <div class="row">
        @foreach($partners as $partner)
          @if($partner->is_active)
            <div class="col-12 col-md-6 col-lg-4 mb-4">
              <div class="partner-logo">
                <img src="{{ asset('public/storage/' . $partner->logo) }}" 
                     alt="{{ $partner->alt_text }}">
              </div>
            </div>
          @endif
        @endforeach
      </div>
    </div>
  </div>
</section>
@endif


<!-- our culture section start  -->
@if($cultures->count() > 0)
<section class="culture-section py-5">
  <div class="container">

    <h2 class="text-center culture-title mb-5">Our Culture</h2>

    @php
        // Split the collection: First 4 for the initial view, the rest for the "View More" button
        $initialCultures = $cultures->take(4);
        $remainingCultures = $cultures->skip(4);
    @endphp

    <div class="row">

      <div class="col-lg-6">
        @if(isset($initialCultures[0]))
        <div class="culture-box left-top my-4">
          <img src="{{ asset('public/storage/' . $initialCultures[0]->image) }}" alt="Culture Image">
        </div>
        @endif

        @if(isset($initialCultures[1]))
        <div class="culture-box left-bottom">
          <img src="{{ asset('public/storage/' . $initialCultures[1]->image) }}" alt="Culture Image">
        </div>
        @endif
      </div>

      <div class="col-lg-6">
        @if(isset($initialCultures[2]))
        <div class="culture-box right-top my-4">
          <img src="{{ asset('public/storage/' . $initialCultures[2]->image) }}" alt="Culture Image">
        </div>
        @endif

        @if(isset($initialCultures[3]))
        <div class="culture-box right-bottom">
          <img src="{{ asset('public/storage/' . $initialCultures[3]->image) }}" alt="Culture Image">
        </div>
        @endif
      </div>

    </div>

    @if($cultures->count() > 4)
    <div class="text-center mt-5">
      <a href="#" class="culture-btn btn ">View More →</a>
    </div>
    @endif

  </div>
</section>
@endif

<section class="culture-section py-5">
  <div class="container mt-4 d-none" id="moreImages">
      </div>
</section>

<div id="galleryModal" class="gallery-modal">
  <span class="close-btns">&times;</span>
  <img class="gallery-content" id="galleryImage">

  <button class="nav-btn prev">&#10094;</button>
  <button class="nav-btn next">&#10095;</button>
</div>

<script>
let modal = document.getElementById("galleryModal");
let modalImg = document.getElementById("galleryImage");
let closeBtn = document.querySelector(".close-btns");
let nextBtn = document.querySelector(".next");
let prevBtn = document.querySelector(".prev");

let currentIndex = 0;
let imgArray = [];

// Load all images
function loadImages() {
  imgArray = [...document.querySelectorAll(".culture-box img")];
}

// Open gallery
document.addEventListener("click", function(e) {
  if (e.target.tagName === "IMG" && e.target.closest(".culture-box")) {
    loadImages();
    currentIndex = imgArray.indexOf(e.target);
    modal.style.display = "block";
    modalImg.src = e.target.src;
  }
});

// Close
closeBtn.onclick = () => modal.style.display = "none";

// Next
nextBtn.onclick = () => {
  currentIndex = (currentIndex + 1) % imgArray.length;
  modalImg.src = imgArray[currentIndex].src;
};

// Prev
prevBtn.onclick = () => {
  currentIndex = (currentIndex - 1 + imgArray.length) % imgArray.length;
  modalImg.src = imgArray[currentIndex].src;
};

// ✅ VIEW MORE (ADD SAME DESIGN DYNAMICALLY)
const cultureBtn = document.querySelector(".culture-btn");
if(cultureBtn) {
    cultureBtn.addEventListener("click", function(e){
      e.preventDefault();

      const leftCol = document.querySelector(".col-lg-6:first-child");
      const rightCol = document.querySelector(".col-lg-6:last-child");

      // Dynamically load the remaining images from Laravel into the JS array
      const newImages = [
        @if(isset($remainingCultures))
            @foreach($remainingCultures as $culture)
                "{{ asset('public/storage/' . $culture->image) }}",
            @endforeach
         @endif
      ];

      newImages.forEach((src, index) => {
        let div = document.createElement("div");
        div.className = "culture-box mb-4 new-added"; // add class

        let img = document.createElement("img");
        img.src = src;

        div.appendChild(img);

        if (index % 2 === 0) {
          leftCol.appendChild(div);
        } else {
          rightCol.appendChild(div);
        }
      });

      loadImages();
      
      // Optional: Hide the button after loading all remaining images
      this.style.display = 'none'; 
    });
}
</script>


<!--<script>-->
<!--function toggleFullTeam() {-->
<!--    var wrapper = document.getElementById("fullTeamWrapper");-->
<!--    var btn = document.getElementById("toggleTeamBtn");-->

<!--    if (wrapper.style.display === "none") {-->
       
<!--        wrapper.style.display = "block";-->
<!--        btn.innerHTML = "Hide Team";-->
        
    
<!--        wrapper.scrollIntoView({ behavior: 'smooth' });-->
<!--    } else {-->
       
<!--        wrapper.style.display = "none";-->
<!--        btn.innerHTML = "View Team";-->
<!--    }-->
<!--}-->
<!--</script>-->




@endsection