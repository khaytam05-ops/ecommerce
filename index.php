   <?php
    ob_start();

    
    require_once('connectBD.php');

    $req = "SELECT * FROM articles";
    $resultat = mysqli_query($conn, $req);

    ?>
  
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