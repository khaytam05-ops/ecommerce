   <?php
    session_start();
    if (isset($_GET["logout"])){
        unset($_SESSION["username"]);
        session_destroy();
        header("location:login.php");
    }

    ?>
   <!doctype html>
   <html lang="en">

   <head>
       <!-- Required meta tags -->
       <meta charset="utf-8">
       <meta name="viewport" content="width=device-width, initial-scale=1">

       <!-- Bootstrap CSS -->
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

       <title>Site E-commerce</title>
   </head>

   <body>
       <nav class="navbar navbar-expand-lg navbar-light bg-light">
           <div class="container-fluid">
               <a class="navbar-brand" href="#">logo</a>
               <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                   <span class="navbar-toggler-icon"></span>
               </button>
               <div class="collapse navbar-collapse" id="navbarSupportedContent">
                   <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                       <li class="nav-item">
                           <a class="nav-link active" aria-current="page" href="#">Articles</a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link active" aria-current="page" href="#">Categories</a>
                       </li>
                   </ul>
                   <!-- user nom connecteé -->
                   <?php if (!isset($_SESSION["username"])) { ?>
                       <a href="login.php">Se Connecter</a>
                       <a href="inscription.php">S'insrire</a>
                   <?php
                    }
                    ?>
                    <!-- user connecté -->
                   <?php if (isset($_SESSION["username"])) { ?>
                       <?php echo $_SESSION["username"] ?>
                       <a href="index.php?logout=1">Se Déconnecter</a>
                   <?php
                    }
                    ?>

               </div>
           </div>
       </nav>
       <hr>
       <div class="container">
           <?php echo $content ?>
       </div>
       <div class="container">
           footer
       </div>
       <!-- Option 1: Bootstrap Bundle with Popper -->
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
   </body>

   </html>