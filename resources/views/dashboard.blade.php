<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CMS Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            margin: 0;
        }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(90deg, #4e73df, #224abe);
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: #343a40;
            color: white;
            position: fixed;
            width: 240px;
            top: 56px; /* navbar height */
            left: 0;
            padding-top: 20px;
        }

        .sidebar a {
            color: #ddd;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #495057;
            color: #fff;
        }

        .sidebar .active {
            background: #0d6efd;
            color: white;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: 240px;
            margin-top: 56px;
            min-height: calc(100vh - 56px);
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        /* Footer inside content area */
        .footer {
            background: #212529;
            color: #ccc;
            text-align: center;
            padding: 12px;
        }

        /* Cards */
        .dashboard-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
            📘 CMS Admin Dashboard
        </a>
        <div class="ms-auto text-white">
            Welcome, Admin 👋
        </div>
    </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
    <h5 class="text-center mb-4">Admin Panel</h5>
    <a href="{{ url('/dashboard') }}"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="{{ route('categories.index') }}"><i class="bi bi-folder"></i> Categories</a>
    <a href="{{ route('posts.index') }}"><i class="bi bi-file-earmark-text"></i> Posts</a>
    <a href="{{ route('comments.index') }}"><i class="bi bi-chat-dots"></i> Comments</a>
    <a href="{{ route('tags.index') }}"><i class="bi bi-tags"></i> Tags</a>
    <a href="{{ route('admins.index') }}"><i class="bi bi-gear"></i> AdminPanel</a>
</div>

<!-- Main Wrapper -->
<div class="main-wrapper">

    <!-- Content Section -->
    <div class="content">
        {{-- Dynamic content injected by child pages --}}
        @yield('content')
    </div>

    <!-- Footer -->
    <div class="footer">
        © 2026 Content Management System | All Rights Reserved 🚀
    </div>

</div>

</body>
</html>
