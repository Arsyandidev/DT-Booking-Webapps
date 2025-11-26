@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between">
    <div>
        <h4 class="py-2 mb-0">Jenis Layanan</h4>
        <p>Kelola jenis layanan Dua Transisi</p>
    </div>
    <div>
        <button class="btn btn-sm btn-primary py-2 action-add">
            <i class="menu-icon tf-icons ri-add-line"></i>
            Tambah Layanan
        </button>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div id="space-service-content"></div>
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
        function loadServiceCard() {
            $.ajax({
                url: "{{ route('dashboard.service.list') }}",
                type: 'GET',
                dataType: 'html',
                success: function(html) {
                    $('#space-service-content').html(html);
                },
                error: function(xhr) {
                    console.error('Error loading service table:', xhr);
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
            loadServiceCard()
            $('.action-add').on('click', function() {
                var url = "{{ route('dashboard.service.add') }}";
                loadModal(url);
            });

            $('body').on('click', '.action-edit', function() {
                var id = $(this).data('id');
                var url = "{{ route('dashboard.service.add') }}";
                loadModal(url, id);
            });

            $('body').on('submit', '#serviceForm', function(e) {
                e.preventDefault();
                var form = $('#serviceForm')[0];
                var formData = new FormData(form);

                $.ajax({
                    url: "{{ route('dashboard.service.store') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    enctype: 'multipart/form-data',
                    dataType: "json",
                    success: function(json) {
                        if (json.status === 200) {
                            $('#addModal').modal('hide');
                            loadServiceCard()
                            toast(json.message, 'success')
                        } else {
                            toast(json.message, 'danger')
                        }
                    },
                    error: function() {
                        showNotification('Failed to add user.', 'danger');
                    }
                })
            });

            $('body').on('click', '.action-delete', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Hapus Service ini?',
                    text: "Service yang dihapus tidak dapat dikembalikan ",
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
                            url: "{{ route('dashboard.service.destroy') }}",
                            method: 'POST',
                            data: {
                                id: id,
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
                            success: function(json) {
                                loadServiceCard()
                                toast(json.message, 'success')
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
