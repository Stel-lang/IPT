<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Management')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --nav-bg: #2a264a;
            --primary-bg: #2a265c;
            --sidebar-bg: #fcfdff;
            --floating-header: #1d1f23;
            --row-bg: #fcfdff;
            --text-light: #e2e8f0;
            --text-dark: #1e293b;
            --body-bg: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar & Footer */
        .bg-custom-dark {
            background-color: var(--nav-bg) !important;
        }

        .navbar {
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: #ffffff !important;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #ffffff !important;
            opacity: 0.8;
        }

        .site-footer {
            margin-top: auto;
            padding: 2rem 0;
            color: var(--text-light);
        }

        /* Sidebar Style Guide */
        .style-guide-sidebar {
            background-color: var(--sidebar-bg);
            border-left: 1px solid #e2e8f0;
            padding: 2rem;
            min-height: calc(100vh - 76px - 88px); /* calc height between nav and footer */
        }

        .color-swatch {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: inline-block;
            margin-right: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .swatch-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .swatch-label {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .swatch-hex {
            font-size: 0.8rem;
            color: #64748b;
        }

        /* Main Content area */
        .main-content {
            padding: 2rem 0;
        }

        h1.page-title {
            font-weight: 700;
            color: var(--nav-bg);
            letter-spacing: -0.5px;
        }

        .btn-custom-primary {
            background-color: var(--primary-bg);
            color: #ffffff;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-custom-primary:hover {
            background-color: #3b357e;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Floating Table Component */
        .table-container {
            margin-top: 2rem;
        }

        .floating-header {
            background-color: var(--floating-header);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
        }

        .content-row {
            background-color: var(--row-bg);
            padding: 1rem 1.5rem;
            margin-bottom: 0.75rem;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .content-row:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.05) !important;
        }

        .row-text {
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .row-subtext {
            font-size: 0.85rem;
            color: #64748b;
        }

        .btn-outline-action {
            color: #64748b;
            border: 1px solid #cbd5e1;
            background: transparent;
            border-radius: 6px;
            padding: 0.35rem 0.6rem;
            transition: all 0.2s ease;
        }

        .btn-outline-action:hover {
            color: var(--primary-bg);
            border-color: var(--primary-bg);
            background: rgba(42, 38, 92, 0.05);
        }

        .btn-outline-danger-action {
            color: #ef4444;
            border: 1px solid #fca5a5;
            background: transparent;
            border-radius: 6px;
            padding: 0.35rem 0.6rem;
            transition: all 0.2s ease;
        }

        .btn-outline-danger-action:hover {
            color: #ffffff;
            background: #ef4444;
            border-color: #ef4444;
        }
    </style>
</head>
<body>

    @include('partials.header')

    <div class="container-fluid px-0 flex-grow-1">
        <div class="row g-0 h-100">
            <!-- Main Content Area -->
            <div class="col-12 col-xl-9">
                <div class="container main-content px-4 px-xl-5">
                    @yield('content')
                </div>
            </div>

            <!-- Pre-designed Style Guide Sidebar -->
            <div class="col-12 col-xl-3 d-none d-xl-block">
                <div class="style-guide-sidebar h-100">
                    <h5 class="fw-bold mb-4" style="color: var(--nav-bg);">Style Guide Summary</h5>
                    
                    <div class="mb-5">
                        <h6 class="text-uppercase text-muted small fw-bold mb-3">Color Palette</h6>
                        
                        <div class="swatch-item">
                            <div class="color-swatch" style="background-color: #2a264a;"></div>
                            <div>
                                <p class="swatch-label">Dark Indigo</p>
                                <span class="swatch-hex">#2a264a · Navbar / Footer</span>
                            </div>
                        </div>

                        <div class="swatch-item">
                            <div class="color-swatch" style="background-color: #2a265c;"></div>
                            <div>
                                <p class="swatch-label">Deep Purple</p>
                                <span class="swatch-hex">#2a265c · Primary Button</span>
                            </div>
                        </div>

                        <div class="swatch-item">
                            <div class="color-swatch" style="background-color: #1d1f23;"></div>
                            <div>
                                <p class="swatch-label">Indigo Black</p>
                                <span class="swatch-hex">#1d1f23 · Floating Header</span>
                            </div>
                        </div>

                        <div class="swatch-item border" style="border-radius: 8px;">
                            <div class="color-swatch mb-0" style="background-color: #fcfdff; border-radius: 8px 0 0 8px;"></div>
                            <div class="ps-3 py-1">
                                <p class="swatch-label">Near-White</p>
                                <span class="swatch-hex">#fcfdff · Body Rows</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h6 class="text-uppercase text-muted small fw-bold mb-3">Typography</h6>
                        <div class="p-3 bg-white rounded-3 shadow-sm border">
                            <h4 class="fw-bold mb-1" style="font-family: 'Inter', sans-serif;">Inter</h4>
                            <p class="text-muted small mb-3">Primary Typeface</p>
                            
                            <div class="mb-2">
                                <span class="fw-bold fs-3">Aa</span>
                                <span class="ms-2">Bold 700</span>
                            </div>
                            <div class="mb-2">
                                <span class="fw-semibold fs-4">Aa</span>
                                <span class="ms-2">SemiBold 600</span>
                            </div>
                            <div>
                                <span class="fw-normal fs-5">Aa</span>
                                <span class="ms-2">Regular 400</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>