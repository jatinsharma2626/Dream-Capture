@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Create Testimonial</h4>
                                <p class="text-muted mb-0">Add a new testimonial to the CMS.</p>
                            </div>
                            <a href="{{ route('testimonial.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('testimonial.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="url" class="form-label">URL</label>
                                <input type="text" id="url" name="url" value="{{ old('url') }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <input type="text" id="role" name="role" value="{{ old('role') }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="metric" class="form-label">Metric</label>
                                <input type="text" id="metric" name="metric" value="{{ old('metric') }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="metric_label" class="form-label">Metric Label</label>
                                <input type="text" id="metric_label" name="metric_label" value="{{ old('metric_label') }}" class="form-control">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="image_file" class="form-label">Upload Image</label>
                                    <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="image_alt" class="form-label">Image Alt</label>
                                    <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt') }}" class="form-control">
                                </div>

                                <div class="col-md-2 mb-3 text-center" data-cms-image-preview>
                                    <div>
                                        <img
                                            src=""
                                            alt="Testimonial image preview"
                                            data-cms-image-preview-image
                                            style="display: none; width: 56px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid #dbe4f0;">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" name="description" rows="5" data-quill="snow" class="form-control">{{ old('description') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="quote" class="form-label">Quote</label>
                                <textarea id="quote" name="quote" rows="5" class="form-control">{{ old('quote') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Create Testimonial</button>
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
