{{-- @if($landingBookings->count())
    @foreach($landingBookings as $booking)
        <div class="toast align-items-center text-bg-primary border-0 mb-2 notification-toast-item" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="5000" data-id="{{ $booking->id }}">
            <div class="d-flex">
                <div class="toast-body">
                    <a href="javascript:void(0)" class="toast-booking-link" data-id="{{ $booking->id }}" style="color:inherit;text-decoration:none;">
                        <strong>Booking Baru:</strong> {{ $booking->name }}<br>
                        Layanan: {{ $booking->category->name ?? '-' }}<br>
                        Tanggal: {{ $booking->booking_date }}
                    </a>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endforeach
@endif --}}
