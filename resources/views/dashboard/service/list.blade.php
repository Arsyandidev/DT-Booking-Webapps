<div class="row">
    @foreach($services as $service)
    @php
        $feature_uniq = \App\Models\DTLandingPackageFeature::where('package_id', $service->id)->where('deleted', 0)->get();
    @endphp
    <div class="col-md-4 mb-4">
        <div class="card h-100 ">
            @if($service->image_path)
            <img src="{{ asset('storage/service_covers/' . $service->image_path) }}" class="card-img-top" alt="{{ $service->name }}" style="object-fit:cover;max-height:180px;">
            @endif
            <div class="card-body">
                <h5 class="card-title mb-1">{{ $service->name }}</h5>
                <div class="mb-2 text-muted small">Kategori: {{ $service->category->name ?? '-' }}</div>
                <div class="mb-2">{!! nl2br(e(Str::limit($service->desc, 100))) !!}</div>
                <p class="fw-bold mb-1">Daftar Layanan: </p>
                <ul>
                    @foreach($feature_uniq as $feature)
                        <li>{{ $feature->name }}</li>
                    @endforeach
                </ul>

                <a href="javascript:void(0);" class="btn btn-sm btn-outline-warning action-edit" data-id="{{ $service->id }}"><i class="menu-icon tf-icons ri-edit-line text-warning"></i> Ubah</a>
                <a href="javascript:void(0);" class="btn btn-sm btn-outline-danger action-delete" data-id="{{ $service->id }}"><i class="menu-icon tf-icons ri-delete-bin-5-line text-danger"></i> Hapus</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
