<?php
    session_start();
    $errors = array();
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Site E-commerce inscription</title>
</head>

<body>
    <div class="container">
        <h1>Inscription</h1>
        <?php
             echo "boucles";
             if (count($errors) >0){
                foreach ($errors as $key => $value) {
                    echo ($value ."<br>");
                }
             }
        ?>
        <form method="post" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>
            <div class="mb-3">
                <label for="motpasse" class="form-label">Password</label>
                <input type="password" class="form-control" id="motpasse" name="motpasse">
            </div>
            <div class="mb-3">
                <label for="motpasse" class="form-label">Confirmer Password</label>
                <input type="password" class="form-control" id="motpasse" name="motpasse1">
            </div>            
            <button type="submit" class="btn btn-primary" name="Enregistrer">Enregistrer</button>
        </form>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
<?php
     if (isset($_POST["Enregistrer"])){
        //recuperation des donneés saisies
        $username = htmlspecialchars($_POST['username']);
        $email = htmlspecialchars($_POST['email']);
        $motpasse = htmlspecialchars($_POST['motpasse']);
        $motpasse1 = htmlspecialchars($_POST['motpasse1']);
        //les criteres email unique motpasse min 8c motpasse identique motpass1
        
        //username non vide
        if (empty($username)){
            array_push($errors,"username is required");
        }
         // email unique et required
         if (empty($email)){
            array_push($errors, "email is required");
         }else{
            require_once 'connectBD.php';
            $req = "SELECT * FROM users WHERE email = '$email'";
            $resultat = mysqli_query($conn,$req);
            $user = mysqli_fetch_assoc($resultat);
            if ($user){
                if ($user["email"]== $email){
                    array_push($errors,"email existe dejà");
                }
            }
            //mot de passe 8 c
            if (strlen($motpasse)<=8){
                array_push($errors,"mot de passe doit etre > 8 caracteres");
            }else{
                if ($motpasse != $motpasse1){
                    array_push($errors,"les deux mot de passe  ne correspondent pas");
                }
            }
            var_dump($errors);
            // die();
            if (count($errors)== 0){
                $motpasse = md5($motpasse1);
                $reqinsert = "INSERT INTO users(username,email,motpasse) VALUES ('$username','$email','$motpasse')";
                // mysqli_query($conn,$reqinsert);
                // creation variable dans la session username success
                $_SESSION["username"] = $username ;
                $_SESSION["success"] = "Vous etes connecté";
                
                // redirection vers liste
                header("location:liste.php");
            }
         }
     }
?>