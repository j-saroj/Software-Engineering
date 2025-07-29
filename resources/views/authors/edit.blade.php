
@extends('layouts.app')

@section('title', 'Edit Author')
@section('page-title', 'Edit Author')

@section('page-actions')
    <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>
        Back to Authors
    </a>
    <a href="{{ route('authors.show', $author) }}" class="btn btn-outline-info">
        <i class="fas fa-eye me-1"></i>
        View Author
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Edit Author: {{ $author->name }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('authors.update', $author) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Author Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name" value="{{ old('name', $author->name) }}"
                                placeholder="Enter author name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>



                        <div class="mb-3">
                            <label for="bio" class="form-label">bio</label>
                            <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio"
                                rows="4" placeholder="Enter author bio">{{ old('bio', $author->bio) }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('authors.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times me-1"></i>
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>
                                Update Author
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Author Information Card -->
            <div class="card shadow mt-4">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Current Author Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Created:</strong> {{ $author->created_at->format('M d, Y \a\t h:i A') }}</p>
                            <p><strong>Last Updated:</strong> {{ $author->updated_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Author ID:</strong> #{{ $author->id }}</p>
                            <p><strong>Books Count:</strong> {{ $author->books_count ?? $author->books->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
