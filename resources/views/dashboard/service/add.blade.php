<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">Tambah Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="serviceForm">
                    <input type="hidden" name="id" value="{{ $id ?? '' }}">

                    <div class="mb-3">
                        <label for="select2Basic" class="form-label">Kategori Layanan</label>
                        <select id="select2Basic" name="category_id" class="select2 form-select form-select-sm"
                            data-allow-clear="true">
                            <option>Pilih Kategori</option>
                            @foreach ($categories as $category)
                                @php $selectedCategory = $category->id == ($service->category_id ?? '') ? 'selected' : ''; @endphp
                                <option value="{{ $category->id }}" {{ $selectedCategory }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="smallInput" class="form-label">Nama Layanan</label>
                        <input id="smallInput" class="form-control form-control-sm" name="name" type="text"
                            placeholder="Masukkan Nama Layanan" value="{{ $service->name ?? '' }}" />
                    </div>

                    <div class="mb-3">
                        <label for="smallInput" class="form-label">Deskripsi</label>
                        <textarea id="smallInput" class="form-control form-control-sm" name="desc" placeholder="Masukkan Deskripsi Layanan">{{ $service->desc ?? '' }}</textarea>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">List Layanan</label>
                        @php
                            $feature_uniq = \App\Models\DTLandingPackageFeature::where('package_id', $service->id ?? '')->where('deleted', 0)->get();
                        @endphp
                        @if ($feature_uniq->count() > 0)
                            <div id="feature-list">
                                @foreach($feature_uniq as $feature)
                                    <div class="input-group mb-2 feature-item">
                                        <span class="input-group-text bg-white"><i class="ri-check-line"></i></span>
                                        <input type="text" name="features[]" class="form-control form-control-sm"
                                            placeholder="Daftar layanan" value="{{ $feature->name }}" />
                                        <button type="button" class="btn btn-outline-danger btn-remove-feature" tabindex="-1" data-id="{{ $feature->id }}"><i class="ri-delete-bin-line"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        @else
                        <div id="feature-list">
                            <div class="input-group mb-2 feature-item">
                                <span class="input-group-text bg-white"><i class="ri-check-line"></i></span>
                                <input type="text" name="features[]" class="form-control form-control-sm"
                                    placeholder="Daftar layanan" />
                                <button type="button" class="btn btn-outline-danger btn-remove-feature"
                                    tabindex="-1"><i class="ri-delete-bin-line"></i></button>
                            </div>
                        </div>
                        @endif
                        <button type="button" class="btn btn-outline-primary mt-2" id="add-feature-btn"><i
                                class="ri-add-line"></i> Add Feature</button>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Cover Layanan</label>
                        <input type="file" id="filepond" class="filepond" name="file" accept="image/*" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="3">
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary" form="serviceForm">Simpan</button>
            </div>
        </div>
    </div>
</div>

<style>
    .select2-container,
    .select2-container--open {
        z-index: 9999 !important;
    }

    .select2-selection--single {
        height: calc(1.8125rem + 2px) !important;
        padding: 0.25rem 0.5rem !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        border-radius: 0.2rem !important;
    }

    .select2-selection__rendered {
        line-height: 1.5 !important;
    }

    .select2-selection__arrow {
        height: 1.8rem !important;
    }
</style>

<script>
    $(document).ready(function() {
        $('#addModal').modal('show');
        $(".select2").select2({
            dropdownParent: $('#addModal')
        });

        $('#add-feature-btn').on('click', function() {
            var featureInput = `<div class="input-group mb-2 feature-item">
                <span class="input-group-text bg-white"><i class="ri-check-line"></i></span>
                <input type="text" name="features[]" class="form-control form-control-sm" placeholder="Daftar layanan" />
                <button type="button" class="btn btn-outline-danger btn-remove-feature" tabindex="-1"><i class="ri-delete-bin-line"></i></button>
            </div>`;
            $('#feature-list').append(featureInput);
        });

        $(document).on('click', '.btn-remove-feature', function() {
            var btn = $(this);
            var featureId = btn.data('id');

            if (featureId) {
                $.ajax({
                    url: '{{ route("dashboard.service.destroy_features") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: featureId
                    },
                    success: function() {
                        btn.closest('.feature-item').remove();
                    }
                });
            } else {
                btn.closest('.feature-item').remove();
            }
        });

        FilePond.registerPlugin(FilePondPluginImagePreview);

        FilePond.create(
            document.getElementById('filepond'),
            {
                storeAsFile: true
            }
        );
    });
</script>
