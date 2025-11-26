@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div id='calendar'></div>
        </div>
    </div>
</div>

<!-- Modal Bootstrap untuk detail event -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="eventModalLabel">Detail Booking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Nama Pembooking:</strong> <span id="modalTitle"></span></p>
        <p><strong>Fotografer:</strong> <span id="modalDesc"></span></p>
        <p><strong>Operator:</strong> <span id="modalDatetime"></span></p>
        <p><strong>Konsep:</strong> <span id="modalStart"></span></p>
        <p><strong>Konsep:</strong><br>
            <img id="detailAdditionalRequestImg" src="" alt="Gambar Request" style="max-width:100%;border-radius:12px;margin-top:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

<style>
    ul, li, a {
        text-decoration: none !important;
    }
</style>

<script>
    function addOneDay(dateStr) {
        let d = new Date(dateStr);
        d.setDate(d.getDate() + 1);
        return d.toISOString().split("T")[0];
    }

    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var bookings = @json($bookings);
        console.log(bookings);


        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
            },
            events: bookings.map(function(booking) {
                return {
                    title: booking.name,
                    start: booking.booking_date + 'T' + (booking.time_start || '00:00'),
                    end: booking.booking_date_end ? addOneDay(booking.booking_date_end) + 'T' + (booking.time_end || '23:59') : null,
                    allDay: booking.all_day || false,
                    color: '#ffb347',
                    description: booking.additional_requests || ''
                };
            }),
            locale: 'id',
            height: 'auto',
            eventClick: function(info) {
                console.log(info.event);
                // Isi modal dengan data event
                document.getElementById('modalTitle').textContent = info.event.title;
                document.getElementById('modalDesc').textContent = info.event.extendedProps.description || '-';
                document.getElementById('modalDatetime').textContent = info.event.label;
                document.getElementById('modalStart').textContent = info.event.start ? info.event.start.toLocaleString('id-ID') : '-';
                document.getElementById('modalEnd').textContent = info.event.end ? info.event.end.toLocaleString('id-ID') : '-';
                // Tampilkan modal
                var eventModal = new bootstrap.Modal(document.getElementById('eventModal'));
                eventModal.show();
            }
        });
        calendar.render();
    });
</script>
@endsection
