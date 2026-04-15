@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">

                {{-- Details List --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">{{ $page->name }} — Details</h4>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('page.detail.create', $page) }}" class="btn btn-primary">Add Detail</a>
                                <a href="{{ route('page.index') }}" class="btn btn-light">Back</a>
                            </div>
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
                                        <th>Heading</th>
                                        <th>Image</th>
                                        <th>Description</th>
                                        <th>Created By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($details as $detail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $detail->name ?: '-' }}</td>
                                            <td>{{ $detail->heading ?: '-' }}</td>
                                            <td>
                                                @if (filled($detail->image))
                                                    @php
                                                        $imageSrc = \Illuminate\Support\Str::startsWith($detail->image, ['http://', 'https://'])
                                                            ? $detail->image
                                                            : asset(ltrim($detail->image, '/'));
                                                    @endphp
                                                    <img
                                                        src="{{ $imageSrc }}"
                                                        alt="{{ $detail->image_alt ?: $detail->heading }}"
                                                        style="width: 72px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ \Illuminate\Support\Str::limit($detail->description, 80) ?: '-' }}</td>
                                            <td>{{ $detail->createdBy?->name ?? '-' }}</td>
                                            <td class="text-muted">
                                                <a href="{{ route('page.detail.edit', [$page, $detail]) }}" class="link-reset fs-20 p-1">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form action="{{ route('page.detail.destroy', [$page, $detail]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-reset fs-20 p-1 border-0 bg-transparent"
                                                        onclick="return confirm('Delete this detail?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No details yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $details->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
