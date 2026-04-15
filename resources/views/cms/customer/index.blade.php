@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                                <h4 class="header-title mb-1">Customer List</h4>
                            </div>

                            <a href="{{ route('customer.create') }}" class="btn btn-primary">New Customer</a>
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
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($customers as $customer)
                                        <tr>
                                            <td>{{ $customer->id }}</td>
                                            <td>{{ $customer->name ?: '-' }}</td>
                                            <td>
                                                @if (filled($customer->image))
                                                    @php
                                                        $imageSrc = \Illuminate\Support\Str::startsWith($customer->image, ['http://', 'https://'])
                                                            ? $customer->image
                                                            : asset(ltrim($customer->image, '/'));
                                                    @endphp
                                                    <img
                                                        src="{{ $imageSrc }}"
                                                        alt="{{ $customer->img_alt ?: $customer->name }}"
                                                        style="width: 72px; height: 48px; object-fit: contain; border-radius: 8px; border: 1px solid #e2e8f0; background: #ffffff; padding: 6px;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-muted">
                                                <a href="{{ route('customer.edit', $customer) }}" class="link-reset fs-20 p-1">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form action="{{ route('customer.destroy', $customer) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-reset fs-20 p-1 border-0 bg-transparent"
                                                        onclick="return confirm('Are you sure you want to delete this customer?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">No customers found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $customers->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
