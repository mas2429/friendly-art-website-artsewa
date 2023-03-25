<html>
<head>
    <title>!!! LOGIN ERROR !!!
    </title>
</head>
<body>
    <?php

    require_once("config.php");

    // Now we check if the data from the login form was submitted, isset() will check if the data exists.
	// Could not get the data that should have been sent.
    // link back to login page -ajax "<a href='/index.html'>Try again</a>"'
    
     if ( !isset($_POST['username'], $_POST['password']) ) {
	exit('Please fill both the username and password fields!');
    }

    
    // Prepare our SQL, preparing the SQL statement will prevent SQL injection.
    // Bind parameters (s = string, i = int, b = blob, etc), in our case the username is a string so we use "s"
	// Store the result so we can check if the account exists in the database.
    // Account exists, now we verify the password.
    // Note: remember to use password_hash in your registration file to store the hashed passwords.
    // Verification success! User has logged-in!
    // Create sessions, so we know the user is logged in, they basically act like cookies but remember the data on the server.

    if ($stmt = $con->prepare('SELECT id, password FROM accounts WHERE username = ?')) 
    {
    $stmt->bind_param('s', $_POST['username']);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $password);
        $stmt->fetch();
      
        if (password_verify($_POST['password'], $password)) {
            session_regenerate_id();
            $_SESSION['loggedin'] = TRUE;
            $_SESSION['name'] = $_POST['username'];
            $_SESSION['id'] = $id;
            
            header('Location: ../view/create.php');
        } 
        else {
            // Incorrect password 
            // redirect to login page with error messge incorrect username and password. Try again
            // header('Location: ../view/error/login-error.html');
            echo 'Incorrect username and/or password! Try again';         
            
        }
    } 
    
    else {    
        // Incorrect password 
            // redirect to login page with error messge incorrect username and password. Try again
            // header('Location: ../view/error/login-error.html');
            echo 'Incorrect username and/or password! Try again';
    }
	$stmt->close();
   
}
// mysqli_close($link);
?>
</body>
</html>