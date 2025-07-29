@extends('layouts.app')

@section('title', 'All Books')
@section('page-title', 'Books Management')

@section('page-actions')
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>
        Add New Book
    </a>
@endsection

@section('content')
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>
                        @isset($books)
                        All Books ({{ $books->count() }})
                        @endisset
                    </h6>
                </div>
                

                <div class="col-auto">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search books..." id="searchInput">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            @isset($books)
            @if ($books->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">
                                    <i class="fas fa-book me-1"></i>
                                    Title
                                </th>
                                <th scope="col">
                                    <i class="fas fa-barcode me-1"></i>
                                    ISBN
                                </th>
                                <th scope="col">
                                    <i class="fas fa-user-edit me-1"></i>
                                    Author
                                </th>
                                <th scope="col">
                                    <i class="fas fa-calendar me-1"></i>
                                    Published
                                </th>
                                <th scope="col">
                                    <i class="fas fa-clock me-1"></i>
                                    Created
                                </th>
                                <th scope="col" class="text-center">
                                    <i class="fas fa-cogs me-1"></i>
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $index => $book)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>
                                        <strong>{{ $book->title }}</strong>
                                        @if ($book->description)
                                            <br>
                                            <small class="text-muted">{{ Str::limit($book->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <code>{{ $book->isbn }}</code>
                                    </td>
                                    <td>
                                        @if ($book->author)
                                            <span class="badge bg-info">{{ $book->author->name }}</span>
                                        @else
                                            <span class="text-muted">No author</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($book->published_at)
                                            {{ \Carbon\Carbon::parse($book->published_at)->format('M d, Y') }}
                                        @else
                                            <span class="text-muted">Not specified</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $book->created_at->format('M d, Y') }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('books.show', $book) }}" class="btn btn-outline-info btn-sm"
                                                title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('books.edit', $book) }}"
                                                class="btn btn-outline-warning btn-sm" title="Edit Book">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" title="Delete Book"
                                                onclick="deleteBook({{ $book->id }}, '{{ $book->title }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endisset

                @else
                <div class="text-center py-5">
                    <i class="fas fa-book fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No books found</h5>
                    <p class="text-muted">Start by adding your first book to the collection.</p>
                    <a href="{{ route('books.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Add First Book
                    </a>
                </div>
            @endif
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
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('tbody tr');

            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Delete confirmation
        function deleteBook(bookId, bookTitle) {
            document.getElementById('bookTitle').textContent = bookTitle;
            document.getElementById('deleteForm').action = `/books/${bookId}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
@endsection
