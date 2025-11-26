{{-- @forelse($landingBookings as $booking)
    <li class="list-group-item list-group-item-action dropdown-notifications-item">
        <div class="d-flex">
            <div class="flex-shrink-0 me-3">
                <div class="avatar">
                    <span class="avatar-initial rounded-circle bg-label-primary">{{ strtoupper(substr($booking->name,0,2)) }}</span>
                </div>
            </div>
            <div class="flex-grow-1">
                <h6 class="mb-1 small">Booking Baru: {{ $booking->name }}</h6>
                <small class="mb-1 d-block text-body">Layanan: {{ $booking->category->name ?? '-' }}</small>
                <small class="mb-1 d-block text-body">Tanggal: {{ $booking->booking_date }}</small>
                <small class="text-muted">{{ $booking->created_at->diffForHumans() }}</small>
            </div>
            <div class="flex-shrink-0 dropdown-notifications-actions">
                <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="ri-close-line ri-20px"></span></a>
            </div>
        </div>
    </li>
@empty
    <li class="list-group-item list-group-item-action dropdown-notifications-item">
        <div class="d-flex">
            <div class="flex-grow-1 text-center">
                <small class="mb-1 d-block text-body">Tidak ada booking baru.</small>
            </div>
        </div>
    </li>
@endforelse --}}
