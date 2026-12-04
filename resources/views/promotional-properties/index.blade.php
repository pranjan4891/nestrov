<!doctype html>
<html lang="en">

  <head>
    <style>.enquiry-modal{display:none;position:fixed;inset:0;z-index:20;background:#0008;align-items:center;justify-content:center;padding:20px}.enquiry-modal.open{display:flex}.enquiry-dialog{position:relative;display:grid;grid-template-columns:1fr 1fr;width:min(980px,100%);background:#fff}.enquiry-image{min-height:520px}.enquiry-image img{width:100%;height:100%;object-fit:cover}.enquiry-form{padding:30px}.enquiry-form h2,.enquiry-form h3{text-align:center}.enquiry-strip{background:#0b3153;color:#fff;text-align:center;padding:8px;font-size:22px}.enquiry-form form{display:flex;flex-direction:column;gap:12px}.enquiry-form input{border:1px solid #9aa0a6;border-radius:28px;padding:14px 18px;font-size:17px}.enquiry-form .consent-row{display:flex;align-items:flex-start;gap:8px;font-size:13px;line-height:1.35}.enquiry-form .consent-row input{width:18px;height:18px;flex:0 0 auto;margin:1px 0 0;padding:0}.enquiry-close{position:absolute;right:12px;top:6px;background:none;border:0;font-size:34px;cursor:pointer}.enquiry-form .btn{border:0;cursor:pointer}@media(max-width:600px){.enquiry-dialog{grid-template-columns:1fr}.enquiry-image{display:none}}</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $promotion->meta_title ?: ($promotion->hero_title ?: 'Promotional Property') }}</title>
    <link rel="icon" href="{{ asset($promotion->favicon ?: 'public/images/neslogo2.png') }}">
    @if($promotion->meta_description)<meta name="description" content="{{ $promotion->meta_description }}">@endif
    @if($promotion->meta_keywords)<meta name="keywords" content="{{ $promotion->meta_keywords }}">@endif
    @if($promotion->google_tag_script) {!! $promotion->google_tag_script !!} @endif
    @if($promotion->conversion_script) {!! $promotion->conversion_script !!} @endif
    <link rel="stylesheet" href="{{ asset('public/assets/css/style.css') }}">
    <style>.diamond-icon{display:inline-flex;width:23px;height:22px;vertical-align:middle;margin-right:7px}.diamond-icon path{stroke:#f1c33f;stroke-width:1.7;fill:none;stroke-linejoin:round}</style>
    <style>.price-cards{display:flex;flex-wrap:wrap;justify-content:center;gap:24px}.price-cards .card{margin:0}</style>
    <style>
      .disclaimer-footer{background:#fff;color:#111;text-align:center;padding:16px 6% 78px;font-size:10px;line-height:1.4}
      .disclaimer-footer p{margin:0 auto 4px;max-width:1500px}
      .disclaimer-footer a{color:inherit;font-weight:700;text-decoration:underline}
      .agent-rera-link{display:inline-block;text-transform:uppercase;font-size:10px}
      @media(max-width:600px){.disclaimer-footer{padding:12px 4% 72px;font-size:9px;line-height:1.3}.agent-rera-link{font-size:9px}}
    </style>
    @php($theme = $promotion->themeColorsWithDefaults())
    <style>
      :root {
        --theme-primary: {{ $theme['global']['primary'] }};
        --theme-secondary: {{ $theme['global']['secondary'] }};
        --theme-heading: {{ $theme['global']['heading'] }};
        --theme-subheading: {{ $theme['global']['subheading'] }};
        --theme-content: {{ $theme['global']['content'] }};
        --theme-accent: {{ $theme['global']['accent'] }};
        --theme-background: {{ $theme['global']['background'] }};
        --section-header-bg: {{ $theme['sections']['header']['background'] }};
        --section-header-text: {{ $theme['sections']['header']['text'] }};
        --section-header-accent: {{ $theme['sections']['header']['accent'] }};
        --section-banner-bg: {{ $theme['sections']['banner']['background'] }};
        --section-banner-text: {{ $theme['sections']['banner']['text'] }};
        --section-banner-accent: {{ $theme['sections']['banner']['accent'] }};
        --section-about-bg: {{ $theme['sections']['about']['background'] }};
        --section-about-text: {{ $theme['sections']['about']['text'] }};
        --section-about-accent: {{ $theme['sections']['about']['accent'] }};
        --section-amenities-bg: {{ $theme['sections']['amenities']['background'] }};
        --section-amenities-text: {{ $theme['sections']['amenities']['text'] }};
        --section-amenities-accent: {{ $theme['sections']['amenities']['accent'] }};
        --section-rooms-bg: {{ $theme['sections']['rooms']['background'] }};
        --section-rooms-text: {{ $theme['sections']['rooms']['text'] }};
        --section-rooms-accent: {{ $theme['sections']['rooms']['accent'] }};
        --section-gallery-bg: {{ $theme['sections']['gallery']['background'] }};
        --section-gallery-text: {{ $theme['sections']['gallery']['text'] }};
        --section-gallery-accent: {{ $theme['sections']['gallery']['accent'] }};
        --section-footer-bg: {{ $theme['sections']['footer']['background'] }};
        --section-footer-text: {{ $theme['sections']['footer']['text'] }};
        --section-footer-accent: {{ $theme['sections']['footer']['accent'] }};
        --g: var(--theme-accent);
      }
      body { background: var(--theme-background); color: var(--theme-content); }
      h1, h2, h3, h4, h5, h6 { color: var(--theme-heading); }
      a { color: var(--theme-primary); }
      header { background: var(--section-header-bg) !important; color: var(--section-header-text) !important; }
      /* Keep this landing-page header in the normal document flow so it scrolls away. */
      body > header { position: static; top: auto; }
      header a, header .hotline, header .hotline strong { color: var(--section-header-text) !important; }
      #hero, #highlights { background-color: var(--section-banner-bg) !important; color: var(--section-banner-text) !important; }
      #hero h1, #hero h2, #hero h3, #hero p, #hero b, #hero .price-line,
      #highlights h1, #highlights h2, #highlights h3, #highlights p { color: var(--section-banner-text) !important; }
      #overview { background-color: var(--section-about-bg) !important; color: var(--section-about-text) !important; }
      .amenities { background-color: var(--section-amenities-bg) !important; color: var(--section-amenities-text) !important; border-radius: 0 !important; width: 100vw; margin-left: calc(50% - 50vw); }
      #price, #floorplan { background-color: var(--section-rooms-bg) !important; color: var(--section-rooms-text) !important; }
      #gallery, #location { background-color: var(--section-gallery-bg) !important; color: var(--section-gallery-text) !important; }
      #developer, footer { background-color: var(--section-footer-bg) !important; color: var(--section-footer-text) !important; }
      .amenities > .amenity-image-slider, .amenities > .amenity-grid { width: 100%; margin-left: 0; border-radius: 0 !important; }
      .amenity-grid, .amenity-image-slider { background-color: var(--section-amenities-bg); color: var(--section-amenities-text); }
      .amenity-image-card { border-color: var(--section-amenities-accent); }
      .amenity-image-card strong { background: linear-gradient(90deg, var(--theme-secondary), var(--theme-accent), var(--theme-secondary)); color: var(--section-amenities-text); }
      .amenity-prev, .amenity-next { background: var(--section-amenities-bg); border-color: var(--section-amenities-accent); }
      .amenity-icon { display: block; width: 72px; height: 72px; margin: 0 auto 14px; background: var(--theme-secondary); -webkit-mask: var(--icon-url) center / contain no-repeat; mask: var(--icon-url) center / contain no-repeat; }
      .diamond-icon path { stroke: var(--section-banner-accent); }
    </style>
    <style>
.amenity-image-slider{position:relative;width:100%;box-sizing:border-box;overflow:hidden;margin:0;padding:28px 72px 42px;background:var(--section-amenities-bg)}
      .amenity-image-slider:before{content:'';position:absolute;top:-1px;right:0;width:110px;height:72px;background:var(--section-amenities-accent);z-index:0}
      .amenity-image-slider:after{content:'';position:absolute;left:0;bottom:-1px;width:110px;height:72px;border-left:3px solid var(--section-amenities-accent);border-bottom:3px solid var(--section-amenities-accent);z-index:2;pointer-events:none}
.amenity-image-track{display:flex;gap:18px;width:max-content;transition:transform .45s ease;will-change:transform}
.amenity-image-card{flex:0 0 auto;box-sizing:border-box;background:var(--section-amenities-bg);color:var(--section-amenities-text);border:1px solid var(--section-amenities-accent);text-align:center;position:relative;z-index:1}
.amenity-image-card img{display:block;width:100%;height:clamp(210px,22vw,340px);object-fit:cover}
.amenity-image-card strong{display:block;min-height:58px;padding:12px 8px;background:linear-gradient(90deg,var(--theme-secondary),var(--theme-accent),var(--theme-secondary));color:var(--section-amenities-text);font-size:clamp(16px,1.6vw,24px);line-height:1.2}
.amenity-prev,.amenity-next{position:absolute;top:50%;transform:translateY(-50%);z-index:4;width:46px;height:46px;border:2px solid var(--section-amenities-accent);border-radius:50%;background:var(--section-amenities-bg);color:var(--section-amenities-text);font-size:42px;line-height:1;display:flex;align-items:center;justify-content:center;cursor:pointer}
.amenity-prev{left:14px}.amenity-next{right:14px}
.amenity-prev:disabled,.amenity-next:disabled{opacity:.45;cursor:not-allowed}
      .amenities{border-radius:0!important}
      .amenities>.amenity-image-slider,.amenities>.amenity-grid{width:100%;margin-left:0;border-radius:0!important}
    </style>
  </head>

  <body>
    <header><a class="brand" href="#highlights"><img src="{{ asset($promotion->logo_image ?: 'public/assets/images/logo.jpg') }}" alt="{{ $promotion->brand_name ?: 'Akash Infra' }}"></a>
      <div class="hotline">24 hours hotline<strong>+91 9818880789</strong></div><button class="menu-toggle">☰</button>
      <nav><a href="#highlights">Highlights</a><a href="#overview">Overview</a><a href="#amenities">Amenities</a><a
          href="#price">Price</a><a href="#floorplan">Floor Plan</a><a href="#gallery">Gallery</a><a
          href="#location">Location</a><a href="#developer">Developer</a></nav>
    </header>
    <main>
      <section class="hero" id="hero">
        <div>
          <h1>{{ $promotion->hero_title ?: 'DHOLERA SIR' }}</h1>
          <h3>{{ $promotion->hero_subtitle ?: $promotion->brand_name }}</h3>
          <p class="loc">● <span>{{ $promotion->hero_location ?: trim($promotion->city . ', ' . ($promotion->countryRelation?->name ?: '')) }}</span></p>
          <div class="facts">@foreach(($promotion->hero_facts ?: ['18 Meter Wide TP Road','High Appreciation Potential','Secure Investment of Your Future','920 Sq. Km City Area','359 Residential Plots']) as $fact)<p><span class="diamond-icon"><svg viewBox="0 0 24 28" aria-hidden="true"><path d="M2 7 7 1h10l5 6-10 20L2 7Z"/><path d="M2 7h20M7 1l5 6 5-6M7 1l5 26L17 1M5 12h14M4 16h16"/></svg></span>{{ $fact }}</p>@endforeach</div>
          <h2>{{ $promotion->hero_heading ?: '1000 Sq. Yds' }}</h2><b>{{ $promotion->hero_description ?: 'Multipurpose Land' }}</b>
          <div class="price-line">{{ $promotion->countryRelation?->currency_symbol ?: '₹' }} <strong>{{ $promotion->hero_price ?: '35 Lacs* Onward' }}</strong></div><a class="btn" href="#contact">Enquire Now</a>
        </div>
        <div class="hero-slider">
          @foreach(($promotion->slider_images ?: [$promotion->hero_image ?: 'public/assets/images/land.jpg', $promotion->hero_image_2 ?: 'public/assets/images/gallery-yoga.jpg']) as $sliderImage)
            <img class="slide {{ $loop->first ? 'active' : '' }}" src="{{ asset($sliderImage) }}" alt="{{ $promotion->hero_title }}">
          @endforeach
          <button class="prev">‹</button><button class="next">›</button>
        </div>
      </section>
      <section class="dark highlights" id="highlights" @if($promotion->highlight_background_image) style="background-image:linear-gradient(#0b3153cc,#0b3153cc),url('{{ asset($promotion->highlight_background_image) }}');background-size:cover;background-position:center" @endif>
        <div><span>{{ $promotion->highlight_label ?: 'HIGHLIGHTS' }}</span>
          <h2>{{ $promotion->highlight_title ?: 'Residential plots starting at 9,000/sq. yd. in India’s first Greenfield Smart City “Dholera SIR.' }}</h2>
          <p>{{ $promotion->highlight_description ?: 'Government-backed, architect-designed, title-clear and plan-passed. 359 plots. Flexible 3-month payment plan.' }}</p>
        </div>
        <div class="frame"><img src="{{ asset($promotion->highlight_image ?: 'public/assets/images/pool.jpg') }}"></div>
      </section>
      <section class="content" id="overview"><span>{{ $promotion->overview_label ?: 'OVERVIEW' }}</span>
        <h2>{{ $promotion->overview_title ?: 'WELCOME TO THE DHOLERA SIR - MULTIPURPOSE LAND' }}</h2>
        <p>{{ $promotion->overview_description ?: 'Dholera Special Investment Region (DSIR) is India’s first Greenfield Smart City, planned as the largest node under the Delhi–Mumbai Industrial Corridor (DMIC).' }}</p><a class="btn" href="{{ $promotion->brochure_image ? asset($promotion->brochure_image) : '#contact' }}" @if($promotion->brochure_image) download @endif>Download Brochure</a>
      </section>
      <section class="dark amenities" id="amenities" @if($promotion->amenities_background_image) style="background-image:linear-gradient(#0b3153cc,#0b3153cc),url('{{ asset($promotion->amenities_background_image) }}');background-size:cover;background-position:center" @endif>
        <h2>{{ $promotion->amenities_title ?: 'ENHANCE YOUR EXPERIENCE WITH AMENITIES' }}</h2>
        @php($amenityItems = $promotion->amenity_items ?: [])
        @php($amenityMode = $promotion->amenities_type ?: 'image')
        @php($savedAmenityTypes = collect($amenityItems)->pluck('type')->filter()->unique()->values())
        @php($amenityMode = $savedAmenityTypes->count() === 1 ? $savedAmenityTypes->first() : $amenityMode)
        @php($assetUrl = fn ($path) => asset('public/' . ltrim(preg_replace('#^public/#', '', (string) $path), '/')))
        @if($amenityMode === 'icon')
          <div class="amenity-grid">
            @foreach($amenityItems as $amenity)
              @if(!empty($amenity['icon']))
                @php($iconPath = ltrim($amenity['icon'], '/'))
                @php($iconPath = str_starts_with($iconPath, 'public/') ? substr($iconPath, 7) : $iconPath)
                <div>
                  <span class="amenity-icon" style="--icon-url:url('{{ $assetUrl($iconPath) }}')" aria-hidden="true"></span>
                  <strong>{{ $amenity['title'] ?? '' }}</strong>
                </div>
              @endif
            @endforeach
          </div>
        @else
          <div class="amenity-image-slider" @if(($promotion->amenities_background_type ?: 'color') === 'color') style="background:{{ $promotion->amenities_background_color ?: '#0b3153' }}" @elseif($promotion->amenities_background_image_alt) style="background-image:linear-gradient(#0b3153cc,#0b3153cc),url('{{ asset($promotion->amenities_background_image_alt) }}');background-size:cover;background-position:center" @endif><div class="amenity-image-track">
            @foreach($amenityItems as $amenity) @if(!empty($amenity['image']))<div class="amenity-image-card"><img src="{{ $assetUrl($amenity['image']) }}" alt="{{ $amenity['title'] ?? '' }}"><strong>{{ $amenity['title'] ?? '' }}</strong></div>@endif @endforeach
          </div><button type="button" class="amenity-prev" aria-label="Previous amenity">‹</button><button type="button" class="amenity-next" aria-label="Next amenity">›</button></div>
        @endif
      </section>
      <section class="pattern pricing" id="price" @if($promotion->price_background_image) style="background-image:url('{{ asset($promotion->price_background_image) }}');background-size:cover;background-position:center" @endif><span>{{ $promotion->price_label ?: 'PRICE LIST' }}</span>
        <h2>{{ $promotion->price_title ?: 'ATTRACTIVE PRICING' }}</h2>
        <div class="price-cards">@foreach(($promotion->price_items ?: [['name'=>'PLOT','size'=>'100 Sq. Yds. Onwards','price'=>'₹ 9000/Sq. Yds Onwards','button'=>'Price Breakup']]) as $price)<div class="card"><header>{{ $price['name'] ?? 'PLOT' }}</header><b>SIZE</b><p>{{ $price['size'] ?? '' }}</p><b>PRICE</b><p>{{ $price['price'] ?? '' }}</p><a class="btn" href="#contact">{{ $price['button'] ?? 'Price Breakup' }}</a></div>@endforeach</div><strong class="payment">PAYMENT PLAN : {{ $promotion->payment_plan ?: '10/20/70' }}</strong>
      </section>
      <section class="content plans" id="floorplan" @if($promotion->floorplan_background_image) style="background-image:url('{{ asset($promotion->floorplan_background_image) }}');background-size:cover;background-position:center" @endif><span>{{ $promotion->floorplan_label ?: 'FLOOR PLAN' }}</span>
        <h2>{{ $promotion->floorplan_title ?: 'LAYOUTS & PLAN' }}</h2>
        <div class="plan-grid">@foreach(($promotion->floorplan_items ?: collect(['public/assets/images/floor-plan-1.jpg','public/assets/images/floor-plan-2.jpg'])->map(fn($plan)=>['file'=>$plan])->all()) as $plan)<a href="{{ asset($plan['file'] ?? $plan) }}" download><img src="{{ asset($plan['file'] ?? $plan) }}"><b>DOWNLOAD</b></a>@endforeach
        </div>
      </section>
      <section class="dark gallery" id="gallery" @if($promotion->gallery_background_image) style="background-image:url('{{ asset($promotion->gallery_background_image) }}');background-size:cover;background-position:center" @endif><span>GALLERY</span>
        <h2>{{ $promotion->gallery_title ?: 'PROJECT IMAGES' }}</h2>
        <div>@foreach(($promotion->gallery_items ?: collect(['public/assets/images/gallery-yoga.jpg','public/assets/images/gallery-land.jpg'])->map(fn($image)=>['image'=>$image,'title'=>''])->all()) as $gallery)<figure><img src="{{ asset($gallery['image'] ?? '') }}" alt="{{ $gallery['title'] ?? '' }}">@if(!empty($gallery['title']))<figcaption>{{ $gallery['title'] }}</figcaption>@endif</figure>@endforeach</div>
      </section>
      <section class="pattern location" id="location" @if($promotion->location_background_image) style="background-image:url('{{ asset($promotion->location_background_image) }}');background-size:cover;background-position:center" @endif>
        <div class="loc-card"><span>LOCATION ADVANTAGES</span>
          <h2>{{ $promotion->location_title ?: 'LOCATION ADVANTAGES' }}</h2>
          <p>{{ $promotion->location_description ?: 'The Government of India is developing DMIC — the world’s largest infrastructure project.' }}</p>
          <ul>@foreach(($promotion->location_advantages ?: []) as $advantage)<li>{{ $advantage }}</li>@endforeach</ul><a class="btn" href="#contact">Request Brochure</a>
        </div><iframe src="{{ $promotion->map_url ?: 'https://www.google.com/maps?q=Dholera%20Gujarat&output=embed' }}"></iframe>
      </section>
      <section class="content developer" id="developer" @if($promotion->developer_background_image) style="background-image:linear-gradient(rgba(255,255,255,.78),rgba(255,255,255,.78)),url('{{ asset($promotion->developer_background_image) }}');background-size:cover;background-position:center" @endif><span>{{ $promotion->developer_label ?: 'DEVELOPER' }}</span>
        <h2>{{ $promotion->developer_title ?: 'AKASH INFRA' }}</h2>
        <p>{{ $promotion->developer_description ?: 'A real estate developer focused on bringing affordable, legally sound residential land investments to buyers across Gujarat.' }}</p>
      </section>
    </main>
    <footer id="contact" class="disclaimer-footer">
      <p><strong>{{ $promotion->disclaimer_label ?: 'Disclaimer' }}</strong>: {{ $promotion->disclaimer_content ?: 'The content provided on this website is for information purposes only and does not constitute an offer to avail any service. The prices mentioned are subject to change without prior notice, and the availability of properties mentioned is not guaranteed. The images displayed on the website are for representation purposes only and may not reflect the actual properties accurately. Please note that this is the official website of an authorized marketing partner. We may share data with Real Estate Regulatory Authority (RERA) registered brokers/companies for further processing as required. We may also send updates and information to the mobile number or email ID registered with us. All rights reserved. The content, design, and information on this website are protected by copyright and other intellectual property rights.' }} @if($promotion->privacy_policy_file)<a href="{{ asset($promotion->privacy_policy_file) }}" target="_blank"><strong>{{ $promotion->privacy_policy_label ?: 'Privacy Policy' }}</strong></a>@else<strong>{{ $promotion->privacy_policy_label ?: 'Privacy Policy' }}</strong>@endif</p>
      <div><strong>{{ $promotion->agent_rera_label ?: 'Real Estate Agent Name and RERA' }}</strong>: {{ $promotion->agent_rera_content ?: 'Mr. Amit Bidhuri, UPRERAAGT17591' }}</div>
      @if($promotion->agent_rera_file)<a href="{{ asset($promotion->agent_rera_file) }}" target="_blank" class="agent-rera-link">Agent RERA Details</a>@endif
    </footer>
    <div class="bottom"><a href="tel:+919818880789">☎<small>TAP TO CALL</small></a><a href="#contact">✉<small>ENQUIRE
          NOW</small></a><a href="https://wa.me/919818880789">◉<small>WHATSAPP</small></a></div>
    <div class="enquiry-modal" id="enquiryModal"><div class="enquiry-dialog"><button class="enquiry-close" type="button">&times;</button><div class="enquiry-image"><img src="{{ asset($promotion->slider_images[0] ?? 'public/assets/images/land.jpg') }}" alt="{{ $promotion->hero_title }}"></div><div class="enquiry-form"><h2>{{ $promotion->hero_title ?: $promotion->brand_name }}</h2><div class="enquiry-strip">{{ $promotion->hero_description ?: 'Multipurpose Land' }}</div><h3>GET BROCHURE, LAYOUTS NOW</h3><form id="promotional-enquiry-form" action="{{ route('promotional-properties.enquiry.store', ['slug' => $promotion->slug]) }}" method="POST"><input type="hidden" name="_token" value="{{ csrf_token() }}"><input name="user_name" placeholder="Name" required><input name="phone" placeholder="Phone" required><input name="email" type="email" placeholder="Email" required><label class="consent-row"><input type="checkbox" name="marketing_consent" value="1" required><span>I Authorize Nestrov Consulting Private Limited To Call, Send SMS, Email & Whatsapp To Offer Information & Services.</span></label><button class="btn" type="submit">Submit</button><p class="enquiry-error" hidden></p></form></div></div></div>
    <div class="enquiry-modal" id="thankyouModal"><div class="enquiry-dialog" style="display:block;max-width:520px;padding:48px;text-align:center"><button class="enquiry-close thankyou-close" type="button">&times;</button><h2>Thank You!</h2><p id="thankyouMessage">Your enquiry has been submitted successfully.</p><button type="button" class="btn thankyou-close">Close</button></div></div>
    <script src="{{ asset('public/assets/js/main.js') }}"></script>
    <script>
const amenitySlider=document.querySelector('.amenity-image-slider');
if(amenitySlider){const amenityTrack=amenitySlider.querySelector('.amenity-image-track'),amenityCards=[...amenityTrack.children],previousButton=amenitySlider.querySelector('.amenity-prev'),nextButton=amenitySlider.querySelector('.amenity-next');let amenityOffset=0,amenityTimer=null;const visibleAmenities=()=>window.innerWidth<=520?1:window.innerWidth<=900?2:4;const viewportWidth=()=>{const style=getComputedStyle(amenitySlider);return Math.max(0,amenitySlider.clientWidth-(parseFloat(style.paddingLeft)||0)-(parseFloat(style.paddingRight)||0));};const maxAmenityOffset=()=>Math.max(0,amenityCards.length-Math.min(visibleAmenities(),amenityCards.length||1));const layoutAmenities=()=>{const visible=Math.min(visibleAmenities(),amenityCards.length||1),trackGap=parseFloat(getComputedStyle(amenityTrack).gap)||0,cardWidth=Math.max(0,(viewportWidth()-trackGap*(visible-1))/visible);amenityCards.forEach(card=>{card.style.flex=`0 0 ${cardWidth}px`;card.style.width=`${cardWidth}px`;});const max=maxAmenityOffset();amenityOffset=Math.min(amenityOffset,max);amenityTrack.style.transform=`translateX(-${amenityOffset*(cardWidth+trackGap)}px)`;previousButton.disabled=max===0;nextButton.disabled=max===0;};const moveAmenities=step=>{const max=maxAmenityOffset();if(!max)return;amenityOffset=(amenityOffset+step+max+1)%(max+1);layoutAmenities();};const restartAmenityTimer=()=>{if(amenityTimer)window.clearInterval(amenityTimer);if(maxAmenityOffset()>0)amenityTimer=window.setInterval(()=>moveAmenities(1),4000);};previousButton.addEventListener('click',()=>{moveAmenities(-1);restartAmenityTimer();});nextButton.addEventListener('click',()=>{moveAmenities(1);restartAmenityTimer();});layoutAmenities();restartAmenityTimer();window.addEventListener('resize',()=>{layoutAmenities();restartAmenityTimer();});}
      const enquiryForm=document.getElementById('promotional-enquiry-form'),thankyouModal=document.getElementById('thankyouModal');
      enquiryForm.addEventListener('submit',async function(e){e.preventDefault();const button=this.querySelector('button[type="submit"]'),error=this.querySelector('.enquiry-error');button.disabled=true;error.hidden=true;try{const response=await fetch(this.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:new FormData(this)});const data=await response.json();if(!response.ok)throw new Error(data.message||'Please check the form details.');document.getElementById('enquiryModal').classList.remove('open');document.getElementById('thankyouMessage').textContent='Thank you for your enquiry for '+data.property_name+'.';thankyouModal.classList.add('open');this.reset();}catch(exception){error.textContent=exception.message;error.hidden=false;}finally{button.disabled=false;}});
      document.querySelectorAll('.thankyou-close').forEach(button=>button.addEventListener('click',()=>thankyouModal.classList.remove('open')));
    </script>
  </body>

</html>
