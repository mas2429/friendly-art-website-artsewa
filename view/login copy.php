	<!-- #login page from html form including php
	#error message inside form field -->
	<!DOCTYPE html>
	<?php
    require_once("../controller/config.php");
	$modal=false;
	// echo ' modal false =Correct username and/or password! Move to next page';         
    ?>
<html>
		<head>
			<meta charset="utf-8">
			<title>Login Page</title>
			<link rel="stylesheet" href="../assets/css/style.css" type="text/css"/>
		</head>
		<body>
		
		<div class="register">	
			<h1>LOGIN</h1>
			<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
			

				
				<div class="form-control">
					<label for="username" class="form-control">
						Username
					</label>
					<input type="text" name="username" required autocomplete="off"> 
					<p></p>
				</div>
				
				<div class="form-control">
					<label for="password" class="form-control">
						Password
					</label>
					<input type="password" name="password" required autocomplete="off">
				</div>
				<!--if multiple login attempts mistake 
					<div class="form-control">
					<p style="text-align:right">
						<a href="#view/reset.html" target="_blank" id="resetpassword">
							Forgot Password?
						</a> 
					</p>
				</div> -->
				<input type="submit" value="Submit">

			</form>
		<!-- div class login ends here -->
		</div>
		<div class="register-out">
			<p>
			Have not registered yet? <a href ="../view/register.html"> Click here</a>
			</p>
			<!-- <p>
					<button onsubmit ="#" btn-primary name="facebooklogin"> 
						Register with Gmail</a>
			</p>	 -->
		</div>
	</body>
</html>
	<?php
// Now we check if the data from the login form was submitted, isset() will check if the data exists.
// Could not get the data that should have been sent.
// link back to login page -ajax "<a href='/index.html'>Try again</a>"'
 if ( (!isset($_POST['username'], $_POST['password']) )){
	$modal=true;
	exit('Please fill both the username and password fields!');
} 
		if ($modal) 
		{
			echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Holy guacamole!</strong> You should check in on some of those fields below.
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			</button>
		  </div>';
			// echo 'Please fill both the username and password fields!';
		}else{
			echo 'Incorrect username and/or password! Try again';
		}
		?>

// Prepare our SQL, preparing the SQL statement will prevent SQL injection.
// Bind parameters (s = string, i = int, b = blob, etc), in our case the username is a string so we use "s"
// Store the result so we can check if the account exists in the database.
// Account exists, now we verify the password.
// Note: remember to use password_hash in your registration file to store the hashed passwords.
// Verification success! User has logged-in!
// Create sessions, so we know the user is logged in, they basically act like cookies but remember the data on the server.

if ($stmt = $link->prepare('SELECT id, password FROM accounts WHERE username = ?')) 
{
$stmt->bind_param('s', $_POST['username']);
$stmt->execute();
$stmt->store_result();
session_start();

if ($stmt->num_rows > 0) {
	$stmt->bind_result($id, $password);
	$stmt->fetch();
  
	if (password_verify($_POST['password'], $password)) {
		session_regenerate_id();
		$_SESSION['loggedin'] = TRUE;
		$_SESSION['name'] = $_POST['username'];
		$_SESSION['id'] = $id;
		
		header('Location: ../view/read.php');
	} 
	else {
		// Incorrect password 
		// redirect to login page with error messge incorrect username and password. Try again
		// header('Location: ../view/error/login-error.html');
		$modal=true;
		// echo 'Incorrect username and/or password! Try again';         
		
	}
} 

else {    
	$modal1=true;
	// Incorrect password 
		// redirect to login page with error messge incorrect username and password. Try again
		// header('Location: ../view/error/login-error.html');
		// echo 'Incorrect username and/or password! Try again';
}
$stmt->close();

}
mysqli_close($link);
session_destroy();
?>
