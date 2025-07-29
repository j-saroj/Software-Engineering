@extends('layouts.app')

@section('title', 'Author Details')
@section('page-title', 'Author Details')

@section('page-actions')
    <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>
        Back to Authors
    </a>
    <a href="{{ route('authors.edit', $author) }}" class="btn btn-warning">
        <i class="fas fa-edit me-1"></i>
        Edit Author
    </a>
    <button type="button" class="btn btn-danger" onclick="deleteAuthor({{ $author->id }}, '{{ $author->name }}')">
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
                        <i class="fas fa-user me-2"></i>
                        {{ $author->name }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-user-edit me-2"></i>Name</h6>
                            <p class="lead"><code>{{ $author->name }}</code></p>

                            <h6><i class="fas fa-user-edit me-2"></i>Bio</h6>
                            @if ($author->bio)
                                <p class="lead">
                                    {!! $author->bio !!}
                                </p>
                            @else
                                <p class="text-muted">No bio available</p>
                            @endif

                        </div>


                    </div>
                </div>
            </div>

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
                            <p><strong>Author ID:</strong> #{{ $author->id }}</p>
                            <p><strong>Books Written:</strong>
                                @if ($author->books->count() > 0)
                                    <span class="badge bg-info">{{ $author->books->count() }} books</span>
                                @else
                                    <span class="text-muted">No books written</span>
                                @endif
                            </p>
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
                        <a href="{{ route('authors.edit', $author) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            Edit Author
                        </a>
                        <button type="button" class="btn btn-success">
                            <i class="fas fa-share me-1"></i>
                            Share Author
                        </button>
                        <button type="button" class="btn btn-info">
                            <i class="fas fa-print me-1"></i>
                            Print Details
                        </button>
                        <button type="button" class="btn btn-danger"
                            onclick="deleteAuthor({{ $author->id }}, '{{ $author->name }}')">
                            <i class="fas fa-trash me-1"></i>
                            Delete Author
                        </button>
                    </div>
                </div>
            </div>

            <!-- Author Information Card -->
            <div class="card shadow mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-book me-2"></i>
                        Author's Books
                    </h6>
                </div>
                <div class="card-body">
                    @if ($author->books->count() > 0)
                        <ul class="list-group">
                            @foreach ($author->books as $book)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $book->title }}</strong>
                                        @if ($book->year)
                                            <span class="text-muted ms-2">({{ $book->year }})</span>
                                        @endif
                                        <br>
                                        <small class="text-muted">
                                            @if ($book->genre)
                                                <span class="badge bg-secondary">{{ $book->genre }}</span>
                                            @endif
                                            @if ($book->isbn)
                                                <span class="text-muted ms-2">ISBN: {{ $book->isbn }}</span>
                                            @endif
                                        </small>
                                    </div>
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">This author has no books in the system.</p>
                    @endif
                </div>
            </div>

            <!-- Statistics Card -->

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
                    <p>Are you sure you want to delete this author?</p>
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
                            Delete Author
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
        function deleteAuthor(authorId, authorName) {
            document.getElementById('bookTitle').textContent = authorName;
            document.getElementById('deleteForm').action = `/authors/${authorId}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // Print functionality
        document.querySelector('.btn-info').addEventListener('click', function() {
            window.print();
        });
    </script>
@endsection
