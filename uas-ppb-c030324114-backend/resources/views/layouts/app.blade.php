<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIMGUD')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        .topbar { background: #222; color: #fff; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #fff; text-decoration: none; font-size: 14px; }
        .container { max-width: 900px; margin: 30px auto; background: #fff; border: 1px solid #ddd; }
        .panel-header { background: #2c2c2c; color: #fff; padding: 10px 16px; font-weight: bold; }
        .panel-body { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; font-size: 14px; }
        th { background: #f0f0f0; }
        .btn { display: inline-block; padding: 6px 14px; border: 1px solid #999; background: #eee; color: #333; text-decoration: none; font-size: 13px; border-radius: 3px; cursor: pointer; }
        .btn-primary { background: #2c6fbb; color: #fff; border-color: #2c6fbb; }
        .btn-danger { background: #c0392b; color: #fff; border-color: #c0392b; }
        .form-row { margin-bottom: 12px; display: flex; align-items: center; }
        .form-row label { width: 140px; font-size: 14px; }
        .form-row input, .form-row select, .form-row textarea { flex: 1; padding: 6px 8px; border: 1px solid #ccc; border-radius: 3px; }
        .alert-success { background: #dff0d8; color: #3c763d; padding: 10px; margin-bottom: 15px; border: 1px solid #d6e9c6; }
        .breadcrumb { font-size: 13px; color: #555; margin-bottom: 10px; }
        .breadcrumb a { color: #2c6fbb; text-decoration: none; }

        /* ============================================================
           PAGINATION PINTAR + RAPI DI TENGAH
           ============================================================ */
        .pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 5px;
            margin-top: 15px;
            padding: 10px 0;
            list-style: none;
        }

        .pagination .page-item {
            display: inline-block;
            margin: 0 2px;
        }

        .pagination .page-link {
            display: inline-block;
            padding: 5px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #2c6fbb;
            font-size: 13px;
            background: #fff;
            min-width: 34px;
            text-align: center;
            transition: all 0.2s;
        }

        .pagination .page-link:hover {
            background: #f0f0f0;
            border-color: #bbb;
        }

        .pagination .active .page-link {
            background: #2c6fbb;
            color: #fff;
            border-color: #2c6fbb;
        }

        .pagination .active .page-link:hover {
            background: #1a4f8a;
        }

        .pagination .disabled .page-link {
            color: #ccc;
            border-color: #eee;
            pointer-events: none;
            background: #f9f9f9;
        }

        /* Text "Showing 1 to 10 of 11 results" - di bawah tengah */
        .pagination .leading-5 {
            display: block;
            width: 100%;
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="topbar">
        <span>SIMGUD - Sistem Informasi Manajemen Gudang</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="#" onclick="this.closest('form').submit(); return false;">Logout ({{ auth()->user()->name ?? '' }})</a>
        </form>
    </div>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>