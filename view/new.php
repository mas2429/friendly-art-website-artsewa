-----------------------------
--index page login codes here
--mahesh sharma
--------------
<!DOCTYPE html>

<?php require_once("controller/config.php");  
 $alert=$alert1=false; //initialize of alert variables
?>

<html>
	<head>
		<meta charset="utf-8">
		<title>Login</title>
		<!-- external css linked here -->
		<link rel="stylesheet" href="assets/css/style.css" type="text/css"/>
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" /> -->
		<!-- cdn css for font awesome icon -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->
		<link rel="image/x-icon"  href="../assets/img/logo/favicon.ico">
			 
	</head>
	<body>
		<?php if($alert==true){
			echo "<div>
					Please fill both the username and password fields!
		  		</div>";
			}elseif($alert1==true){
				echo "<div'>
				Incorrect username and/or password! Try again;         
		  		</div>";
			}
		?>

		<div class="register">	
			<h1>LOGIN</h1>
			<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
				
				<div class="form-control">
					<label for="username" class="form-control">
						Username
					</label>
					<input type="text" name="username" autocomplete="off"> 
					<p></p>
				</div>
				
				<div class="form-control">
					<label for="password" class="form-control">
						Password
					</label>
					<input type="password" name="password" autocomplete="off">
				</div>
				
				<input type="submit" value="Submit">

			</form>
		</div>
		<div class="register-out">
			<p> Have not registered yet? <a href ="view/register.html"> Click here</a>
			</p>
		</div>
	</body>
</html>

	<?php

		if ( !isset($_POST['username'], $_POST['password']) ) {
			$alert=true; //if both username and password fields are not filled
	// exit('Please fill both the username and password fields!');
}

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
		
		header('Location: view/read.php');
	} 
	else {	
		$alert1=true; 
		// echo 'Incorrect username and/or password! Try again';         
	}
} 
else {    
		$alert1=true;
		// echo 'Incorrect username and/or password! Try again';
}
$stmt->close();

}
mysqli_close($link);
session_destroy();
?>
<!-- #css index page
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Index Page</title>
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<style>
			.index-body
			{
				margin:5px 0px 5px 0px;
				padding: 0px 5px 5px 0px;
				display:flex; 
				flex-wrap:wrap;
			}
		</style>
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
		<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	</head>
	<body>
	<div class="container-fluid loggedin">
	<nav class="row navtop"> 
		<div class="col-lg-2">
			<a href="index.php"><span class="fa fa-power"> Logo</span></a>
		</div>	
		<div class="col-lg-8">
			Navigation
		</div>
		<div class="col-lg-2">
			<a href="view/login.php"><span class="fa fa-power">Login</span>
		</div>	
	</nav>
	</div>
			
	<div class="container-fluid">
	<div class="row">
		<div class="col" style="background-color:WHITE;"> &nbsp;</div>
	</div>	
	</div>		


    <script src="https://kit.fontawesome.com/d458208c43.js" crossorigin="anonymous"></script>

	</body>
</html> 