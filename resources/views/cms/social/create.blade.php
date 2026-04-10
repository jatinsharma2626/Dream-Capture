@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Create Social</h4>
                                <p class="text-muted mb-0">Add a new social link to the CMS.</p>
                            </div>
                            <a href="{{ route('social.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('social.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control">
                            </div>

                            <div class="mb-4">
                                <label for="url" class="form-label">URL</label>
                                <input type="text" id="url" name="url" value="{{ old('url') }}" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">Create Social</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
