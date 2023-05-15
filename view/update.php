#update database records
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Dashboard</title>
		<link rel="stylesheet" type="text/css" href="../assets/css/style.css">
		<style>
			table {
				border: 1px solid black;
			}
			
		</style>
	</head>
	<body>
	
		<div class="loggedin">
		<nav class="navtop">
			<div>
				<h1><a href="read.php"><span class="fa fa-power">Dashboard</a></h1>
				<a href="create.php">create</a>
				<a href="logout.php">read</a>
				<a href="logout.php">udate</a>
				<a href="logout.php">delete</a>
				<a href="logout.php"><span class="fa fa-power"> Logout</span></a>
			</div>
		</nav>
		</div>
<div class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">
	<div class ="mt-5 mb-3 clearfix">
	<h2> Registration Details<a href="create.php" class="btn btn-success">
	Create new user</a></h2>
	</div>
	<?php
    require_once("../controller/config.php");
	?>	
<!-- fetch data fom my sql -->

	<?php $sql="UPDATE fname, mname, lname, email,toa FROM `register` 
	SET (?,?,?,?,?) WHERE register_?id=".$row["register_id"];
	if($result=mysqli_query($link, $sql)){
		if(mysqli_num_rows($result)>0){
			$count=0;
	echo '<table>';
		echo'<tr>';
			echo '<th>#</td>';
			// echo '<th>SN</td>';
			echo '<th>First Name</th>';
			echo '<th>Middle Name</th>';
			echo '<th>Last Name</th>';
			echo '<th>Email Address</th>';
			echo '<th>Password</th>';
			echo '<th>TOA</th>';
			echo '<th>Action</th>';
		echo'</tr>'; 
		
		while($row=mysqli_fetch_array($result)){
			// sn as loop
			$count=$count+1;
			$password="********";
			
			echo '<tr>';
				echo '<td>'.$count.'</td>';
				// echo '<td>'.$row["register_id"].'</td>';
				echo '<td>'.$row["fname"].'</td>';
				echo '<td>'.$row["mname"].'</td>';
				echo '<td>'.$row["lname"].'</td>';
				echo '<td>'.$row["email"].'</td>';
				echo '<td>'.$password.'</td>';
				echo '<td>'.$row["toa"].'</td>';
				#edit database with form
				echo '<td>';
				
				echo '<a href="read.php?id='.$row["register_id"].'" "title ="view record">'.'<span class="fa fa-eye"></span>'.'</a>';
				echo '<a href="update.php?id='.$row["register_id"].'">'.'<span class="fa fa-pencil"></span>'.'</a>';
				echo '<a href="delete.php?id='.$row["register_id"].'">'.'<span class="fa fa-trash"></span>'.'</a>';
				echo '<a href="reset.php?id='.$row["register_id"].'">'.'reset'.'</a>';

				echo '</td>';
	
			echo '</tr>';
			}
		}
		echo '</table>';		
		mysqli_free_result($result);

		
	}else{
		echo 'Something went wrong! Try again later.';
	}
		mysqli_close($link);
	?>


	<br>
	

</div>
</div>
</div>
</div>

        <script src="https://kit.fontawesome.com/d458208c43.js" crossorigin="anonymous"></script>
	</body>
</html>
