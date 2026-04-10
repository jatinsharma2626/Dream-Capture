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

                        <form action="{{ route('page.detail.update', [$page, $detail]) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $detail->name) }}"
                                    class="form-control @error('name') is-invalid @enderror">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="heading" class="form-label">Heading</label>
                                <input type="text" id="heading" name="heading" value="{{ old('heading', $detail->heading) }}"
                                    class="form-control @error('heading') is-invalid @enderror">
                                @error('heading')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="url" class="form-label">URL</label>
                                <input type="text" id="url" name="url" value="{{ old('url', $detail->url) }}"
                                    class="form-control @error('url') is-invalid @enderror">
                                @error('url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" name="description" rows="5"
                                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $detail->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Update Detail</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
