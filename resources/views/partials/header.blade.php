<nav class="navbar navbar-expand-lg bg-custom-dark navbar-dark">
    <div class="container-fluid px-4 px-xl-5">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <div style="background: rgba(255,255,255,0.1); padding: 6px; border-radius: 8px;">
                <i class="bi bi-box-fill text-white fs-5 lh-1"></i>
            </div>
            Product Management
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-2 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="{{ route('products.index') }}">
                        <i class="bi bi-cart3"></i> Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="{{ route('categories.index') }}">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>