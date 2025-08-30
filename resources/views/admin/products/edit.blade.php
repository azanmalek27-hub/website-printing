@extends('admin.layouts.app')

@section('title', 'Edit Product Page')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Product Page: {{ $product->name }}</h1>
        <a href="{{ route('admin.products.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Products
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Basic Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="{{ old('name', $product->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="slug" class="form-label">URL Slug</label>
                                    <input type="text" class="form-control" id="slug" name="slug" 
                                           value="{{ old('slug', $product->slug) }}" required>
                                    <small class="text-muted">URL will be: /products/{{ old('slug', $product->slug) }}</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="description" class="form-label">Product Description</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="3" required>{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Hero Section -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Hero Section</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="hero_title" class="form-label">Hero Title</label>
                            <input type="text" class="form-control" id="hero_title" name="hero_title" 
                                   value="{{ old('hero_title', $product->hero_title) }}" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="hero_subtitle" class="form-label">Hero Subtitle</label>
                            <textarea class="form-control" id="hero_subtitle" name="hero_subtitle" 
                                      rows="2" required>{{ old('hero_subtitle', $product->hero_subtitle) }}</textarea>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="hero_image" class="form-label">Hero Image</label>
                            <input type="file" class="form-control" id="hero_image" name="hero_image" 
                                   accept="image/*">
                            @if($product->hero_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $product->hero_image) }}" 
                                         alt="Current hero image" class="img-thumbnail" style="max-width: 200px;">
                                    <p class="small text-muted">Current image</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Features</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addFeature()">
                            <i class="fas fa-plus"></i> Add Feature
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="features-container">
                            @if($product->features)
                                @foreach($product->features as $index => $feature)
                                <div class="feature-item border p-3 mb-3 rounded">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6>Feature {{ $index + 1 }}</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFeature(this)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input type="text" class="form-control mb-2" 
                                                   name="features[{{ $index }}][icon]" 
                                                   placeholder="Icon (e.g. fas fa-star)"
                                                   value="{{ $feature['icon'] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control mb-2" 
                                                   name="features[{{ $index }}][title]" 
                                                   placeholder="Feature Title"
                                                   value="{{ $feature['title'] ?? '' }}">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control mb-2" 
                                                   name="features[{{ $index }}][description]" 
                                                   placeholder="Feature Description"
                                                   value="{{ $feature['description'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Applications Section -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Applications</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addApplication()">
                            <i class="fas fa-plus"></i> Add Application
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="applications-container">
                            @if($product->applications)
                                @foreach($product->applications as $index => $app)
                                <div class="application-item border p-3 mb-3 rounded">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6>Application {{ $index + 1 }}</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeApplication(this)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input type="text" class="form-control mb-2" 
                                                   name="applications[{{ $index }}][icon]" 
                                                   placeholder="Icon (e.g. fas fa-store)"
                                                   value="{{ $app['icon'] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control mb-2" 
                                                   name="applications[{{ $index }}][title]" 
                                                   placeholder="Application Title"
                                                   value="{{ $app['title'] ?? '' }}">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control mb-2" 
                                                   name="applications[{{ $index }}][description]" 
                                                   placeholder="Application Description"
                                                   value="{{ $app['description'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Pricing Tiers -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Pricing Tiers</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addPricingTier()">
                            <i class="fas fa-plus"></i> Add Tier
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="pricing-container">
                            @if($product->pricing_tiers)
                                @foreach($product->pricing_tiers as $index => $tier)
                                <div class="pricing-item border p-3 mb-3 rounded">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6>Tier {{ $index + 1 }}</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePricingTier(this)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input type="text" class="form-control mb-2" 
                                                   name="pricing_tiers[{{ $index }}][name]" 
                                                   placeholder="Tier Name"
                                                   value="{{ $tier['name'] ?? '' }}">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" class="form-control mb-2" 
                                                   name="pricing_tiers[{{ $index }}][price]" 
                                                   placeholder="Price (e.g. From $25)"
                                                   value="{{ $tier['price'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <textarea class="form-control" 
                                                      name="pricing_tiers[{{ $index }}][features]" 
                                                      rows="2" 
                                                      placeholder="Features (one per line)">{{ is_array($tier['features'] ?? '') ? implode("\n", $tier['features']) : ($tier['features'] ?? '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Additional Content -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Additional Content</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="additional_content" class="form-label">Additional Content (HTML allowed)</label>
                            <textarea class="form-control" id="additional_content" name="additional_content" 
                                      rows="8">{{ old('additional_content', $product->additional_content) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Status & Settings -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Settings</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active (visible on website)
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" class="form-control" id="sort_order" name="sort_order" 
                                   value="{{ old('sort_order', $product->sort_order) }}" min="0">
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>
                    </div>
                </div>

                <!-- Preview -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Preview</h6>
                    </div>
                    <div class="card-body text-center">
                        <a href="/products/{{ $product->slug }}" target="_blank" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> View Page
                        </a>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card shadow">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block mb-2">
                            <i class="fas fa-save"></i> Update Product Page
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let featureIndex = {{ $product->features ? count($product->features) : 0 }};
let applicationIndex = {{ $product->applications ? count($product->applications) : 0 }};
let pricingIndex = {{ $product->pricing_tiers ? count($product->pricing_tiers) : 0 }};

function addFeature() {
    const container = document.getElementById('features-container');
    const html = `
        <div class="feature-item border p-3 mb-3 rounded">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6>Feature ${featureIndex + 1}</h6>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFeature(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <input type="text" class="form-control mb-2" 
                           name="features[${featureIndex}][icon]" 
                           placeholder="Icon (e.g. fas fa-star)">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control mb-2" 
                           name="features[${featureIndex}][title]" 
                           placeholder="Feature Title">
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control mb-2" 
                           name="features[${featureIndex}][description]" 
                           placeholder="Feature Description">
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    featureIndex++;
}

function removeFeature(button) {
    button.closest('.feature-item').remove();
}

function addApplication() {
    const container = document.getElementById('applications-container');
    const html = `
        <div class="application-item border p-3 mb-3 rounded">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6>Application ${applicationIndex + 1}</h6>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeApplication(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <input type="text" class="form-control mb-2" 
                           name="applications[${applicationIndex}][icon]" 
                           placeholder="Icon (e.g. fas fa-store)">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control mb-2" 
                           name="applications[${applicationIndex}][title]" 
                           placeholder="Application Title">
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control mb-2" 
                           name="applications[${applicationIndex}][description]" 
                           placeholder="Application Description">
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    applicationIndex++;
}

function removeApplication(button) {
    button.closest('.application-item').remove();
}

function addPricingTier() {
    const container = document.getElementById('pricing-container');
    const html = `
        <div class="pricing-item border p-3 mb-3 rounded">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6>Tier ${pricingIndex + 1}</h6>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePricingTier(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <input type="text" class="form-control mb-2" 
                           name="pricing_tiers[${pricingIndex}][name]" 
                           placeholder="Tier Name">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control mb-2" 
                           name="pricing_tiers[${pricingIndex}][price]" 
                           placeholder="Price (e.g. From $25)">
                </div>
                <div class="col-md-6">
                    <textarea class="form-control" 
                              name="pricing_tiers[${pricingIndex}][features]" 
                              rows="2" 
                              placeholder="Features (one per line)"></textarea>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    pricingIndex++;
}

function removePricingTier(button) {
    button.closest('.pricing-item').remove();
}

// Auto-generate slug from name
document.getElementById('name').addEventListener('input', function() {
    const slug = this.value.toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
    document.getElementById('slug').value = slug;
});
</script>
@endsection