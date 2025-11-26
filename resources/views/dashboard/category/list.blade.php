<table class="table table-bordered mb-0" id="tbl-category">
    <thead class="table-light">
        <tr>
            <th class="p-3 text-center" style="width: 1px;">#</th>
            <th class="p-3 text-center">Nama Layanan</th>
            <th class="p-3 text-center" style="width: 5px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
            <tr>
                <td class="p-2 text-center">{{ $loop->iteration }}</td>
                <td class="p-2 text-left">{{ $category->name }}</td>
                <td class="p-2 text-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-icon  dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="icon-base ri ri-more-2-line"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item action-edit" href="javascript:void(0);" data-id="{{ $category->id }}"><i class="menu-icon tf-icons ri-edit-line text-warning"></i> Ubah</a></li>
                            <li><a class="dropdown-item action-delete" href="javascript:void(0);" data-id="{{ $category->id }}"><i class="menu-icon tf-icons ri-delete-bin-5-line text-danger"></i> Hapus</a></li>
                        </ul>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
