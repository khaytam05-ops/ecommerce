<?php
// on recupere id de article a modiier
$id = $_GET["id"];
// echo $id ;
// die();
require_once "connectBD.php";
$req = "SELECT * FROM articles WHERE id = $id LIMIT 1";
$resultat = mysqli_query($conn, $req);
$row = mysqli_fetch_assoc($resultat);
// var_dump($row);
// die();
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Modifier Article</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">SiteEcommerce</a>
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
            </div>
        </div>
    </nav>
    <div class="container">
        <h3>Ajout Article</h3>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="codea" class="form-label">Code Article</label>
                <input type="text" class="form-control" id="codea" name="codea" value="<?php echo $row["codea"] ?>">
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" id="image" name="image" value="<?php echo $row["image"] ?>">
                <img src="<?php echo "images/" . $row['image']; ?>" width="50px" alt="">
            </div>
            <div class="mb-3">
                <label for="noma" class="form-label">Nom Article</label>
                <input type="text" class="form-control" id="noma" name="noma" value="<?php echo $row["nom"] ?>">
            </div>
            <?php if ($row["categorie"] == "Informatique") { ?>
                <div class="mb-3">
                    <select class="form-select" name="categorie">
                        <option> Selection Categorie</option>
                        <option value="Informatique" selected>Informatique</option>
                        <option value="Accessoires">Accessoires</option>
                    </select>
                </div>
            <?php } ?>
            <?php if ($row["categorie"] == "Accessoires") { ?>
                <div class="mb-3">
                    <select class="form-select" name="categorie">
                        <option> Selection Categorie</option>
                        <option value="Informatique">Informatique</option>
                        <option value="Accessoires" selected>Accessoires</option>
                    </select>
                </div>
            <?php } ?>
            <div class="mb-3">
                <div class="form-floating">
                    <textarea class="form-control" id="description" name="description"><?php echo $row["description"] ?></textarea>
                    <label for="description">Description</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="prix" class="form-label">Prix</label>
                <input type="number" class="form-control" id="prix" name="prix" value="<?php echo $row["prix"] ?>">
            </div>
            <?php if ($row["enstock"] == 0) { ?>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="enstock" name="enstock[]">
                    <label class="form-check-label" for="enstock">En Stock</label>
                </div>
            <?php } ?>
            <?php if ($row["enstock"] == 1) { ?>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="enstock" name="enstock[]" checked>
                    <label class="form-check-label" for="enstock">En Stock</label>
                </div>
            <?php } ?>
            <div class="mb-3">
                <label for="quantite" class="form-label">Quantité</label>
                <input type="number" class="form-control" id="quantite" name="quantite" value="<?php echo $row["quantite"] ?>">
            </div>
            <button type="submit" class="btn btn-primary" name="Modifier">Modifier</button>
        </form>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
<?php
if (isset($_POST['Modifier'])) {
    // var_dump($_POST);
    // die();
    // // 1 recuperation et securiser les données saisies
    $codea = htmlspecialchars($_POST['codea']);
    // traitement image
    $nomfichier = $_FILES["image"]["name"];
    $sizefichier = $_FILES["image"]["size"];
    $typefichier = $_FILES["image"]["type"];
    $nomtempfichier = $_FILES["image"]["tmp_name"];
    $chemin = "/images";
    move_uploaded_file($_FILES["image"]["tmp_name"], "images/$nomfichier");
    // les autres champs
    $noma = htmlspecialchars($_POST['noma']);
    $categorie = htmlspecialchars($_POST['categorie']);
    $description = htmlspecialchars($_POST['description']);
    $prix = htmlspecialchars($_POST['prix']);
    $enstock = $_POST['enstock'];
    $quantite = htmlspecialchars($_POST['quantite']);

    // //connection base donnees
    require_once('connectBD.php');

    // //creation de la requette

    //$req = "UPDATE  articles (codea,image,nom,categorie,description,prix,enstock,quantite) VALUES ('$codea','$nomfichier','$noma','$categorie','$description','$prix','$enstock','$quantite')";
    $req = "UPDATE  articles SET codea='$codea',image='$nomfichier',nom='$noma',categorie='$categorie',description='$description',prix='$prix',enstock='$enstock[0]',quantite='$quantite' WHERE id = $id";

    $resultat = mysqli_query($conn, $req);

    if ($resultat) {
        header("location:liste.php");
    }
}
?>