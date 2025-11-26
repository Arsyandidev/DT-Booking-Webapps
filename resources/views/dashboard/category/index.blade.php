@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between">
    <div>
        <h4 class="py-2 mb-0">Kategori Layanan</h4>
        <p>Kelola kategori layanan Dua Transisi</p>
    </div>
    <div>
        <button class="btn btn-sm btn-primary py-2 action-add">
            <i class="menu-icon tf-icons ri-add-line"></i>
            Tambah Kategori
        </button>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card" style="box-shadow:none;">
            <div class="card-body p-3">
                <div id="space-category-content"></div>
            </div>
        </div>
    </div>
</div>

<div id="load-modal"></div>

@endsection

@push('js')
    <script>
        function loadCategoryTable() {
            $.ajax({
                url: "{{ route('dashboard.category.list') }}",
                type: 'GET',
                dataType: 'html',
                success: function(html) {
                    $('#space-category-content').html(html);
                },
                error: function(xhr) {
                    console.error('Error loading category table:', xhr);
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
            loadCategoryTable()

            $('.action-add').on('click', function() {
                var url = "{{ route('dashboard.category.add') }}";
                loadModal(url);
            });

            $('body').on('click', '.action-edit', function() {
                var id = $(this).data('id');
                var url = "{{ route('dashboard.category.add') }}";
                loadModal(url, id);
            });

            $('body').on('submit', '#categoryForm', function(e) {
                e.preventDefault();
                var form = $('#categoryForm')[0];
                var formData = new FormData(form);

                $.ajax({
                    url: "{{ route('dashboard.category.store') }}",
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
                        loadCategoryTable();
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
                    title: 'Hapus Layanan ini?',
                    text: "Kategori yang dihapus tidak dapat dikembalikan ",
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
                            url: "{{ route('dashboard.category.destroy') }}",
                            method: 'POST',
                            data: {
                                id: id,
                                _token: '{{ csrf_token() }}'
                            },
                            dataType: 'json',
                            success: function(json) {
                                loadCategoryTable();
                                toast(json.message, 'success')
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
