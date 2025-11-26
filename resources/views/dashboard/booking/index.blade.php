@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between">
    <div>
        <h4 class="py-2 mb-0">Booking</h4>
        <p>Kelola booking Dua Transisi</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="table-responsive">
            <div id="space-booking-content"></div>
        </div>
    </div>
</div>

<div id="load-modal"></div>
@endsection

@push('css')
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet" />
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css" rel="stylesheet" />
@endpush

@push('js')
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.js"></script>
    <script>
        function loadBookingTable() {
            $.ajax({
                url: "{{ route('dashboard.booking.list') }}",
                type: 'GET',
                dataType: 'html',
                success: function(html) {
                    $('#space-booking-content').html(html);
                },
                error: function(xhr) {
                    console.error('Error loading booking table:', xhr);
                }
            });
        }

        function updateProcessStatus(processId, status) {
            $.ajax({
                url: "{{ route('dashboard.booking.process-update') }}",
                type: 'POST',
                data: {
                    process_id: processId,
                    status: status,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    loadBookingTable();
                },
                error: function(xhr) {
                    console.error('Error updating process status:', xhr);
                }
            });
        }

        $(document).ready(function() {
            loadBookingTable();

            $('body').on('click', '.action-not-set', function() {
                var processId = $(this).data('process-id');
                updateProcessStatus(processId, 0);
            });

            $('body').on('click', '.action-editing', function() {
                var processId = $(this).data('process-id');
                updateProcessStatus(processId, 1);
            });

            $('body').on('click', '.action-finish', function() {
                var processId = $(this).data('process-id');
                updateProcessStatus(processId, 2);
            });

            // Handler untuk submit link Google Drive
            $('body').on('submit', '.form-insert-link', function(e) {
                e.preventDefault();
                var form = $(this);
                var bookingId = form.data('id');
                var link = form.find('input[name="link"]').val();
                $.ajax({
                    url: "{{ route('dashboard.booking.insert-link') }}",
                    type: 'POST',
                    data: {
                        id: bookingId,
                        link: link,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        loadBookingTable();
                    },
                    error: function(xhr) {
                        alert('Gagal menyimpan link.');
                    }
                });
            });
        });
    </script>
@endpush
