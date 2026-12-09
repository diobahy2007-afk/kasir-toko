{{-- File: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kasir Toko')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: sans-serif; margin: 0; color: #1f2937; background: #f9fafb; }
        .navbar { background: #14532d; padding: 14px 40px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .navbar .brand { color: #fff; font-weight: bold; font-size: 18px; }
        .navbar ul { list-style: none; display: flex; gap: 20px; margin: 0; padding: 0; flex-wrap: wrap; }
        .navbar ul li a { color: #bbf7d0; text-decoration: none; padding: 6px 4px; }
        .navbar ul li a.active { color: #fff; font-weight: bold; border-bottom: 2px solid #fff; }
        .navbar-user { display: flex; align-items: center; gap: 12px; color: #bbf7d0; font-size: 14px; }
        .btn-logout { background: none; border: 1px solid #bbf7d0; color: #bbf7d0; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-logout:hover { background: #166534; color: #fff; }
        main { max-width: 1000px; margin: 0 auto; padding: 30px 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; background: #fff; }
        th, td { border: 1px solid #d1d5db; padding: 8px 12px; text-align: left; }
        th { background: #f3f4f6; }
        .alert-success { background: #d1fae5; color: #065f46; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .btn { display: inline-block; padding: 6px 14px; background: #15803d; color: #fff; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; font-size: 14px; }
        .btn-danger { background: #b91c1c; }
        .btn-secondary { background: #6b7280; }
        form.inline { display: inline; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, textarea { width: 100%; max-width: 500px; padding: 6px; margin-top: 4px; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-top: 20px; }
        .stat-card { background: #fff; border: 1px solid #d1d5db; border-radius: 8px; padding: 18px; }
        .stat-card .angka { font-size: 32px; font-weight: bold; color: #15803d; }
        .stat-card .label { color: #6b7280; font-size: 14px; }
        .badge { display: inline-block; padding: 3px 12px; border-radius: 999px; font-size: 0.85rem; font-weight: 600; }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .badge-batal { background: #fee2e2; color: #991b1b; }
        .pagination { list-style: none; display: flex; gap: 6px; padding: 0; margin-top: 16px; flex-wrap: wrap; }
        .pagination .page-link { display: inline-block; padding: 6px 12px; border: 1px solid #d1d5db; border-radius: 4px; color: #15803d; text-decoration: none; background: #fff; }
        .pagination .active .page-link { background: #15803d; color: #fff; border-color: #15803d; }
        .pagination .disabled .page-link { color: #9ca3af; }
        footer { text-align: center; padding: 20px; color: #6b7280; font-size: 14px; border-top: 1px solid #e5e7eb; margin-top: 40px; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main>
        @include('partials.alert')

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Kasir Toko - UAS Pemrograman Framework
    </footer>
</body>
</html>