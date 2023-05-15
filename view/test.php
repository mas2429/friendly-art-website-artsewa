<!-- https://getbootstrap.com/docs/4.0/getting-started/introduction/ -->
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>

<!-- && $_SESSION['loggedin'] -->
------------------------------------------------
<a href="login.php">Session Login Link</a>
------------------------------------------------
<?php 
require_once("../controller/config.php");
session_start();
 
    //session start and destroy after 11 mins
    // Unset all of the session variables.
    $_SESSION = array();

    // If it's desired to kill the session, also delete the session cookie.
    // Note: This will destroy the session, and not just the session data!
    if(ini_get("session.use_cookies")){
        $params=session_get_cookie_params();
        setcookie(
            session_name(),'', time()-42000, 
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
            
        );
    }


if(isset($_SESSION['loggedin'])==true){
    echo 'You are logged in as'.$username;
} else{
    echo'Please login first';
    header('login.php');
}

?>

<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Holy guacamole!</strong> You should check in on some of those fields below.
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
</body>
<script>
    $('.alert').alert('close');
</script>
</html>
