@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Edit Service</h4>
                                <p class="text-muted mb-0">Update the selected service.</p>
                            </div>
                            <a href="{{ route('service.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('service.update', $service) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" id="title" name="title" value="{{ old('title', $service->title) }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="url" class="form-label">URL</label>
                                <input type="text" id="url" name="url" value="{{ old('url', $service->url) }}" class="form-control">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="image_file" class="form-label">Upload Image</label>
                                    <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="image_alt" class="form-label">Image Alt</label>
                                    <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $service->image_alt) }}" class="form-control">
                                </div>

                                <div class="col-md-2 mb-3 text-center" data-cms-image-preview>
                                    <div>
                                        <img
                                            src="{{ filled($service->image) ? (\Illuminate\Support\Str::startsWith($service->image, ['http://', 'https://']) ? $service->image : asset(ltrim($service->image, '/'))) : '' }}"
                                            alt="{{ $service->image_alt ?: $service->title }}"
                                            data-cms-image-preview-image
                                            style="{{ filled($service->image) ? 'display: inline-block;' : 'display: none;' }} width: 56px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid #dbe4f0;">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" name="description" rows="5" data-quill="snow" class="form-control">{{ old('description', $service->description) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label d-block">Tags</label>
                                @php
                                    $selectedTags = old('tags', $service->tags->pluck('id')->toArray());
                                @endphp
                                @forelse ($tags as $tag)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tag_{{ $tag->id }}" name="tags[]"
                                            value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
                                        <label class="form-check-label" for="tag_{{ $tag->id }}">{{ $tag->tag }}</label>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No active tags found.</p>
                                @endforelse
                            </div>

                            <div class="mb-4">
                                <input type="hidden" name="reverse" value="0">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="reverse" name="reverse" value="1"
                                        @checked(old('reverse', $service->reverse))>
                                    <label class="form-check-label" for="reverse">Reverse</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Service</button>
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
