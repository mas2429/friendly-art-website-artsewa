<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Dashboard</title>
		<!-- stylesheet -->
		<link rel="stylesheet" type="text/css" href="../assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
		<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
		<style>
			.pullright="text-align: right;"
		</style>
		
	</head>
	<body>
		<div class="loggedin">
		<nav class="navtop">
			<div>
				<a href="../index.php"><span class="fa fa-power">Dashboard</a>
				<a href="create.php">create</a>
				<a href="read.php">read</a>
				<a href="maps.php">maps</a>
				<a href="logout.php"><span class="fa fa-power">logout</a>
			</div>
		</nav>
		</div>
<div class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">
	<div class ="mt-5 mb-3 clearfix">
	<h2> Registration Details<a href="create.php" class="btn btn-success class:pull-right">
	Create new user <span class="fa fa-plus"></span></a></h2>
	</div>
	<?php
    	require_once("../controller/config.php");
	?>		
<!-- fetch data fom my sql -->
<!-- on click on view edit at registration form conformation on edit rest password is firstname -->
<?php 
			echo '<table class="table">';
			echo '<thead>
			<tr class="table table-hover">
				<th>SN</th>
				<th>First Name</th>
				<th>Middle Name</th>
				<th>Last Name</th>
				<th>Email Name</th>
				<th>TOA</th>
				<th>Action</th>
			</tr>
			</thead>';
			
			$sql="SELECT register_id,fname, mname, lname, email,toa FROM `register`";
			$result=mysqli_query($link, $sql);
			if(mysqli_num_rows($result)>0){
				
				$counter=0;
				while($row=mysqli_fetch_array($result)){ 
				
				// sn as loop counter
				$counter=$counter+1;
				
				echo '<tbody>
					<tr>
					<td>'.$counter.'</td>
					<td>'.$row["fname"].'</td>
					<td>'.$row["mname"].'</td>
					<td>'.$row["lname"].'</td>
					<td>'.$row["email"].'</td>
					<td>'.$row["toa"].'</td>
					<td>';
					
					// '<a href="read-process.php?id='.$row["register_id"]. 
					// 	'title ="view record">'.
					// 	'<span class="fa fa-eye"></span>'.
					// '</a>';
					
					echo '<a href="create-read.php?id='.$row["register_id"].'" >'.'<button class="btn btn-primary"><i class=" fa fa-pencil"></i> Edit</button>'.'</a>';
					echo '<i> </i>';
					echo '<a href="delete-process.php?id='.$row["register_id"].'" >'.'<button class="btn btn-danger"><i class="fa fa-trash"></i> Delete </button></a>';
					// <a href="delete-process.php?id='.$row["register_id"].'" >'.'
					//php for delete query
					
					echo'<a href="reset.php?id='.$row["register_id"].'">'.'reset'.'</a>';

					echo '</td>
		
				</tr>
				</tbody>';
				}
				echo '<tfooter>
				<tr class="table table-hover">
					<th>SN</th>
					<th>First Name</th>
					<th>Middle Name</th>
					<th>Last Name</th>
					<th>Email Name</th>
					<th>TOA</th>
					<th>Action</th>
				</tr>
				</tfooter>';	

			
			echo '</table>';
			mysqli_free_result($result);
			mysqli_close($link);
		}else{
			echo 'Something went wrong! Try again later.';
		}
		
?>

</div>
</div>
</div>
</div>

        <script src="https://kit.fontawesome.com/d458208c43.js" crossorigin="anonymous"></script>
	</body>
</html>
