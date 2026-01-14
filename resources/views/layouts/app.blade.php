<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<body>

<!-- TOP BAR  -->
<div class="topbar">
    <div class="logo">CRM</div>

    <div class="search-wrapper">
        <div class="search-box">
            <input type="text" placeholder="Search...">
            <span>🔍</span>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<div class="navbar">

    <!-- HOME + ACTIVITIES -->
    <div class="nav-item">
    <a class="home-icon" href="#">🏠</a>
</div>

<div class="nav-item">
    <a class="nav-link" href="#">Activities</a>
</div>


    <div class="nav-item">
        <a class="nav-link" href="#">Relationships</a>
    </div>

    <div class="nav-item">
        <a class="nav-link" href="#">Transactions</a>
    </div>

    <div class="nav-item">
        <a class="nav-link" href="#">Inventory</a>
    </div>

    <!-- SETTINGS -->
    <div class="nav-item">
        <a class="nav-link {{ request()->is('employees*') ? 'active' : '' }}" href="#">
            Settings
        </a>

        <div class="dropdown">
            <a href="#">Users</a>
            <a href="#">Roles</a>

            <div class="sub-dropdown">
                <a href="{{ route('employees.index') }}">Data Karyawan</a>
                <a href="{{ route('employees.create') }}">Tambah Karyawan</a>
            </div>
        </div>
    </div>

    <div class="nav-item">
        <a class="nav-link" href="#">Report</a>
    </div>

</div>

<!-- PAGE CONTENT -->
<div class="content">
    @yield('content')
</div>

</body>
</html>
