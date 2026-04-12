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

                        <form action="{{ route('service.update', $service) }}" method="POST">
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

                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="text" id="image" name="image" value="{{ old('image', $service->image) }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="image_alt" class="form-label">Image Alt</label>
                                <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $service->image_alt) }}" class="form-control">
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
