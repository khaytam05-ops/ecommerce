   <?php
       session_start();

?>
   
   <!doctype html>
   <html lang="en">

   <head>
       <!-- Required meta tags -->
       <meta charset="utf-8">
       <meta name="viewport" content="width=device-width, initial-scale=1">

       <!-- Bootstrap CSS -->
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

       <title>Site E-commerce connection</title>
   </head>

   <body>
       <div class="container">
        
           <form action="" method="post">
               <div class="mb-3">
                   <label for="exampleInputEmail1" class="form-label">Email</label>
                   <input type="email" class="form-control" id="exampleInputEmail1" name="email">                   
               </div>
               <div class="mb-3">
                   <label for="exampleInputPassword1" class="form-label">Password</label>
                   <input type="password" class="form-control" id="exampleInputPassword1" name="motpasse">
               </div>            
               <button type="submit" class="btn btn-primary" name="login">Login</button>
           </form>
       </div>
   </body>
   </html>
   <?php
        if (isset($_POST["login"])){
            $email = $_POST["email"];
            $motpasse = md5($_POST["motpasse"]);
            
            require_once "connectBD.php";
            $req = "SELECT * FROM users WHERE email = '$email' AND motpasse='$motpasse'";
            $resultat = mysqli_query($conn,$req);
            $row = mysqli_fetch_assoc($resultat);
            $username = $row["username"];
            if (mysqli_num_rows($resultat) == 1){
                 $_SESSION["username"] = $username;
                 header("location:liste.php");
            }else{
                echo "mot passe ou email incorrecte";
            }
        }
   ?>