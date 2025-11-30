<?php
require_once('mail.php');

function getSmsGateway($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone); // remove non-numbers

    // SMART / TNT
    $smart_prefixes = [
        '0908','0909','0910','0911','0912','0913','0914','0918','0919',
        '0920','0921','0928','0929','0930','0938','0939','0946','0947','0948','0949',
        '0989','0998','0999'
    ];

    // GLOBE / TM
    $globe_prefixes = [
        '0905','0906','0915','0916','0917','0926','0927','0935','0936','0937',
        '0945','0953','0954','0955','0956','0965','0966','0967','0975','0976','0977','0978','0979',
        '0995','0996','0997'
    ];

    // DITO
    $dito_prefixes = ['0991','0992','0993','0994'];

    $prefix = substr($phone, 0, 4);

    if (in_array($prefix, $smart_prefixes)) {
        return $phone . "@smart.com.ph";
    }
    if (in_array($prefix, $globe_prefixes)) {
        return $phone . "@globe.com.ph";
    }
    if (in_array($prefix, $dito_prefixes)) {
        return $phone . "@dito.ph";
    }

    return false;
}
function checkFDUser()
{
	if (!isset($_SESSION['calendar_fd_user'])) {
		header('Location: ' . WEB_ROOT . 'login.php');
		exit;
	}
	// the user want to logout
	if (isset($_GET['logout'])) {
		doLogout();
	}
}

function doLogin()
{
    // read form values
    $name = trim($_POST['name'] ?? '');
    $pwd  = trim($_POST['pwd'] ?? '');

    if ($name === '' || $pwd === '') {
        return 'Please enter both username and password.';
    }

    // look for a matching user in tbl_users
    $sql = "
        SELECT *
        FROM tbl_users
        WHERE name = '$name'
          AND pwd  = '$pwd'
          AND status = 'active'
        LIMIT 1
    ";

    $result = dbQuery($sql);

    if (dbNumRows($result) === 1) {
        $row = dbFetchAssoc($result);

        // save user info into session
        $_SESSION['calendar_fd_user']      = $row;
        $_SESSION['calendar_fd_user_name'] = $row['name'];
        $_SESSION['calendar_fd_user_type'] = $row['type'] ?? 'user';

        // go to dashboard
        header('Location: index.php');
        exit();
    } else {
        return 'Invalid username or password. Please try again.';
    }
}
/*
	Logout a user
*/
function doLogout()
{
	if (isset($_SESSION['calendar_fd_user'])) {
		unset($_SESSION['calendar_fd_user']);
		//session_unregister('hlbank_user');
	}
	header('Location: index.php');
	exit();
}

function getBookingRecords() {
    $records = [];

    $sql = "
        SELECT 
            u.id   AS uid,
            u.name AS user_name,
            u.phone,
            u.email,

            r.id        AS rid,
            r.ucount    AS ucount,
            r.rdate,
            r.rtime,
            r.end_time,
            r.status,
            r.comments,

            r.event_type,
            r.main_dish,
            r.dessert,
            r.menu_notes,
            r.host_option,
            r.food_total
        FROM tbl_reservations r
        JOIN tbl_users u ON u.id = r.uid
        ORDER BY r.rdate ASC, r.rtime ASC
    ";

    $result = dbQuery($sql);

    while ($row = dbFetchAssoc($result)) {
        $records[] = [
            "id"          => $row['rid'],
            "user_id"     => $row['uid'],
            "user_name"   => $row['user_name'],
            "user_phone"  => $row['phone'],
            "user_email"  => $row['email'],

            "count"       => $row['ucount'],
            "res_date"    => $row['rdate'],
            "rtime"       => $row['rtime'],
            "end_time"    => $row['end_time'],
            "status"      => $row['status'],
            "comments"    => $row['comments'],

            "event_type"  => $row['event_type'],
            "main_dish"   => $row['main_dish'],
            "dessert"     => $row['dessert'],
            "menu_notes"  => $row['menu_notes'],
            "host_option" => $row['host_option'],
            "food_total"  => $row['food_total'],
        ];
    }

    return $records;
}

function getUserRecords(){
	$per_page = 20;
	$page = (isset($_GET['page']) && $_GET['page'] != '') ? $_GET['page'] : 1;
	$start 	= ($page-1)*$per_page;
	
	$type = $_SESSION['calendar_fd_user']['type'];
	if($type == 'student') {
		$id = $_SESSION['calendar_fd_user']['id'];
		$sql = "SELECT  * FROM tbl_users u WHERE type != 'admin' AND id = $id ORDER BY u.id DESC";
	}
	else {
		$sql = "SELECT  * FROM tbl_users u WHERE type != 'admin' ORDER BY u.id DESC LIMIT $start, $per_page";
	}
	
	//echo $sql;
	$result = dbQuery($sql);
	$records = array();
	while($row = dbFetchAssoc($result)) {
		extract($row);
		$records[] = array("user_id" => $id,
			"user_name" => $name,
			"user_phone" => $phone,
			"user_email" => $email,
			"type" => $type,
			"status" => $status,
			"bdate" => $bdate
		);	
	}
	return $records;
}

function getHolidayRecords() {
	$per_page = 10;
	$page 	= (isset($_GET['page']) && $_GET['page'] != '') ? $_GET['page'] : 1;
	$start 	= ($page-1)*$per_page;
	$sql 	= "SELECT * FROM tbl_holidays ORDER BY id DESC LIMIT $start, $per_page";
	//echo $sql;
	$result = dbQuery($sql);
	$records = array();
	while($row = dbFetchAssoc($result)) {
		extract($row);
		$records[] = array("hid" => $id, "hdate" => $date,"hreason" => $reason);	
	}//while
	return $records;
}

function generateHolidayPagination() {
	$per_page = 10;
	$sql 	= "SELECT * FROM tbl_holidays";
	$result = dbQuery($sql);
	$count 	= dbNumRows($result);
	$pages 	= ceil($count/$per_page);
	$pageno = '<ul class="pagination pagination-sm no-margin pull-right">';
	for($i=1; $i<=$pages; $i++)	{
		$pageno .= "<li><a href=\"?v=HOLY&page=$i\">".$i."</a></li>";
	}
	$pageno .= 	"</ul>";
	return $pageno;
}

function generatePagination(){
	$per_page = 10;
	$sql 	= "SELECT * FROM tbl_users";
	$result = dbQuery($sql);
	$count 	= dbNumRows($result);
	$pages 	= ceil($count/$per_page);
	$pageno = '<ul class="pagination pagination-sm no-margin pull-right">';
	for($i=1; $i<=$pages; $i++)	{
	//<li><a href="#">1</a></li>
		//$pageno .= "<a href=\"?v=USER&page=$i\"><li id=\".$i.\">".$i."</li></a> ";
		$pageno .= "<li><a href=\"?v=USER&page=$i\">".$i."</a></li>";
	}
	$pageno .= 	"</ul>";
	return $pageno;
}


function updateGuests() {
    // Make sure we got the data
    if (!isset($_POST['eventId'], $_POST['guestCount'])) {
        header('Location: ../views/?v=LIST&err=' . urlencode('Missing guest data.'));
        exit();
    }

    $eventId    = (int)$_POST['eventId'];
    $guestCount = max(0, (int)$_POST['guestCount']);  // no negative numbers

    // Update the reservation guest count
    $sql = "UPDATE tbl_reservations
            SET ucount = $guestCount
            WHERE id = $eventId";

    dbQuery($sql);

    // Go back to the event list page with a success message
    header('Location: ../views/?v=LIST&msg=' . urlencode('Guest count updated.'));
    exit();
}

?>