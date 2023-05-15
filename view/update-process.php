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

    if($link === true){
        $_SESSION['loggedin'] =true;
        $_SESSION['username'] =$username;
        }   
        ?>
<?php

            $sql="SELECT * FROM `register` WHERE PASSWORD =''";
			$result=mysqli_query($link, $sql);
            $num = mysqli_num_rows($result);
            if($num>0){
                
                while ($row=mysqli_fetch_array($result)){
                    echo $row['register_id'].'<br>';
                }   
            }else {echo'view data';}

            // where clasuse to update table
            $sql="UPDATE `register` SET `fname` = 'test9851' WHERE `register`.`register_id` = 9";
            $result=mysqli_query($link, $sql);
            if ($result){
                echo'result update successfully';
            while($row=mysqli_fetch_array($result)<=0){
                echo  'Records updated successfully';
                echo var_dump($row);          
            }
        }else{
            echo'error update data';        }
            mysqli_close($link);
            
            ?>