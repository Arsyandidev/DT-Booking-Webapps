@extends('layouts.landing')
@push('css')
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
    <style>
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

        .fc {width: 100%;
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

        /* Calendar day frame spacing */
        .fc .fc-daygrid-day-frame {
            padding: 4px;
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

        /* Responsive Styles */
        @media screen and (max-width: 768px) {
            #calendar {
                padding: 15px;
            }

            .fc .fc-toolbar {
                flex-direction: column;
                gap: 10px;
                margin-bottom: 15px;
            }

            .fc .fc-toolbar-title {
                font-size: 16px;
            }

            .fc .fc-button {
                padding: 6px 10px;
                font-size: 11px;
            }

            .fc .fc-daygrid-day-number {
                font-size: 11px;
                padding: 4px;
            }

            .fc .fc-col-header-cell {
                font-size: 10px;
                padding: 8px 0;
            }

            .fc .fc-daygrid-day {
                height: 40px;
            }
        }

        @media screen and (max-width: 480px) {
            #calendar {
                padding: 12px;
            }

            .fc .fc-toolbar-title {
                font-size: 14px;
            }

            .fc .fc-daygrid-day {
                height: 35px;
            }

            .fc .fc-daygrid-day-number {
                font-size: 10px;
            }

            .fc .fc-col-header-cell {
                font-size: 9px;
            }
        }
    </style>
@endpush
@section('content')
<section class="content">
            <div class="top-bar"></div>
            <div class="left-bar"></div>
            <div class="right-bar"></div>

            <!-- Intro Block -->
            <div class="intro-block">
                <div class="container">
                    <div class="row clearfix">
                        <div class="column column-2 intro-image-wrap" data-aos="fade-right">
                            <img src="{{ asset('landing') }}/img/bg1.png" alt="intro-img" class="intro-img">
                        </div>
                        <div class="column column-2 intro-text-wrap" data-aos="fade-left">
                            <h3 class="sub-title">Full Creative Value</h3>
                            <h2 class="the-title">
                                Dua Transisi Studio
                            </h2>
                            <span class="divider-separator"></span>
                            <div class="bottom-text clearfix">
                                <div class="intro-desc">
                                    <p>Studio terbesar nomor #1 di Kota Bogor</p>
                                </div>
                                <div class="intro-button">
                                    <a href="#calendar" class="button style-3">Lihat Jadwal</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="services-block" style="margin-top: 0; padding-bottom: 0;">
                <div class="container">
                    <div class="row title-wrap clearfix" style="margin-bottom: 3%">
                        <div class="column column-1 opacity1">
                            <h2 class="the-title">
                                Call to Action <br> Dua Transisi Studio
                            </h2>
                            <span class="divider-separator"></span>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($services as $service)
                            <div class="column column-3">
                                <div class="services-card-wrap">
                                    <div class="img-service-icon-wrap">
                                        <img src="{{ asset('storage/service_covers/' . $service->image_path) }}" alt="service-icon" class="service-icon" width="171"
                                            height="150">
                                    </div>
                                    <div class="service-desc-wrap">
                                        <p class="service-title">{{ $service->name }}</p>
                                        <button class="button style-3" style="padding: 1rem 1rem 1rem 1rem; font-size: 1.2rem; cursor: pointer">Hubungi Kami <i class="fa fa-long-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- end Intro block -->
            <div class="services-block" style="margin-top: 0; padding-bottom: 0;">
                <div class="container">
                    <div class="row title-wrap clearfix" style="margin-bottom: 3%">
                        <div class="column column-1 opacity1">
                            <h2 class="the-title">
                                Kalender Booking <br> Dua Transisi
                            </h2>
                            <span class="divider-separator"></span>
                        </div>
                    </div>
                    <div class="row">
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

            <!-- Services Block -->
            <div class="services-block" style="margin-top: 0;">
                <div class="container">
                    <div class="row title-wrap clearfix">
                        <div class="column column-1 opacity1">
                            <h2 class="the-title">
                                A Good Ending Is The Most Important
                            </h2>
                            <span class="divider-separator"></span>
                        </div>
                    </div>
                    <div class="services-list-wrap clearfix opacity1" data-aos="fade-up">
                        <div class="column column-3">
                            <div class="services-card-wrap">
                                <div class="img-service-icon-wrap">
                                    <img src="{{ asset('landing') }}/img/feature-1.png" alt="service-icon" class="service-icon" width="171"
                                        height="150">
                                </div>
                                <div class="service-desc-wrap">
                                    <p class="service-title">Studio Photography</p>
                                    <p class="service-desc">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus
                                        nec
                                        ullamcorper mattis, pulvinar dapibus leo.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="column column-3">
                            <div class="services-card-wrap">
                                <div class="img-service-icon-wrap">
                                    <img src="{{ asset('landing') }}/img/feature-2.png" alt="service-icon" class="service-icon" width="171"
                                        height="150">
                                </div>
                                <div class="service-desc-wrap">
                                    <p class="service-title">Studio Videography</p>
                                    <p class="service-desc">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus
                                        nec
                                        ullamcorper mattis, pulvinar dapibus leo.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="column column-3">
                            <div class="services-card-wrap">
                                <div class="img-service-icon-wrap">
                                    <img src="{{ asset('landing') }}/img/feature-3.png" alt="service-icon" class="service-icon" width="171"
                                        height="150">
                                </div>
                                <div class="service-desc-wrap">
                                    <p class="service-title">Print Studio</p>
                                    <p class="service-desc">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus
                                        nec
                                        ullamcorper mattis, pulvinar dapibus leo.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end Services block -->

            <!-- Contant  Block -->
            <div class="contact-block contact-block-3">
                <div class="container">
                    <div class="row">
                        <div class="column column-1" data-aos="fade-up">
                            <h5 class="sub-title">So What's Next?</h5>
                            <h2 class="the-title">
                                <a href="contact.html">
                                    Are You Ready? <span>Let’s Work!</span>
                                </a>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end Contact block -->
        </section>
@endsection
@push('js')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
    <script>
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
    </script>
@endpush
