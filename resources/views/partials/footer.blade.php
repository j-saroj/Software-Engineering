<footer class="bg-dark text-light py-5   mt-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <h5><i class="fas fa-book me-2"></i>Book Author Management System</h5>
                <p class="mb-0">A comprehensive solution for managing books and authors.</p>
            </div>
            <div class="col-md-3">
                <h6>Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('books.index') }}" class="text-light text-decoration-none">All Books</a></li>
                    <li><a href="{{ route('books.create') }}" class="text-light text-decoration-none">Add Book</a></li>
                    <li><a href="#" class="text-light text-decoration-none">Authors</a></li>
                    <li><a href="#" class="text-light text-decoration-none">Reports</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Contact Info</h6>
                <p class="mb-1"><i class="fas fa-envelope me-2"></i>admin@bookmanagement.com</p>
                <p class="mb-1"><i class="fas fa-phone me-2"></i>+1 (555) 123-4567</p>
                <div class="mt-3">
                    <a href="#" class="text-light me-3"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-light"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
        <hr class="my-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="mb-0">&copy; {{ date('Y') }} Book Author Management System. All rights reserved.</p>
            </div>

        </div>
    </div>
</footer>
