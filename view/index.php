<?php include_once('../controller/config.php');?>           
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="../viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Page</title>
    
    <link rel="stylesheet" type="text/css" src="../assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/carousel.css"> 
    <link rel="stylesheet" type="text/css" src="../assets/bootstrap-4.4.1/dist/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" src="../assets/bootstrap-4.4.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="image/x-icon"  href="../assets/img/logo/favicon.ico">
    
    <style>
        .logo{
              border-radius:10px;
              width:50px; 
              height:50px;
          }
        main{
          margin-top:20px;
        }
    </style> 
  </head>
<body>
  <!-- navigation page -->
<?php
require_once('../view/navbar.php');
?>       

<main role="main">
<div id="myCarousel" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
      <li data-target="#myCarousel" data-slide-to="3"></li>
    </ol>
    <div class="carousel-inner"> 
    
    <div class="carousel-item active">
    <img src="../assets/img/banner/banner-image-01.png" width="100%" height="100%" 
      text="banner wall art" background="#777" color="#777" alt="wall art" text=" wall art" title=" wall art" >  
        <div class="container">
          <div class="carousel-caption text-left">
            <!-- <h1>Example headline</h1>
            <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus. Nullam id dolor id nibh ultricies vehicula ut id elit.</p> -->
            <p><a class="btn btn-lg btn-primary" href="../view/signup.php" role="button">Sign up today</a></p>
          </div>
        </div>
    </div>  
    
    <div class="carousel-item">
    <img src="../assets/img/banner/banner-image-02.png" width="100%" height="100%" 
      text="banner sketch art" background="#777" color="#777" alt="sketch art" text=" sketch art" title=" sketch art" >
    
        <div class="container">
          <div class="carousel-caption">
            <!-- <h1>Another example headline.</h1>
            <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus. Nullam id dolor id nibh ultricies vehicula ut id elit.</p> -->
            <p><a class="btn btn-lg btn-primary" href="#../view/services.php" role="button">Learn more</a></p>
          </div>
        </div>
    </div>

    <div class="carousel-item">
    <img src="../assets/img/banner/banner-image-03.png" width="100%" height="100%" 
      text="banner wall art" background="#777" color="#777" alt="wall art" text=" wall art" title=" wall art" >  
        <div class="container">
          <div class="carousel-caption text-left">
            <!-- <h1>Example headline</h1>
            <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus. Nullam id dolor id nibh ultricies vehicula ut id elit.</p> -->
            <p><a class="btn btn-lg btn-primary" href="../view/signup.php" role="button">Sign up today</a></p>
          </div>
        </div>
    </div>       

    <div class="carousel-item">
    <img src="../assets/img/banner/banner-image-04.png" width="100%" height="100%" 
      text="banner sketch art" background="#777" color="#777" alt="sketch art" text=" sketch art" title=" sketch art" >
     <div class="container">
          <div class="carousel-caption text-right">
            <!-- <h1>One more for good measure.</h1>
            <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus. Nullam id dolor id nibh ultricies vehicula ut id elit.</p> -->
            <p><a class="btn btn-lg btn-primary" href="#" role="button">Browse gallery</a></p>
          </div>
        </div>
      </div>
  
    <!-- div class carousel-inner ends here -->
    </div>   
    <!-- div class myCarousel ends here -->
</div>         
</main>    
<main role="main">
  <p>
 
  </p>
  
    <section class="jumbotron-bg-light text-center">
      <div class="container">
        <h1>Album ArtSewa</h1>
        <p class="lead text-muted">
        Welcome to Artsewa, the one-stop online destination for all the art lovers. 
        Art has always been an integral part of society, not today but since 
        the time humans had started civilizing. Not just the photographic 
        presentation of the shapes around, art also tends to depict and share 
        the complete experience of the moment enveloped in those photographs. 
        Love, passion, and admiration of art stem up the basis of <b>Artsewa album</b>.
        </p>
        <p>
          <a href="signup.php" class="btn btn-primary my-2">SignUp Today</a>
          <a href="#../view/services.php" class="btn btn-secondary my-2">Learn More</a>
        </p>
      </div>
    </section>
</main>    


<!-- footer page -->
  <footer class="text-muted">
    <div class="container">
      <p class="float-right">
        <a href="#" class="btn btn-secondary my-2"> Back to top</a>
      </p>
      <hr>
      <p> &copy; ArtSewa, Connecting Art with Heart 2023</p>
      <p>New to ArtSewa? Visit our: <a href="../view/album.php"><u>Artsewa Album</u></a> or Find us on: <a href="../view/products.php"><u>ArtSewa Services</u></a>.</p>
    </div>
  </footer>  
</body>
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" ></script>
<script src="../assets/bootstrap-4.4.1/js/dist/util.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
<script src="../assets/bootstrap-4.4.1/dist/js/bootstrap.bundle.js"></script>
<script src="../assets/bootstrap-4.4.1/dist/js/bootstrap.bundle.min.js"></script>
</html>