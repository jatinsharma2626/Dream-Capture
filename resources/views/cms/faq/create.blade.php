@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Create FAQ</h4>
                                <p class="text-muted mb-0">Add a new FAQ to the CMS.</p>
                            </div>
                            <a href="{{ route('faq.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('faq.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="question" class="form-label">Question</label>
                                <textarea id="question" name="question" rows="3" class="form-control">{{ old('question') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="answer" class="form-label">Answer</label>
                                <textarea id="answer" name="answer" rows="5" class="form-control">{{ old('answer') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                        @checked(old('is_active', 1))>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Create FAQ</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
