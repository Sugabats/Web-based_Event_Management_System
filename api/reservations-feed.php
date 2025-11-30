<?php
// api/reservations-feed.php
declare(strict_types=1);
header('Content-Type: application/json');

require_once __DIR__ . '/../library/database.php'; // gives dbQuery(), dbFetchAssoc(), etc.

$start = $_GET['start'] ?? null;
$end   = $_GET['end']   ?? null;

if (!$start || !$end) {
    echo json_encode([]);
    exit;
}

try {
    $startDate = (new DateTime($start))->format('Y-m-d');
    $endDate   = (new DateTime($end))->format('Y-m-d');
} catch (Throwable $e) {
    echo json_encode([]);
    exit;
}

$events    = [];
$shadeDays = [];

/* =========================
   1. RESERVATIONS (tbl_reservations)
   =========================
   If you don't need reservations on the calendar yet,
   you can temporarily comment this whole block out.
*/

$statusColors = [
    'APPROVED' => '#2ecc71', // green
    'RESERVED' => '#2ecc71', // alias
    'PENDING'  => '#f0ad4e', // amber
    'CANCELED' => '#dc3545', // red
];

$sql = "
    SELECT id, rdate, rtime, end_time, status
    FROM tbl_reservations
    WHERE rdate >= '$startDate'
      AND rdate < '$endDate'
";
$res = dbQuery($sql);

if ($res) {
    while ($row = dbFetchAssoc($res)) {
        $date   = $row['rdate'];
        $time   = $row['rtime'] ?: '00:00:00';
        $status = strtoupper(trim($row['status'] ?? 'APPROVED'));

        $startIso = $date . 'T' . $time;

        if (!empty($row['end_time'])) {
            $endIso = $date . 'T' . $row['end_time'];
        } else {
            $endIso = date('Y-m-d\TH:i:s', strtotime($startIso . ' +1 hour'));
        }

        $events[] = [
            'id'     => 'res_' . $row['id'],
            'title'  => 'Reserved',
            'start'  => $startIso,
            'end'    => $endIso,
            'allDay' => false,
            'color'  => $statusColors[$status] ?? '#2ecc71',
            'extendedProps' => [
                'status' => $status,
            ],
        ];

        $shadeDays[$date] = true;
    }
}

/* Shade days that have at least one reservation */
foreach (array_keys($shadeDays) as $d) {
    $events[] = [
        'start'           => $d,
        'end'             => date('Y-m-d', strtotime($d . ' +1 day')),
        'display'         => 'background',
        'allDay'          => true,
        'backgroundColor' => '#fff3cd',
    ];
}

/* =========================
   2. HOLIDAYS (tbl_holidays)
   =========================
   Table: tbl_holidays
   Columns: id, date, reason, bdate
*/

$hSql = "
    SELECT id, date, reason
    FROM tbl_holidays
    WHERE date >= '$startDate'
      AND date < '$endDate'
";
$hRes = dbQuery($hSql);

if ($hRes) {
    while ($row = dbFetchAssoc($hRes)) {
        $date   = $row['date'];
        $reason = $row['reason'];

        // 2a. background fill for the whole day (red tint)
        $events[] = [
            'start'           => $date,
            'end'             => date('Y-m-d', strtotime($date . ' +1 day')),
            'display'         => 'background',
            'allDay'          => true,
            'backgroundColor' => '#ffcccc',
        ];

        // 2b. visible event with text "Holiday" + description
        $events[] = [
            'id'     => 'hol_' . $row['id'],
            'title'  => 'Holiday',
            'start'  => $date,
            'allDay' => true,
            'color'      => '#cc0000',
            'textColor'  => '#000000',
            'extendedProps' => [
                'description' => $reason,
                'isHoliday'   => true,
            ],
        ];
    }
}

echo json_encode($events);
exit;
