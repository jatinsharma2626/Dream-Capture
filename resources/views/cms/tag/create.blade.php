@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Create Tag</h4>
                                <p class="text-muted mb-0">Add a new tag to the CMS.</p>
                            </div>
                            <a href="{{ route('tag.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('tag.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="tag" class="form-label">Tag</label>
                                <input type="text" id="tag" name="tag" value="{{ old('tag') }}" class="form-control">
                            </div>

                            <div class="mb-4">
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                        @checked(old('is_active', 1))>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Create Tag</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
