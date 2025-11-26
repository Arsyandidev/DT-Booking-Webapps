<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Tambah Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          </button>
      </div>
      <div class="modal-body">
        <form id="categoryForm">
            <input type="hidden" name="id" value="{{ $category->id ?? '' }}">
            <div class="mb-3">
                <label for="smallInput" class="form-label">Nama Layanan</label>
                <input id="smallInput" class="form-control form-control-sm" name="name" type="text" placeholder="Masukkan Nama Layanan" value="{{ $category->name ?? '' }}" />
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm btn-primary" form="categoryForm">Simpan</button>
      </div>
    </div>
  </div>
</div>

<script>
    $(document).ready(function() {
        $('#addModal').modal('show');
    });
</script>
