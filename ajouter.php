<?php
ob_start();

?>
<h3>Ajout Article</h3>
<form action="" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="codea" class="form-label">Code Article</label>
        <input type="text" class="form-control" id="codea" name="codea">
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Image</label>
        <input type="file" class="form-control" id="image" name="image">
        
    </div>
    <div class="mb-3">
        <label for="noma" class="form-label">Nom Article</label>
        <input type="text" class="form-control" id="noma" name="noma">
    </div>
    <div class="mb-3">
        <select class="form-select" name="categorie">
            <option> Selection Categorie</option>
            <option value="Informatique">Informatique</option>
            <option value="Accessoires">Accessoires</option>
        </select>
    </div>
    <div class="mb-3">
        <div class="form-floating">
            <textarea class="form-control" id="description" name="description"></textarea>
            <label for="description">Description</label>
        </div>
    </div>
    <div class="mb-3">
        <label for="prix" class="form-label">Prix</label>
        <input type="number" class="form-control" id="prix" name="prix">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="enstock" name="enstock">
        <label class="form-check-label" for="enstock">En Stock</label>
    </div>
    <div class="mb-3">
        <label for="quantite" class="form-label">Quantité</label>
        <input type="number" class="form-control" id="quantite" name="quantite">
    </div>
    <button type="submit" class="btn btn-primary" name="Enregistrer">Enregistrer</button>
</form>
<?php
$content = ob_get_clean();
include_once 'layout.php';
?>
<?php
if (isset($_POST['Enregistrer'])) {
    // var_dump($_POST);
    // die();
    // 1 recuperation et securiser les données saisies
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
    $enstock = htmlspecialchars($_POST['enstock']);
    $quantite = htmlspecialchars($_POST['quantite']);

    //connection base donnees
    require_once('connectBD.php');

    //creation de la requette

    $req = "INSERT INTO articles (codea,image,nom,categorie,description,prix,enstock,quantite) VALUES ('$codea','$nomfichier','$noma','$categorie','$description','$prix','$enstock','$quantite')";

    $resultat = mysqli_query($conn, $req);

    if ($resultat) {
        header("location:liste.php");
    }
}
?>