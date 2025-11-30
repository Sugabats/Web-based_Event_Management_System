<?php 

require_once '../library/config.php';
require_once '../library/functions.php';
require_once '../library/mail.php';

$cmd = isset($_GET['cmd']) ? $_GET['cmd'] : '';

switch($cmd) {
	
	case 'create':
		createUser();
	break;
	
	case 'change':
		changeStatus();
	break;
	
	default :
	break;
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture form data
    $event_type = $_POST['event_type'];  // Event type selection
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $rdate = $_POST['rdate'];
    $ucount = $_POST['ucount'];
	$main_dish = trim($_POST['main_dish'] ?? '');
	$dessert   = trim($_POST['dessert'] ?? '');
	
	if ($main_dish==='' || $dessert==='') {
    header('Location: ../views/?v=DB&err=' . urlencode('Please select a main dish and dessert.'));
    exit();
}
    // Check if any required field is missing
    if (empty($event_type) || empty($name) || empty($address) || empty($phone) || empty($email)) {
        die("Some required fields are missing.");
    }

    // Prepare SQL query
    $sql = "INSERT INTO tbl_reservations (uid, event_type, main_dish, dessert, name, address, phone, email, rdate, rtime, end_time, ucount, status)
    VALUES ($uid, '$event_type', '$main_dish', '$dessert', '$name', '$address', '$phone', '$email', '$rdate', '$rtime', '$end_time', $ucount, 'PENDING')
";

    // Prepare the statement and bind parameters
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssssi", $event_type, $name, $address, $phone, $email, $rdate, $ucount);

        // Execute and check for errors
        if ($stmt->execute()) {
            echo "Booking successfully saved!";
        } else {
            echo "Error saving booking: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}



function createUser() {
	$name 		= $_POST['name'];
	$address 	= $_POST['address'];
	$phone 		= $_POST['phone'];
	$email 		= $_POST['email'];
	$type		= $_POST['type'];
	
	//TODO first check if that date has a holiday
	$hsql	= "SELECT * FROM tbl_users WHERE name = '$name'";
	$hresult = dbQuery($hsql);
	if (dbNumRows($hresult) > 0) {
		$errorMessage = 'User with same name already exist. Please try another day.';
		header('Location: ../views/?v=CREATE&err=' . urlencode($errorMessage));
		exit();
	}
	$pwd = random_string();
	$sql = "INSERT INTO tbl_users (name, pwd, address, phone, email, type, status, bdate)
			VALUES ('$name', '$pwd', '$address', '$phone', '$email', '$type', 'active', NOW())";	
	dbQuery($sql);
	
	//send email on registration confirmation
	$bodymsg = "User $name booked the date slot on $bkdate. Requesting you to please take further action on user booking.<br/>Mbr/>Tousif Khan";
	$data = array('to' => '$email', 'sub' => 'Booking on $rdate.', 'msg' => $bodymsg);
	//send_email($data);
	header('Location: ../views/?v=USERS&msg=' . urlencode('User successfully registered.'));
	exit();
}

//http://localhost/houda/views/process.php?cmd=change&action=inactive&userId=1
function changeStatus() {
	$action 	= $_GET['action'];
	$userId 	= (int)$_GET['userId'];
	
	
	$sql = "UPDATE tbl_users SET status = '$action' WHERE id = $userId";	
	dbQuery($sql);
	
	//send email on registration confirmation
	$bodymsg = "User $name booked the date slot on $bkdate. Requesting you to please take further action on user booking.<br/>Mbr/>Tousif Khan";
	$data = array('to' => '$email', 'sub' => 'Booking on $rdate.', 'msg' => $bodymsg);
	//send_email($data);
	header('Location: ../views/?v=USERS&msg=' . urlencode('User status successfully updated.'));
	exit();
}
?>