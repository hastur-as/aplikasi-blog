<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Manajemen Blog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f4f4f9; 
            font-size: 14px; 
        }
        .header { 
            background-color: #2C3E50; 
            color: #ffffff; 
            padding: 12px 20px; 
        }
        .sidebar { 
            width: 210px; 
            min-height: calc(100vh - 52px); 
            background-color: #ffffff; 
            border-right: 1px solid #f0f0f0; 
            padding: 16px 0; 
        }
        .avatar-circle { 
            width: 48px; 
            height: 48px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid #e9ecef; 
        }
        .nav-item { 
            padding: 9px 14px; 
            font-size: 13px; 
            color: #555555; 
            text-decoration: none; 
            display: block; 
        }
        .nav-item:hover { 
            background-color: #f4f4f9; 
        }
        .nav-item.active { 
            background-color: #e8f5e9; 
            color: #2e7d32; 
            border-left: 3px solid #4CAF50; 
        }
        .main-content { 
            flex: 1; 
            padding: 24px; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h6 class="mb-0">Sistem Manajemen Blog (CMS)</h6>
        <small>db_blog</small>
    </div>
    
    <div class="d-flex">
        <div class="sidebar">
            <div class="text-center p-3 border-bottom">
                <img src="{{ asset('storage/foto/' . Auth::user()->foto) }}" class="avatar-circle mb-2">
                <div class="small">{{ Auth::user()->nama_depan }} {{ Auth::user()->nama_belakang }}</div>
            </div>
            
            <div class="p-2">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('artikel.index') }}" class="nav-item {{ request()->routeIs('artikel.*') ? 'active' : '' }}">Kelola Artikel</a>
                <a href="{{ route('penulis.index') }}" class="nav-item {{ request()->routeIs('penulis.*') ? 'active' : '' }}">Kelola Penulis</a>
                <a href="{{ route('kategori.index') }}" class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">Kelola Kategori</a>
            </div>
            
            <div class="mt-auto p-3 border-top">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger w-100">Keluar</button>
                </form>
            </div>
        </div>
        
        <div class="main-content">
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('gagal'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('gagal') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>