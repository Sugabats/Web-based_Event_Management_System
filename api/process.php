<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Booking.php';
require_once '../library/config.php';

$cmd = $_GET['cmd'] ?? '';

switch($cmd) {
    case 'book':
        bookCalendar();
        break;

    case 'holiday':
        addHoliday();
        break;

    case 'hdelete':
        deleteHoliday();
        break;

    case 'calview':
        calendarView();
        break;

    case 'regConfirm':
        regConfirm();
        break;

    case 'delete':
        regDelete();
        break;

    case 'user':
        userDetails();
        break;

   

    default :
        break;
}

//======================================================================
// ADD HOLIDAY
//======================================================================
function addHoliday() {
    $date   = $_POST['date'];
    $reason = $_POST['reason'];

    $sql = "SELECT * FROM tbl_holidays WHERE date = '$date'";
    $result = dbQuery($sql);

    if (dbNumRows($result) > 0) {
        header('Location: ../views/?v=HOLY&err=' . urlencode('Holiday already exists.'));
        exit();
    }

    dbQuery("INSERT INTO tbl_holidays (date, reason, bdate) VALUES ('$date', '$reason', NOW())");

    header('Location: ../views/?v=HOLY&msg=' . urlencode('Holiday added.'));
    exit();
}

//======================================================================
// BOOK RESERVATION
//======================================================================
function bookCalendar() {

    // ===== 1. READ FORM FIELDS =====
    $event_type  = trim($_POST['event_type'] ?? '');

    // We no longer use individual dropdowns; just label them for the panel
    $main_dish   = 'From menu';
    $dessert     = 'From menu';

    // Build a human-readable list of chosen food items
    $menu_notes = '';
    if (isset($_POST['food_items']) && is_array($_POST['food_items'])) {
        $parts = [];
        foreach ($_POST['food_items'] as $key => $item) {
            if (!empty($item['selected'])) {
                $name = $item['name'] ?? ucwords(str_replace('_',' ',$key));
                $qty  = isset($item['qty']) ? (int)$item['qty'] : 1;
                if ($qty < 1) $qty = 1;
                $parts[] = $name . ' x' . $qty;
            }
        }
        if ($parts) {
            $menu_notes = 'Menu: ' . implode(', ', $parts);
        }
    }

    $name    = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    $rdate   = trim($_POST['rdate'] ?? '');
    $rtime   = trim($_POST['rtime'] ?? '');   // hidden field "HH:MM:SS"
    $ucount  = (int) ($_POST['ucount'] ?? 0);

    // MC / Host option: mamays / client / none
    $hostOption  = $_POST['host_option'] ?? 'none';
    $allowedHost = ['mamays','client','none'];
    if (!in_array($hostOption, $allowedHost, true)) {
        $hostOption = 'none';
    }

    // Total estimated food cost from hidden field
    $food_total = isset($_POST['food_total']) ? (float) $_POST['food_total'] : 0;

    // ===== 2. AUTO END TIME (5 hours) =====
    if ($rtime !== '') {
        $end_time = date("H:i:s", strtotime($rtime . " +5 hours"));
    } else {
        $end_time = null;
    }

    // ===== 3. VALIDATION =====
    if ($event_type==='' || 
        $name==='' || 
        $address==='' || 
        $phone==='' || 
        $email==='' ||
        $rdate==='' ||
        $rtime==='' ||  
        $ucount < 1
    ) {
        header("Location: ../views/?v=DB&err=" . urlencode('Missing required fields.'));
        exit();
    }

    // ===== 4. HOLIDAY CHECK =====
    $hsql = "SELECT 1 FROM tbl_holidays WHERE date = '$rdate'";
    if (dbNumRows(dbQuery($hsql)) > 0) {
        header("Location: ../views/?v=DB&err=" . urlencode('Cannot book on a holiday.'));
        exit();
    }

    // ===== 5. DATE LIMIT: MAX 3 BOOKINGS PER DAY =====
    $countSQL = "
        SELECT COUNT(*) AS total
        FROM tbl_reservations
        WHERE rdate = '$rdate'
          AND status IN ('PENDING','APPROVED')
    ";
    $countRes = dbQuery($countSQL);
    $countRow = dbFetchAssoc($countRes);

    if ((int)$countRow['total'] >= 3)  {
        $msg = 'THIS DATE IS FULLY BOOKED';
        header("Location: ../views/?v=DB&err=" . urlencode($msg));
        exit();
    }

    // ===== 6. PREVENT TIME CONFLICT WITH 2-HOUR GAP =====
    $prepHours    = 2; // 1–2 hours prep time
    $serviceHours = 5; // your fixed event length
    $padAfter     = $serviceHours + $prepHours;

    // Build full DATETIME for the NEW booking
    $newStartDT = $rdate . ' ' . $rtime; // "YYYY-mm-dd HH:ii:ss"
    $newEndDT   = date('Y-m-d H:i:s', strtotime($newStartDT . " +{$serviceHours} hours"));

    $overlapSQL = "
        SELECT 1
        FROM tbl_reservations
        WHERE rdate = '$rdate'
          AND status IN ('PENDING','APPROVED')
          AND (
                '$newStartDT' < DATE_ADD(CONCAT(rdate,' ',rtime), INTERVAL $padAfter HOUR)
            AND '$newEndDT'   > DATE_SUB(CONCAT(rdate,' ',rtime), INTERVAL $prepHours HOUR)
          )
        LIMIT 1
    ";

    if (dbNumRows(dbQuery($overlapSQL)) > 0) {
        $msg = 'This time is already reserved, please pick another time.';
        header('Location: ../views/?v=DB&err=' . urlencode($msg));
        exit();
    }

    // ===== 7. USER RECORD (tbl_users) =====
    $ucheck = dbQuery("SELECT id FROM tbl_users WHERE email='$email' OR name='$name' LIMIT 1");
    if (dbNumRows($ucheck) > 0) {
        $ud  = dbFetchAssoc($ucheck);
        $uid = $ud['id'];
        dbQuery("UPDATE tbl_users 
                 SET name='$name', address='$address', phone='$phone', email='$email' 
                 WHERE id=$uid");
    } else {
        dbQuery("INSERT INTO tbl_users (name,address,phone,email,bdate)
                 VALUES ('$name','$address','$phone','$email',NOW())");
        $uid = dbInsertId();
    }

    // ===== 8. SAVE RESERVATION (tbl_reservations) =====
    $sql = "
        INSERT INTO tbl_reservations 
        (uid, event_type, main_dish, dessert, menu_notes, 
         name, address, phone, email, 
         rdate, rtime, end_time, ucount, 
         host_option, food_total, status)
        VALUES 
        ($uid, '$event_type', '$main_dish', '$dessert', '$menu_notes',
         '$name', '$address', '$phone', '$email',
         '$rdate', '$rtime', '$end_time', $ucount,
         '$hostOption', $food_total, 'PENDING')
    ";

    dbQuery($sql);

    header("Location: ../index.php?msg=" . urlencode('Reservation submitted.'));
    exit();
}

//======================================================================
// RESERVATION APPROVE / DENY + SHORT SMS
//======================================================================
function regConfirm() {
    require_once '../library/functions.php';
    require_once '../library/mail.php';

    if (!isset($_GET['userId'])) {
        die('No user id.');
    }

    $userId = (int) $_GET['userId'];
    $action = $_GET['action'] ?? 'approve';
    $stat   = ($action === 'approve') ? 'APPROVED' : 'DENIED';

    if (!in_array($action, ['approve', 'deny'], true)) {
        die('Invalid action.');
    }

    // 1) Get latest reservation + user info
    $sql = "
        SELECT 
            r.*, 
            u.name  AS user_name,
            u.phone AS user_phone,
            u.email AS user_email
        FROM tbl_reservations r
        JOIN tbl_users u ON u.id = r.uid
        WHERE r.uid = $userId
        ORDER BY r.id DESC
        LIMIT 1
    ";
    $res = dbQuery($sql);

    if (!$res || dbNumRows($res) === 0) {
        die('Reservation not found.');
    }

    $row   = dbFetchAssoc($res);
    $resId = (int)$row['id'];

    // 2) Update status
    dbQuery("UPDATE tbl_reservations SET status = '$stat' WHERE id = $resId");

    // 3) Build SHORT SMS message
    $name       = $row['user_name'];
    $phone      = $row['user_phone'];
    $date       = $row['rdate'];          // booking date
    $event      = $row['event_type'];     // event
    $hostOption = $row['host_option'];    // mc/host
    $foodTotal  = (float)($row['food_total'] ?? 0); // estimated cost

    $startTime = !empty($row['rtime'])
        ? date("g:i A", strtotime($row['rtime']))
        : '-';

    $endTime = !empty($row['end_time'])
        ? date("g:i A", strtotime($row['end_time']))
        : '-';

    // Make host text human-readable like in your views
    if ($hostOption === 'mamays') {
        $hostText = 'Request Host';
    } elseif ($hostOption === 'client') {
        $hostText = 'Provide Host';
    } else {
        $hostText = 'No Host';
    }

    $statusText = ($stat === 'APPROVED') ? 'APPROVED' : 'DENIED';

    // Short, single-line SMS:
    // "Hi John, your reservation is APPROVED. Event: Birthday, Host: Request Host, Cost: ₱5000, Time: 5:00 PM-10:00 PM, Date: 2025-11-30"
    $message = "Hi $name, your reservation is $statusText. "
             . "Event: $event, Host: $hostText, Cost: ₱" . number_format($foodTotal, 0) 
             . ", Time: $startTime-$endTime, Date: $date";

    // 4) Send SMS via ESP32
    if (function_exists('sendSMS') && !empty($phone)) {
        $smsResponse = sendSMS($phone, $message);
        error_log("Reservation SMS to $phone => $smsResponse");
    }

    // 5) Redirect back to dashboard/bookings
    header('Location: ../views/?v=DB&msg=' . urlencode('Reservation status updated.'));
    exit();
}

//======================================================================
// DELETE RESERVATION
//======================================================================
function regDelete() {
    $userId = $_GET['userId'];
    dbQuery("DELETE FROM tbl_reservations WHERE uid = $userId");
    dbQuery("DELETE FROM tbl_users WHERE id = $userId");

    header('Location: ../views/?v=LIST&msg=' . urlencode('User deleted.'));
    exit();
}

//======================================================================
// DELETE HOLIDAY
//======================================================================
function deleteHoliday() {
    $id = $_GET['hId'];
    dbQuery("DELETE FROM tbl_holidays WHERE id = $id");
    header('Location: ../views/?v=HOLY&msg=' . urlencode('Holiday deleted.'));
    exit();
}

//======================================================================
// CALENDAR VIEW
//======================================================================
function calendarView() {
    header('Content-Type: application/json');

    $start = $_GET['start'] ?? $_POST['start'] ?? null;
    $end   = $_GET['end']   ?? $_POST['end']   ?? null;

    if (!$start || !$end) {
        echo json_encode([]);
        return;
    }

    $start = substr($start, 0, 10);
    $end   = substr($end, 0, 10);

    $events = [];

    $sql = "
        SELECT r.id, r.uid, u.name AS u_name, r.event_type, r.rdate, r.rtime, r.end_time,
               r.status, r.host_option
        FROM tbl_reservations r
        JOIN tbl_users u ON u.id = r.uid
        WHERE DATE(r.rdate) >= '$start'
          AND DATE(r.rdate) <= '$end'
        ORDER BY r.rdate ASC
    ";

    $result = dbQuery($sql);

    while ($row = dbFetchAssoc($result)) {
        $startDT = $row['rdate'] . 'T' . $row['rtime'];
        $endDT   = $row['rdate'] . 'T' . $row['end_time'];

        $color = ($row['status'] === 'APPROVED') ? '#00cc00'
               : (($row['status'] === 'DENIED') ? '#ff0000' : '#f39c12');

        $events[] = [
            'id'    => $row['id'],
            'title' => $row['u_name'] . ' (' . ucfirst($row['event_type']) . ')',
            'start' => $startDT,
            'end'   => $endDT,
            'allDay' => false,
            'color' => $color,
            'event_type' => $row['event_type'],
            'status'     => $row['status'],
            'start_time' => $row['rtime'],
            'end_time'   => $row['end_time'],
            'host_option'=> $row['host_option'],
            'url' => '../views/?v=USER&ID=' . $row['uid']
        ];
    }

    // Include holidays
    $res = dbQuery("SELECT * FROM tbl_holidays WHERE date >= '$start' AND date <= '$end'");
    while ($row = dbFetchAssoc($res)) {
        $events[] = [
            'title' => 'Holiday: ' . $row['reason'],
            'start' => $row['date'],
            'allDay' => true,
            'backgroundColor' => '#ffcccc',
            'borderColor' => '#cc0000',
            'color' => '#000000'
        ];
    }

    echo json_encode($events);
}

//======================================================================
// FETCH USER DETAILS
//======================================================================
function userDetails() {
    $id = $_GET['userId'];
    $r = dbQuery("SELECT * FROM tbl_users WHERE id = $id");
    $row = dbFetchAssoc($r);

    echo json_encode([
        'user_id' => $row['id'],
        'address' => $row['address'],
        'phone_no'=> $row['phone'],
        'email'   => $row['email']
    ]);
}

//======================================================================
// UPDATE GUEST COUNT (stub, if you use it elsewhere)
//======================================================================

    // Implement if needed


?>
