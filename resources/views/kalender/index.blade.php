@extends('layouts.app')

@section('title', 'Kalender Kegiatan')
@section('page_title', 'Kalender Kegiatan')
@section('page_subtitle', 'Kalender administrasi dan kegiatan sekolah')
@section('kalender_active', 'active')

@section('content')

<style>
.kalender-container {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 15px rgba(0,0,0,.04);
}

.kalender-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
}

.kalender-header h3 {
    margin: 0;
    font-weight: 700;
    color: #164e38;
}

.btn-kalender {
    background: #166534;
    color: white;
    padding: 9px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
}

.btn-kalender:hover {
    background: #14532d;
    color: white;
}

.grid-kalender {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
}

.nama-hari {
    text-align: center;
    font-weight: 700;
    padding: 12px 4px;
    color: #166534;
    background: #ecfdf5;
    border-radius: 8px;
}

.tanggal-kalender {
    min-height: 115px;
    padding: 10px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    background: #fff;
}

.tanggal-kalender.kosong {
    background: #f9fafb;
}

.nomor-tanggal {
    font-weight: 700;
    margin-bottom: 8px;
    color: #374151;
}

.agenda-item {
    display: block;
    background: #dcfce7;
    color: #166534;
    padding: 5px 7px;
    border-radius: 6px;
    font-size: 11px;
    margin-bottom: 5px;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.agenda-item:hover {
    background: #bbf7d0;
    color: #14532d;
}

.hari-ini {
    border: 2px solid #16a34a;
    background: #f0fdf4;
}

@media(max-width:768px) {
    .grid-kalender {
        gap: 3px;
    }

    .tanggal-kalender {
        min-height: 75px;
        padding: 4px;
    }

    .agenda-item {
        font-size: 9px;
        padding: 3px;
    }

    .nama-hari {
        font-size: 11px;
        padding: 8px 2px;
    }
}
</style>

<div class="kalender-container">

    <div class="kalender-header">

        <h3>
            {{ $tanggal->translatedFormat('F Y') }}
        </h3>

        <div style="display:flex; gap:8px; flex-wrap:wrap;">

            <a href="{{ route('kalender.index', ['bulan' => $tanggal->copy()->subMonth()->format('Y-m')]) }}"
               class="btn-kalender">
                &laquo; Sebelumnya
            </a>

            <a href="{{ route('kalender.index', ['bulan' => now()->format('Y-m')]) }}"
               class="btn-kalender">
                Bulan Ini
            </a>

            <a href="{{ route('kalender.index', ['bulan' => $tanggal->copy()->addMonth()->format('Y-m')]) }}"
               class="btn-kalender">
                Berikutnya &raquo;
            </a>

        </div>

    </div>

    <div class="grid-kalender">

        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $hari)
            <div class="nama-hari">{{ $hari }}</div>
        @endforeach

        @php
            $jumlahHari = $tanggal->daysInMonth;
            $offset = $tanggal->copy()->startOfMonth()->dayOfWeekIso - 1;
        @endphp

        @for($i = 0; $i < $offset; $i++)
            <div class="tanggal-kalender kosong"></div>
        @endfor

        @for($hari = 1; $hari <= $jumlahHari; $hari++)

            @php
                $tanggalCell = $tanggal->copy()->day($hari);
                $agendaTanggal = $agenda->filter(function($item) use ($tanggalCell) {
                    return $item->tanggal_mulai &&
                        Carbon\Carbon::parse($item->tanggal_mulai)->isSameDay($tanggalCell);
                });
            @endphp

            <div class="tanggal-kalender {{ $tanggalCell->isToday() ? 'hari-ini' : '' }}">

                <div class="nomor-tanggal">
                    {{ $hari }}
                    @if($tanggalCell->isToday())
                        <small style="color:#16a34a;">Hari Ini</small>
                    @endif
                </div>

                @foreach($agendaTanggal as $item)

                    <a href="{{ route('agenda.index') }}"
                       class="agenda-item"
                       title="{{ $item->judul }}">

                        {{ $item->judul }}

                    </a>

                @endforeach

            </div>

        @endfor

    </div>

</div>

@endsection
