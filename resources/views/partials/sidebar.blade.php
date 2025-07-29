<div class="position-sticky pt-3">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">
                <i class="fas fa-book me-2"></i>
                Books
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('authors.index') }}">
                <i class="fas fa-user-edit me-2"></i>
                Authors
                <i class="fas fa-chevron-down float-end"></i>
            </a>

        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-chart-bar me-2"></i>
                Reports
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-cog me-2"></i>
                Settings
            </a>
        </li>
    </ul>

    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
        <span>Quick Actions</span>
    </h6>
    <ul class="nav flex-column mb-2">
        <li class="nav-item">
            <a class="nav-link text-muted" href="{{ route('books.create') }}">
                <i class="fas fa-plus-circle me-2"></i>
                Add New Book
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-muted" href="#">
                <i class="fas fa-upload me-2"></i>
                Import Books
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-muted" href="#">
                <i class="fas fa-download me-2"></i>
                Export Data
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-muted" href="{{ route('logout') }}">
            <i class="fas fa-sign-out-alt me-2"></i>
            Logout
            </a>

        </li>
    </ul>
</div>

<script>
    function toggleSubmenu(id) {
        const submenu = document.getElementById(id);
        if (submenu.style.display === 'none') {
            submenu.style.display = 'block';
        } else {
            submenu.style.display = 'none';
        }
    }
</script>
