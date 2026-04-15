@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Edit Project</h4>
                                <p class="text-muted mb-0">Update the selected project.</p>
                            </div>
                            <a href="{{ route('project.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('project.update', $project) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" class="form-control @error('title') is-invalid @enderror">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <input type="text" id="category" name="category" value="{{ old('category', $project->category) }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" id="date" name="date" value="{{ old('date', optional($project->date)->format('Y-m-d')) }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="url" class="form-label">URL</label>
                                <input type="text" id="url" name="url" value="{{ old('url', $project->url) }}" class="form-control">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="image_file" class="form-label">Upload Image</label>
                                    <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control @error('image_file') is-invalid @enderror">
                                    @error('image_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="image_alt" class="form-label">Image Alt</label>
                                    <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $project->image_alt) }}" class="form-control @error('image_alt') is-invalid @enderror">
                                    @error('image_alt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-2 mb-3 text-center" data-cms-image-preview>
                                    <div>
                                        <img
                                            src="{{ filled($project->image) ? (\Illuminate\Support\Str::startsWith($project->image, ['http://', 'https://']) ? $project->image : asset(ltrim($project->image, '/'))) : '' }}"
                                            alt="{{ $project->image_alt ?: $project->title }}"
                                            data-cms-image-preview-image
                                            style="{{ filled($project->image) ? 'display: inline-block;' : 'display: none;' }} width: 56px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid #dbe4f0;">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" name="description" rows="5" data-quill="snow" class="form-control">{{ old('description', $project->description) }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Project</button>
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
