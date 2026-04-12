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

                        <form action="{{ route('project.update', $project) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" class="form-control">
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

                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="text" id="image" name="image" value="{{ old('image', $project->image) }}" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="image_alt" class="form-label">Image Alt</label>
                                <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $project->image_alt) }}" class="form-control">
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
