<?php /* views/calendar.php */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Reservations Calendar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- FullCalendar -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.14/main.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo WEB_ROOT; ?>css/theme.css">
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.14/index.global.min.js"></script>

  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 1rem; }
    #calendar { max-width: 1100px; margin: 0 auto; }
    .legend { max-width: 1100px; margin: .5rem auto 1rem; display:flex; gap:1rem; align-items:center; flex-wrap:wrap; }
    .legend .chip { display:inline-flex; align-items:center; gap:.4rem; }
    .legend .dot { width:12px; height:12px; border-radius:50%; display:inline-block; }
  .fc-daygrid-event.holiday-event {
    background-color: #cc0000 !important; /* solid red */
    border: none !important;
    color: #ffffff !important;
    border-radius: 0 !important;
    margin: 0 !important;
    box-sizing: border-box;
    padding: 2px 4px;
  }

  </style>
</head>
<body>

<h2>Reservations Calendar</h2>

<div class="legend">
  <span class="chip"><span class="dot" style="background:#2ecc71"></span> Reserved</span>
  <span class="chip"><span class="dot" style="background:#f0ad4e"></span> Pending</span>
  <span class="chip"><span class="dot" style="background:#dc3545"></span> Canceled (hidden by default)</span>
  <span class="chip"><span class="dot" style="background:#fff3cd; border:1px solid #ffe8a1;"></span> Day has bookings</span>
  <span class="chip"><span class="dot" style="background:#ffcccc; border:1px solid #cc0000;"></span> Holiday</span>
</div>

<div id="calendar"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var el = document.getElementById('calendar');

  var calendar = new FullCalendar.Calendar(el, {
    initialView: 'dayGridMonth',
    height: 'auto',
    expandRows: true,
    dayMaxEvents: 3,   // we only ever have up to 3 anyway
    headerToolbar: {
      left:   'prev,next today',
      center: 'title',
      right:  'dayGridMonth,timeGridWeek,timeGridDay'
    },
    eventClassNames: function(arg) {
    if (arg.event.extendedProps.isHoliday) {
      return ['holiday-event'];   // 👈 apply our CSS above
    }
    return [];
  },
    // 👉 use our new JSON feed
    events: '<?php echo WEB_ROOT; ?>api/reservations-feed.php',

    eventTimeFormat: { hour: 'numeric', minute: '2-digit', hour12: true },

    eventDidMount: function(info) {

    // === HOLIDAY STYLE ===
    if (info.event.extendedProps.isHoliday) {

      // replace content with Holiday + description
      info.el.innerHTML =
        '<b>Holiday</b><br>' +
        '<span style="font-size:0.8em;">' +
        (info.event.extendedProps.description || '') +
        '</span>';

      // tooltip (optional)
      tippy(info.el, {
        content: '<b>Holiday</b><br>' +
                 (info.event.extendedProps.description || ''),
        allowHTML: true,
        placement: 'top',
        theme: 'light-border'
      });

      return;
    }

      // === NORMAL RESERVATION TOOLTIP ===
      let html = `
        <b>${info.event.title}</b><br>
        ${info.event.extendedProps.event_type ? 'Event: ' + info.event.extendedProps.event_type + '<br>' : ''}
        ${info.event.extendedProps.start_time ? 'Start: ' + info.event.extendedProps.start_time + '<br>' : ''}
        ${info.event.extendedProps.end_time ? 'End: ' + info.event.extendedProps.end_time + '<br>' : ''}
        ${info.event.extendedProps.status ? 'Status: ' + info.event.extendedProps.status + '<br>' : ''}
      `;

      tippy(info.el, {
        content: html,
        allowHTML: true,
        placement: 'top',
        theme: 'light-border'
      });
    },

    eventClick: function(info) {
      info.jsEvent.preventDefault();
      if (info.event.url) {
        window.open(info.event.url, '_blank');
      }
    }
  });

  calendar.render();
});
</script>

<link rel="stylesheet" href="https://unpkg.com/tippy.js@6/themes/light-border.css" />
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>
</body>
</html>
