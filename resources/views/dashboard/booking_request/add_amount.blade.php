<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Konfirmasi Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          </button>
      </div>
      <div class="modal-body">
        <form id="approveForm">
            <input type="hidden" name="id" value="{{ $id ?? '' }}">
            <div class="mb-3">
                <label for="smallInput" class="form-label">Total Harga Layanan</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Rp</span>
                    <input id="smallInput" class="form-control form-control-sm" name="amount_display" type="text" placeholder="0" />
                    <input type="hidden" name="amount" id="amount_hidden" />
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Struk/Bukti Pembayaran</label>
                <input type="file" id="filepond" class="filepond" name="file" accept="image/*" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="3">
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm btn-primary" form="approveForm">Simpan</button>
      </div>
    </div>
  </div>
</div>

<script>
    FilePond.registerPlugin(FilePondPluginImagePreview);
    FilePond.create(
        document.getElementById('filepond'),
        {
            storeAsFile: true
        }
    );

    function formatRupiah(angka) {
        var number_string = angka.replace(/[^0-9]/g, '');

        if (number_string === '') return '';

        var reversed = number_string.split('').reverse().join('');

        var formatted = '';
        for (var i = 0; i < reversed.length; i++) {
            if (i > 0 && i % 3 === 0) {
                formatted += '.';
            }
            formatted += reversed[i];
        }

        return formatted.split('').reverse().join('');
    }

    function removeCurrencyFormat(str) {
        return str.replace(/\./g, '');
    }

    $(document).ready(function() {
        $('#addModal').modal('show');

        $('#smallInput').on('keyup', function(e) {
            var value = $(this).val();
            var formatted = formatRupiah(value);
            $(this).val(formatted);

            $('#amount_hidden').val(removeCurrencyFormat(formatted));
        });

        $('#smallInput').on('keypress', function(e) {
            var charCode = (e.which) ? e.which : e.keyCode;
            if ([46, 8, 9, 27, 13].indexOf(charCode) !== -1 ||
                (charCode === 65 && e.ctrlKey === true) ||
                (charCode === 67 && e.ctrlKey === true) ||
                (charCode === 86 && e.ctrlKey === true) ||
                (charCode === 88 && e.ctrlKey === true)) {
                return;
            }
            if ((e.shiftKey || (charCode < 48 || charCode > 57)) && (charCode < 96 || charCode > 105)) {
                e.preventDefault();
            }
        });

        $('#smallInput').on('blur', function() {
            var value = $(this).val();
            if (value !== '') {
                var formatted = formatRupiah(value);
                $(this).val(formatted);
                $('#amount_hidden').val(removeCurrencyFormat(formatted));
            }
        });
    });
</script>
