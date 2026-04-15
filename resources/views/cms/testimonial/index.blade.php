@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                                <h4 class="header-title mb-1">Testimonial List</h4>
                            </div>

                            <a href="{{ route('testimonial.create') }}" class="btn btn-primary">New Testimonial</a>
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
                                        <th>URL</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($testimonials as $testimonial)
                                        <tr>
                                            <td>{{ $testimonial->id }}</td>
                                            <td>{{ $testimonial->name ?: '-' }}</td>
                                            <td>{{ $testimonial->url ?: '-' }}</td>
                                            <td>
                                                @if (filled($testimonial->image))
                                                    @php
                                                        $imageSrc = \Illuminate\Support\Str::startsWith($testimonial->image, ['http://', 'https://'])
                                                            ? $testimonial->image
                                                            : asset(ltrim($testimonial->image, '/'));
                                                    @endphp
                                                    <img
                                                        src="{{ $imageSrc }}"
                                                        alt="{{ $testimonial->image_alt ?: $testimonial->name }}"
                                                        style="width: 56px; height: 56px; object-fit: cover; border-radius: 999px; border: 1px solid #e2e8f0;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-muted">
                                                <a href="{{ route('testimonial.edit', $testimonial) }}" class="link-reset fs-20 p-1">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form action="{{ route('testimonial.destroy', $testimonial) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-reset fs-20 p-1 border-0 bg-transparent"
                                                        onclick="return confirm('Are you sure you want to delete this testimonial?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No testimonials found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $testimonials->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
