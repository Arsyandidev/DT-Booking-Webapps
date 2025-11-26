@extends('layouts.landing')
@push('css')
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />

    <style>
        .single-post-block {
            padding: 0px 0px 0px !important;
        }
        .content {
            padding: 50px 80px;
        }

        /* Buat sidebar lebih rapi dan tidak mepet */
        .sidebar {
            padding-left: 30px;
            padding-right: 30px;
        }

        /* Calendar styling */
        #calendar {
            width: 100%;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-bottom: 20px;
        }

        /* Calendar toolbar spacing */
        .fc .fc-toolbar {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .fc .fc-toolbar-chunk {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Calendar font sizes */
        .fc .fc-daygrid-day-number {
            font-size: 14px;
            padding: 8px;
        }

        .fc .fc-toolbar-title {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
        }

        .fc .fc-button {
            padding: 8px 14px;
            font-size: 13px;
            border-radius: 6px;
        }

        .fc .fc-daygrid-day {
            height: 60px;
            padding: 4px;
        }

        .fc .fc-col-header-cell {
            padding: 12px 0;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Calendar event spacing */
        .fc .fc-daygrid-event {
            margin: 2px 0;
            padding: 2px 4px;
        }

        /* Calendar week spacing */
        .fc .fc-scrollgrid {
            border-spacing: 0;
        }

        /* Calendar table cells */
        .fc .fc-scrollgrid td {
            border-width: 1px;
        }

        /* Active Date Styling */
        .fc .fc-daygrid-day.active-date {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
        }

        .fc .fc-daygrid-day.active-date .fc-daygrid-day-number {
            color: white !important;
            font-weight: 700;
        }

        .fc .fc-daygrid-day:hover {
            background: rgba(102, 126, 234, 0.1) !important;
            cursor: pointer;
        }

        .fc .fc-daygrid-day:hover .fc-daygrid-day-number {
            color: #667eea;
            font-weight: 600;
        }

        /* Booking Form Container */
        .booking-form-container {
            background: linear-gradient(135deg, #535457 0%, #da0d2b 100%);
            padding: 0;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
            margin-top: 20px;
            overflow: hidden;
            position: relative;
            width: 100%;
        }

        /* Progress Steps */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            background: rgba(255,255,255,0.1);
            padding: 15px 20px;
            backdrop-filter: blur(10px);
        }

        .step-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            color: rgba(255,255,255,0.6);
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            color: white;
        }

        .step-number {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 11px;
            transition: all 0.3s ease;
        }

        .step-indicator.active .step-number {
            background: white;
            color: #667eea;
        }

        .step-text {
            font-weight: 500;
        }

        /* Form Steps */
        .form-step {
            background: white;
            padding: 20px;
            min-height: 320px;
            overflow-y: auto;
        }

        /* Calendar Container - Side by Side Layout */
        .calendar-container {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .calendar-section {
            flex: 2;
            min-width: 250px;
        }

        .time-section {
            flex: 1;
            min-width: 180px;
        }

        .step-header {
            text-align: center;
            margin-bottom: 18px;
        }

        .step-header h3 {
            color: #2d3748;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .step-header p {
            color: #718096;
            font-size: 12px;
            margin: 0;
        }

        /* Time Slots */
        .time-slots-container {
            margin-top: 0;
        }

        .time-slots-container h4 {
            color: #2d3748;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            text-align: left;
        }

        .time-grid-vertical {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .time-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 200px;
            background: #f7fafc;
            border: 2px dashed #e2e8f0;
            border-radius: 8px;
            color: #a0aec0;
            font-size: 12px;
            text-align: center;
        }

        .time-placeholder p {
            margin: 0;
        }

        .time-slot-btn {
            padding: 8px 12px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            font-weight: 500;
            font-size: 12px;
            color: #4a5568;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            margin-bottom: 0px;
        }

        .time-slot-btn:hover:not(:disabled) {
            border-color: #667eea;
            background: #f7fafc;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        .time-slot-btn:disabled {
            background: #f7fafc;
            color: #a0aec0;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .time-slot-btn.active {
            background: #667eea;
            border-color: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 6px;
            font-size: 12px;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            color: #2d3748;
            background: white;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 60px;
            font-family: inherit;
        }

        /* Review Card */
        .review-card {
            background: #f7fafc;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .review-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 12px;
        }

        .review-value {
            font-weight: 500;
            color: #2d3748;
            font-size: 12px;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: space-between;
            margin-top: 20px;
        }

        .btn-primary, .btn-secondary, .btn-success {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #535457 0%, #da0d2b 100%);
            color: white;
            flex: 1;
            justify-content: center;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            flex: 1;
            justify-content: center;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(72, 187, 120, 0.3);
        }

        /* Responsive Styles */
        @media screen and (max-width: 768px) {
            .content {
                padding: 20px 15px;
            }

            .single-post-block .row {
                flex-direction: column;
            }

            .column-2 {
                width: 100%;
                padding: 0 !important;
                margin-bottom: 5rem;
            }

            .post-img img {
                width: 100%;
            }

            /* Calendar padding di mobile */
            #calendar {
                padding: 15px;
            }

            /* Calendar Container - Stack vertically on mobile */
            .calendar-container {
                flex-direction: column;
                gap: 15px;
            }

            .calendar-section,
            .time-section {
                width: 100%;
                min-width: 100%;
            }

            /* Calendar responsive sizing */
            #calendar {
                font-size: 14px;
            }

            .fc .fc-toolbar {
                flex-direction: column;
                gap: 10px;
            }

            .fc .fc-toolbar-title {
                font-size: 14px;
            }

            .fc .fc-button {
                padding: 6px 10px;
                font-size: 11px;
            }

            .fc .fc-daygrid-day-number {
                font-size: 11px;
            }

            .fc .fc-col-header-cell {
                font-size: 10px;
                padding: 4px 0;
            }

            .fc .fc-daygrid-day {
                height: 40px;
            }

            /* Form steps */
            .form-step {
                padding: 15px;
                min-height: 280px;
            }

            /* Progress steps */
            .progress-steps {
                padding: 12px 10px;
            }

            .step-indicator {
                flex-direction: column;
                gap: 4px;
                font-size: 10px;
            }

            .step-number {
                width: 20px;
                height: 20px;
                font-size: 10px;
            }

            .step-text {
                display: none;
            }

            /* Show text only for active step on mobile */
            .step-indicator.active .step-text {
                display: block;
            }

            /* Form elements */
            .form-group label {
                font-size: 11px;
            }

            .form-input, .form-textarea {
                padding: 8px 10px;
                font-size: 12px;
            }

            /* Buttons */
            .btn-primary, .btn-secondary, .btn-success {
                padding: 8px 12px;
                font-size: 11px;
            }

            /* Review card */
            .review-card {
                padding: 12px;
            }

            .review-item {
                padding: 6px 0;
            }

            .review-label,
            .review-value {
                font-size: 11px;
            }

            /* Step headers */
            .step-header h3 {
                font-size: 16px;
            }

            .step-header p {
                font-size: 11px;
            }

            /* Time slots */
            .time-slots-container h4 {
                font-size: 13px;
            }

            .time-slot-btn {
                padding: 6px 10px;
                font-size: 11px;
            }

            .time-placeholder {
                height: 150px;
                font-size: 11px;
            }

            /* Booking form container */
            .booking-form-container {
                margin-top: 15px;
                border-radius: 12px;
            }
        }

        @media screen and (max-width: 480px) {
            .content {
                padding: 15px 10px;
            }

            .fc .fc-toolbar-title {
                font-size: 13px;
                margin-top: 1.5rem;

            }

            .fc .fc-daygrid-day {
                height: 35px;
            }

            .fc .fc-daygrid-day-number {
                font-size: 10px;
            }

            .form-step {
                padding: 12px;
            }

            .step-indicator {
                font-size: 9px;
            }

            .step-number {
                width: 18px;
                height: 18px;
                font-size: 9px;
            }
        }

        .custom-modal {
                display: none;
                position: fixed;
                z-index: 9999;
                left: 0;
                top: 0;
                width: 100vw;
                height: 100vh;
                overflow: auto;
                background-color: rgba(0,0,0,0.3);
            }
            .custom-modal-content {
                background: #fff;
                margin: 5% auto;
                padding: 40px 48px;
                border-radius: 24px;
                width: 100%;
                max-width: 600px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.18);
                position: relative;
                font-size: 1.35rem;
            }
            .custom-modal-content h5 {
                font-size: 1.5rem;
                font-weight: 700;
                margin-bottom: 24px;
            }
            .custom-modal-content strong {
                font-size: 1.15em;
            }
            .custom-modal-close {
                position: absolute;
                top: 24px;
                right: 32px;
                font-size: 2.5rem;
                font-weight: bold;
                color: #333;
                cursor: pointer;
                transition: color 0.2s;
            }
            .custom-modal-close:hover {
                color: #da0d2b;
            }
            @media (max-width: 600px) {
                .custom-modal-content {
                    padding: 18px 35px;
                    max-width: 98vw;
                    font-size: 1rem;
                    margin-top: 10rem;
                }
                .custom-modal-content h5 {
                    font-size: 1.15rem;
                }
                .custom-modal-close {
                    top: 12px;
                    right: 16px;
                    font-size: 2rem;
                }
            }
    </style>
