<?php
        // We need to use sessions, so you should always start sessions using the below code.
        session_start();
        // If the user is not logged in redirect to the login page...
        if (!isset($_SESSION['loggedin'])) {
            header('Location: index.php');
            exit;
        }
		else {
			session_destroy();
			// Redirect to the login page:
			header('Location: ../view/login.html');
		}
    ?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Home Page</title>
		<link rel="stylesheet" type="text/css" href="../assets/css/style.css">
	</head>
	<body class="loggedin">
   
		<nav class="navtop">
			<div>
				<h1>Website Title</h1>
				<a href="profile.php"><i class="fas fa-user-circle"></i><?=$_SESSION['name']?></a>
				<a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
			</div>
		</nav>

		<div class="content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
						<div class ="mt-5 mb-3 clearfix">
							<h2> Registration Details</h2>
							<a href="create.php" class="btn btn-success">
							Add new user</a>
						</div>	
					</div>
				</div>
			</div>
		</div>



        <script src="https://kit.fontawesome.com/d458208c43.js" crossorigin="anonymous"></script>

	</body>
</html>