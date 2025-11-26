<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Tambah Booking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          </button>
      </div>
      <div class="modal-body">
        <form id="bookingForm">
            <input type="hidden" name="id" value="{{ $booking->id ?? '' }}">
            <div class="mb-3">
                <label for="categorySelect" class="form-label">Kategori Layanan</label>
                <select id="categorySelect" class="form-select form-select-sm" name="category_id">
                    <option>Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (isset($booking) && $booking->category_id == $category->id) ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="serviceSelect" class="form-label">Jenis Layanan</label>
                <select id="serviceSelect" class="form-select form-select-sm" name="package_id">
                    <option>Pilih Layanan</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ (isset($booking) && $booking->package_id == $service->id) ? 'selected' : '' }}>
                            {{ $service->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="smallInput" class="form-label">Nama Booking</label>
                <input id="smallInput" class="form-control form-control-sm" name="name" type="text" placeholder="Masukkan Nama Layanan" value="{{ $booking->name ?? '' }}" />
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="smallInput" class="form-label">Email <span class="text-sm text-muted"><i>(Opsional)</i></span></label>
                        <input id="smallInput" class="form-control form-control-sm" name="email" type="email" placeholder="Masukkan Email" value="{{ $booking->email ?? '' }}" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="smallInput" class="form-label">Nomor HP</label>
                        <input id="smallInput" class="form-control form-control-sm" name="phone" type="text" placeholder="Masukkan Nomor HP" value="{{ $booking->phone ?? '' }}" />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="smallInput" class="form-label">Tanggal Booking</label>
                        <input id="smallInput" class="form-control form-control-sm" name="booking_date" type="date" placeholder="Masukkan Tanggal Booking" value="{{ $booking->booking_date ?? '' }}" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="timeSelect" class="form-label">Jam Layanan</label>
                        <input type="time" id="timeSelect" class="form-control form-control-sm" name="time_start" value="{{ $booking->time_start ?? '' }}">
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-start">
                <div>
                    <span>Apakah booking lebih dari 1 hari?</span>
                </div>
                <div>
                    <input type="checkbox" class="form-check-input ms-2" id="multiDayCheckbox" name="is_multi_day" {{ (isset($booking) && $booking->booking_date_end) ? 'checked' : '' }}>
                    <label class="form-check-label" for="multiDayCheckbox">Ya</label>
                </div>
            </div>
            <div class="row mt-4 d-none" id="multiDayFields">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="smallInput" class="form-label">Tanggal Selesai Booking <span class="text-sm text-muted"><i>(Opsional)</i></span></label>
                        <input id="smallInput" class="form-control form-control-sm" name="booking_date_end" type="date" placeholder="Masukkan Tanggal Selesai Booking" value="{{ $booking->booking_date_end ?? '' }}" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="timeSelect" class="form-label">Jam Selesai Layanan <span class="text-sm text-muted"><i>(Opsional)</i></span></label>
                        <input type="time" id="timeSelect" class="form-control form-control-sm" name="time_end" value="{{ $booking->time_end ?? '' }}">
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="smallInput" class="form-label">Staff Fotographer</label>
                        <input id="smallInput" class="form-control form-control-sm" name="name_fg" type="text" placeholder="Masukkan Nama Staff Fotographer" value="{{ $booking->name_fg ?? '' }}" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="smallInput" class="form-label">Staff Operator</label>
                        <input id="smallInput" class="form-control form-control-sm" name="name_opt" type="text" placeholder="Masukkan Nama Staff Operator" value="{{ $booking->name_opt ?? '' }}" />
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="smallInput" class="form-label">Konsep Layanan</label>
                <input type="file" id="filepond1" class="filepond" name="file_concept" accept="image/*" data-allow-reorder="true" data-max-file-size="3MB" data-max-files="3">
            </div>

            <hr>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="amountInput" class="form-label">Total Harga Layanan</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Rp</span>
                            <input id="amountInput" class="form-control form-control-sm" name="amount_display" type="text" placeholder="0" value="{{ $booking->payment ?? '' }}" />
                            <input type="hidden" name="payment" id="amount_hidden" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="paymentMethod" class="form-label">Jenis Pembayaran</label>
                    <select name="payment_method" class="form-select form-select-sm" id="paymentMethod">
                        <option>Pilih Jenis Pembayaran</option>
                        <option value="1" {{ (isset($booking) && $booking->payment_method == 1) ? 'selected' : '' }}>Down Payment (DP)</option>
                        <option value="2" {{ (isset($booking) && $booking->payment_method == 2) ? 'selected' : '' }}>Full Payment</option>
                    </select>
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
        <button type="submit" class="btn btn-sm btn-primary" form="bookingForm">Simpan</button>
      </div>
    </div>
  </div>
</div>

<script>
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
        // Format value harga saat modal dibuka (edit)
        var hargaVal = $('#amountInput').val();
        if (hargaVal && hargaVal !== '') {
            var formatted = formatRupiah(hargaVal);
            $('#amountInput').val(formatted);
            $('#amount_hidden').val(removeCurrencyFormat(formatted));
        }

        $('#multiDayCheckbox').change(function() {
            if ($(this).is(':checked')) {
                $('#multiDayFields').removeClass('d-none');
            } else {
                $('#multiDayFields').addClass('d-none');
            }
        });

        FilePond.registerPlugin(FilePondPluginImagePreview);
        var filepondOptions = {
            storeAsFile: true
        };
        @if(isset($booking) && !empty($booking->payment_invoice))
            filepondOptions.files = [
                {
                    source: '{{ asset("storage/" . $booking->payment_invoice) }}'
                }
            ];
        @endif
        FilePond.create(document.getElementById('filepond'), filepondOptions);

        @if(isset($booking) && !empty($booking->additional_requests))
            filepondOptions.files = [
                {
                    source: '{{ asset("storage/" . $booking->additional_requests) }}'
                }
            ];
        @endif
        FilePond.create(document.getElementById('filepond1'), filepondOptions);

        // Format Rupiah
        $('#amountInput').on('keyup', function(e) {
            var value = $(this).val();
            var formatted = formatRupiah(value);
            $(this).val(formatted);

            $('#amount_hidden').val(removeCurrencyFormat(formatted));
        });

        $('#amountInput').on('keypress', function(e) {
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

        $('#amountInput').on('blur', function() {
            var value = $(this).val();
            if (value !== '') {
                var formatted = formatRupiah(value);
                $(this).val(formatted);
                $('#amount_hidden').val(removeCurrencyFormat(formatted));
            }
        });

            // === Booking Time Disable Logic ===
            $('input[name="booking_date"]').on('change', function() {
                var selectedDate = $(this).val();
                if (!selectedDate) return;
                // AJAX ke backend untuk ambil jam yang sudah terpakai
                $.ajax({
                    url: '/api/booked-times',
                    method: 'GET',
                    data: { date: selectedDate },
                    success: function(res) {
                        // res = array jam yang sudah terpakai, format ['09:00', '10:00', ...]
                        var $timeInput = $('input[name="time_start"]');
                        // Reset value dan enable semua jam
                        $timeInput.val('');
                        $timeInput.find('option').prop('disabled', false);
                        // Disable jam yang sudah terpakai
                        if (Array.isArray(res)) {
                            res.forEach(function(jam) {
                                $timeInput.find('option[value="' + jam + '"]').prop('disabled', true);
                            });
                        }
                    },
                    error: function() {
                        // Optional: tampilkan error
                    }
                });
            });
    });
</script>
