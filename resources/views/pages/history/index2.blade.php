@pushOnce('custom-style')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pages/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/extensions/sweetalert2/sweetalert2.min.css') }}">
@endPushOnce

@extends('layouts.default', ['title' => 'Laporan Presensi Siswa', 'cardTitle' => ''])
@section('card-title')
    <div class="card-header d-flex justify-content-between">
        <h4 class="card-title">
            @if($selectedStudent)
                Laporan Presensi - {{ $selectedStudent->name }} ({{ $selectedStudent->nipd }})
            @else
                Laporan Presensi Siswa
            @endif
        </h4>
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
    <!-- Student Filter -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" action="{{ route('history2.index') }}" id="studentFilterForm">
                <div class="input-group">
                    <select name="student_id" class="form-select" id="studentSelect">
                        <option value="">Pilih Siswa...</option>
                        @foreach($students as $student)
                            <option value="{{ $student->nipd }}"
                                {{ request('student_id') == $student->nipd ? 'selected' : '' }}>
                                {{ $student->name }} - {{ $student->nipd }}
                                ({{ $student->classroom->class_name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @if(request('student_id'))
                        <a href="{{ route('history2.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if($data->count() > 0)
        <table class="table" id="table1">
            <thead>
            <tr>
                <th>#</th>
                <th>TANGGAL</th>
                @if(!$selectedStudent)
                    <th>NIPD</th>
                    <th>NAMA</th>
                    <th>KELAS</th>
                @endif
                <th>STATUS</th>
                <th>CATATAN</th>
                <th>AKSI</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->absence_date)->format('d/m/Y') }}</td>
                    @if(!$selectedStudent)
                        <td>{{ $item->nipd }}</td>
                        <td>{{ $item->student->name }}</td>
                        <td>{{ $item->student->classroom->class_name ?? '-' }}</td>
                    @endif
                    <td>
                        @if($item->absence_type == 'hadir')
                            <span class="badge bg-success">Hadir</span>
                        @elseif($item->absence_type == 'izin')
                            <span class="badge bg-primary">Izin</span>
                        @elseif($item->absence_type == 'sakit')
                            <span class="badge bg-warning">Sakit</span>
                        @elseif($item->absence_type == 'alfa')
                            <span class="badge bg-danger">Alfa</span>
                        @endif
                    </td>
                    <td>{{ $item->absence_note ?? '-' }}</td>
                    <td>
                        <button data-id="{{ $item->id }}" class="showButton btn btn-sm btn-outline-info me-1"
                                data-bs-toggle="modal" data-bs-target="#showModal">Show
                        </button>
                        <button data-id="{{ $item->id }}" class="editButton btn btn-sm btn-outline-success"
                                data-bs-toggle="modal" data-bs-target="#editModal">Edit
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info text-center">
            @if($selectedStudent)
                Tidak ada data absensi untuk siswa {{ $selectedStudent->name }}.
            @else
                Silakan pilih siswa untuk melihat data absensi.
            @endif
        </div>
    @endif

    @if($selectedStudent)

        <!-- Absence Summary (Tabel) -->
        <div class="row mb-4 mt-10">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <td>Total hadir</td>
                        <td>{{ $totals['hadir'] }}</td>
                    </tr>
                    <tr>
                        <td>Total sakit</td>
                        <td>{{ $totals['sakit'] }}</td>
                    </tr>
                    <tr>
                        <td>Total izin</td>
                        <td>{{ $totals['izin'] }}</td>
                    </tr>
                    <tr>
                        <td>Total tanpa keterangan</td>
                        <td>{{ $totals['alfa'] }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

    @endif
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
                            <option value="hadir">Hadir</option>
                            <option value="sakit">Sakit</option>
                            <option value="izin">Izin</option>
                            <option value="alfa">Alfa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="absence_note" class="form-label">Catatan</label>
                        <textarea class="form-control" id="absence_note" name="absence_note" rows="3"
                                  placeholder="Masukkan catatan (opsional)"></textarea>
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

        $(document).ready(function () {
            // Check if we're filtering by student to determine table structure
            const isFilteringByStudent = {{ $selectedStudent ? 'true' : 'false' }};

            // Get the base URL for history2 index route
            const baseUrl = "{{ route('history2.index') }}";

            console.log('Base URL:', baseUrl);
            console.log('jQuery loaded:', typeof $ !== 'undefined');

            // Wait for DataTables to be fully initialized before setting up our event handlers
            setTimeout(function () {
                // Remove any existing event handlers first
                $('#studentSelect').off('change.studentFilter');

                // Handle student dropdown change with namespace
                $('#studentSelect').on('change.studentFilter', function (e) {
                    e.preventDefault();
                    console.log('Dropdown changed!');

                    // Try multiple ways to get the selected value
                    const selectedValue1 = $(this).val();
                    const selectedValue2 = this.value;
                    const selectedValue3 = $(this).find(':selected').val();
                    const selectedValue4 = document.getElementById('studentSelect').value;

                    // Use the first non-null value
                    const selectedValue = selectedValue1 || selectedValue2 || selectedValue3 || selectedValue4;

                    console.log({
                        val: $(this).val(),
                        thisValue: this.value,
                        selectedVal: $(this).find(':selected').val(),
                        domVal: document.getElementById('studentSelect').value
                    });


                    if (selectedValue && selectedValue !== '' && selectedValue !== 'null' && selectedValue !== 'undefined') {
                        console.log('Redirecting to:', baseUrl + "?student_id=" + selectedValue);
                        // Redirect to the same page with the selected student_id
                        window.location.href = baseUrl + "?student_id=" + selectedValue;
                    } else {
                        console.log('Redirecting to base URL:', baseUrl);
                        // Redirect to the page without any filter
                        window.location.href = baseUrl;
                    }
                });
            }, 500); // Wait 500ms for DataTables to initialize

            // Show Modal functionality
            $('.showButton').click(function () {
                const absenceId = $(this).data('id');
                const row = $(this).closest('tr');

                // Extract data from the table row based on table structure
                let absenceDate, nipd, studentName, classroom, absenceType;

                if (isFilteringByStudent) {
                    // When filtering by student: #, TANGGAL, STATUS, CATATAN, AKSI
                    absenceDate = row.find('td:eq(1)').text();
                    absenceType = row.find('td:eq(2)').text().trim();
                    nipd = '{{ $selectedStudent->nipd ?? "" }}';
                    studentName = '{{ $selectedStudent->name ?? "" }}';
                    classroom = '{{ $selectedStudent->classroom->class_name ?? "-" }}';
                } else {
                    // When showing all: #, TANGGAL, NIPD, NAMA, KELAS, STATUS, CATATAN, AKSI
                    absenceDate = row.find('td:eq(1)').text();
                    nipd = row.find('td:eq(2)').text();
                    studentName = row.find('td:eq(3)').text();
                    classroom = row.find('td:eq(4)').text();
                    absenceType = row.find('td:eq(5)').text().trim();
                }

                // Populate show modal
                $('#show-absence-date').text(absenceDate);
                $('#show-nipd').text(nipd);
                $('#show-student-name').text(studentName);
                $('#show-classroom').text(classroom);

                // Set absence type with badge styling
                const typeElement = $('#show-absence-type');
                typeElement.text(absenceType);
                typeElement.removeClass('bg-success bg-warning bg-danger bg-primary');

                if (absenceType === 'Hadir') {
                    typeElement.addClass('bg-success');
                } else if (absenceType === 'Sakit') {
                    typeElement.addClass('bg-warning');
                } else if (absenceType === 'Izin') {
                    typeElement.addClass('bg-primary');
                } else if (absenceType === 'Alfa') {
                    typeElement.addClass('bg-danger');
                }

                // Fetch additional data (absence_note) via AJAX
                $.ajax({
                    url: `/history2/${absenceId}`,
                    type: 'GET',
                    success: function (response) {
                        $('#show-absence-note').text(response.absence_note || 'Tidak ada catatan');
                    },
                    error: function () {
                        $('#show-absence-note').text('Gagal memuat catatan');
                    }
                });
            });

            // Edit Modal functionality
            $('.editButton').click(function () {
                const absenceId = $(this).data('id');
                const row = $(this).closest('tr');

                // Extract data from the table row based on table structure
                let absenceDate, nipd, studentName, classroom;

                if (isFilteringByStudent) {
                    // When filtering by student: #, TANGGAL, STATUS, CATATAN, AKSI
                    absenceDate = row.find('td:eq(1)').text();
                    nipd = '{{ $selectedStudent->nipd ?? "" }}';
                    studentName = '{{ $selectedStudent->name ?? "" }}';
                    classroom = '{{ $selectedStudent->classroom->class_name ?? "-" }}';
                } else {
                    // When showing all: #, TANGGAL, NIPD, NAMA, KELAS, STATUS, CATATAN, AKSI
                    absenceDate = row.find('td:eq(1)').text();
                    nipd = row.find('td:eq(2)').text();
                    studentName = row.find('td:eq(3)').text();
                    classroom = row.find('td:eq(4)').text();
                }

                // Populate edit modal display fields
                $('#edit-absence-date-display').text(absenceDate);
                $('#edit-nipd-display').text(nipd);
                $('#edit-student-name-display').text(studentName);
                $('#edit-classroom-display').text(classroom);

                // Set form action
                $('#editForm').attr('action', `/history2/${absenceId}`);

                // Fetch current data and populate form
                $.ajax({
                    url: `/history2/${absenceId}`,
                    type: 'GET',
                    success: function (response) {
                        $('#absence_type').val(response.absence_type);
                        $('#absence_note').val(response.absence_note || '');
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Gagal memuat data absensi'
                        });
                    }
                });
            });

            // Handle form submission
            $('#editForm').submit(function (e) {
                e.preventDefault();

                const formData = $(this).serialize();
                const actionUrl = $(this).attr('action');

                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        $('#editModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Data absensi berhasil diperbarui'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function (xhr) {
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
