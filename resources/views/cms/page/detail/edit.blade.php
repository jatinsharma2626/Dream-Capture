@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Edit Detail</h4>
                                <p class="text-muted mb-0">{{ $page->name }}</p>
                            </div>
                            <a href="{{ route('page.detail.index', $page) }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('page.detail.update', [$page, $detail]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="heading" class="form-label">Heading</label>
                                    <input type="text" id="heading" name="heading" value="{{ old('heading', $detail->heading) }}"
                                        class="form-control @error('heading') is-invalid @enderror"
                                        data-slug-source data-slug-target="#name">
                                    @error('heading')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Detail Name</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $detail->name) }}"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="our-achievements">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="image_file" class="form-label">Upload Image</label>
                                    <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="image_alt" class="form-label">Image Alt</label>
                                    <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $detail->image_alt) }}"
                                        class="form-control @error('image_alt') is-invalid @enderror">
                                    @error('image_alt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-2 mb-3 text-center" data-cms-image-preview>
                                    <div>
                                        <img
                                            src="{{ filled($detail->image) ? (\Illuminate\Support\Str::startsWith($detail->image, ['http://', 'https://']) ? $detail->image : asset(ltrim($detail->image, '/'))) : '' }}"
                                            alt="{{ $detail->image_alt ?: $detail->heading }}"
                                            data-cms-image-preview-image
                                            style="{{ filled($detail->image) ? 'display: inline-block;' : 'display: none;' }} width: 56px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid #dbe4f0;">
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea id="description" name="description" data-quill="snow"
                                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $detail->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 mb-4">
                                    <label for="url" class="form-label">URL</label>
                                    <input type="text" id="url" name="url" value="{{ old('url', $detail->url) }}"
                                        class="form-control @error('url') is-invalid @enderror">
                                    @error('url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>



                            <button type="submit" class="btn btn-primary">Update Detail</button>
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
