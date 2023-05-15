<?php include_once('controller/config.php');?>
<!DOCTYPE html>
  <html lang="en">
  <head>
      <meta charset='utf-8'>
      <meta http-equiv="X-UA-Compatible' content='IE=edge'>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>ArtSewa | Connecting art with heart</title>
      
      <link rel="stylesheet" type="text/css" src="assets/css/style.css">
      <link rel="stylesheet" type="text/css" href="assets/css/carousel.css"> 
      <link rel="stylesheet" type="text/css" src="assets/bootstrap-4.4.1/dist/css/bootstrap.css">
      <link rel="stylesheet" type="text/css" src="assets/bootstrap-4.4.1/dist/css/bootstrap.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
      <link rel="image/x-icon"  href="assets/img/logo/favicon.ico">
      
      <style>
          .logo{
                border-radius:10px;
                width:50px; 
                height:50px;
            }
          main{
            margin-top:20px;
          }
          #popup-1{
              text-align:center;
              display:flex;
              flex-direction:column;
              align-items:center;
          }
          /* PROFIL */
.blog .carousel-indicators {
	left: 0;
	top: auto;
    bottom: -40px;

}

/* The colour of the indicators */
.blog .carousel-indicators li {
    background: #a3a3a3;
    border-radius: 50%;
    width: 8px;
    height: 8px;
    margin-bottom:10px;
    
}

