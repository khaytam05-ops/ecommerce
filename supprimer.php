<?php
    require_once 'connectBD.php';
    $id = $_GET["id"];
    echo $id;
// supprimer image dd
$req = "SELECT * FROM articles WHERE id=$id LIMIT 1";
$resultat = mysqli_query($conn, $req);
$row = mysqli_fetch_assoc($resultat);
var_dump($row);
$imagepath = "images/{$row['image']}";
echo ($imagepath);
unlink($imagepath);
// on supprime enregistrement de article id
    $req = "DELETE FROM articles WHERE id = $id";
    $resultat = mysqli_query($conn,$req);

    if ($resultat){
        header("location:liste.php");
    }

// onclick = "return confirm('Do you want delete this record?');" 



?>



