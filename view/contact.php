<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | ArtSewa</title>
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
 
    
    <h2 class="col-md-8" style="text-align:center" ><hr>Contact Us<hr></h2>
    
    <div class="container form-header">
        <div class="row">
            <div class="col-md-8">

                <form action="#" method="POST">

                    <!-- <label for="firstname" class="form-control" name="name"></label> -->
                    <input type="text" class="form-control" name="firstname" id="firstname" placeholder="First Name" required>
                    <br>
                    <!-- <label for="lastname" class="form-control" name="name"></label> -->
                    <input type="text" class="form-control" name="lastname" id="lastname" placeholder="Last Name" required>
                    <br>
                    <!-- <label for="address" class="form-control" name="addresss" ></label> -->
                    <input type="text" class="form-control" name="address" id="address" placeholder="Address">
                    
                    <label for="email"></label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email Address" required>
                    
                    <label for="phone"></label>
                    <input type="tel" class="form-control" name="phone" id="phone" placeholder="Phone Number">
                    
                    <div class="form-group">
                      <label for="message">Your Message: </label>
                      <textarea class="form-control" name="message" id="message" rows="3" placeholder="Enter your messege here..." required></textarea>
                    </div>

                    <input type="reset" value="RESET" class="btn btn-secondary my-2 form-button">
                    <input type="submit" value="SUBMIT" class="btn btn-primary my-2 form-button">
                </div>
                </form>

            </div>
        </div>
    </div>

    <div class="container form-footer">
        <div class="row">
            <div class="col-md-10">
                <!-- bootstrap modal/ alert success message-->
                Thank you for your valuable message! We would contact you soon.
            </div>
        </div>
    </div>

    <?php include_once('footer.php'); 
    ?>
</body>
</html>