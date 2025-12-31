   <?php
    ob_start();
    require_once('connectBD.php');

    $req = "SELECT * FROM articles";
    $resultat = mysqli_query($conn, $req);

    ?>


   <a href="ajouter.php" class="btn btn-primary">Ajouter Article</a>
   <table class="table">
       <thead>
           <tr>
               <th scope="col">id</th>
               <th scope="col">Code Article</th>
               <th scope="col">image Article</th>
               <th scope="col">Nom</th>
               <th scope="col">Categorie</th>
               <th scope="col">En Stock</th>
               <th scope="col">Prix</th>
               <th colspan="3" scope="col">Actions</th>

           </tr>
       </thead>
       <tbody>
           <?php
            // debut de laboucle pour afficher les donneés
            while ($row = mysqli_fetch_assoc($resultat)) {
            ?>
               <tr>
                   <th scope="row"><?php echo $row["id"] ?></th>
                   <td><?php echo $row["codea"] ?></td>
                   <td><img src="<?php echo "images/" . $row['image']; ?>" width="100px" alt=""></td>
                   <td><?php echo $row["nom"] ?></td>
                   <td><?php echo $row["categorie"] ?></td>
                   <td><?php echo $row["enstock"] ?></td>
                   <td><?php echo $row["prix"] ?></td>
                   <td><a href="supprimer.php?id=<?php echo $row["id"] ?>" class="btn btn-danger">Supprimer</a></td>
                   <td><a href="modifier.php?id=<?php echo $row["id"] ?>" class="btn btn-warning">Modifier</a></td>
                   <td><a href="" class="btn btn-info">Afficher</a></td>
               </tr>
           <?php
                // fin de la boucle
            }
            ?>
       </tbody>
   </table>
   <?php
    $content = ob_get_clean();
    include_once 'layout.php';
    ?>