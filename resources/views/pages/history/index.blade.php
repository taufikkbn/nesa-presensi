@pushOnce('custom-style')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pages/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/sweetalert2/sweetalert2.min.css') }}">
@endPushOnce

@extends('layouts.default', ['title' => 'Laporan Presensi', 'cardTitle' => ''])
@section('card-title')
    <div class="card-header d-flex justify-content-between">
        <h4 class="card-title">Laporan Presensi Hari Ini</h4>
    </div>
@endsection
@php
    $sessionMsg = \Session::get('successMsg') ?? \Session::get('errorMsg');
@endphp

@if ($sessionMsg)
    @section('alert-section')
        <div class="alert alert-{{ \Session::has('successMsg') ? 'success' : 'danger' }} alert-dismissible fade show"
             role="alert">
            {{ $sessionMsg }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endsection
@endif
@section('content')

    <table class="table" id="table1">
        <thead>
        <tr>
            <th>#</th>
            <th>TANGGAL</th>
            <th>NIPD</th>
            <th>NAMA</th>
            <th>KELAS</th>
            <th>STATUS</th>
            <th>AKSI</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->absence_date }}</td>
                <td>{{ $item->nipd }}</td>
                <td>{{ $item->student->name }}</td>
                <td>{{ $item->student->classroom->class_name ?? '-' }}</td>
                <td>{{ $item->absence_type }}</td>
                <td>
                    <button data-id="{{ $item->id }}" class="showButton btn btn-sm btn-outline-info me-1"
                            data-bs-toggle="modal" data-bs-target="#showModal">Show</button>
                    <button data-id="{{ $item->id }}" class="editButton btn btn-sm btn-outline-success"
                            data-bs-toggle="modal" data-bs-target="#editModal">Edit</button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection

<!-- Show Modal -->
<div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="showModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="showModalLabel">Detail Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label"><strong>Tanggal:</strong></label>
                    <div class="col-sm-8">
                        <span id="show-absence-date"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label"><strong>NIPD:</strong></label>
                    <div class="col-sm-8">
                        <span id="show-nipd"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label"><strong>Nama:</strong></label>
                    <div class="col-sm-8">
                        <span id="show-student-name"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label"><strong>Kelas:</strong></label>
                    <div class="col-sm-8">
                        <span id="show-classroom"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label"><strong>Status:</strong></label>
                    <div class="col-sm-8">
                        <span id="show-absence-type" class="badge"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label"><strong>Catatan:</strong></label>
                    <div class="col-sm-8">
                        <span id="show-absence-note"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label"><strong>Tanggal:</strong></label>
                        <div class="col-sm-8">
                            <span id="edit-absence-date-display"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label"><strong>NIPD:</strong></label>
                        <div class="col-sm-8">
                            <span id="edit-nipd-display"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label"><strong>Nama:</strong></label>
                        <div class="col-sm-8">
                            <span id="edit-student-name-display"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label"><strong>Kelas:</strong></label>
                        <div class="col-sm-8">
                            <span id="edit-classroom-display"></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="absence_type" class="form-label">Status Absensi</label>
                        <select class="form-select" id="absence_type" name="absence_type" required>
                            <option value="">Pilih Status</option>
                            <option value="sakit">Sakit</option>
                            <option value="izin">Izin</option>
                            <option value="izin">Hadir</option>
                            <option value="alfa">Alfa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="absence_note" class="form-label">Catatan</label>
                        <textarea class="form-control" id="absence_note" name="absence_note" rows="3" placeholder="Masukkan catatan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@pushOnce('custom-script')
    <script src="{{ asset('assets/extensions/jquery/jquery.min.js') }}"></script>
    <script src="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.js"></script>
    <script src="{{ asset('assets/js/pages/datatables.js') }}"></script>
    <script src="{{ asset('assets/extensions/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/js/components/delete-dialog.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Show Modal functionality
            $('.showButton').click(function() {
                const absenceId = $(this).data('id');
                const row = $(this).closest('tr');

                // Extract data from the table row
                const absenceDate = row.find('td:eq(1)').text();
                const nipd = row.find('td:eq(2)').text();
                const studentName = row.find('td:eq(3)').text();
                const classroom = row.find('td:eq(4)').text();
                const absenceType = row.find('td:eq(5)').text();

                // Populate show modal
                $('#show-absence-date').text(absenceDate);
                $('#show-nipd').text(nipd);
                $('#show-student-name').text(studentName);
                $('#show-classroom').text(classroom);

                // Set absence type with badge styling
                const typeElement = $('#show-absence-type');
                typeElement.text(absenceType);
                typeElement.removeClass('bg-success bg-warning bg-danger');

                if (absenceType === 'sakit') {
                    typeElement.addClass('bg-warning');
                } else if (absenceType === 'izin') {
                    typeElement.addClass('bg-success');
                } else if (absenceType === 'alfa') {
                    typeElement.addClass('bg-danger');
                }

                // Fetch additional data (absence_note) via AJAX
                $.ajax({
                    url: `/history/${absenceId}`,
                    type: 'GET',
                    success: function(response) {
                        $('#show-absence-note').text(response.absence_note || 'Tidak ada catatan');
                    },
                    error: function() {
                        $('#show-absence-note').text('Gagal memuat catatan');
                    }
                });
            });

            // Edit Modal functionality
            $('.editButton').click(function() {
                const absenceId = $(this).data('id');
                const row = $(this).closest('tr');

                // Extract data from the table row
                const absenceDate = row.find('td:eq(1)').text();
                const nipd = row.find('td:eq(2)').text();
                const studentName = row.find('td:eq(3)').text();
                const classroom = row.find('td:eq(4)').text();
                const absenceType = row.find('td:eq(5)').text();

                // Populate edit modal display fields
                $('#edit-absence-date-display').text(absenceDate);
                $('#edit-nipd-display').text(nipd);
                $('#edit-student-name-display').text(studentName);
                $('#edit-classroom-display').text(classroom);

                // Set form action
                $('#editForm').attr('action', `/history/${absenceId}`);

                // Fetch current data and populate form
                $.ajax({
                    url: `/history/${absenceId}`,
                    type: 'GET',
                    success: function(response) {
                        $('#absence_type').val(response.absence_type);
                        $('#absence_note').val(response.absence_note || '');
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Gagal memuat data absensi'
                        });
                    }
                });
            });

            // Handle form submission
            $('#editForm').submit(function(e) {
                e.preventDefault();

                const formData = $(this).serialize();
                const actionUrl = $(this).attr('action');

                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $('#editModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Data absensi berhasil diperbarui'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Gagal memperbarui data absensi';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage
                        });
                    }
                });
            });
        });
    </script>
@endPushOnce
