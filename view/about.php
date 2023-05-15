<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | ArtSewa </title>
  <link rel="stylesheet" type="text/css" src="../assets/css/blog.css">
</head>
<body>
    <?php 
        include_once('navbar.php');
    ?>
    <div class="container">
    <header class="blog-header py-3">
      <div class="row flex-nowrap justify-content-between align-items-center">
        <div class="col-4 pt-1">
          <a class="text-muted" href="#">Subscribe</a>
        </div>
        <div class="col-4 text-center">
          <a class="blog-header-logo text-dark" href="#">Large</a>
        </div>
        <div class="col-4 d-flex justify-content-end align-items-center">
          <a class="text-muted" href="#" aria-label="Search">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="mx-3" role="img" viewBox="0 0 24 24" focusable="false"><title>Search</title><circle cx="10.5" cy="10.5" r="7.5"/><path d="M21 21l-5.2-5.2"/></svg>
          </a>
          <a class="btn btn-sm btn-outline-secondary" href="#">Sign up</a>
        </div>
      </div>
    </header>
    </div>  

  <main role="main" class="container">
    <div class="row">
      <div class="col-md-8 blog-main">
        <hr>
        <h2 class="pb-4 mb-4 font-italic border-bottom">
          From the ArtSewa
        </h2>
  
        <div class="blog-post">
          <p>  ArtSewa is an online art gallery that brings artworks to everyone.
            Artsewa believes that the digital world is an incredible tool for buying art,
            spreading art around the world and allowing people to purchase pieces that they love,
            whether it is by an emerging artist or a more established contemporary painter or 
            even a rising star of street art. Artsewa is a venture Connecting Technology,
            Art and the Artisan. With Artsewa we intend to research, innovate and sell unique 
            arts to everyone.</p>
          
          <?php
            include_once('../controller/config.php');
            if($link===false)            
            {
              echo 'mistake in connection';
            }
            else{
              // attempt to fetch data from database
              $sql='SELECT * FROM `about1` WHERE sn=1';
              if($result=mysqli_query($link,$sql))
              {
                if(mysqli_num_rows($result)>0)
                {
                  while($row=mysqli_fetch_array($result)){
                    echo '<hr>';
                    echo '<h3>Objectives</h3>';
                    echo '<hr>';
                    echo $row['objectives'];

                    echo '<hr><h3>Mission and Vision</h3><hr>';
                    
                    echo $row['mission'];

                    echo $row['vision'];
                    
                  }
                }
              }
            }
          ?>
          <!-- <pre><code>Example code block</code></pre> -->
        </div><!-- /.blog-post -->
      </div><!-- /.blog-main -->
  
      <aside class="col-md-4 blog-sidebar">
        <div class="p-4 mb-3 bg-light rounded">
          
          <h4 class="font-italic"><img class="mr-2 logo-img logo" src="../assets/img/logo/logo-small.png" alt="logo image artsewa"> About ArtSewa</h4>
          <hr>
          <p class="mb-0">Welcome to Artsewa, the one-stop destination for all the art lovers.
            Art has always been an integral part of society, not today but since 
            the time humans had started civilizing. Not just the photographic 
            presentation of the shapes around, art also tends to depict and share 
            the complete experience of the moment enveloped in those photographs.
            <a href="#">Love, passion, and admiration of art</a> stem up the basis
            of Artsewa.com. <br><br>
            These <a href="services.php"><u>services of art</u></a>,
            <a href="blogs.php"><u>blog posts</u></a>, and <a href="album.php"><u>art album</u></a>
            shows a few different types of content that’s supported
            and styled with ArtSewa Team. </p>
            <hr>
        </div>  
        <div class="p-4">
          <h4 class="font-italic">Find Us on:</h4>
          <ol class="list-unstyled">
            <li><a href="#">Facebook</a></li>
            <li><a href="#">Instagram</a></li>
            <li><a href="#">PinIntrest</a></li>
          </ol>
        </div>
      </aside><!-- /.blog-sidebar -->
  
    </div><!-- /.row -->
  
  </main><!-- /.container -->
  
 <?php 
 include_once('footer.php');
 ?>
</body>
</html>