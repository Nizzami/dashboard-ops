
@extends('layouts.app')

@section('title', 'Agenda Kerja - OPS AL-AQSHA')
@section('page_title', 'Agenda Kerja')
@section('page_subtitle', 'Pengelolaan Agenda dan Pekerjaan Administrasi Sekolah')
@section('agenda_active', 'active')

@section('content')

<style>
    .agenda-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.6);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-box {
        background: white;
        width: 100%;
        max-width: 650px;
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 15px 40px #00000030;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 15px;
    }

    .modal-header h2 {
        font-size: 21px;
        color: #123b2a;
    }

    .close-modal {
        border: none;
        background: #f1f5f9;
        font-size: 25px;
        width: 35px;
        height: 35px;
        border-radius: 8px;
        cursor: pointer;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #334155;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        background: white;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #166534;
        box-shadow: 0 0 0 2px #16653415;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-cancel {
        background: #64748b;
    }

    .btn-delete {
        background: #dc2626;
    }

    .btn-edit {
        background: #2563eb;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #fef3c7;
        color: #92400e;
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .modal-box {
            padding: 20px;
        }
    }
</style>

<div class="panel">

    <div class="agenda-header">

        <div>
            <h3 style="margin-bottom:5px">Daftar Agenda Kerja</h3>

            <p style="color:#64748b;font-size:13px">
                Kelola kegiatan administrasi SMA PLUS AL-AQSHA
            </p>
        </div>

        <button type="button" class="btn" onclick="openModal()">
            + Tambah Agenda
        </button>

    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            Periksa kembali data yang dimasukkan.

            <ul style="margin:10px 0 0 20px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Agenda</th>
                    <th>Kategori</th>
                    <th>Deadline</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($agendas as $agenda)

                    <tr>

                        <td>{{ $agendas->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $agenda->judul }}</strong>
                        </td>

                        <td>{{ $agenda->kategori }}</td>

                        <td>
                            {{ $agenda->deadline ? $agenda->deadline->format('d-m-Y') : '-' }}
                        </td>

                        <td>{{ $agenda->prioritas }}</td>

                        <td>
                            <span class="badge">
                                {{ $agenda->status }}
                            </span>
                        </td>

                        <td style="white-space:nowrap">

                            <button type="button"
                                    class="btn btn-edit"
                                    onclick="editAgenda(this)"
                                    data-id="{{ $agenda->id }}"
                                    data-judul="{{ $agenda->judul }}"
                                    data-deskripsi="{{ $agenda->deskripsi }}"
                                    data-kategori="{{ $agenda->kategori }}"
                                    data-tanggal="{{ $agenda->tanggal_mulai ? $agenda->tanggal_mulai->format('Y-m-d') : '' }}"
                                    data-deadline="{{ $agenda->deadline ? $agenda->deadline->format('Y-m-d') : '' }}"
                                    data-prioritas="{{ $agenda->prioritas }}"
                                    data-status="{{ $agenda->status }}"
                                    data-catatan="{{ $agenda->catatan }}">
                                Edit
                            </button>

                            @if($agenda->status != 'Selesai')
                                <form action="{{ route('agenda.selesai', $agenda->id) }}"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="return confirm('Tandai agenda ini sebagai selesai?')">

                                    @csrf

                                    <button type="submit"
                                            class="btn"
                                            style="background:#16a34a">
                                        Selesaikan
                                    </button>

                                </form>
                            @endif

                            <button type="button"
                                    class="btn btn-delete"
                                    onclick="deleteAgenda(this)"
                                    data-id="{{ $agenda->id }}"
                                    data-judul="{{ $agenda->judul }}">
                                Hapus
                            </button>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            style="text-align:center;padding:30px;color:#64748b">
                            Belum ada agenda kerja.
                            Silakan tambah agenda baru.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:20px">
        {{ $agendas->links() }}
    </div>

</div>


<!-- POPUP TAMBAH AGENDA -->

