@extends('admin.layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-dark fw-bold">Website Settings</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">Brand Logos</h6>
                <div class="row mb-4">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label fw-semibold text-muted small">Header Logo</label>
                        <input type="file" name="header_logo" class="form-control mb-2">
                        @if($setting->header_logo)
                            <div class="p-3 bg-light border rounded text-center d-flex justify-content-center align-items-center" style="height: 120px;">
                                <img src="{{ asset('public/storage/' . $setting->header_logo) }}" alt="Header Logo" class="img-fluid" style="max-height: 80px; object-fit: contain;">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label fw-semibold text-muted small">Footer Logo</label>
                        <input type="file" name="footer_logo" class="form-control mb-2">
                        @if($setting->footer_logo)
                            <div class="p-3 bg-dark border rounded text-center d-flex justify-content-center align-items-center" style="height: 120px;">
                                <img src="{{ asset('public/storage/' . $setting->footer_logo) }}" alt="Footer Logo" class="img-fluid" style="max-height: 80px; object-fit: contain;">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted small">Favicon</label>
                        <input type="file" name="favicon" class="form-control mb-2">
                        @if($setting->favicon)
                            <div class="p-3 bg-light border rounded text-center d-flex justify-content-center align-items-center" style="height: 120px;">
                                <img src="{{ asset('public/storage/' . $setting->favicon) }}" alt="Favicon" width="48" class="img-fluid shadow-sm rounded">
                            </div>
                        @endif
                    </div>
                </div>

                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2 mt-4">General Details</h6>
                <div class="mb-4">
                    <label class="form-label fw-semibold text-muted small">Footer Description</label>
                    <textarea name="footer_description" class="form-control" rows="3" placeholder="Enter a short description for the footer...">{{ old('footer_description', $setting->footer_description) }}</textarea>
                </div>

                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2 mt-4">Social Media Links</h6>
                <div class="mb-4 p-3 bg-light border rounded">
                    <div id="social-links-wrapper">
                        @if($setting->social_links && count($setting->social_links) > 0)
                            @foreach($setting->social_links as $index => $link)
                                <div class="input-group mb-3 shadow-sm social-row">
                                    <span class="input-group-text bg-white"><i class="fas fa-link text-muted"></i></span>
                                    <input type="text" name="social_links[{{ $index }}][platform]" value="{{ $link['platform'] }}" placeholder="Icon Class (e.g., fab fa-facebook)" class="form-control">
                                    <input type="url" name="social_links[{{ $index }}][url]" value="{{ $link['url'] }}" placeholder="https://..." class="form-control w-50">
                                    <button type="button" class="btn btn-outline-danger remove-row fw-semibold px-3">Remove</button>
                                </div>
                            @endforeach
                        @else
                            <div class="input-group mb-3 shadow-sm social-row">
                                <span class="input-group-text bg-white"><i class="fas fa-link text-muted"></i></span>
                                <input type="text" name="social_links[0][platform]" placeholder="Icon Class (e.g., fab fa-linkedin)" class="form-control">
                                <input type="url" name="social_links[0][url]" placeholder="https://..." class="form-control w-50">
                                <button type="button" class="btn btn-outline-danger remove-row fw-semibold px-3">Remove</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" id="add-more-social" class="btn btn-sm btn-primary fw-semibold">
                        <i class="fas fa-plus me-1"></i> Add Another Link
                    </button>
                </div>

                <hr class="text-muted mb-4">
                
                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-semibold shadow-sm">
                        <i class="fas fa-save me-1"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let socialIndex = {{ $setting->social_links ? count($setting->social_links) : 1 }};
    
    document.getElementById('add-more-social').addEventListener('click', function() {
        let wrapper = document.getElementById('social-links-wrapper');
        let newRow = document.createElement('div');
        // Added the same styling classes for dynamically generated rows
        newRow.className = 'input-group mb-3 shadow-sm social-row';
        newRow.innerHTML = `
            <span class="input-group-text bg-white"><i class="fas fa-link text-muted"></i></span>
            <input type="text" name="social_links[${socialIndex}][platform]" placeholder="Icon Class (e.g., fab fa-instagram)" class="form-control">
            <input type="url" name="social_links[${socialIndex}][url]" placeholder="https://..." class="form-control w-50">
            <button type="button" class="btn btn-outline-danger remove-row fw-semibold px-3">Remove</button>
        `;
        wrapper.appendChild(newRow);
        socialIndex++;
    });

    document.getElementById('social-links-wrapper').addEventListener('click', function(e) {
        if(e.target.classList.contains('remove-row')) {
            e.target.closest('.social-row').remove();
        }
    });
</script>
@endsection