@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between">
    <div>
        <h4 class="py-2 mb-0">Jam Layanan</h4>
        <p>Kelola Jam layanan Dua Transisi</p>
    </div>
    <div>
        <button class="btn btn-sm btn-primary py-2 action-add">
            <i class="menu-icon tf-icons ri-add-line"></i>
            Tambah Jam Layanan
        </button>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card" style="box-shadow:none;">
            <div class="card-body p-3">
                <div id="space-time-content"></div>
            </div>
        </div>
    </div>
</div>

<div id="load-modal"></div>

@endsection

@push('js')
    <script>
        function loadTimeTable() {
            $.ajax({
                url: "{{ route('dashboard.time.list') }}",
                type: 'GET',
                dataType: 'html',
                success: function(html) {
                    $('#space-time-content').html(html);
                },
                error: function(xhr) {
                    console.error('Error loading time table:', xhr);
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
            loadTimeTable()

            $('.action-add').on('click', function() {
                var url = "{{ route('dashboard.time.add') }}";
                loadModal(url);
            });

            $('body').on('click', '.action-edit', function() {
                var id = $(this).data('id');
                var url = "{{ route('dashboard.time.add') }}";
                loadModal(url, id);
            });

            $('body').on('click', '.action-delete', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Hapus Jam ini?',
                    text: "Jam yang dihapus tidak dapat dikembalikan ",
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
                            url: "{{ route('dashboard.time.destroy') }}",
                            method: 'POST',
                            data: {
                                id: id,
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
                            success: function(json) {
                                loadTimeTable();
                                toast(json.message, 'success')
                            }
                        });
                    }
                });
            });

            $('body').on('submit', '#timeForm', function(e) {
                e.preventDefault();
                var form = $('#timeForm')[0];
                var formData = new FormData(form);

                $.ajax({
                    url: "{{ route('dashboard.time.store') }}",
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
                        loadTimeTable();
                    },
                    error: function() {
                        showNotification('Failed to add user.', 'danger');
                    }
                })
            });
        });
    </script>
@endpush