.blog .carousel-indicators .active {
background: #707070;
margin-bottom:10px;
}
      </style> 
    </head>
    <body>
    <nav class="navbar navbar-expand-md navbar-light fixed-top bg-light">
    <a href="index.php">
    <img class="mr-2 logo-img logo" src="assets/img/logo/logo-small.png" alt="logo image artsewa">
    </a>
    <a class="navbar-brand active" href="#">ArtSewa</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item">
          <a class="nav-link" href="view/index.php">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a href="view/about.php" class="nav-link">About Us</a>
        </li> 
        <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
              Services
            </a>
            <div class="dropdown-menu">
              <ul class="navbar-nav mr-auto">
              <li class="nav-item">
                 <a href="view/mithilapaintings.php" class="drowpdown-item nav-link">Mithila Paintings</a>
                 <!-- <hr class="dropdown-divider">  -->
                </li>
                <li class="nav-item">
                  <a href="view/facepaintings.php" class="drowpdown-item  nav-link text-align-center">Face Paintings</a>
                  <!-- <hr class="dropdown-divider"> -->
                </li>
                 <li class="nav-item">
                 <a href="view/canvaspaintings.php" class="drowpdown-item nav-link">Canvas Paintings</a>
                 <!-- <hr class="dropdown-divider"> -->
                </li>
                <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
              </ul>   
            </div>
          </li>
        </ul>
        <li class="nav-item">
          <a href="view/blogs.php" class="nav-link">Blogs</a>
        </li>
       <li class="nav-item">
          <a href="view/gallery.php" class="nav-link">Gallery</a>
        </li>
  
        <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown">
            <a href="view/Links.php" class="nav-link dropdown-toggle" data-toggle="dropdown">
              Useful Links
            </a>
            <div class="dropdown-menu">
              <ul class="navbar-nav mr-auto">
              <p><li class="nav-item">
                 <a href="https://www.nepalartcouncil.org.np/" class="drowpdown-item nav-link" target="_blank">NepalArt Council</a>
                 <!-- <hr class="dropdown-divider">  -->
                </li></p>
                <p><li class="nav-item">
                  <a href="https://www.metmuseum.org/toah/hd/nepp/hd_nepp.htm" class="drowpdown-item  nav-link" target="_blank">Nepalese Paintings</a>
                  <!-- <hr class="dropdown-divider"> -->
                </li></p>
                 <p><li class="nav-item">
                 <a href="https://en.wikipedia.org/wiki/Painting" class="drowpdown-item nav-link" target="_blank">Wikipedia Paintings</a>
                 <!-- <hr class="dropdown-divider"> -->
                </li></p>
                <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
              </ul>   
            </div>
          </li>
        </ul>

        <li class="nav-item">
          <a href="view/contact.php" class="nav-link">Contact Us</a>
        </li>
       
        <li class="nav-item">
          <a class="nav-link disabled" href="blog.php" tabindex="-1" aria-disabled="true">Order Now</a>
        </li>
        <!-- <li class="nav-item">
          <a class="nav-link disabled" href="blog.php" tabindex="-1" aria-disabled="true">Subscribe Us</a>
        </li> -->
      </ul>
      <form class="form-inline form-expand-md mt-8 mt-md-0">
        <button class="btn btn-outline-primary my-2 my-sm-0" type="submit">SignUp</button>
      </form>
      
    </div>
  </nav>
  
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
      <img src="assets/img/banner/banner-image-01.png" width="100%" height="100%" 
        text="banner sketch art" background="#777" color="#777" alt="sketch art" text=" sketch art" title=" sketch art" >
       <div class="container">
            <div class="carousel-caption text-right">
              <!-- <h1>One more for good measure.</h1>
              <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus. Nullam id dolor id nibh ultricies vehicula ut id elit.</p> -->
              <p><a class="btn btn-lg btn-primary" href="view/gallery.php" role="button">Browse gallery</a></p>
            </div>
          </div>
        </div>

        <div class="carousel-item">
        <img src="assets/img/banner/banner-image-02.png" width="100%" height="100%" 
          text="banner wall art" background="#777" color="#777" alt="wall art" text=" wall art" title=" wall art" >  
            <div class="container">
              <div class="carousel-caption text-left">
                <!-- <h1>Example headline</h1>
                <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus. Nullam id dolor id nibh ultricies vehicula ut id elit.</p> -->
                <p><a class="btn btn-lg btn-primary" href="#view/signup.php" role="button">Sign up today</a></p>
              </div>
            </div>
        </div>  
      
      <div class="carousel-item">
      <img src="assets/img/banner/banner-image-03.png" width="100%" height="100%" 
        text="banner wall art" background="#777" color="#777" alt="wall art" text=" wall art" title=" wall art" >  
          <div class="container">
            <div class="carousel-caption text-left">
              <!-- <h1>Example headline</h1>
              <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus. Nullam id dolor id nibh ultricies vehicula ut id elit.</p> -->
              <p><a class="btn btn-lg btn-primary" href="#view/signup.php" role="button">Sign up today</a></p>
            </div>
          </div>
      </div>  
      
      <div class="carousel-item">
      <img src="assets/img/banner/banner-image-04.png" width="100%" height="100%" 
        text="banner sketch art" background="#777" color="#777" alt="sketch art" text=" sketch art" title=" sketch art" >
      
          <div class="container">
            <div class="carousel-caption">
              <!-- <h1>Another example headline.</h1>
              <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta gravida at eget metus. Nullam id dolor id nibh ultricies vehicula ut id elit.</p> -->
              <p><a class="btn btn-lg btn-primary" href="#view/services.php" role="button">Learn more</a></p>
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
            <a href="#signup.php" class="btn btn-primary my-2">SignUp Today</a>
            <a href="#view/services.php" class="btn btn-secondary my-2">Learn More</a>
          </p>
        </div>
      </section>
  </main>    
  <?php include_once('view/footer.php')?>
  </body>

  <!--Test bootstrap topup 02-->                 
<!-- <div id="simpleModal" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document" id="popup-1">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="popup-1"> 
                ArtSewa: Happy Buddha Jayanti 2080!!! </h5></a>
                <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body">
                <div class="container"> 
                  <div class="row">
                      <div class="cols-lg" id="pen-holder-css">
                          <img src="assets/img/popups/popup-buddha-2080.jpg" alt="Buddha-Jayanti-Artsewa" height="550px" width="450px" id ="pen-holder-img-css">

                      </div>     
                      
                  </div>
                <div>
            </div>  
        </div>
    </div>
</div>

<script type="text/javascript">
    window.onload = function () {
        OpenBootstrapPopup();
    };
    function OpenBootstrapPopup() {
        $("#simpleModal").modal('show');
    }
</script> -->
<!-- test-->
   
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    
    <!-- <script>
// Get the button
let mybutton = document.getElementById("myBtn");

// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    mybutton.style.display = "block";
  } else {
    mybutton.style.display = "none";
  }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}
</script> -->


  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" ></script>
  <script src="assets/bootstrap-4.4.1/js/dist/util.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" ></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
  <script src="assets/bootstrap-4.4.1/dist/js/bootstrap.bundle.js"></script>
  <script src="assets/bootstrap-4.4.1/dist/js/bootstrap.bundle.min.js"></script>
  </html>