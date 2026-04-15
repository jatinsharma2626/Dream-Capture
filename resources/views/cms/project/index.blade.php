@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                                <h4 class="header-title mb-1">Project List</h4>
                            </div>

                            <a href="{{ route('project.create') }}" class="btn btn-primary">New Project</a>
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
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>URL</th>
                                        <th>Date</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($projects as $project)
                                        <tr>
                                            <td>{{ $project->id }}</td>
                                            <td>{{ $project->title ?: '-' }}</td>
                                            <td>{{ $project->category ?: '-' }}</td>
                                            <td>{{ $project->url ?: '-' }}</td>
                                            <td>{{ $project->date?->format('Y-m-d') ?: '-' }}</td>
                                            <td>
                                                @if (filled($project->image))
                                                    @php
                                                        $imageSrc = \Illuminate\Support\Str::startsWith($project->image, ['http://', 'https://'])
                                                            ? $project->image
                                                            : asset($project->image);
                                                    @endphp
                                                    <img
                                                        src="{{ $imageSrc }}"
                                                        alt="{{ $project->image_alt ?: $project->title }}"
                                                        style="width: 72px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-muted">
                                                <a href="{{ route('project.edit', $project) }}" class="link-reset fs-20 p-1">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form action="{{ route('project.destroy', $project) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-reset fs-20 p-1 border-0 bg-transparent"
                                                        onclick="return confirm('Are you sure you want to delete this project?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No projects found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $projects->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
