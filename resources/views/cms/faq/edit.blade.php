@extends('cms.master')

@section('content')
    <div class="page-container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="header-title mb-1">Edit FAQ</h4>
                                <p class="text-muted mb-0">Update the selected FAQ.</p>
                            </div>
                            <a href="{{ route('faq.index') }}" class="btn btn-light">Back</a>
                        </div>

                        <form action="{{ route('faq.update', $faq) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="question" class="form-label">Question</label>
                                <textarea id="question" name="question" rows="3" class="form-control">{{ old('question', $faq->question) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="answer" class="form-label">Answer</label>
                                <textarea id="answer" name="answer" rows="5" class="form-control">{{ old('answer', $faq->answer) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                        @checked(old('is_active', $faq->is_active))>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Update FAQ</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