<div class="modal-overlay" id="agendaModal">

    <div class="modal-box">

        <div class="modal-header">

            <div>
                <h2>Tambah Agenda Baru</h2>

                <p style="font-size:13px;color:#64748b;margin-top:5px">
                    OPS SMA PLUS AL-AQSHA
                </p>
            </div>

            <button type="button"
                    class="close-modal"
                    onclick="closeModal()">
                &times;
            </button>

        </div>

        <form action="{{ route('agenda.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label>Judul Agenda *</label>

                <input type="text"
                       name="judul"
                       value="{{ old('judul') }}"
                       placeholder="Contoh: Validasi Data Dapodik"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi Agenda</label>

                <textarea name="deskripsi"
                          rows="3"
                          placeholder="Jelaskan kegiatan yang akan dilakukan">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label>Kategori *</label>

                <select name="kategori" required>

                    <option value="">-- Pilih Kategori --</option>

                    @foreach(['Harian','Mingguan','Bulanan','Semester','Tahunan','Program Nasional','Lainnya'] as $kategori)

                        <option value="{{ $kategori }}"
                            @selected(old('kategori') == $kategori)>
                            {{ $kategori }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Tanggal Mulai</label>

                    <input type="date"
                           name="tanggal_mulai"
                           value="{{ old('tanggal_mulai') }}">
                </div>

                <div class="form-group">
                    <label>Deadline</label>

                    <input type="date"
                           name="deadline"
                           value="{{ old('deadline') }}">
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Prioritas *</label>

                    <select name="prioritas" required>

                        @foreach(['Rendah','Sedang','Tinggi','Urgent'] as $prioritas)

                            <option value="{{ $prioritas }}"
                                @selected(old('prioritas', 'Sedang') == $prioritas)>
                                {{ $prioritas }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <label>Status *</label>

                    <select name="status" required>

                        @foreach(['Belum Dikerjakan','Sedang Dikerjakan','Selesai'] as $status)

                            <option value="{{ $status }}"
                                @selected(old('status', 'Belum Dikerjakan') == $status)>
                                {{ $status }}
                            </option>

                        @endforeach

                    </select>
                </div>

            </div>

            <div class="form-group">
                <label>Catatan</label>

                <textarea name="catatan"
                          rows="3"
                          placeholder="Catatan tambahan">{{ old('catatan') }}</textarea>
            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-cancel"
                        onclick="closeModal()">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Simpan Agenda
                </button>

            </div>

        </form>

    </div>

</div>


<!-- POPUP EDIT AGENDA -->

<div class="modal-overlay" id="editModal">

    <div class="modal-box">

        <div class="modal-header">

            <div>
                <h2>Edit Agenda</h2>

                <p style="font-size:13px;color:#64748b;margin-top:5px">
                    Perbarui informasi agenda kerja
                </p>
            </div>

            <button type="button"
                    class="close-modal"
                    onclick="closeEditModal()">
                &times;
            </button>

        </div>

        <form id="editAgendaForm" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul Agenda *</label>

                <input type="text"
                       id="edit_judul"
                       name="judul"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi Agenda</label>

                <textarea id="edit_deskripsi"
                          name="deskripsi"
                          rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Kategori *</label>

                <select id="edit_kategori" name="kategori" required>

                    @foreach(['Harian','Mingguan','Bulanan','Semester','Tahunan','Program Nasional','Lainnya'] as $kategori)

                        <option value="{{ $kategori }}">
                            {{ $kategori }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Tanggal Mulai</label>

                    <input type="date"
                           id="edit_tanggal"
                           name="tanggal_mulai">
                </div>

                <div class="form-group">
                    <label>Deadline</label>

                    <input type="date"
                           id="edit_deadline"
                           name="deadline">
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Prioritas *</label>

                    <select id="edit_prioritas" name="prioritas" required>

                        @foreach(['Rendah','Sedang','Tinggi','Urgent'] as $prioritas)

                            <option value="{{ $prioritas }}">
                                {{ $prioritas }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <label>Status *</label>

                    <select id="edit_status" name="status" required>

                        @foreach(['Belum Dikerjakan','Sedang Dikerjakan','Selesai'] as $status)

                            <option value="{{ $status }}">
                                {{ $status }}
                            </option>

                        @endforeach

                    </select>
                </div>

            </div>

            <div class="form-group">
                <label>Catatan</label>

                <textarea id="edit_catatan"
                          name="catatan"
                          rows="3"></textarea>
            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-cancel"
                        onclick="closeEditModal()">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>


<!-- POPUP HAPUS AGENDA -->

<div class="modal-overlay" id="deleteModal">

    <div class="modal-box" style="max-width:450px">

        <div class="modal-header">

            <h2 style="color:#dc2626">Hapus Agenda</h2>

            <button type="button"
                    class="close-modal"
                    onclick="closeDeleteModal()">
                &times;
            </button>

        </div>

        <p style="font-size:14px;color:#475569;margin-bottom:15px">
            Apakah Anda yakin ingin menghapus agenda berikut?
        </p>

        <div style="background:#fef2f2;padding:15px;border-radius:8px;margin-bottom:20px">

            <strong id="deleteAgendaTitle" style="color:#991b1b"></strong>

        </div>

        <p style="font-size:12px;color:#64748b">
            Data yang telah dihapus tidak dapat ditampilkan kembali.
        </p>

        <form id="deleteAgendaForm" method="POST">

            @csrf
            @method('DELETE')

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-cancel"
                        onclick="closeDeleteModal()">
                    Batal
                </button>

                <button type="submit" class="btn btn-delete">
                    Ya, Hapus Agenda
                </button>

            </div>

        </form>

    </div>

</div>


<script>

    // POPUP TAMBAH

    function openModal() {
        document.getElementById('agendaModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('agendaModal').classList.remove('show');
    }


    // POPUP EDIT

    function editAgenda(button) {

        const id = button.dataset.id;

        document.getElementById('editAgendaForm').action =
            "{{ url('/agenda') }}/" + id;

        document.getElementById('edit_judul').value =
            button.dataset.judul;

        document.getElementById('edit_deskripsi').value =
            button.dataset.deskripsi || '';

        document.getElementById('edit_kategori').value =
            button.dataset.kategori;

        document.getElementById('edit_tanggal').value =
            button.dataset.tanggal || '';

        document.getElementById('edit_deadline').value =
            button.dataset.deadline || '';

        document.getElementById('edit_prioritas').value =
            button.dataset.prioritas;

        document.getElementById('edit_status').value =
            button.dataset.status;

        document.getElementById('edit_catatan').value =
            button.dataset.catatan || '';

        document.getElementById('editModal').classList.add('show');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.remove('show');
    }


    // POPUP HAPUS

    function deleteAgenda(button) {

        const id = button.dataset.id;
        const judul = button.dataset.judul;

        document.getElementById('deleteAgendaForm').action =
            "{{ url('/agenda') }}/" + id;

        document.getElementById('deleteAgendaTitle').textContent =
            judul;

        document.getElementById('deleteModal').classList.add('show');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('show');
    }


    // TUTUP POPUP KLIK DI LUAR

    document.querySelectorAll('.modal-overlay').forEach(function(modal) {

        modal.addEventListener('click', function(e) {

            if (e.target === modal) {
                modal.classList.remove('show');
            }

        });

    });


    // TUTUP POPUP DENGAN ESCAPE

    document.addEventListener('keydown', function(e) {

        if (e.key === 'Escape') {

            document.querySelectorAll('.modal-overlay').forEach(function(modal) {
                modal.classList.remove('show');
            });

        }

    });


    // BUKA POPUP TAMBAH KEMBALI JIKA VALIDASI GAGAL

    @if($errors->any())
        openModal();
    @endif

</script>

@endsection
