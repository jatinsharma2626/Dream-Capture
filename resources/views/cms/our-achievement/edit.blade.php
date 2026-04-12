@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Edit Our Achievement</h4>
                                <p class="text-muted mb-0">Update the selected achievement.</p>
                            </div>
                            <a href="{{ route('our-achievement.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('our-achievement.update', $ourAchievement) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $ourAchievement->name) }}"
                                    class="form-control @error('name') is-invalid @enderror">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="year" class="form-label">Year</label>
                                <input type="text" id="year" name="year" value="{{ old('year', $ourAchievement->year) }}"
                                    class="form-control @error('year') is-invalid @enderror" placeholder="2025">
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" name="description" rows="5" data-quill="snow"
                                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $ourAchievement->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Update Our Achievement</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
