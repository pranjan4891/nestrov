  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-container">
      <!-- Logo & Description -->
      @php
    $settings = \App\Models\SiteSetting::first();
    @endphp

    <div>
        <img src="{{ $settings->logo ? asset('public/storage/'.$settings->logo) : asset('public/images/neslogo2.png') }}" alt="Logo" class="footer-logo">
        
        <p class="footer-desc">
            {{ $settings->footer_description ?? 'Iso is a modern real estate platform built for the discerning few. Showcasing architecturally refined' }}
        </p>
        
        <div class="footer-social">
            @if($settings->social_links)
                @foreach($settings->social_links as $social)
                    <a href="{{ $social['url'] }}" target="_blank"><i class="{{ $social['platform'] }}"></i></a>
                @endforeach
            @endif
        </div>
    </div>

      <!-- Company -->
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="{{ route('about') }}">About Us</a></li>
          {{-- <li><a href="#">Our Story</a></li> --}}
          <li><a href="{{ route('careerpage') }}">Careers</a></li>
          <li><a href="{{ route('contact') }}">Contact Us </a></li>
          <li><a href="{{ route('blog.index') }}">Blog</a></li>
        </ul>
      </div>

      {{-- <!-- Properties -->
      <div>
        <h4>Properties</h4>
        <ul>
          <li><a href="#">Penthouses</a></li>
          <li><a href="#">Beachfront Homes</a></li>
          <li><a href="#">City Residences</a></li>
          <li><a href="#">Off-Market Listings</a></li>
        </ul>
      </div> --}}

      <div>
    <h4>Latest Properties</h4>
    <ul>
        @php
            // Agar aapne controller se data nahi bheja, toh yaha fetch kar sakte hain
            // Par behtar hai ki aap data controller se hi bhejien.
            $footerProperties = \App\Models\Property::where('is_active', 1)
                ->latest()
                ->limit(4)
                ->get();
        @endphp

        @forelse($footerProperties as $item)
            <li>
                <a href="{{ route('properties.show', $item->slug) }}">
                    {{ $item->title }} {{-- Maan lijiye aapka column name 'title' hai --}}
                </a>
            </li>
        @empty
            <li>No properties available</li>
        @endforelse
    </ul>
</div>

      <!-- Services -->
      {{-- <div>
        <h4>Services</h4>
        <ul>
          <li><a href="#">Property Curation</a></li>
          <li><a href="#">Investment Advisory</a></li>
          <li><a href="#">Relocation Support</a></li>
          <li><a href="#">Property Management</a></li>
        </ul>
      </div> --}}

      <div>
    <h4>Services</h4>
    <ul>
        @php
            // Fetching latest 4 services
            $footerServices = \App\Models\Service::latest()->limit(4)->get();
        @endphp

        @foreach($footerServices as $service)
            <li>
                <a href="{{ route('service', ['open' => $service->popup_id]) }}">
                    {{ $service->title }}
                </a>
            </li>
        @endforeach
    </ul>
</div>

     @php
    $contact = \App\Models\ContactPage::first();
    @endphp
      <!-- Contact -->
      <div class="footer-contact">
        <h4>Get in Touch</h4>
        <p><i class="fas fa-map-marker-alt"></i>{{ $contact->main_address }}</p>
        <p><i class="fas fa-envelope"></i> {{ $contact->email }}</p>
        <p><i class="fas fa-phone"></i> {{ $contact->phone }}</p>
      </div>
    </div>
  </footer>
<!-- Bootstrap JS -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- jQuery + Owl Carousel JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>  
<!--------------- CUSTOM JAVASCRIPT START ----------------->
<script src="{{ asset('public/JS/custom.js') }}"></script>

<!--------------- CUSTOM JAVASCRIPT END ----------------->

</body>
</html>
