@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between">
    <div>
        <h4 class="py-2 mb-0">Permintaan Booking</h4>
        <p>Kelola permintaan booking dari Landing Page</p>
    </div>
    <div>
        <button class="btn btn-sm btn-primary py-2 action-add waves-effect waves-light">
            <i class="menu-icon tf-icons ri-add-line"></i>
            Tambah Booking
        </button>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="table-responsive">
            <div id="space-booking-request-content"></div>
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
        function loadBookingRequestTable() {
            $.ajax({
                url: "{{ route('dashboard.booking-request.list') }}",
                type: 'GET',
                dataType: 'html',
                success: function(html) {
                    $('#space-booking-request-content').html(html);
                },
                error: function(xhr) {
                    console.error('Error loading booking table:', xhr);
                }
            });
        }

        function loadModal(url, id = null) {
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    id: id
                },
                dataType: 'html',
                success: function(html) {
                    $('#load-modal').html(html);
                },
                error: function(xhr) {
                    console.error('Error loading modal:', xhr);
                }
            });
        }

        $(document).ready(function() {
            loadBookingRequestTable()

            $('.action-add').on('click', function() {
                var url = "{{ route('dashboard.booking-request.add') }}";
                loadModal(url);
            });

            $('body').on('click', '.action-edit', function() {
                var id = $(this).data('id');
                var url = "{{ route('dashboard.booking-request.add') }}";
                loadModal(url, id);
            });

            $('body').on('click', '.action-delete', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Hapus Permintaan Booking ini?',
                    text: "Permintaan yang dihapus tidak dapat dikembalikan ",
                    icon: 'warning',
                    showCancelButton: true,
                    reverseButtons: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                    customClass: {
                        confirmButton: 'btn btn-primary me-1',
                        cancelButton: 'btn btn-label-secondary'
                    },
                    buttonsStyling: false
                }).then(function(result) {
                    if (result.value) {
                        $.ajax({
                            url: "{{ route('dashboard.booking-request.destroy') }}",
                            method: 'POST',
                            data: {
                                id: id,
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
                            success: function(json) {
                                loadBookingRequestTable()
                                toast(json.message, 'success')
                            }
                        });
                    }
                });
            });

            $('body').on('submit', '#bookingForm', function(e) {
                e.preventDefault();
                var form = $('#bookingForm')[0];
                var formData = new FormData(form);

                $.ajax({
                    url: "{{ route('dashboard.booking-request.store') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(json) {
                        if (json.status === 200) {
                            $('#addModal').modal('hide');
                            toast(json.message, 'success')
                        } else {
                            toast(json.message, 'danger')
                        }
                        loadBookingRequestTable();
                    },
                    error: function(xhr) {
                        toast(xhr.responseJSON.message, 'danger')
                    }
                })
            });

            $('body').on('submit', '#approveForm', function(e) {
                e.preventDefault();
                var form = $('#approveForm')[0];
                var formData = new FormData(form);

                Swal.fire({
                    title: 'Setujui Permintaan ini?',
                    text: "Anda akan menyetujui permintaan booking ini.",
                    icon: 'warning',
                    showCancelButton: true,
                    reverseButtons: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Setujui',
                    cancelButtonText: 'Batal',
                    customClass: {
                        confirmButton: 'btn btn-primary me-1',
                        cancelButton: 'btn btn-label-secondary'
                    },
                    buttonsStyling: false
                }).then(function(result) {
                    if (result.value) {
                        $.ajax({
                            url: "{{ route('dashboard.booking-request.approve_store') }}",
                            method: "POST",
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: "json",
                            success: function(json) {
                                if (json.status === 200) {
                                    $('#addModal').modal('hide');
                                    toast(json.message, 'success')
                                    loadBookingRequestTable();
                                } else {
                                    toast(json.message, 'danger')
                                }
                            },
                            error: function() {
                                toast(json.message, 'danger')
                            }
                        })
                    }
                });
            });

            $('body').on('click', '.action-decline', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Tolak Permintaan ini?',
                    text: "Anda akan menolak permintaan booking ini.",
                    icon: 'warning',
                    showCancelButton: true,
                    reverseButtons: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Tolak',
                    cancelButtonText: 'Batal',
                    customClass: {
                        confirmButton: 'btn btn-primary me-1',
                        cancelButton: 'btn btn-label-secondary'
                    },
                    buttonsStyling: false
                }).then(function(result) {
                    if (result.value) {
                        $.ajax({
                            url: "{{ route('dashboard.booking-request.decline') }}",
                            method: 'POST',
                            data: {
                                id: id,
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
                            success: function(json) {
                                loadBookingRequestTable();
                                toast(json.message, 'success')
                            }
                        });
                    }
                });
            });
        })

        $('body').on('click', '.action-whatsapp', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $.ajax({
                url: "{{ route('dashboard.booking-request.whatsapp', ':id') }}".replace(':id', id),
                method: 'GET',
                dataType: 'json',
                success: function(json) {
                    window.open(json.whatsapp_url, '_blank');
                }
            });
        });
    </script>
@endpush
