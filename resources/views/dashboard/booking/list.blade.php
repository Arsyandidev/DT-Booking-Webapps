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
            <th class="text-center" style="width: 15px;">Konsep Layanan</th>
            <th class="text-center" style="width: 15px;">Proses</th>
            <th class="text-center" style="width: 15px;">Link Penyelesaian</th>
            <th class="text-center" style="width: 1px;">H-7</th>
            <th class="text-center" style="width: 1px;">H-1</th>
            <th class="text-center" style="width: 1px;">Hari H</th>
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
                <td style="vertical-align: top;">
                    <img src="{{ asset("storage/" . $booking->additional_requests) }}" class="img-fluid w-75" alt="">
                </td>
                <td class="text-center" style="vertical-align: top;">
                    <div class="btn-group btn-group-sm">
                        @if($booking->process == 0)
                            <button type="button" class="btn btn-primary">
                                Belum Diatur
                            </button>
                            <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="visually-hidden">Toggle Dropdown</span>
                            </button>
                        @elseif($booking->process == 1)
                            <button type="button" class="btn btn-warning">
                                Editing
                            </button>
                            <button type="button" class="btn btn-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="visually-hidden">Toggle Dropdown</span>
                            </button>
                        @elseif($booking->process == 2)
                            <button type="button" class="btn btn-success">
                                Finish
                            </button>
                            <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="visually-hidden">Toggle Dropdown</span>
                            </button>
                        @endif
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item action-not-set" href="javascript:void(0);" data-process-id="{{ $booking->id }}">Belum Diatur</a></li>
                            <li><a class="dropdown-item action-editing" href="javascript:void(0);" data-process-id="{{ $booking->id }}">Editing</a></li>
                            <li><a class="dropdown-item action-finish" href="javascript:void(0);" data-process-id="{{ $booking->id }}">Finish</a></li>
                        </ul>
                    </div>
                </td>
                <td style="vertical-align: top;" class="text-center">
                    @if($booking->link)
                        <div class="btn-group">
                            <a href="{{ $booking->link }}" target="_blank" class="btn btn-outline-success btn-sm">Lihat Link</a>
                            <button type="button" class="btn btn-success btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="visually-hidden">Toggle Dropdown</span>
                            </button>
                            <div class="dropdown-menu p-3" style="min-width: 250px;">
                                <form class="form-insert-link" data-id="{{ $booking->id }}">
                                    <div class="mb-2">
                                        <input type="text" class="form-control form-control-sm" name="link" value="{{ $booking->link }}" placeholder="Paste link Google Drive...">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">Update Link</button>
                                </form>
                            </div>
                        </div>
                    @else
                        @if($booking->process == 2)
                            <div class="btn-group">
                                <button type="button" class="btn btn-success btn-sm">Input Link</button>
                                <button type="button" class="btn btn-success btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="visually-hidden">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu p-3" style="min-width: 250px;">
                                    <form class="form-insert-link" data-id="{{ $booking->id }}">
                                        <div class="mb-2">
                                            <input type="text" class="form-control form-control-sm" name="link" placeholder="Paste link Google Drive...">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm w-100">Simpan</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <span class="badge bg-info">Belum Diselesaikan</span>
                        @endif
                    @endif
                </td>
                <td class="text-center">
                    -
                </td>
                <td class="text-center">
                    -
                </td>
                <td class="text-center">
                    -
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
