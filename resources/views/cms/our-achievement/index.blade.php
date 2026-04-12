@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                                <h4 class="header-title mb-1">Our Achievement List</h4>
                            </div>

                            <a href="{{ route('our-achievement.create') }}" class="btn btn-primary">New Our Achievement</a>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Year</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($ourAchievements as $ourAchievement)
                                        <tr>
                                            <td>{{ $ourAchievement->id }}</td>
                                            <td>{{ $ourAchievement->name ?: '-' }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($ourAchievement->description, 100) ?: '-' }}</td>
                                            <td>{{ $ourAchievement->year ?: '-' }}</td>
                                            <td class="text-muted">
                                                <a href="{{ route('our-achievement.edit', $ourAchievement) }}" class="link-reset fs-20 p-1">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form action="{{ route('our-achievement.destroy', $ourAchievement) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-reset fs-20 p-1 border-0 bg-transparent"
                                                        onclick="return confirm('Are you sure you want to delete this achievement?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No achievements found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $ourAchievements->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
