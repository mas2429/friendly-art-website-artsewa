#form validation
#password and conform passwrod check
#password encryption
#toa boolean value statement php statement to database
commit 
<?php
require_once"../controller/config.php";

// define variables and initialize with empty values
$fname=$mname=$lname=$email=$password=$cpassword="";
$fname_err=$mname_err=$lname_err=$email_err=$password_err=$cpassword_err="";

//processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"]=="POST"){
	//validate data 
	$input_fname=trim($_POST["firstname"]);
	if(empty($input_fname)){
		$fname_err="please enter a first name";
	 }
	//elseif(!filter_var($input_name, FILTER_VALIDATE_REGEXP, array("options"=>array("regexp"=>"/^[a-zA-Z\s]+$/")))){
	//  echo 'please enter valid first name';
	// }
	else{
		$fname=$input_fname;
		}
	
	$input_mname=trim($_POST["middlename"]);
	$mname = $input_mname;

	$input_lname=trim($_POST["lastname"]);
	if(empty($input_lname)){
		$lname_err="please enter a last name";
	}
	// // elseif(!filter_var($input_name, FILTER_VALIDATE_REGEXP, array("options"=>array("regexp"=>"/^[a-zA-Z\s]+$/")))){
	// // 	echo 'please enter valid last name';
	// //    }
	else{
		$lname=$input_lname;
	}

	$input_email=trim($_POST["email"]);
	if(empty($input_email)){
		$email_err="please enter a email address";
	}else{
		$email=$input_email;
	}
	
	//do{
		$input_password=trim($_POST["password"]);
		if(empty($input_password)){
			$email="please enter a password";
		}else{
			$password=md5($input_password);
		}

		$input_cpassword=trim($_POST["conformpassword"]);
		if(empty($input_cpassword)){
			$cpassword="please re-enter password";
		}else{
			$cpassword=md5($input_cpassword);
		}
	//	echo "Entered password and Conform password field doesnot match. Please re-enter";
	//	exit();
	//}while($input_password!=$input_cpassword);

	// $input_toa=($_POST["toa"]):bool;
	// if(empty($input_toa)){
	// 	$email="please check mark toa";
	// }else{
	// 	$toa=$input_toa;
	// }
	
	//check input errors before inserting into database

	if(empty($fname_err)){
	// &&empty($lname_err)&&empty($email_err)&&empty($password_err)&&empty($cpassword_err)&&empty($toa_err)){
		// SELECT fname, lname, email FROM `register` WHERE toa=1;
		$sql="INSERT INTO `register`(fname, mname, lname, email, password, cpassword) values (?,?,?,?,?,?)";
		// , lname, email, password, cpassword, toa) VALUES (?,?,?,?,?,?)";
		if($stmt=mysqli_prepare($link, $sql)){
			mysqli_stmt_bind_param($stmt, "ssssss", $param_fname, $param_mname, $param_lname, $param_email,$param_password, $param_cpassword);
			// set parameters
			$param_fname=$fname;
			$param_mname=$mname;
			$param_lname=$lname;
			$param_email=$email;
			$param_password=$password;
			$param_cpassword=$cpassword;
			//$param_toa=$toa;

			//attempt to execute the prepared statement
			if(mysqli_stmt_execute($stmt)){
				//records created successfuly.redirect to landing page
				header("location:read.php");
				exit();
			}
			else{
				echo"Something went wrong! Please try again later";
			}

		}mysqli_stmt_close($stmt);
	}
		
}
mysqli_close($link);
?>

<>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Registration</title>
		<!-- external css linked here -->
		<link rel="stylesheet" type="text/css" href="../assets/css/style.css"/>
		<!-- cdn css for font awesome icon -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<style>
			.register{
				font-family: -apple-system, BlinkMacSystemFont, 'segoe UI', roboto, oxygen, ubuntu, cantarell, 'fira sans', 'droid sans', 'Helvetica Neue', Arial, sans-serif;
				font-size:16px;
				-webkit-font-smoothing:antialiased;
				-moz-osx-font-smoothing:grayscale;
			}
			.form-control {
				/* border: 1px solid red; */
				height: 50px;
				width: 400px;
				box-shadow: none;
				color: #969fa4;
				margin: 15px 0 15px 0;
				padding: 0 5px 5px 0;
			}
			label .form-control {
				border: 1px solid green;
				margin-bottom: 5px 0 5px 0;
			}
			.register form input[type="text"],
			.register form input[type="password"], 
			.register form input[type="email"],
			{
				border:1px solid green;
				width:400px;
				height: 50px;  
				margin: 15px 0 15px 0;
				padding: 0 5px 5px 0;
				font-size:14px; 
				justify-content: center;
			}
			.register form input[type="textarea"]{
				width:400px;
				row=4;
				column=30;
				border:1px solid #dee0e4;
				margin-bottom:20px;
				padding:0 15px;
				text-align:top;
			}
		</style>
	</head>
	<body>
		
		

	<div class="logedin">
	<nav class="navtop">
			<div>
				<a href="dashboard.php"><span class="fa fa-power">Dashboard</a>
				<a href="create.php">create</a>
				<a href="read.php">read</a>
				<a href="read.php">update</a>
				<a href="read.php">delete</a>
				<a href="logout.php"><span class="fa fa-power"> Logout</span></a>
			</div>
	</nav>
	</div>
	<div class="register">
            <!-- registration for creating user details-->
		
			<h1>REGISTRATION</h1>
			<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
			<?php
			$sql="SELECT * FROM `register`;
			$result=mysqli_query($link, $sql);
            $num = mysqli_num_rows($result);
            if($num>0){
                
                while ($row=mysqli_fetch_array($result)){
                    echo $row[register_id].'<br>';
                }   
            }else {echo'view data';}
			?>
				<div class='form-control'>
					<label for='firstname'>First Name</label>
					echo $row["fname"];
					<input type="text" class="form-control" id="firstname" name="firstname">
				</div>
                
				<div class="form-control">
					<label for="middlename"> Middle Name </label>
					<input type="text" class ="form-control" id="middlename" name="middlename">
				</div>	

				<div class="form-control">
					<label for="lastname">Last Name</label>
					<input type="text" class="form-control" id="lastname" name="lastname">
				</div>

				<div class="form-control">
					<label for="email">Email Address</label>
					<input type="email" class="form-control" id="email" name="email">
				</div>

				<div class="form-control">
					<label for="password">Password</label>
					<input type="password" class="form-control" id="password" name="password">
				</div>

				<div class="form-control">
					<label for="conformpassword">Conform Password</label>
					<input type="password" class="form-control" id="conformpassword" name="conformpassword" >
				</div>

				<p>
					<input type="checkbox" name="toa"> 
					I accept the <a href="#">Terms of Use</a> &amp; 
					<a href="#">Privacy Policy</a>
				</p>                  
				<input type="submit" value="Submit">
			</form>
			
		</div>
	</body>
</html>