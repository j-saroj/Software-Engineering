@extends('layouts.app')

@section('title', 'Edit Book')
@section('page-title', 'Edit Book')

@section('page-actions')
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>
        Back to Books
    </a>
    <a href="{{ route('books.show', $book) }}" class="btn btn-outline-info">
        <i class="fas fa-eye me-1"></i>
        View Book
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Edit Book: {{ $book->title }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('books.update', $book) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Book Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title', $book->title) }}"
                                    placeholder="Enter book title" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('isbn') is-invalid @enderror"
                                    id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                                    placeholder="Enter ISBN" required>
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="author_id" class="form-label">Author <span class="text-danger">*</span></label>
                                <select class="form-select @error('author_id') is-invalid @enderror" id="author_id"
                                    name="author_id" required>
                                    <option value="">Select an author</option>
                                    @foreach ($authors as $author)
                                        <option value="{{ $author->id }}"
                                            {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                                            {{ $author->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('author_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @php
                                $publishedAt = Carbon\Carbon::parse($book->published_at)->format('Y-m-d') ?? '';
                            @endphp
                            <div class="col-md-6 mb-3">
                                <label for="published_at" class="form-label">Publication Date</label>
                                <input type="date" class="form-control @error('published_at') is-invalid @enderror"
                                    id="published_at" name="published_at" value="{{ old('published_at', $publishedAt) }}">
                                @error('published_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="card shadow mt-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-images me-2"></i>
                                    Book Images
                                </h5>
                            </div>
                            <div class="card-body">
                                @if ($book->images->count() > 0)
                                    <div class="row g-3">
                                        @foreach ($book->images as $image)
                                            <div class="col-md-4 col-sm-6">
                                                <div class="position-relative">
                                                    <img src="{{ asset('storage/' . $image->path) }}" alt="Book image"
                                                        class="img-fluid rounded shadow-sm">
                                                    <form
                                                        action="{{ route('books.detach-image', [$book->id, $image->id]) }}"
                                                        method="POST" class="position-absolute top-0 end-0 m-2">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to remove this image?')">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                                <div class="text-center mt-1">
                                                    <small
                                                        class="text-muted">{{ $image->created_at->format('M d, Y') }}</small>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No images have been added to this book yet.
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                                <label for="images" class="form-label">Book Images</label>
                                <input type="file" class="form-control @error('images') is-invalid @enderror"
                                    id="images" name="images[]" multiple>
                                @error('images')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                rows="4" placeholder="Enter book description">{{ old('description', $book->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('books.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times me-1"></i>
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>
                                Update Book
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Book Information Card -->
            <div class="card shadow mt-4">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Current Book Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Created:</strong> {{ $book->created_at->format('M d, Y \a\t h:i A') }}</p>
                            <p><strong>Last Updated:</strong> {{ $book->updated_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Book ID:</strong> #{{ $book->id }}</p>
                            <p><strong>Current Author:</strong>
                                @if ($book->author)
                                    <span class="badge bg-info">{{ $book->author->name }}</span>
                                @else
                                    <span class="text-muted">No author assigned</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Auto-format ISBN input
        document.getElementById('isbn').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d]/g, '');
            if (value.length >= 10) {
                value = value.replace(/(\d{3})(\d{1})(\d{3})(\d{3})(\d{1})/, '$1-$2-$3-$4-$5');
            }
            e.target.value = value;
        });
    </script>
@endsection
