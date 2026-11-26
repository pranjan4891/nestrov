@extends('admin.layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-dark fw-bold">Country Management</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-primary">Add New Country</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.countries.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Country Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. United Arab Emirates" required>
                            @error('name') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="row mb-4">
                        <!-- Currency Code Selection -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold text-muted small">Currency Code</label>
                            <select name="currency_code" class="form-select" required>
                                <option value="AED" selected>AED (Dubai/UAE)</option>
                                <option value="INR">INR (India)</option>
                                <option value="OMR">OMR (Oman)</option>
                                <option value="EGP">EGP (Egypt)</option>
                                <option value="GBP">GBP (United Kingdom)</option>
                                <option value="USD">USD (United States)</option>
                                <option value="SAR">SAR (Saudi Arabia)</option>
                                <option value="QAR">QAR (Qatar)</option>
                            </select>
                        </div>
                    
                        <!-- Currency Symbol Selection -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Symbol</label>
                            <select name="currency_symbol" class="form-select" required>
                                <option value="AED" selected>AED</option>
                                <option value="₹">₹ (Rupee)</option>
                                <option value="OMR">OMR (Rial)</option>
                                <option value="E£">E£ (Pound)</option>
                                <option value="£">£ (Pound Sterling)</option>
                                <option value="$">$ (Dollar)</option>
                                <option value="SAR">SAR (Riyal)</option>
                                <option value="QAR">QAR (Riyal)</option>
                            </select>
                        </div>
                    </div>

                        <input type="hidden" name="is_active" value="1">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            Save Country
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-7 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-dark">Manage Countries</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center px-3" width="5%">#</th>
                                    <th>Name & Details</th>
                                    <th>Currency</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center" width="20%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($countries as $key => $country)
                                <tr>
                                    <td class="text-center px-3 text-muted">{{ $key + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $country->name }}</div>
                                        <small class="text-muted">Slug: {{ $country->slug }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1">
                                            {{ $country->currency_code }} ({{ $country->currency_symbol }})
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($country->is_active)
                                            <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill">Active</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger px-2 py-1 rounded-pill">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.countries.edit', $country->id) }}" class="btn btn-sm btn-outline-primary px-3">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.countries.destroy', $country->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this country?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-3">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <div class="mb-2">No countries found.</div>
                                        <small>Add a new country using the form to the left.</small>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection