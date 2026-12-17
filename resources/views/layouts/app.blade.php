<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'OPS SMA PLUS AL-AQSHA')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #123b2a;
            color: white;
            padding: 25px 18px;
            overflow-y: auto;
        }

        .brand {
            padding: 0 10px 30px;
            border-bottom: 1px solid #ffffff25;
        }

        .brand h2 {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .brand p {
            font-size: 12px;
            color: #cbd5e1;
        }

        .menu-title {
            font-size: 11px;
            color: #9fb9aa;
            margin: 25px 10px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            padding: 12px;
            margin-bottom: 5px;
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #236044;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 26px;
        }

        .topbar p {
            color: #64748b;
            margin-top: 5px;
            font-size: 14px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            box-shadow: 0 2px 8px #00000008;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #00000008;
            margin-bottom: 20px;
        }

        .panel h3 {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: 0;
            border-radius: 7px;
            background: #166534;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn-edit {
            background: #2563eb;
        }

        .btn-delete {
            background: #dc2626;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-size: 12px;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        footer {
            margin-top: 30px;
            color: #94a3b8;
            font-size: 12px;
            text-align: center;
        }

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <h2>OPS AL-AQSHA</h2>
        <p>Office & School Administration</p>
    </div>

    <div class="menu">
        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="@yield('dashboard_active')">Dashboard</a>

        <a href="{{ route('agenda.index') }}"
           class="@yield('agenda_active')">Agenda Kerja</a>

        <a href="{{ route('kalender.index') }}"
            class="@yield('kalender_active')">
            Kalender Kegiatan
        </a>

        <div class="menu-title">Administrasi Sekolah</div>

        <a href="#">Data Peserta Didik</a>
        <a href="#">Data GTK</a>
        <a href="#">Administrasi Dapodik</a>
        <a href="#">Tunjangan Profesi Guru</a>
        <a href="#">Sarana & Prasarana</a>

        <div class="menu-title">Program Nasional</div>

        <a href="#">TKA</a>
        <a href="#">ANBK</a>
        <a href="#">SPMB</a>
        <a href="#">Sulingjar</a>
        <a href="#">OSNK</a>

        <div class="menu-title">Dokumen</div>

        <a href="#">Arsip Digital</a>
        <a href="#">Laporan Administrasi</a>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>@yield('page_title', 'Dashboard OPS')</h1>
            <p>@yield('page_subtitle', 'Sistem Operasional Sekolah')</p>
        </div>

        <div class="profile">
            SMA PLUS AL-AQSHA<br>
            <strong>Administrator</strong>
        </div>
    </div>

    @yield('content')

    <footer>
        OPS SMA PLUS AL-AQSHA &copy; 2026
        <br>Sistem Operasional dan Administrasi Sekolah
    </footer>

</main>

</body>
</html>
