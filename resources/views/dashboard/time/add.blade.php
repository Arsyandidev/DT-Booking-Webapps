<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Tambah Jam Layanan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          </button>
      </div>
      <div class="modal-body">
        <form id="timeForm">
            <input type="hidden" name="id" value="{{ $time->id ?? '' }}">
            <div class="mb-3">
                <label for="smallInput" class="form-label">Jam Mulai</label>
                <input id="smallInput" class="form-control form-control-sm" name="time_start" type="time" placeholder="Masukkan Jam Mulai" value="{{ $time->time_start ?? '' }}" />
            </div>
            <div class="mb-3">
                <label for="smallInput" class="form-label">Jam Selesai</label>
                <input id="smallInput" class="form-control form-control-sm" name="end_time" type="time" placeholder="Masukkan Jam Selesai" value="{{ $time->end_time ?? '' }}" />
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm btn-primary" form="timeForm">Simpan</button>
      </div>
    </div>
  </div>
</div>

<script>
    $(document).ready(function() {
        $('#addModal').modal('show');
    });
</script>
