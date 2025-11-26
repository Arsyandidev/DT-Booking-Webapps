<script>
    $(document).ready(function() {
        // Ambil parameter id dari URL
        function getUrlParameter(name) {
            name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
            var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
            var results = regex.exec(window.location.search);
            return results === null ? null : decodeURIComponent(results[1].replace(/\+/g, ' '));
        }
        var bookingId = getUrlParameter('id');
        if (bookingId) {
            var row = $('#booking-row-' + bookingId);
            if (row.length) {
                $('html, body').animate({
                    scrollTop: row.offset().top - 100
                }, 500);
                row.addClass('highlight-booking-row');
                setTimeout(function() {
                    row.removeClass('highlight-booking-row');
                }, 3000);
            }
        }
    });
</script>
<style>
    #tbl-category {
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    #tbl-category thead th {
        background: #f7f7f9;
        font-weight: 600;
        font-size: 14px;
        padding: 14px 10px;
    }

    #tbl-category tbody tr {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    #tbl-category tbody tr td {
        padding: 14px 10px !important;
        vertical-align: middle;
        font-size: 14px;
    }

    #tbl-category tbody tr:hover {
        background: #f9fafb;
    }

    /* round corners */
    #tbl-category tbody tr td:first-child {
        border-radius: 8px 0 0 8px;
    }
    #tbl-category tbody tr td:last-child {
        border-radius: 0 8px 8px 0;
    }
</style>

<table class="table mb-0 align-middle" id="tbl-category">
    <thead>
        <tr>
            <th class="text-center" style="width: 1px;">#</th>
            <th class="text-center" style="width: 15px;">Jenis Layanan</th>
            <th class="text-center" style="width: 15px;">Pelanggan</th>
            <th class="text-center" style="width: 15px">Keterangan</th>
            <th class="text-center" style="width: 15px;">Konsep Layanan</th>
            <th class="text-center" style="width: 1px;">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($bookings as $booking)
            <tr id="booking-row-{{ $booking->id }}">
                <td style="vertical-align: top;" class="text-center">{{ $loop->iteration }}</td>

                <td style="vertical-align: top;">
                    <div class="fw-semibold">{{ $booking->category->name }}</div>
                    <small class="text-muted">{{ $booking->package->name }}</small>
                </td>

                <td style="vertical-align: top;">
                    <div class="fw-semibold">{{ $booking->name }}</div>
                    <div>{{ $booking->email }}</div>
                    <small class="text-muted">{{ $booking->phone }}</small>
                </td>

                <td style="vertical-align: top; min-width:160px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                        <span class="fw-semibold" style="font-size:13px;">
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}
                            @if($booking->booking_date_end)
                                <span style="font-size:12px;">s/d</span>
                                {{ \Carbon\Carbon::parse($booking->booking_date_end)->format('d F Y') }}
                            @endif
                        </span>
                    </div>
                    <span class="badge bg-gradient bg-primary text-white" style="font-size:12px; padding:5px 10px; border-radius:8px;">
                        {{ \Carbon\Carbon::parse($booking->time_start)->format('H:i') }} WIB
                    </span>
                </td>
                <td style="vertical-align: top;">
                    <img src="{{ asset("storage/" . $booking->additional_requests) }}" class="img-fluid w-75" alt="">
                </td>

                <td class="text-center">
                    <div class="btn-group position-static">
                        <button type="button" class="btn btn-sm btn-primary border dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="ri-more-2-line"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item action-edit" href="javascript:void(0);" data-id="{{ $booking->id }}">
                                    <i class="ri-edit-line text-warning"></i> Ubah
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item action-delete" href="javascript:void(0);" data-id="{{ $booking->id }}">
                                    <i class="ri-delete-bin-line text-danger"></i> Hapus
                                </a>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
