#fetch data from table maps 
<?php
    include_once('../controller/config.php');
?>

<!DOCTYPE HTML>
<html>
    <head>
        <title>Map of Nepal </title>
        <link rel="stylesheet" href="../assets/css/sytle.css" type="text/css">
        <!-- external stylesheet bootstrap font awesome cloudfare-->
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <style>
            h1,h2
            {
                text-align:center;
            }
        </style>
    </head>
    <body>
        <h1> Map of Nepal </h1>
        <hr>

        <!-- image container -->
        <div class="content">
        <div class="container-fluid">
            <div class="row">
            <div class="col-md-12 image-map">
                    <img src="../assets/img/nepal-map.png" alt="map of nepal" width="800px" height="500px"/>
                    <hr>
                    <caption>Image: Map of Nepal with loacation of province offices </caption>
                    <hr>
            </div>
            </div>
        </div>
        </div>
       <h2>List of Province Offices</h2>
        <!-- table container-->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-12">
<?php 
echo'<table class="table">';
echo '<thead>
<tr>
<th>SN</th>
<th>Province Office</th>
<th>Email Address</th>
<th>Phone Number</th>
<th>Manager Name</th>
<th>Province Address</th>
<th>Here we are</th>
</tr>
</th>
</thead>';

//fetch data from my sql 

$sql="SELECT * FROM `maps`";
$result=mysqli_query($link, $sql);
if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_array($result)){
        echo '<tbody>
            <tr>
            <td>'.$row["sn"].'</td>
            <td>'.$row["province_offic"].'</td>
            <td>'.$row["email_addr"].'</td>
            <td>'.$row["phone_num"].'</td>
            <td>'.$row["manager_name"].'</td>
            <td>'.$row["province_addr"].'</td>
            <td>'.$row["province_loct"].'</td>
            </tr>
            </tbody>';
    }mysqli_free_result($result);
    mysqli_close($link);
}else{
echo 'Something went wrong! Try again later.';
} 
?>
                </div>
                </div>
            </div>
        </div>
        
        
    </body>
</html>

