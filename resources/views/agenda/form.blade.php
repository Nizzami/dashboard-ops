
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Form Agenda OPS</title>
<style>
body{font-family:Segoe UI,Arial;background:#f1f5f9;margin:0;color:#1e293b}
.container{max-width:800px;margin:30px auto;padding:20px}
.panel{background:white;padding:30px;border-radius:12px}
label{display:block;margin-top:18px;font-weight:600;font-size:14px}
input,select,textarea{width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:7px;box-sizing:border-box}
textarea{min-height:100px}
.btn{padding:12px 18px;background:#166534;color:white;border:0;border-radius:7px;cursor:pointer;text-decoration:none}
.error{color:#dc2626;font-size:13px}
</style>
</head>
<body>
<div class="container">
<div class="panel">

<h1>{{ $agenda->exists ? 'Edit Agenda' : 'Tambah Agenda' }}</h1>
<p>OPS SMA PLUS AL-AQSHA</p>

@if($errors->any())
<div class="error">Data belum valid. Silakan periksa kembali.</div>
@endif

<form method="POST" action="{{ $agenda->exists ? route('agenda.update', $agenda) : route('agenda.store') }}">
@csrf
@if($agenda->exists)
@method('PUT')
@endif

<label>Judul Agenda *</label>
<input type="text" name="judul" required value="{{ old('judul', $agenda->judul) }}">
@error('judul')<div class="error">{{ $message }}</div>@enderror

<label>Deskripsi Pekerjaan</label>
<textarea name="deskripsi">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>

<label>Kategori *</label>
<select name="kategori" required>
@foreach(['Harian','Bulanan','Semester','Tahunan','Program Nasional'] as $kategori)
<option value="{{ $kategori }}" @selected(old('kategori', $agenda->kategori) == $kategori)>{{ $kategori }}</option>
@endforeach
</select>

<label>Tanggal Mulai</label>
<input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $agenda->tanggal_mulai?->format('Y-m-d')) }}">

<label>Deadline</label>
<input type="date" name="deadline" value="{{ old('deadline', $agenda->deadline?->format('Y-m-d')) }}">

<label>Prioritas *</label>
<select name="prioritas" required>
@foreach(['Rendah','Sedang','Tinggi'] as $prioritas)
<option value="{{ $prioritas }}" @selected(old('prioritas', $agenda->prioritas ?? 'Sedang') == $prioritas)>{{ $prioritas }}</option>
@endforeach
</select>

<label>Status *</label>
<select name="status" required>
@foreach(['Belum Dikerjakan','Proses','Selesai'] as $status)
<option value="{{ $status }}" @selected(old('status', $agenda->status ?? 'Belum Dikerjakan') == $status)>{{ $status }}</option>
@endforeach
</select>

<label>Catatan</label>
<textarea name="catatan">{{ old('catatan', $agenda->catatan) }}</textarea>

<br><br>
<button class="btn" type="submit">Simpan Agenda</button>
<a href="{{ route('agenda.index') }}">Batal</a>

</form>
</div>
</div>
</body>
</html>
