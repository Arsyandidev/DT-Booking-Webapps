<style>
    #tbl-custom {
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    #tbl-custom thead th {
        background: #f7f7f9;
        font-weight: 600;
        font-size: 14px;
        padding: 14px 10px;
    }

    #tbl-custom tbody tr {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    #tbl-custom tbody tr td {
        padding: 14px 10px !important;
        vertical-align: middle;
        font-size: 14px;
    }

    #tbl-custom tbody tr:hover {
        background: #f9fafb;
    }

    /* round corners */
    #tbl-custom tbody tr td:first-child {
        border-radius: 8px 0 0 8px;
    }
    #tbl-custom tbody tr td:last-child {
        border-radius: 0 8px 8px 0;
    }
</style>

<table class="table mb-0 align-middle" id="tbl-custom">
    <thead>
        <tr>
            <th class="text-center" style="width: 40px;">#</th>
            <th>Daftar Jam Layanan</th>
            <th class="text-center" style="width: 40px;">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($times as $time)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                    <div class="fw-semibold">{{ $time->time_start }} - {{ $time->end_time }}</div>
                </td>

                <td class="text-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-primary border dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="ri-more-2-line"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item action-edit" href="javascript:void(0);" data-id="{{ $time->id }}">
                                    <i class="ri-edit-line text-warning"></i> Ubah
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item action-delete" href="javascript:void(0);" data-id="{{ $time->id }}">
                                    <i class="ri-delete-bin-5-line text-danger"></i> Hapus
                                </a>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
