<!-- Button trigger modal -->

<?php
    // Change this to your connection info.
    $DATABASE_HOST = 'localhost';
    $DATABASE_USER = 'root';
    $DATABASE_PASS = '';
    $DATABASE_NAME = 'phplogin';
    // Try and connect using the info above.
    $link = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
    if ( $link === false) {
        // If there is an error with the connection, stop the script and display the error.
        die('ERROR: Failed to connect: ' . mysqli_connect_error());
    }

    // if($link === true){
    //     echo "success";
    //     // $_SESSION['loggedin'] =true;
    //     // $_SESSION['username'] =$username;
    //     // // echo 'success';
    // }
 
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
            #btn{
            margin-top: .25rem;
            margin-button: .25rem;
        }
        </style>

    </head>
<body>
<?php 
echo '<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#staticBackdrop" #btn>'.
  'Delete'.
'</button>';

// <!-- Modal -->
echo '
<div class="modal fade" id="staticBackdrop" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">';
    echo '<div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">'.'Modal title'.'</h5>'.
        '<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">'.'Close'.'</button>'.
        '<button type="button" class="btn btn-primary">'.'Understood'.'</button>'.'
      </div>
    </div>
  </div>
</div>';
?>

        <button btn btn-primary id="del-confm" >Delete</button>
        

 
    <?php
            echo'<table class="table">';
            echo'<thead>
            <tr>
            <th>SN</th>
            <th>Province Office</th>
            <th>Email Address</th>
            <th>Phone Number</th>
            <th>Manager Name</th>
            <th>Province Address</th>
            <th>Here we are</th>
            </tr>
            </thead>';

            $sql="SELECT * from `maps`";
            $result=mysqli_query($link, $sql);
            if(mysqli_num_rows($result)>0){
                
                while($row=mysqli_fetch_array($result))
                {
                    echo'<tbody>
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
                }
            echo'<tfooter>
            <tr>
            <th>SN</th>
            <th>Province Office</th>
            <th>Email Address</th>
            <th>Phone Number</th>
            <th>Manager Name</th>
            <th>Province Address</th>
            <th>Here we are</th>
            </tr>
            </tfooter>';
                echo '</table><hr>';
                }

            ?>

</body>
<script type="text/javascript">

$("#btn").click(function() {
    $("#modelWindow").modal("show");
    });

</script>
</html>