@endpush

@section('content')
    <div class="content">
        <div class="left-bar"></div>
        <div class="right-bar"></div>

        <div class="single-post-block">
            <div class="row">
                <div class="column column-2 ">
                    <div class="post-img">
                        <div class="post-date card-date">
                            <p class="date-text">✦</p>
                        </div>
                        <img src="{{ asset('storage/service_covers/' . $service->image_path) }}"
                            alt="{{ $service->name }}" width="75%" class="post-featured-img">
                    </div>
                    <div class="inner-content">
                        <h1 class="the-title post-title">
                            {{ $service->name }}
                        </h1>
                        <div class="post-cateogories">
                            <p>Categories : <a href="archive.html"
                                    class="categories-name">{{ $service->category->name }}</a></p>
                        </div>
                    </div>
                </div>
                <div class="column column-2" style="padding-left: 30px;">
                    <div id="calendar"></div>
                    <div id="modalBookingDetail" class="custom-modal">
                    <div class="custom-modal-content">
                        <span class="custom-modal-close" id="closeModalBookingDetail">&times;</span>
                        <h5 class="mb-3">Detail Booking</h5>
                        <div class="mb-2"><strong>Nama Pembooking:</strong> <span id="detailNamaPembooking"></span></div>
                        <div class="mb-2"><strong>Fotografer:</strong> <span id="detailNamaFotografer"></span></div>
                        <div class="mb-2"><strong>Operator:</strong> <span id="detailNamaOperator"></span></div>
                        <div class="mb-2"><strong>Konsep:</strong><br>
                            <img id="detailAdditionalRequestImg" src="" alt="Gambar Request" style="max-width:100%;border-radius:12px;margin-top:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('js')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
    <script>
        const timesData = @json($times);
        const timeSlots = timesData.map(t => ({
            id: t.id,
            label: t.time_start.substr(0, 5) + " - " + t.end_time.substr(0, 5),
            start: t.time_start.substr(0, 5)
        }));

        function addOneDay(dateStr) {
            let d = new Date(dateStr);
            d.setDate(d.getDate() + 1);
            return d.toISOString().split("T")[0];
        }

        document.addEventListener('DOMContentLoaded', function() {
            let bookings = @json($bookings);
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                height: 'auto',
                events: bookings.map(function(booking) {
                    return {
                        id: booking.id,
                        title: booking.name,
                        start: booking.booking_date + 'T' + (booking.time_start || '00:00'),
                        end: booking.booking_date_end ? addOneDay(booking.booking_date_end) + 'T' + (booking.time_end || '23:59') : null,
                        allDay: booking.all_day || false,
                        color: '#ffb347',
                        description: booking.additional_requests || '',
                        nama_pembooking: booking.name,
                        nama_fotografer: booking.name_fg || '-',
                        nama_operator: booking.name_opt || '-',
                        additional_request_img: booking.additional_requests ? '/storage/' + booking.additional_requests : '',
                    };
                }),
                eventClick: function(info) {
                    var event = info.event;
                    document.getElementById('detailNamaPembooking').textContent = event.extendedProps.nama_pembooking;
                    document.getElementById('detailNamaFotografer').textContent = event.extendedProps.nama_fotografer;
                    document.getElementById('detailNamaOperator').textContent = event.extendedProps.nama_operator;
                    var imgUrl = event.extendedProps.additional_request_img || '';
                    var imgEl = document.getElementById('detailAdditionalRequestImg');
                    if (imgUrl) {
                        imgEl.src = imgUrl;
                        imgEl.style.display = 'block';
                    } else {
                        imgEl.src = '';
                        imgEl.style.display = 'none';
                    }
                    document.getElementById('modalBookingDetail').style.display = 'block';
                        // Modal native JS
                        document.addEventListener('DOMContentLoaded', function() {
                            setTimeout(function() {
                                var closeBtn = document.getElementById('closeModalBookingDetail');
                                if (closeBtn) {
                                    closeBtn.onclick = function() {
                                        document.getElementById('modalBookingDetail').style.display = 'none';
                                    };
                                }
                            }, 100);
                            window.onclick = function(event) {
                                var modal = document.getElementById('modalBookingDetail');
                                if (event.target == modal) {
                                    modal.style.display = 'none';
                                }
                            };
                        });
                }
            });
            calendar.render();

            document.getElementById('closeModalBookingDetail').onclick = function() {
                document.getElementById('modalBookingDetail').style.display = 'none';
            };

            window.onclick = function(event) {
                var modal = document.getElementById('modalBookingDetail');
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            };
        });

        $(document).ready(function() {
            $('body').on('submit', '#bookingForm', function(e) {
                e.preventDefault();
                var form = $('#bookingForm')[0];
                var formData = new FormData(form);

                $.ajax({
                    url: "{{ route('landing.service.booking') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(json) {
                        if (json.status == 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Booking Berhasil',
                                text: json.message,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('landing.service.detail', ['slug' => $service->slug]) }}";
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Booking Gagal',
                                text: json.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                })
            });
        });
    </script>

@endpush
