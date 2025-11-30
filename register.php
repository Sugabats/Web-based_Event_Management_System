<?php
require_once './library/config.php';
require_once './library/functions.php';

$errorMessage = '&nbsp;';
if (isset($_POST['register'])) {
    $fullName = $_POST['full_name'];
    $contactNo = $_POST['contact_no'];
    $username = $_POST['new_username'];
    $password = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($password !== $confirmPassword) {
        $errorMessage = "Passwords do not match!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO tbl_users (full_name, contact_no, username, password) 
                VALUES ('$fullName', '$contactNo', '$username', '$hashedPassword')";
        $result = dbQuery($sql);

        if ($result) {
            header("Location: login.php?msg=registered");
            exit;
        } else {
            $errorMessage = "Failed to register. Try another username.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Create Account</title>
  <link rel="stylesheet" href="<?php echo WEB_ROOT;?>bootstrap/css/bootstrap.min.css">
  <style>
    body {
      background: url("<?php echo WEB_ROOT;?>/img/bg.jpg") center/cover fixed;
      font-family: "Poppins", sans-serif;
      display: flex; align-items: center; justify-content: center;
      height: 100vh; margin: 0;
    }

    .register-card {
      width: 420px; max-width: 90%;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 8px;
      padding: 38px 40px 46px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
      backdrop-filter: blur(12px);
      color: #fff;
    }

    .register-card h1 {
      font-size: 24px; margin-bottom: 24px; text-align: center;
    }

    .input-group {
      position: relative;
      margin-bottom: 18px;
    }

    .input-group input {
      width: 100%;
      padding: 12px 14px;
      border: none;
      border-radius: 4px;
      background: rgba(255, 255, 255, 0.9);
      color: #222;
    }

    .btn-register {
      width: 100%;
      padding: 14px 0;
      background: #E1404d;
      color: #fff;
      font-weight: 600;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background .3s;
    }

    .btn-register:hover {
      background: #000;
    }

    .alert {
      background: rgba(255, 0, 0, 0.7);
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      font-size: 14px;
    }

    a {
      color: #fff;
      display: block;
      text-align: center;
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <div class="register-card">
    <h1>Create Your Account</h1>

    <?php if ($errorMessage != '&nbsp;') { ?>
      <div class="alert"><?php echo $errorMessage; ?></div>
    <?php } ?>
<!-- createAccount.php -->
<form action="process.php?cmd=create" method="POST">
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>
    <div class="form-group">
        <label for="address">Address</label>
        <input type="text" class="form-control" id="address" name="address" required>
    </div>
    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="text" class="form-control" id="phone" name="phone" required>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="form-group">
        <label for="type">User Type</label>
        <select class="form-control" id="type" name="type" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Create Account</button>
</form>


    <a href="login.php">Back to Login</a>
  </div>
</body>
</html>