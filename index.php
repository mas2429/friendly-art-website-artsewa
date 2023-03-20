<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Login</title>
		<!-- external css linked here -->
		<link rel="stylesheet" href="assets/css/style.css" type="text/css"/>
		<!-- cdn css for font awesome icon -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<style>
			.register{
				width:450px;
			}
			.form-control {
				height: 50px;
				width: 380px;
				box-shadow: none;
				color: #969fa4;
				margin: 10px 0 10px 0;
				padding: 0 5px 5px 0px;
        	}
			.register form input[type="text"],
			.register form input[type="password"]{
				width: 380px;
				padding: 10px ;
			}
		</style>
	</head>
	<body>
		<div class="register">	
			<h1>LOGIN</h1>
			<form action="controller/login-authenticate.php" method="post">
				<div class="form-control">
					<input type="text" name="username" id="username" placeholder="Email or username"> 
					<p></p>
				</div>
				<div class="form-control">
					<input type="password" name="password" id="password" placeholder="***********">
				</div>
				<div class="form-control">
					<p style="text-align:right">
						<a href="view/reset.html" target="_blank" id="resetpassword">
							Forgot Password?
						</a> 
					</p>
				</div>
				<input type="submit" value="Submit">

			</form>
		<!-- div class login ends here -->
		</div>
		<div class="register-out">
			<p>
			Have not registered yet? <a href ="view/register.html"> Click here</a>
			</p>
			<!-- <p>
					<button onsubmit ="#" btn-primary name="facebooklogin"> 
						Register with Gmail</a>
			</p>	 -->
		</div>
	</body>
</html>

			<!-- <label for="username" >
					<i class="fa fa-user"></i> 
				</label> -->
				<!-- <div class="form-control">
					<p style="text-align:left">
						Username:  
					</p>
				</div> -->