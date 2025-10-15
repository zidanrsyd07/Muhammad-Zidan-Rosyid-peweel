<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem User' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f9ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #0056b3);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
        }
        .nav-link {
            color: #ffffff !important;
            transition: 0.3s;
        }
        .nav-link:hover {
            color: #d1e7ff !important;
        }
        footer {
            background: #0d6efd;
            color: white;
            padding: 15px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand text-white" href="/">
                <i class="bi bi-people-fill"></i> Manajemen User
            </a>
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Menu User -->
                    <li class="nav-item">
                        <a class="nav-link" href="/user">
                            <i class="bi bi-list-ul"></i> List User
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/user/create">
                            <i class="bi bi-plus-circle"></i> Tambah User
                        </a>
                    </li>

                    <!-- Menu Mata Kuliah -->
                    <li class="nav-item">
                        <a class="nav-link" href="/mata-kuliah">
                            <i class="bi bi-journal-bookmark"></i> List Mata Kuliah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/mata-kuliah/create">
                            <i class="bi bi-plus-square"></i> Tambah Mata Kuliah
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <main class="container my-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <p class="mb-0">© Web Lanjut/2025</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
