@extends('layouts.app')

@section('title', 'Book Details')
@section('page-title', 'Book Details')

@section('page-actions')
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>
        Back to Books
    </a>
    <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">
        <i class="fas fa-edit me-1"></i>
        Edit Book
    </a>
    <button type="button" class="btn btn-danger" onclick="deleteBook({{ $book->id }}, '{{ $book->title }}')">
        <i class="fas fa-trash me-1"></i>
        Delete
    </button>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Main Book Information Card -->
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-book me-2"></i>
                        {{ $book->title }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-barcode me-2"></i>ISBN</h6>
                            <p class="lead"><code>{{ $book->isbn }}</code></p>

                            <h6><i class="fas fa-user-edit me-2"></i>Author</h6>
                            @if ($book->author)
                                <p class="lead">
                                    <span class="badge bg-info fs-6">{{ $book->author->name }}</span>
                                </p>
                            @else
                                <p class="text-muted">No author assigned</p>
                            @endif

                            <h6><i class="fas fa-calendar me-2"></i>Publication Date</h6>
                            @if ($book->published_at)
                                <p class="lead">{{ \Carbon\Carbon::parse($book->published_at)->format('F d, Y') }}</p>
                            @else
                                <p class="text-muted">Not specified</p>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <h6><i class="fas fa-info-circle me-2"></i>Description</h6>
                            @if ($book->description)
                                <p>{{ $book->description }}</p>
                            @else
                                <p class="text-muted">No description available</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @isset($book->image)
            @dd($book->image)

            <!-- Book Images Card -->
            <div class="card shadow mt-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-images me-2"></i>
                        Book Images
                    </h5>
                </div>
                <div class="card-body">
                    @if($book->image->count() > 0)
                        <div class="row g-3">
                            @foreach($book->image as $image)
                                <div class="col-md-4 col-sm-6">
                                    <div class="position-relative">
                                        <img src="{{ asset('storage/' . $image->path) }}" alt="Book image" class="img-fluid rounded shadow-sm">
                                    </div>
                                    <div class="text-center mt-1">
                                        <small class="text-muted">{{ $image->created_at->format('M d, Y') }}</small>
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
            @endisset

            <!-- Additional Information Card -->
            <div class="card shadow mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Additional Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Book ID:</strong> #{{ $book->id }}</p>
                            <p><strong>Created:</strong> {{ $book->created_at->format('M d, Y \a\t h:i A') }}</p>
                            <p><strong>Last Updated:</strong> {{ $book->updated_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Days Since Added:</strong> {{ $book->created_at->diffInDays(now()) }} days</p>
                            @if ($book->published_at)
                                <p><strong>Book Age:</strong>
                                    {{ \Carbon\Carbon::parse($book->published_at)->diffInYears(now()) }} years old</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Quick Actions Card -->
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            Edit Book
                        </a>
                        <button type="button" class="btn btn-success">
                            <i class="fas fa-share me-1"></i>
                            Share Book
                        </button>
                        <button type="button" class="btn btn-info">
                            <i class="fas fa-print me-1"></i>
                            Print Details
                        </button>
                        <button type="button" class="btn btn-danger"
                            onclick="deleteBook({{ $book->id }}, '{{ $book->title }}')">
                            <i class="fas fa-trash me-1"></i>
                            Delete Book
                        </button>
                    </div>
                </div>
            </div>

            <!-- Author Information Card -->
            @if ($book->author)
                <div class="card shadow mt-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-user me-2"></i>
                            Author Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <h6>{{ $book->author->name }}</h6>
                        @if ($book->author->email)
                            <p class="mb-1">
                                <i class="fas fa-envelope me-1"></i>
                                <small>{{ $book->author->email }}</small>
                            </p>
                        @endif
                        @if ($book->author->bio)
                            <p class="text-muted small">{{ Str::limit($book->author->bio, 100) }}</p>
                        @endif
                        <div class="mt-3">
                            <a href="#" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-user me-1"></i>
                                View Author
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Statistics Card -->
            <div class="card shadow mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-primary">{{ $book->created_at->diffInDays(now()) }}</h4>
                            <small class="text-muted">Days in System</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">0</h4>
                            <small class="text-muted">Times Borrowed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                        Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this book?</p>
                    <p class="fw-bold" id="bookTitle"></p>
                    <p class="text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>
                            Delete Book
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Delete confirmation
        function deleteBook(bookId, bookTitle) {
            document.getElementById('bookTitle').textContent = bookTitle;
            document.getElementById('deleteForm').action = `/books/${bookId}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // Print functionality
        document.querySelector('.btn-info').addEventListener('click', function() {
            window.print();
        });
    </script>
@endsection
