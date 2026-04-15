@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                                <h4 class="header-title mb-1">Service List</h4>
                            </div>

                            <a href="{{ route('service.create') }}" class="btn btn-primary">New Service</a>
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
                                        <th>URL</th>
                                        <th>Image</th>
                                        <th>Tags</th>
                                        <th>Reverse</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($services as $service)
                                        <tr>
                                            <td>{{ $service->id }}</td>
                                            <td>{{ $service->title ?: '-' }}</td>
                                            <td>{{ $service->url ?: '-' }}</td>
                                            <td>
                                                @if (filled($service->image))
                                                    @php
                                                        $imageSrc = \Illuminate\Support\Str::startsWith($service->image, ['http://', 'https://'])
                                                            ? $service->image
                                                            : asset(ltrim($service->image, '/'));
                                                    @endphp
                                                    <img
                                                        src="{{ $imageSrc }}"
                                                        alt="{{ $service->image_alt ?: $service->title }}"
                                                        style="width: 72px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                {{ $service->tags->pluck('tag')->implode(', ') ?: '-' }}
                                            </td>
                                            <td>
                                                @if ($service->reverse)
                                                    <span class="badge bg-success">Yes</span>
                                                @else
                                                    <span class="badge bg-secondary">No</span>
                                                @endif
                                            </td>
                                            <td class="text-muted">
                                                <a href="{{ route('service.edit', $service) }}" class="link-reset fs-20 p-1">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form action="{{ route('service.destroy', $service) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-reset fs-20 p-1 border-0 bg-transparent"
                                                        onclick="return confirm('Are you sure you want to delete this service?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No services found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $services->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
