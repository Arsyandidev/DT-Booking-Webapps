<!-- Toast Container -->
<div id="space-notification-toast" style="position: fixed; bottom: 24px; right: 24px; z-index: 9999; min-width: 300px;"></div>

<script>
    function loadNotificationContent() {
        $.ajax({
            url: '/dashboard/notification-content',
            type: 'GET',
            success: function(data) {
                $('#space-notification-content').html(data);
            }
        });
    }

    function loadNotificationToast() {
        $.ajax({
            url: '/dashboard/notification-toast',
            type: 'GET',
            success: function(data) {
                $('#space-notification-toast').html(data);
                // Show all toast
                $('#space-notification-toast .toast').each(function() {
                    var toast = new bootstrap.Toast(this);
                    toast.show();
                });
            }
        });
    }

    $(document).ready(function() {
        loadNotificationContent();
        setInterval(loadNotificationContent, 10000); // refresh setiap 10 detik

        loadNotificationToast();
        setInterval(loadNotificationToast, 10000); // refresh toast setiap 10 detik

        $(document).on('click', '.toast-booking-link', function() {
            var bookingId = $(this).data('id');
            var row = $('#booking-row-' + bookingId);
            if (row.length) {
                // Scroll ke row
                $('html, body').animate({
                    scrollTop: row.offset().top - 100
                }, 500);
                // Highlight row
                row.addClass('highlight-booking-row');
                setTimeout(function() {
                    row.removeClass('highlight-booking-row');
                }, 3000);
                // AJAX update is_read
                $.ajax({
                    url: '/dashboard/booking-request/mark-as-read',
                    type: 'POST',
                    data: {
                        id: bookingId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        loadNotificationToast();
                        loadNotificationContent();
                    }
                });
            } else {
                // Redirect ke halaman booking request dengan parameter id
                window.location.href = '/dashboard/booking-request?id=' + bookingId;
            }
        });

        // CSS highlight row
        $('<style>.highlight-booking-row { box-shadow: 0 0 0 3px #007bff !important; border-radius: 8px !important; }</style>').appendTo('head');
    });
</script>
<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
            <i class="ri-menu-fill ri-22px"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <ul class="navbar-nav flex-row align-items-center ms-auto">

            <!-- Notification -->
            {{-- <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-4 me-xl-1">
                <a class="nav-link btn btn-text-secondary rounded-pill btn-icon dropdown-toggle hide-arrow"
                    href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                    aria-expanded="false">
                    <i class="ri-notification-2-line ri-22px"></i>
                    <span
                        class="position-absolute top-0 start-50 translate-middle-y badge badge-dot bg-danger mt-2 border"></span>
                    @php $notifCount = $landingBookings->count(); @endphp
                </a>
                <ul class="dropdown-menu dropdown-menu-end py-0">
                    <li class="dropdown-menu-header border-bottom py-50">
                        <div class="dropdown-header d-flex align-items-center py-2">
                            <h6 class="mb-0 me-auto">Notification</h6>
                            <div class="d-flex align-items-center">
                                <span class="badge rounded-pill bg-label-primary fs-xsmall me-2">8 New</span>
                                <span class="badge rounded-pill bg-label-primary fs-xsmall me-2">{{ $notifCount }} New</span>
                                <a href="javascript:void(0)"
                                    class="btn btn-text-secondary rounded-pill btn-icon dropdown-notifications-all"
                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Mark all as read"><i
                                        class="ri-mail-open-line text-heading ri-20px"></i></a>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown-notifications-list scrollable-container">
                        <div id="space-notification-content"></div>
                    </li>
                    <li class="border-top">
                        <div class="d-grid p-4">
                            <a class="btn btn-primary btn-sm d-flex" href="javascript:void(0);">
                                <small class="align-middle">View all notifications</small>
                            </a>
                        </div>
                    </li>
                </ul>
            </li> --}}
            <!--/ Notification -->

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        <img src="{{ asset('assets') }}/img/avatars/1.png" alt class="rounded-circle" />
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="pages-account-settings-account.html">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-2">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('assets') }}/img/avatars/1.png" alt
                                            class="rounded-circle" />
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-medium d-block small">John Doe</span>
                                    <small class="text-muted">Admin</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('landing.index') }}">
                            <i class="ri-home-line ri-22px me-3"></i><span class="align-middle">Landing</span>
                        </a>
                    </li>
                    <li>
                        <div class="d-grid px-4 pt-2 pb-1">
                            <a class="btn btn-sm btn-danger d-flex" href="auth-login-cover.html" target="_blank">
                                <small class="align-middle">Logout</small>
                                <i class="ri-logout-box-r-line ms-2 ri-16px"></i>
                            </a>
                        </div>
                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>

    <!-- Search Small Screens -->
    <div class="navbar-search-wrapper search-input-wrapper d-none">
        <input type="text" class="form-control search-input container-xxl border-0" placeholder="Search..."
            aria-label="Search..." />
        <i class="ri-close-fill search-toggler cursor-pointer"></i>
    </div>
</nav>
