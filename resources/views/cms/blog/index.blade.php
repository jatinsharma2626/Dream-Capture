@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                               <h4 class="header-title mb-1">Blog List</h4>
                            </div>

                            <a href="{{ route('blog.create') }}" class="btn btn-primary">New Blog</a>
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
                                        <th>Date</th>
                                        <th>Image</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($blogs as $blog)
                                        <tr>
                                            <td>{{ $blog->id }}</td>
                                            <td>{{ $blog->title ?: '-' }}</td>
                                            <td>{{ $blog->category?->name ?: '-' }}</td>
                                            <td>{{ $blog->date?->format('M j, Y') ?: '-' }}</td>
                                            <td>
                                                @if (filled($blog->image))
                                                    @php
                                                        $imageSrc = \Illuminate\Support\Str::startsWith($blog->image, ['http://', 'https://'])
                                                            ? $blog->image
                                                            : asset(ltrim($blog->image, '/'));
                                                    @endphp
                                                    <img
                                                        src="{{ $imageSrc }}"
                                                        alt="{{ $blog->image_alt ?: $blog->title }}"
                                                        style="width: 72px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($blog->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td class="text-muted">
                                                <a href="{{ route('blog.edit', $blog) }}" class="link-reset fs-20 p-1">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form action="{{ route('blog.destroy', $blog) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-reset fs-20 p-1 border-0 bg-transparent"
                                                        onclick="return confirm('Are you sure you want to delete this blog?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No blogs found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $blogs->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
