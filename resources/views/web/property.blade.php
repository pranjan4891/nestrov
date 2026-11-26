@extends('web.layout.master')

@section('title', 'Properties')

@section('content')

<style>
    :root { --accent-orange: #ff5a00; --bg-orange: #ffdcd6; }

    .search-suggestions-list {
        position: absolute; top: 100%; left: 0; right: 0; background: #fff;
        border: 1px solid #ddd; border-radius: 8px; z-index: 1000;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 5px; max-height: 250px; overflow-y: auto;
    }
    .suggestion-item { padding: 12px 15px; cursor: pointer; border-bottom: 1px solid #eee; font-size: 14px; }
    .suggestion-item:hover { background-color: #f8f9fa; color: var(--accent-orange); }
    .suggestion-item:last-child { border-bottom: none; }

    .premium-country-tabs {
        background-color: #f4f5f7; border-radius: 50px; padding: 6px; display: inline-flex;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.04); gap: 4px;
    }
    .premium-country-tabs .nav-link {
        border-radius: 50px; color: #555555; font-weight: 500; padding: 10px 28px; font-size: 15px;
        letter-spacing: 0.3px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: none;
        background: transparent; display: flex; align-items: center;
    }
    .premium-country-tabs .nav-link i { font-size: 13px; opacity: 0.7; transition: opacity 0.3s; }
    .premium-country-tabs .nav-link:hover:not(.active) { color: #111111; background-color: #e4e6ea; }
    .premium-country-tabs .nav-link.active {
        background-color: #dc0000; color: #ffffff; font-weight: 600;
        box-shadow: 0 4px 12px rgba(220, 0, 0, 0.35); transform: translateY(-1px);
    }
    .premium-country-tabs .nav-link.active i { opacity: 1; }

    .filter-modal { 
        position: fixed; bottom: -100%; left: 0; width: 100%; background: #fff; z-index: 1000; 
        border-radius: 30px 30px 0 0; padding: 25px; transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1); 
        max-height: 90vh; overflow-y: auto; 
    }
    .filter-modal.open { bottom: 0 !important; }
    @media (min-width: 992px) {
        .filter-modal { width: 450px; left: 50%; transform: translateX(-50%); bottom: -100% !important; border-radius: 25px; }
        .filter-modal.open { bottom: 30px !important; }
    }
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999; display: none; }

    .bar { flex: 1; background: var(--bg-orange); border-radius: 3px; transition: 0.3s; }

    .range-input { position: absolute; width: 100%; -webkit-appearance: none; background: none; pointer-events: none; }
    .range-input::-webkit-slider-thumb { -webkit-appearance: none; height: 22px; width: 22px; border-radius: 50%; background: #fff; border: 2px solid var(--accent-orange); pointer-events: auto; cursor: pointer; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }

    .price-pill { background: #fff; padding: 8px 18px; border-radius: 50px; border: 1px solid #f0f0f0; font-weight: 600; font-size: 14px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

    .type-toggle { display: flex; background: #f5f5f5; border-radius: 50px; padding: 5px; margin-bottom: 20px; }
    .type-toggle span { flex: 1; text-align: center; padding: 12px; border-radius: 50px; cursor: pointer; }
    .type-toggle span.active { background: #fff; font-weight: bold; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .option-group span { border: 1px solid #eee; padding: 8px 18px; border-radius: 50px; cursor: pointer; display: inline-block; margin-bottom: 5px; background: #fff; }
    .option-group span.active { background: #000; color: #fff; border-color: #000; }
    .save-btn { background: #000; color: #fff; padding: 16px; border-radius: 15px; font-weight: bold; font-size: 16px; }
    .modal-handle { width: 40px; height: 5px; background: #eee; border-radius: 10px; margin: 0 auto 15px; }
</style>

<section class="about-hero-section" style="background-image: url('{{ asset('public/storage/'.($property_banner->banner_image ?? '')) }}'); background-size: cover; background-position: center;">
    <div class="about-hero-overlay"></div>
    <div class="about-hero-content">
        <h1>{{ $property_banner->banner_title ?? 'Properties' }}</h1>
    </div>
</section>

<div class="container mt-4">  
    <div class="mobfilt-search-wrap mt-3 position-relative"> 
        <div class="mobfilt-search">
            <i class="fa fa-search"></i>
            <input type="text" id="mobSearchInput" class="form-control" placeholder="Search property" autocomplete="off" value="{{ request('search') }}">
        </div>
        <div id="searchDropdown" class="search-suggestions-list" style="display: none;"></div>
        
        <div class="mobfilt-filter-btn" onclick="openFilter()">
            <i class="fa fa-sliders"></i>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center mb-5 mt-4">
    @php
        $propertyQuery = request()->except(['country_id', 'page']);
    @endphp
    <ul class="nav nav-pills premium-country-tabs" id="propertyTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a href="{{ route('property', $propertyQuery) }}" 
               class="nav-link {{ empty(request('country_id')) ? 'active' : '' }}">
               <i class="fa-solid fa-globe me-1"></i> All
            </a>
        </li>
        @foreach($countries as $country)
        <li class="nav-item" role="presentation">
            <a href="{{ route('property', array_merge($propertyQuery, ['country_id' => $country->id])) }}" 
               class="nav-link {{ request('country_id') == $country->id ? 'active' : '' }}">
               <i class="fa-solid fa-location-dot me-1"></i> {{ ucfirst($country->name) }}
            </a>
        </li>
        @endforeach
    </ul>
</div>

<div class="filter-container-wrapper">
    <div class="modal-overlay" id="modalOverlay" onclick="closeFilter()"></div>

    <div class="filter-modal" id="filterModal">
        <div class="modal-handle"></div>
        
        <div class="modal-header d-flex justify-content-between align-items-center mb-3">
            <button class="btn-clear bg-transparent border-0 text-decoration-underline" onclick="resetFilters()">Clear All</button>
            <div class="btn-close-circle" onclick="closeFilter()" style="cursor:pointer">
                <i class="fa fa-times"></i>
            </div>
        </div>

        <div class="type-toggle" id="purposeTab">
            <span class="{{ request('purpose') == 'for-rent' ? 'active' : '' }}" onclick="toggleSelection(this, 'purposeTab', 'for-rent')">For Rent</span>
            <span class="{{ request('purpose', 'for-sale') == 'for-sale' ? 'active' : '' }}" onclick="toggleSelection(this, 'purposeTab', 'for-sale')">For Sale</span>
        </div>

        <h6>Price range</h6>
        <div class="price-container mb-4">
            <div class="histogram d-flex align-items-end gap-1 mb-n3 px-2" id="priceHistogram" style="height: 50px;"></div>
            <div class="slider-wrapper position-relative" style="height: 40px;">
                <input type="range" min="1000" max="100000000" value="{{ request('min_price', 1000) }}" id="minRange" class="range-input">
                <input type="range" min="1000" max="100000000" value="{{ request('max_price', 100000000) }}" id="maxRange" class="range-input">
            </div>
            <div class="price-labels d-flex justify-content-center gap-3">
                <div class="price-pill" id="minLabel">AED {{ request('min_price', 1000) }}</div>
                <div class="price-pill" id="maxLabel">AED {{ request('max_price', 100000000) }}</div>
            </div>
        </div>

       <h6>Location</h6>
        <div class="option-group mb-4" id="mobLocations">
            <select name="country_id" id="mobCountrySelect" class="form-control mb-2"> 
                <option value=""> Select Country </option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>
                        {{ $country->name }}
                    </option>
                @endforeach
            </select>

            <select name="state_id" id="mobStateSelect" class="form-control mb-2">
                <option value=""> Select State </option>
            </select>

            <select name="location_id" id="mobLocationSelect" class="form-control">
                <option value=""> Select Location </option>
            </select>
        </div>

        <h6>House Type</h6>
        <div class="option-group mb-4" id="mobHouseTypes">
            @foreach($propertyTypes as $type)
                <span class="{{ request('type') == $type->id ? 'active' : '' }}" onclick="toggleSelection(this, 'mobHouseTypes', '{{ $type->id }}')">
                    {{ ucfirst($type->name) }}
                </span>
            @endforeach
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <h6>Rooms</h6>
                <div class="option-group" id="mobRooms">
                    <span class="{{ request('bedrooms') == '1' ? 'active' : '' }}" onclick="toggleSelection(this, 'mobRooms', '1')">1</span>
                    <span class="{{ request('bedrooms') == '2' ? 'active' : '' }}" onclick="toggleSelection(this, 'mobRooms', '2')">2</span>
                    <span class="{{ request('bedrooms') == '3+' ? 'active' : '' }}" onclick="toggleSelection(this, 'mobRooms', '3+')">3+</span>
                </div>
            </div>
            <div class="col-6">
                <h6>Bathrooms</h6>
                <div class="option-group" id="mobBaths">
                    <span class="{{ request('bathrooms') == '1' ? 'active' : '' }}" onclick="toggleSelection(this, 'mobBaths', '1')">1</span>
                    <span class="{{ request('bathrooms') == '2' ? 'active' : '' }}" onclick="toggleSelection(this, 'mobBaths', '2')">2</span>
                    <span class="{{ request('bathrooms') == '3+' ? 'active' : '' }}" onclick="toggleSelection(this, 'mobBaths', '3+')">3+</span>
                </div>
            </div>
        </div>

        <h6>Amenities</h6>
        @foreach($amenities as $amenity)
        <div class="amenity-row d-flex justify-content-between mb-2">
            <span>{{ $amenity->name }}</span>
            <input type="checkbox" 
                   class="amenity-check" 
                   value="{{ $amenity->id }}" 
                   {{ in_array($amenity->id, (array)request('amenities')) ? 'checked' : '' }}>
        </div>
        @endforeach

        <button class="save-btn w-100 border-0 mt-3" onclick="applyLaravelFilters()">Save Filter</button>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($properties as $property)
                <div class="col-lg-4 col-md-6">
                    <div class="property-card">
                        <div class="property-top-tags">
                            <span class="forsale">{{ ucfirst($property->listing_status) }}</span>
                            <span class="wishlist" onclick="toggleWishlist(this)">
                                <i class="fa fa-star"></i>
                            </span>
                        </div>
                        <img src="{{ $property->images->first() ? asset('public/storage/'.$property->images->first()->image_path) : asset('public/images/no-image.png') }}" class="img-fluid">
                        <div class="property-overlay">
                            <div class="property-meta">
                                @php
                                    $countryName = $property->country?->name ?? $property->location?->country?->name;
                                    $displayLocation = collect([$property->location?->name, $countryName])
                                        ->filter()
                                        ->implode(', ');
                                @endphp
                                <span><i class="fa fa-map-marker"></i> {{ $displayLocation ?: 'N/A' }}</span>
                                <a href="{{ route('properties.show', $property->slug) }}" class="details-btn text-decoration-none">See details</a>
                            </div>
                            <h5 class="property-title">{{ $property->title }}</h5>
                            
                            <div class="property-price">
                                @php 
                                    $symbol = $property->country?->currency_symbol ?? 'AED'; 
                                @endphp
                                {{ $symbol }} {{ number_format($property->price) }} @if($symbol == 'AED') Mn @endif
                            </div>
                            
                            <div class="property-info">
                                <span>{{ $property->property_size }} sqft</span>
                                <span>{{ $property->bedrooms }} beds</span>
                                <span>{{ $property->bathrooms }} baths</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p>No properties found.</p>
                </div>
            @endforelse
        </div>
        <div class="product-pagination mt-5 d-flex justify-content-center">
            {{ $properties->links('pagination::bootstrap-5') }}
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    const modal = document.getElementById('filterModal');
    const overlay = document.getElementById('modalOverlay');
    const searchInput = document.getElementById('mobSearchInput');
    const dropdown = document.getElementById('searchDropdown');
    const minInput = document.getElementById('minRange');
    const maxInput = document.getElementById('maxRange');
    const minLabel = document.getElementById('minLabel');
    const maxLabel = document.getElementById('maxLabel');

    let isPriceSliderTouched = false;

    let filterData = {
        purpose: "{{ request('purpose', 'for-sale') }}",
        type: "{{ request('type') }}",
        bedrooms: "{{ request('bedrooms') }}",
        bathrooms: "{{ request('bathrooms') }}",
        min_price: "{{ request('min_price') }}",
        max_price: "{{ request('max_price') }}",
        search: "{{ request('search') }}"
    };

    const activeCountry = "{{ request('country_id') }}";
    const activeState = "{{ request('state_id') }}";
    const activeLocation = "{{ request('location_id') }}";

    const countrySelect = document.getElementById('mobCountrySelect');
    const stateSelect = document.getElementById('mobStateSelect');
    const locSelect = document.getElementById('mobLocationSelect');

    if(countrySelect) {
        countrySelect.addEventListener('change', function() {
            fetchStates(this.value);
        });
    }

    if(stateSelect) {
        stateSelect.addEventListener('change', function() {
            fetchLocations(this.value);
        });
    }

    function fetchStates(country_id, selected_state = null) {
        stateSelect.innerHTML = '<option value="">Loading...</option>';
        locSelect.innerHTML = '<option value="">Select Location</option>';

        if(country_id) {
            let formData = new FormData();
            formData.append('country_id', country_id);
            formData.append('_token', '{{ csrf_token() }}');

            fetch("{{ route('get.states') }}", { method: "POST", body: formData })
            .then(res => res.json())
            .then(data => {
                stateSelect.innerHTML = '<option value="">Select State</option>';
                data.forEach(state => {
                    let isSelected = (state.id == selected_state) ? 'selected' : '';
                    stateSelect.innerHTML += `<option value="${state.id}" ${isSelected}>${state.name}</option>`;
                });
                if(selected_state) fetchLocations(selected_state, activeLocation);
            });
        } else {
            stateSelect.innerHTML = '<option value="">Select State</option>';
        }
    }

    function fetchLocations(state_id, selected_loc = null) {
        locSelect.innerHTML = '<option value="">Loading...</option>';

        if(state_id) {
            let formData = new FormData();
            formData.append('state_id', state_id);
            formData.append('_token', '{{ csrf_token() }}');

            fetch("{{ route('get.locations') }}", { method: "POST", body: formData })
            .then(res => res.json())
            .then(data => {
                locSelect.innerHTML = '<option value="">Select Location</option>';
                data.forEach(loc => {
                    let isSelected = (loc.id == selected_loc) ? 'selected' : '';
                    locSelect.innerHTML += `<option value="${loc.id}" ${isSelected}>${loc.name}</option>`;
                });
            });
        } else {
            locSelect.innerHTML = '<option value="">Select Location</option>';
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        if(activeCountry) fetchStates(activeCountry, activeState);
    });

    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            let query = this.value.trim();
            if (query.length > 1) {
                fetch(`{{ route('property.suggestions') }}?search=${query}`)
                    .then(response => response.json())
                    .then(data => {
                        dropdown.innerHTML = '';
                        if (data.length > 0) {
                            dropdown.style.display = 'block';
                            data.forEach(item => {
                                let div = document.createElement('div');
                                div.className = 'suggestion-item';
                                div.innerHTML = `<i class="fa fa-map-marker-alt mr-2"></i> ${item.title}`;
                                div.onclick = function() {
                                    searchInput.value = item.title;
                                    dropdown.style.display = 'none';
                                    applyLaravelFilters(); 
                                };
                                dropdown.appendChild(div);
                            });
                        } else {
                            dropdown.style.display = 'none';
                        }
                    });
            } else {
                dropdown.style.display = 'none';
            }
        });

        searchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') applyLaravelFilters();
        });
    }

    document.addEventListener('click', function(e) {
        if (searchInput && !searchInput.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    function openFilter() {
        overlay.style.display = 'block';
        setTimeout(() => modal.classList.add('open'), 10);
        document.body.style.overflow = 'hidden'; 
    }

    function closeFilter() {
        modal.classList.remove('open');
        setTimeout(() => overlay.style.display = 'none', 400);
        document.body.style.overflow = 'auto';
    }

    function toggleSelection(el, parentId, value) {
        document.getElementById(parentId).querySelectorAll('span').forEach(s => s.classList.remove('active'));
        el.classList.add('active');
        
        if(parentId === 'purposeTab') {
            filterData.purpose = value;
            
            if (value === 'for-rent') {
                minInput.min = 1000; minInput.max = 50000000; minInput.step = 1000;
                maxInput.min = 1000; maxInput.max = 50000000; maxInput.step = 1000;
                minInput.value = 5000; maxInput.value = 50000000;
            } else {
                minInput.min = 100000; minInput.max = 100000000; minInput.step = 100000;
                maxInput.min = 100000; maxInput.max = 100000000; maxInput.step = 100000;
                minInput.value = 500000; maxInput.value = 100000000;
            }
            updatePriceUI(true);
        }

        if(parentId === 'mobHouseTypes') filterData.type = value;
        if(parentId === 'mobRooms') filterData.bedrooms = value;
        if(parentId === 'mobBaths') filterData.bathrooms = value;
    }

    function formatPrice(value) {
        if (value >= 1000000) return (value / 1000000).toFixed(1).replace('.0', '') + ' Mn';
        if (value >= 1000) return (value / 1000).toFixed(1).replace('.0', '') + ' k';
        return value;
    }

    function updatePriceUI(isUser = false) { 
        if(!minInput || !maxInput) return;

        let minVal = parseInt(minInput.value);
        let maxVal = parseInt(maxInput.value);
        const totalRange = minInput.max - minInput.min;

        if (maxVal - minVal < (totalRange / 50)) {
            if (this === minInput) minInput.value = maxVal - (totalRange / 50);
            else maxInput.value = minVal + (totalRange / 50);
        }

        let maxSuffix = (maxInput.value == maxInput.max) ? '+' : '';
        minLabel.innerText = `AED ${formatPrice(minInput.value)}`;
        maxLabel.innerText = `AED ${formatPrice(maxInput.value)}${maxSuffix}`;
        
        filterData.min_price = minInput.value;
        filterData.max_price = maxInput.value;

        if(isUser) isPriceSliderTouched = true;

        const bars = document.querySelectorAll('.bar');
        const minP = ((minInput.value - minInput.min) / totalRange) * 100;
        const maxP = ((maxInput.value - minInput.min) / totalRange) * 100;
        
        bars.forEach((bar, i) => {
            const pos = (i / bars.length) * 100;
            bar.style.background = (pos >= minP - 2 && pos <= maxP) ? '#ff5a00' : '#ffdcd6';
        });
    }

    const hist = document.getElementById('priceHistogram');
    if (hist) {
        const heights = [20, 50, 80, 60, 90, 40, 70, 30, 60, 40, 50, 30, 70, 40];
        heights.forEach(h => {
            const bar = document.createElement('div');
            bar.className = 'bar';
            bar.style.height = h + '%';
            hist.appendChild(bar);
        });
    }

    if(minInput && maxInput) {
        minInput.oninput = () => updatePriceUI(true); 
        maxInput.oninput = () => updatePriceUI(true); 
        
        if("{{ request('purpose') }}" === 'for-rent') {
            minInput.min = 1000; minInput.max = 50000000; minInput.step = 1000;
            maxInput.min = 1000; maxInput.max = 50000000; maxInput.step = 1000;
        } else {
            minInput.min = 100000; minInput.max = 100000000; minInput.step = 100000;
            maxInput.min = 100000; maxInput.max = 100000000; maxInput.step = 100000;
        }
        updatePriceUI(false); 
    }

    function applyLaravelFilters() {
        let params = new URLSearchParams();
        const currentUrlParams = new URLSearchParams(window.location.search);
        const hasExistingPrice = currentUrlParams.has('min_price') || currentUrlParams.has('max_price');

        const sValue = searchInput ? searchInput.value.trim() : "";
        if(sValue !== "") params.set('search', sValue);

        if(filterData.purpose && filterData.purpose !== "") params.set('purpose', filterData.purpose);

        if(countrySelect && countrySelect.value !== "") params.set('country_id', countrySelect.value);
        if(stateSelect && stateSelect.value !== "") params.set('state_id', stateSelect.value);
        if(locSelect && locSelect.value !== "") params.set('location_id', locSelect.value);

        if(filterData.type) params.set('type', filterData.type);
        if(filterData.bedrooms) params.set('bedrooms', filterData.bedrooms);
        if(filterData.bathrooms) params.set('bathrooms', filterData.bathrooms);

        if (isPriceSliderTouched || hasExistingPrice) {
            params.set('min_price', filterData.min_price);
            params.set('max_price', filterData.max_price);
        }

        document.querySelectorAll('.amenity-check:checked').forEach(cb => {
            params.append('amenities[]', cb.value);
        });

        const finalUrl = "{{ route('property') }}";
        const queryString = params.toString();
        window.location.href = queryString ? (finalUrl + "?" + queryString) : finalUrl;
    }

    function resetFilters() {
        window.location.href = "{{ route('property') }}";
    }

    function toggleWishlist(element) {
        element.classList.toggle("active");
    }
</script>

@endsection
