
@extends('layouts.app')

@section('title', 'Dashboard OPS')
@section('page_title', 'Dashboard OPS')
@section('page_subtitle', 'Pusat Administrasi dan Operasional Sekolah')

@section('dashboard_active', 'active')

@section('content')

<style>
    .dashboard-welcome {
        background: linear-gradient(135deg, #123b2a, #236044);
        color: white;
        padding: 28px;
        border-radius: 16px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .dashboard-welcome h2 {
        font-size: 24px;
        margin: 0 0 8px;
        font-weight: 700;
    }

    .dashboard-welcome p {
        margin: 0;
        font-size: 14px;
        opacity: 0.85;
    }

    .welcome-label {
        font-size: 12px;
        letter-spacing: 1px;
        text-transform: uppercase;
        opacity: 0.8;
        margin-bottom: 10px;
    }

    .welcome-school {
        text-align: right;
    }

    .welcome-school h3 {
        margin: 0 0 5px;
        font-size: 18px;
    }

    .welcome-school span {
        font-size: 12px;
        opacity: 0.8;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 3px 10px rgba(0,0,0,0.03);
        transition: 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.07);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .stat-title {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .icon-green {
        background: #dcfce7;
        color: #166534;
    }

    .icon-blue {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .icon-orange {
        background: #ffedd5;
        color: #c2410c;
    }

    .icon-purple {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .stat-number {
        font-size: 30px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .stat-description {
        color: #94a3b8;
        font-size: 12px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }

    .panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .panel-header h3 {
        font-size: 16px;
        margin: 0;
        color: #0f172a;
        font-weight: 700;
    }

    .panel-header p {
        font-size: 12px;
        color: #94a3b8;
        margin: 5px 0 0;
    }

    .panel-body {
        padding: 22px;
    }

    .agenda-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .agenda-row:first-child {
        padding-top: 0;
    }

    .agenda-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .agenda-info {
        flex: 1;
        min-width: 0;
    }

    .agenda-info h4 {
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 7px;
        color: #1e293b;
        overflow-wrap: anywhere;
    }

    .agenda-info p {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    .agenda-date {
        font-size: 12px;
        color: #64748b;
        white-space: nowrap;
        text-align: right;
    }

    .agenda-date strong {
        display: block;
        margin-bottom: 6px;
        color: #334155;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-belum {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-proses {
        background: #fef3c7;
        color: #92400e;
    }

    .status-selesai {
        background: #dcfce7;
        color: #166534;
    }

    .quick-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .quick-item {
        text-decoration: none;
        color: #334155;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        transition: 0.2s;
    }

    .quick-item:hover {
        background: #ecfdf5;
        border-color: #86efac;
        transform: translateY(-2px);
    }

    .quick-item .quick-icon {
        font-size: 22px;
        margin-bottom: 12px;
    }

    .quick-item h4 {
        margin: 0 0 5px;
        font-size: 13px;
        font-weight: 700;
    }

    .quick-item p {
        margin: 0;
        font-size: 11px;
        color: #94a3b8;
    }

    .empty-state {
        padding: 25px 10px;
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
    }

    .dashboard-footer {
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
        padding: 15px 0;
    }

    .btn-agenda {
        display: inline-block;
        background: #123b2a;
        color: white;
        padding: 9px 14px;
        text-decoration: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-agenda:hover {
        background: #236044;
        color: white;
    }

    @media (max-width: 1100px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .dashboard-welcome {
            padding: 22px;
        }

        .welcome-school {
            text-align: left;
        }

        .quick-menu {
            grid-template-columns: 1fr;
        }

        .agenda-row {
            align-items: flex-start;
        }
    }
</style>

{{-- WELCOME --}}
<div class="dashboard-welcome">
    <div>
        <div class="welcome-label">
            Office & School Administration
        </div>

        <h2>Selamat Datang di Dashboard OPS</h2>

        <p>
            Sistem pengelolaan administrasi dan operasional sekolah
            secara terpusat.
        </p>
    </div>

    <div class="welcome-school">
        <h3>SMA PLUS AL-AQSHA</h3>
        <span>Administrator Sekolah</span>
    </div>
</div>

{{-- STATISTIK --}}
<div class="dashboard-stats">

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-title">Agenda Hari Ini</span>
            <div class="stat-icon icon-green">📅</div>
        </div>

        <div class="stat-number">
            {{ $agendaHariIni }}
        </div>

        <div class="stat-description">
            Agenda dengan tanggal mulai hari ini
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-title">Tugas Belum Selesai</span>
            <div class="stat-icon icon-orange">📋</div>
        </div>

        <div class="stat-number">
            {{ $tugasBelumSelesai }}
        </div>

        <div class="stat-description">
            Agenda yang masih perlu dikerjakan
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-title">Administrasi Berjalan</span>
            <div class="stat-icon icon-blue">⚙️</div>
        </div>

        <div class="stat-number">
            {{ $administrasiBerjalan }}
        </div>

        <div class="stat-description">
            Agenda dengan status sedang dikerjakan
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-title">Dokumen Arsip</span>
            <div class="stat-icon icon-purple">📁</div>
        </div>

        <div class="stat-number">
            0
        </div>

        <div class="stat-description">
            Modul arsip akan dikembangkan berikutnya
        </div>
    </div>

</div>

{{-- AGENDA DAN MENU CEPAT --}}
<div class="dashboard-grid">

    {{-- AGENDA TERDEKAT --}}
    <div class="dashboard-panel">

        <div class="panel-header">
            <div>
                <h3>Agenda Terdekat</h3>
                <p>Daftar tugas dan kegiatan yang akan datang</p>
            </div>

            <a href="{{ route('agenda.index') }}" class="btn-agenda">
                Lihat Semua
            </a>
        </div>

        <div class="panel-body">

            @forelse($agendaTerdekat as $agenda)

                <div class="agenda-row">

                    <div class="agenda-info">
                        <h4>
                            {{ $agenda->judul }}
                        </h4>

                        <p>
                            {{ $agenda->kategori }}
                        </p>
                    </div>

                    <div class="agenda-date">
                        <strong>
                            {{ \Carbon\Carbon::parse($agenda->deadline)->format('d/m/Y') }}
                        </strong>

                        @if($agenda->status == 'Selesai')
                            <span class="status-badge status-selesai">
                                Selesai
                            </span>
                        @elseif($agenda->status == 'Sedang Dikerjakan')
                            <span class="status-badge status-proses">
                                Sedang Dikerjakan
                            </span>
                        @else
                            <span class="status-badge status-belum">
                                Belum Dikerjakan
                            </span>
                        @endif
                    </div>

                </div>

            @empty

                <div class="empty-state">
                    <div style="font-size: 30px; margin-bottom: 10px;">
                        📭
                    </div>

                    <strong>Belum ada agenda terdekat</strong>

                    <p>
                        Silakan tambahkan agenda melalui menu Agenda Kerja.
                    </p>

                    <a href="{{ route('agenda.create') }}" class="btn-agenda">
                        + Tambah Agenda
                    </a>
                </div>

            @endforelse

        </div>
    </div>

    {{-- MENU CEPAT --}}
    <div class="dashboard-panel">

        <div class="panel-header">
            <div>
                <h3>Menu Administrasi</h3>
                <p>Akses cepat modul OPS sekolah</p>
            </div>
        </div>

        <div class="panel-body">

            <div class="quick-menu">

                <a href="{{ route('agenda.index') }}" class="quick-item">
                    <div class="quick-icon">📅</div>
                    <h4>Agenda Kerja</h4>
                    <p>Kelola kegiatan dan tugas</p>
                </a>

                <a href="{{ route('agenda.index') }}" class="quick-item">
                    <div class="quick-icon">🎓</div>
                    <h4>Data Siswa</h4>
                    <p>Administrasi peserta didik</p>
                </a>

                <a href="{{ route('agenda.index') }}" class="quick-item">
                    <div class="quick-icon">👨‍🏫</div>
                    <h4>Data GTK</h4>
                    <p>Guru dan tenaga kependidikan</p>
                </a>

                <a href="{{ route('agenda.index') }}" class="quick-item">
                    <div class="quick-icon">📑</div>
                    <h4>Administrasi TPG</h4>
                    <p>Pengelolaan tunjangan profesi</p>
                </a>

                <a href="{{ route('agenda.index') }}" class="quick-item">
                    <div class="quick-icon">🏫</div>
                    <h4>Sarpras</h4>
                    <p>Sarana dan prasarana sekolah</p>
                </a>

                <a href="{{ route('agenda.index') }}" class="quick-item">
                    <div class="quick-icon">🗂️</div>
                    <h4>Arsip Dokumen</h4>
                    <p>Pusat penyimpanan dokumen</p>
                </a>

            </div>

        </div>
    </div>

</div>

{{-- AGENDA TERBARU --}}
<div class="dashboard-panel">

    <div class="panel-header">
        <div>
            <h3>Agenda Terbaru</h3>
            <p>Lima agenda terakhir yang dimasukkan ke sistem</p>
        </div>

        <a href="{{ route('agenda.index') }}" class="btn-agenda">
            Kelola Agenda
        </a>
    </div>

    <div class="panel-body">

        @forelse($agendaTerbaru as $agenda)

            <div class="agenda-row">

                <div class="agenda-info">
                    <h4>
                        {{ $agenda->judul }}
                    </h4>

                    <p>
                        {{ $agenda->kategori }}
                        &nbsp; | &nbsp;
                        Prioritas: {{ $agenda->prioritas }}
                    </p>
                </div>

                <div class="agenda-date">

                    <strong>
                        {{ $agenda->created_at->format('d/m/Y') }}
                    </strong>

                    @if($agenda->status == 'Selesai')
                        <span class="status-badge status-selesai">
                            Selesai
                        </span>
                    @elseif($agenda->status == 'Sedang Dikerjakan')
                        <span class="status-badge status-proses">
                            Sedang Dikerjakan
                        </span>
                    @else
                        <span class="status-badge status-belum">
                            Belum Dikerjakan
                        </span>
                    @endif

                </div>

            </div>

        @empty

            <div class="empty-state">
                Belum ada agenda yang tersimpan di database.
            </div>

        @endforelse

    </div>
</div>

<div class="dashboard-footer">
    OPS SMA PLUS AL-AQSHA &copy; {{ date('Y') }}
    <br>
    Office & School Administration System
</div>

@endsection
