<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Inventaris')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
    .sidebar {
            min-height: 100vh;
            width: 260px;
            background-color: #ffffff;
            border-right: 1px solid #e5e7eb;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            color: #374151;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .sidebar h4 {
            color: #1f2937;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 1.5rem 1.5rem 1rem;
            margin-bottom: 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .sidebar a {
            color: #6b7280;
            text-decoration: none;
            padding: 0.875rem 1.5rem;
            display: flex;
            align-items: center;
            font-weight: 500;
            font-size: 0.95rem;
            transition: none;
            border-left: 3px solid transparent;
        }

        .sidebar a:hover {
            background-color: #f9fafb;
            color: #374151;
            border-left-color: #3b82f6;
        }

        .sidebar a.active {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-left-color: #3b82f6;
            font-weight: 600;
        }

        .content-area {
            flex-grow: 1;
            background-color: #ffffff;
            min-height: 100vh;
        }
    </style>
</head>

<body class="d-flex">

    <div class="sidebar d-flex flex-column">
        <h4>Inventaris</h4>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>
                Dashboard</a>
            <a href="{{ route('admin.categories.index') }}"
                class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i>
                Categories</a>
            <a href="{{ route('admin.items.index') }}"
                class="{{ request()->routeIs('admin.items.*') ? 'active' : '' }}"><i class="bi bi-box-seam me-2"></i>
                Items</a>
            <a href="{{ route('admin.users.index') }}"
                class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>
                Users</a>
        @else
            <a href="{{ route('staff.dashboard') }}"
                class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>
                Dashboard</a>
            <a href="{{ route('staff.items.index') }}"
                class="{{ request()->routeIs('staff.items.*') ? 'active' : '' }}"><i class="bi bi-box-seam me-2"></i>
                Items</a>
            <a href="{{ route('staff.lendings.index') }}"
                class="{{ request()->routeIs('staff.lendings.*') ? 'active' : '' }}"><i
                    class="bi bi-arrow-left-right me-2"></i> Lending</a>
            <a href="{{ route('staff.users.edit') }}"
                class="{{ request()->routeIs('staff.users.*') ? 'active' : '' }}"><i
                    class="bi bi-person-circle me-2"></i> Akun Saya</a>
        @endif
    </div>

    <div class="content-area d-flex flex-column">
        <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 shadow-sm">
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 fw-semibold text-lg d-flex align-items-center">
                    <i class="bi bi-person-circle me-2 text-muted"></i>
                    {{ auth()->user()->name }} 
                    <span class="badge bg-light text-dark ms-2">{{ ucfirst(auth()->user()->role) }}</span>
                </span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary px-4 py-1.5 rounded-lg fw-medium shadow-sm" style="background-color: #3b82f6; border-color: #3b82f6;">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </nav>

        <div class="container-fluid p-5">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
