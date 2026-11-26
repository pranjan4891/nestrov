@extends('admin.layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-dark">Edit Country: <span class="text-primary">{{ $country->name }}</span></h6>
                    <a href="{{ route('admin.countries.index') }}" class="btn btn-sm btn-light border">
                        Back to List
                    </a>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('admin.countries.update', $country->id) }}" method="POST">
                        @csrf @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Country Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $country->name }}" required>
                        </div>
                        
                       <div class="row mb-3">
                        <!-- Currency Code Selection -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold text-muted small">Currency Code</label>
                            <select name="currency_code" class="form-select" required>
                                <option value="AED" {{ $country->currency_code == 'AED' ? 'selected' : '' }}>AED (Dubai/UAE)</option>
                                <option value="INR" {{ $country->currency_code == 'INR' ? 'selected' : '' }}>INR (India)</option>
                                <option value="OMR" {{ $country->currency_code == 'OMR' ? 'selected' : '' }}>OMR (Oman)</option>
                                <option value="EGP" {{ $country->currency_code == 'EGP' ? 'selected' : '' }}>EGP (Egypt)</option>
                                <option value="GBP" {{ $country->currency_code == 'GBP' ? 'selected' : '' }}>GBP (United Kingdom)</option>
                                <option value="USD" {{ $country->currency_code == 'USD' ? 'selected' : '' }}>USD (United States)</option>
                                <option value="SAR" {{ $country->currency_code == 'SAR' ? 'selected' : '' }}>SAR (Saudi Arabia)</option>
                                <option value="QAR" {{ $country->currency_code == 'QAR' ? 'selected' : '' }}>QAR (Qatar)</option>
                            </select>
                        </div>
                    
                        <!-- Currency Symbol Selection -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Currency Symbol</label>
                            <select name="currency_symbol" class="form-select" required>
                                <option value="AED" {{ $country->currency_symbol == 'AED' ? 'selected' : '' }}>AED</option>
                                <option value="₹" {{ $country->currency_symbol == '₹' ? 'selected' : '' }}>₹ (Rupee)</option>
                                <option value="OMR" {{ $country->currency_symbol == 'OMR' ? 'selected' : '' }}>OMR (Rial)</option>
                                <option value="E£" {{ $country->currency_symbol == 'E£' ? 'selected' : '' }}>E£ (Pound)</option>
                                <option value="£" {{ $country->currency_symbol == '£' ? 'selected' : '' }}>£ (Pound Sterling)</option>
                                <option value="$" {{ $country->currency_symbol == '$' ? 'selected' : '' }}>$ (Dollar)</option>
                                <option value="SAR" {{ $country->currency_symbol == 'SAR' ? 'selected' : '' }}>SAR (Riyal)</option>
                                <option value="QAR" {{ $country->currency_symbol == 'QAR' ? 'selected' : '' }}>QAR (Riyal)</option>
                            </select>
                        </div>
                    </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small">Status</label>
                            <select name="is_active" class="form-select" required>
                                <option value="1" {{ $country->is_active == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $country->is_active == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        
                        <hr class="text-muted mb-4">
                        
                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                            Update Country
                        </button>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection