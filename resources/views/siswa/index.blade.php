@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Dashboard Data Siswa')

@section('content')

<div class="row mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-1">Total Siswa</p>
                    <h3 id="totalSiswa">{{ $totalSiswa }}</h3>
                </div>

                <i class="bi bi-people-fill text-primary fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Status Sistem</p>
            <h3 class="text-success">Aktif</h3>
        </div>
    </div>

</div>

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>
            <h4>Data Siswa</h4>
            <p class="text-muted mb-0">
                Kelola seluruh informasi siswa.
            </p>
        </div>

        <button class="btn btn-primary" id="btnTambah">
            <i class="bi bi-plus-circle"></i>
            Tambah Siswa
        </button>

    </div>

    <div class="table-responsive">

        <table id="tabelSiswa"
               class="table table-striped table-bordered align-middle w-100">

            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>

        </table>

    </div>

</div>

<!-- MODAL TAMBAH / EDIT -->

<div class="modal fade" id="modalSiswa" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">
                    Tambah Siswa
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <form id="formSiswa">

                <div class="modal-body">

                    <input type="hidden" id="siswa_id">

                    <div class="mb-3">
                        <label class="form-label">NIS</label>
                        <input type="text" name="nis"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" name="nama"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas"
                               class="form-control"
                               placeholder="Contoh: XII RPL 1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan" class="form-select" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                            <option value="Multimedia">Multimedia</option>
                            <option value="Akuntansi">Akuntansi</option>
                            <option value="Bisnis Digital">Bisnis Digital</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control">
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            id="btnSimpan">
                        Simpan Data
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
$(document).ready(function () {

    let modal = new bootstrap.Modal(
        document.getElementById('modalSiswa')
    );

    let table = $('#tabelSiswa').DataTable({

        processing: true,
        serverSide: true,

        ajax: "{{ route('siswa.data') }}",

        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'nis', name: 'nis'},
            {data: 'nama', name: 'nama'},
            {data: 'kelas', name: 'kelas'},
            {data: 'jurusan', name: 'jurusan'},
            {data: 'email', name: 'email'},
            {data: 'aksi', name: 'aksi', orderable: false, searchable: false}
        ],

        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            zeroRecords: "Data tidak ditemukan",
            emptyTable: "Belum ada data siswa",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }

    });

    function refreshData() {
        table.ajax.reload(null, false);

        $.get("{{ route('siswa.data') }}", {
            draw: 1,
            start: 0,
            length: 1
        }, function(response) {
            $('#totalSiswa').text(response.recordsTotal);
        });
    }

    function resetForm() {
        $('#formSiswa')[0].reset();
        $('#siswa_id').val('');
        $('.form-control, .form-select').removeClass('is-invalid');
        $('.invalid-feedback').remove();
    }

    // TAMBAH SISWA

    $('#btnTambah').click(function () {

        resetForm();

        $('#judulModal').text('Tambah Siswa');
        $('#btnSimpan').text('Simpan Data');

        modal.show();

    });

    // SIMPAN DAN UPDATE

    $('#formSiswa').submit(function (e) {

        e.preventDefault();

        let id = $('#siswa_id').val();

        let url = id
            ? `/siswa/${id}`
            : "{{ route('siswa.store') }}";

        let method = id ? 'PUT' : 'POST';

        let formData = $(this).serialize();

        $.ajax({

            url: url,
            type: method,
            data: formData,

            success: function (response) {

                modal.hide();

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 1800,
                    showConfirmButton: false
                });

                refreshData();

            },

            error: function (xhr) {

                $('.form-control, .form-select').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                if (xhr.status === 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {

                        let input = $('[name="' + key + '"]');

                        input.addClass('is-invalid');

                        input.after(
                            '<div class="invalid-feedback">' +
                            value[0] +
                            '</div>'
                        );

                    });

                } else {

                    Swal.fire(
                        'Gagal!',
                        'Terjadi kesalahan pada server.',
                        'error'
                    );

                }

            }

        });

    });

    // EDIT SISWA

    $('#tabelSiswa').on('click', '.btn-edit', function () {

        let id = $(this).data('id');

        resetForm();

        $.get(`/siswa/${id}`, function (data) {

            $('#siswa_id').val(data.id);

            $('[name="nis"]').val(data.nis);
            $('[name="nama"]').val(data.nama);
            $('[name="kelas"]').val(data.kelas);
            $('[name="jurusan"]').val(data.jurusan);
            $('[name="email"]').val(data.email);

            $('#judulModal').text('Edit Data Siswa');
            $('#btnSimpan').text('Update Data');

            modal.show();

        });

    });

    // HAPUS SISWA

    $('#tabelSiswa').on('click', '.btn-delete', function () {

        let id = $(this).data('id');

        Swal.fire({

            title: 'Hapus Data?',
            text: 'Data siswa yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    url: `/siswa/${id}`,
                    type: 'DELETE',

                    success: function (response) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1800,
                            showConfirmButton: false
                        });

                        refreshData();

                    },

                    error: function () {

                        Swal.fire(
                            'Gagal!',
                            'Data tidak dapat dihapus.',
                            'error'
                        );

                    }

                });

            }

        });

    });

});
</script>

@endpush
