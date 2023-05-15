<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <!-- external stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css" type="text/css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- internal stylesheet -->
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
			.register form input[type="email"]{
				width: 380px;
				padding: 10px ;
			}
    </style>
</head>
<body>
    <div class="register">
        <h1>RESET PASSWORD</h1>
        <form action="../controller/reset-authenticate.php" method="post">
            <!-- email form element -->
            <!-- <label for="email" >
                <i class="fa fa-envelope" aria-hidden="true"></i> 
            </label> -->
            <div class="form-control">
                <input type="email" name="email" id="email" placeholder="Enter your email address">
            </div>
            <!-- div for captcha verification  form element -->
            <div id="capcha">
                <img src="capcha verification"" alt="test capcha verification" style="width:50px;height:30px;"  ><i class="fas fa-text-height"></i>
                
                <!-- refresh test capcha -->
                <span>
                    <a href="#">
                        <i class="fa fa-refresh" id="refreshtext" sytle="text-aligh:right"></i>
                    </a>
                </span>
            </div>

            <!-- test field form element -->
           <div class="form-control">
            <input type="text" name="textfield" id="textfield" placeholder="Enter the text field">
                <!-- refresh text field -->
            </div>
            <div class="form-control">    
                <p style="text-align:right">
                    <a href="../index.php" target="_blank" id="resetpassword">
                        Back to Login
                    </a> 
                </p>
            </div>
            <!-- submit form element -->
            <input type="submit" value="Submit">
            
        </form>
    <!-- div class login ends here -->
    </div>
    <div class="register-out">
        <p>
            Did not receive email? <a href ="mailto:test@test.com"> Resend Email</a>
        </p>
    </div>
</body>
</html>