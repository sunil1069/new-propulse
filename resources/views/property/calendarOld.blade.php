<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Property Availability Calendar</title>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 40px;
            background-color: #f8f9fa;
        }
        #calendar {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <h2 class="text-center mb-4">Property Availability Calendar</h2>
    <div id="calendar"></div>
    
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
   <script>
$(document).ready(function () {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek'
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            $.ajax({
                url: "{{ route('availability', $property->id) }}",
                type: "POST",
                dataType: "json",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    from: fetchInfo.startStr,
                    to: fetchInfo.endStr
                },
                success: function(data) {
                    console.log("Calendar data:", data);
                    let events = [];

                    data.calendar.forEach(function(day) {
                     
                        events.push({
                            title: `RATE: ${day.price} USD`,
                            start: day.date,
                            allDay: true,
                            color: "#7b7ff7"
                        });

                        
                        if (day.status === "booked" && day.booking) {
                            events.push({
                                title: day.booking.name,
                                start: day.booking.from_date,
                                end: day.booking.to_date,
                                allDay: true,
                                color: "#28a745"
                            });
                        }
                    });

                    successCallback(events);
                },
                error: function(err) {
                    console.error("Calendar fetch error:", err);
                    failureCallback(err);
                }
            });
        }
    });

    calendar.render();
});
</script>

</body>
</html>
