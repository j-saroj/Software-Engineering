@extends('layouts.app')

@section('title', 'All Authors')
@section('page-title', 'Authors Management')

@section('page-actions')
    <a href="{{ route('authors.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>
        Add New Author
    </a>
@endsection

@section('content')
    <div class="card shadow">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>
                        @isset($authors)
                        All Authors ({{ $authors->count() }})
                        @endisset
                    </h6>
                </div>
                <div class="col-auto">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search authors..." id="searchInput">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            @isset($authors)
            @if ($authors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">
                                    <i class="fas fa-user me-1"></i>
                                    Name
                                </th>
                                <th scope="col">
                                    <i class="fas fa-book me-1"></i>
                                    Books
                                </th>

                                <th scope="col" class="text-center">
                                    <i class="fas fa-cogs me-1"></i>
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($authors as $index => $author)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>
                                        <strong>{{ $author->name }}</strong>
                                        @if ($author->bio)
                                            <br>
                                            <small class="text-muted">{{ Str::limit($author->bio, 50) }}</small>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($author->books->count() > 0)
                                            <span class="badge bg-info">{{ $author->books->count() }} books</span>
                                        @else
                                            <span class="text-muted">No books</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('authors.show', $author) }}" class="btn btn-outline-info btn-sm"
                                                title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('authors.edit', $author) }}"
                                                class="btn btn-outline-warning btn-sm" title="Edit Author">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" title="Delete Author"
                                                onclick="deleteAuthor({{ $author->id }}, '{{ $author->name }}')">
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
                    <h5 class="text-muted">No authors found</h5>
                    <p class="text-muted">Start by adding your first author to the collection.</p>
                    <a href="{{ route('authors.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Add First Author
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
        function deleteAuthor(authorId, authorName) {
            document.getElementById('bookTitle').textContent = authorName;
            document.getElementById('deleteForm').action = `/authors/${authorId}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
@endsection
