@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Create Team Member</h4>
                                <p class="text-muted mb-0">Add a new team member to the CMS.</p>
                            </div>
                            <a href="{{ route('team.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('team.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                                        class="form-control @error('name') is-invalid @enderror">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="role" class="form-label">Role</label>
                                    <input type="text" id="role" name="role" value="{{ old('role') }}"
                                        class="form-control @error('role') is-invalid @enderror">
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="photo" class="form-label">Photo</label>
                                    <input type="text" id="photo" name="photo" value="{{ old('photo') }}"
                                        class="form-control @error('photo') is-invalid @enderror"
                                        placeholder="team-card__photo--1">
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label d-block">Team Social URLs</label>
                                @forelse ($socials as $social)
                                    <div class="mb-3">
                                        <label for="social_{{ $social->id }}" class="form-label">{{ ucfirst($social->name) }}</label>
                                        <input type="text" id="social_{{ $social->id }}" name="social_urls[{{ $social->id }}]"
                                            value="{{ old('social_urls.' . $social->id) }}" class="form-control"
                                            placeholder="https://...">
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No socials found.</p>
                                @endforelse
                            </div>

                            <button type="submit" class="btn btn-primary">Create Team Member</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
