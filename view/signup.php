<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp Now | ArtSewa</title>
    <style>
        .form-header{
            margin: 40px 40px auto auto;
        }
        .form-footer{
            margin: 40px 40px auto auto;
        }
        .form-button{
            padding-left:auto 10px 10px auto;
            text-align: center;
            align: fa-pull-right;
            color:white;
            text-decoration: underline;
        }
        .form-group{
            text-align: left;
            color:darkgrey;
            margin: 2px 2px auto auto;
            padding: auto 2px 2px auto;

        }
    </style>    
</head>
<body>
    <?php include_once('navbar.php');?>
    
    <div class="container form-header">
        <div class="row">
            <div class="col-md-10">
                &nbsp;
            </div>
        </div>
    </div>
 
    
    <h2 class="col-md-8" style="text-align:center" ><hr>Registration Details<hr></h2>
    
    <div class="container form-header">
        <div class="row">
            <div class="col-md-8">

                <form action="#" method="POST">

                    <!-- <label for="firstname" class="form-control" name="name"></label> -->
                    <div>
						<div class="container">
                            <div class="row">
                                <span class="col-md-4"><input type="text" class="form-control" name="firstname" id="firstname" placeholder="First Name" required></span>
                                <span class="col-md-4"><input type="text" class="form-control" name="middlename" id="middlename" placeholder="Middle Name"></span>
                                <span class="col-md-4"><input type="text" class="form-control" name="lastname" id="lastname" placeholder="Last Name" required></span>
                                
                            </div>
                        </div>
					</div>	
					
                    <br>
<!-- permanent and temporary address -->
                    <div class="container">
                        <div class="row">
                            <span class="col-md-6">
                                <input type="text" class="form-control" name="tempaddress" id="tempaddress" placeholder="Temporary Address">
                            </span>
                            <span class="col-md-6"><input type="text" class="form-control" name="peraddress" id="permaddress" placeholder="Permanent Address">
                            </span>
                        </div>
                    </div>
                    <br>
					<div class="container">
                        <div class="row">
                        <span class="col-6">
                            <label for="gender">Gender:</label>
                            <input type="radio" name="genderMale" id="genderMale" selected> Male 
                            <input type="radio" name="genderFemale" id="genderFemale"> Female
                            <input type="radio" name="genderOthers" id="genderOthers"> Others
                        </span>
                        
                        <span class="col-md-6"> 
                            <label for="dob">Date of Birth:</label>
                            <input type="date" name="dob" id="dob">
                            </span>
                        </div>
                    </div>

                    <div class="container">
                        <div class="row">
                            <span class="col-md-6"> 
                            <label for="email"></label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email Address" required>
                            </span>
                            <span class="col-md-6">
                            <label for="phone"></label>
                                <input type="tel" class="form-control" name="phone" id="phone" placeholder="Phone Number">    
                            </span>    
                        </div>    
                    </div>    
                        
                    </div>
                </div>
                </form>

            </div>
        </div>
    </div>

    <div class="container form-footer">
        <div class="row">
            <label for="fileupload">File Upload: </label> 
            <span class="col-md-10">
                <!-- bootstrap modal/ alert success message-->
                <input type="file" name="fileupload" id="fileupload">
                <br>
                
                
            </span>
            <br>
            <p><input type="checkbox" name="toa" id="toa">
                
                I have read and agree the <a href="#">terms & condition</a> and <a href="#">privacy policy</a>.
            </p>
        </div>
    </div> 

    <div class="container form-footer">
        <div class="row">
            <span class="col-md-10">
                <!-- <input type="reset" value="RESET" class="btn btn-secondary my-2 form-button"> -->
                <input type="submit" value="SUBMIT" class="btn btn-primary my-2 form-button">
            </span>
        </div>
    </div>
    <?php include_once('footer.php'); 
    ?>
</body>
</html>