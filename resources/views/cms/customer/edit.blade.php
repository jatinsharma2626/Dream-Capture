@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Edit Customer</h4>
                                <p class="text-muted mb-0">Update the selected customer.</p>
                            </div>
                            <a href="{{ route('customer.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('customer.update', $customer) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}"
                                        class="form-control @error('name') is-invalid @enderror">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="image_file" class="form-label">Upload Image</label>
                                    <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="img_alt" class="form-label">Image Alt</label>
                                    <input type="text" id="img_alt" name="img_alt" value="{{ old('img_alt', $customer->img_alt) }}"
                                        class="form-control @error('img_alt') is-invalid @enderror">
                                    @error('img_alt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-2 mb-4 text-center" data-cms-image-preview>
                                    <div>
                                        <img
                                            src="{{ filled($customer->image) ? (\Illuminate\Support\Str::startsWith($customer->image, ['http://', 'https://']) ? $customer->image : asset(ltrim($customer->image, '/'))) : '' }}"
                                            alt="{{ $customer->img_alt ?: $customer->name }}"
                                            data-cms-image-preview-image
                                            style="{{ filled($customer->image) ? 'display: inline-block;' : 'display: none;' }} width: 56px; height: 56px; object-fit: contain; border-radius: 8px; border: 1px solid #dbe4f0; background: #fff; padding: 6px;">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Customer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('cms/assets/js/components/cms-image-preview.js') }}"></script>
@endsection
