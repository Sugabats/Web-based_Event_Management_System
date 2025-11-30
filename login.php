<?php
require_once './library/config.php';
require_once './library/functions.php';

$errorMessage = '&nbsp;';
if (isset($_POST['name']) && isset($_POST['pwd'])) {
    $result = doLogin();        // 👈 calls this function
    if ($result != '') {
        $errorMessage = $result;
    }
}

?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login</title>
    
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="<?php echo WEB_ROOT;?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="<?php echo WEB_ROOT;?>dist/css/AdminLTE.css">
    
	<link href="<?php echo WEB_ROOT; ?>library/spry/textfieldvalidation/SpryValidationTextField.css" rel="stylesheet" type="text/css" />
	<script src="<?php echo WEB_ROOT; ?>library/spry/textfieldvalidation/SpryValidationTextField.js" type="text/javascript"></script>
	
	<link href="<?php echo WEB_ROOT; ?>library/spry/passwordvalidation/SpryValidationPassword.css" rel="stylesheet" type="text/css" />
	<script src="<?php echo WEB_ROOT; ?>library/spry/passwordvalidation/SpryValidationPassword.js" type="text/javascript"></script>

   
  </head>
  <style>
 body.login-page{
  background:url("<?php echo WEB_ROOT;?>/img/bg.jpg") center/cover fixed;
  font-family:"Poppins",Helvetica,Arial,sans-serif;
  display:flex;align-items:center;justify-content:center;
  min-height:100vh;margin:0;
}

body.login-page::before{
  content:"";
  position:fixed;inset:0;
  background:rgba(0,0,0,.55);  
  backdrop-filter:blur(2px);
  z-index:-1;
}

.login-card{
  width:420px;max-width:90%;
  background:rgba(255,255,255,.10);        
  border:1px solid rgba(255,255,255,.25);
  border-radius:8px;padding:38px 40px 46px;
  box-shadow:0 10px 25px rgba(0,0,0,.35);
  backdrop-filter:blur(12px);
  text-align:center;color:#fff;
}

.login-card h1{
  font-size:24px;font-weight:600;line-height:1.3;margin:0 0 26px;
  text-shadow:0 1px 3px rgba(0,0,0,.6);
}

.input-group{position:relative;margin-bottom:20px;}
.input-group input{
  width:130%;padding:15px 18px 15px 50px;
  font-size:15px;border:none;border-radius:4px;
  background:rgba(255,255,255,.80);color:#222;
  outline:none;transition:background .2s;
}
.input-group input:focus{background:#fff;}
.input-group .icon{
  position:absolute;left:18px;top:50%;
  transform:translateY(-50%);
  font-size:18px;color:#777;
}

.btn-login{
  width:100%;padding:14px 0;border:none;
  background:#E1404d;color:#fff;font-weight:600;
  border-radius:4px;letter-spacing:.5px;cursor:pointer;
  transition:background .25s,transform .15s;
}
.btn-login:hover{background:black;}
.btn-login:active{transform:scale(.98);}

.alert{padding:10px 14px;margin-bottom:18px;font-size:14px;}
  </style>
</style>
  <body class="hold-transition login-page">
  <div class="login-card">
  <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
    <img src="<?php echo WEB_ROOT;?>/img/logo.jpg" alt="Logo" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; margin-right: 15px;">
    <h1 style="text-align: left; font-size: 20px; line-height: 1.4;"> &nbsp &nbsp &nbsp &nbsp &nbsp  Mamay’s Payag<br>Event Management System</h1>
  </div>
<?php if($errorMessage != '&nbsp;'){ ?>
  <div class="alert alert-danger">
    <strong>Oops!</strong> <?php echo $errorMessage;?>
  </div>
<?php } ?>

<form action="" method="post">
  <div class="input-group">
    <span class="icon"><i class="fa fa-user"></i></span>
    <input type="text" name="name" placeholder="Username" id="username">
  </div>

  <div class="input-group">
    <span class="icon"><i class="fa fa-lock"></i></span>
    <input type="password" name="pwd" placeholder="Password" id="password">
  </div>

  <div style="display: flex; gap: 10px;">
  <button type="submit" class="btn-login" style="flex: 1;">Sign In</button>
  <a href="register.php" class="btn-login" style="flex: 1; text-align: center; text-decoration: none; display: inline-block; line-height: 38px;">Create Account</a>
</div>
</form>

</div>
    </div>

  </body>
<script>
<!--
var sprytf_name = new Spry.Widget.ValidationTextField("sprytf_name", "none", {minChars:4, validateOn:["blur", "change"]});
var sprytf_pwd = new Spry.Widget.ValidationPassword("sprytf_pwd", {minChars:4, maxChars: 12, validateOn:["blur", "change"]});
</script>
</html>
