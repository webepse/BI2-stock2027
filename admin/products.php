<?php
    session_start();
    // gardien de sécurité (as tu la session['login'] pour continuer?)
    if(!isset($_SESSION['login'])){
        // RAPPEL : ../ c'est pour sortir du dossier
        header("Location: ../403.php");
        exit();
    }

    require "../config/connexion.php";

    // vérifier si dans l'url on a un GET['delete']
    if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
        // $_GET['delete'] à comme valeur l'id de ce que l'utilisateur/administrateur veut supprimer
        $idDel = $_GET['delete'];
        // vérifier si l'id correspond bien à un produit
        $verif = $bdd->prepare("SELECT * FROM products WHERE id=?");
        $verif->execute([$idDel]);
        $dataVerif = $verif->fetch(PDO::FETCH_ASSOC);
        
        if(!$dataVerif){
            header("Location: ../404.php");
            exit();
        }

        // penser à supprimer l'image dans le dossier sinon on a une image orpheline de son produit
        if($dataVerif['cover']){
            unlink("../images/".$dataVerif['cover']);
        }

        // supprimer les données dans la bdd
        $delete = $bdd->prepare("DELETE FROM products WHERE id=?");
        $delete->execute([$idDel]);

        header("Location: products.php?deleteSuccess=".$idDel);
        exit();
    }

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Stock - Administration : Gestion des produits</title>
</head>
<body>
    <?php
        include("partials/header.php");
    ?>
    <div class="container">
        <h1>Gestion des produits</h1>
        <a href="addProduct.php" class="btn btn-primary">Ajouter un produit</a>
        <?php
            if(isset($_GET['addSuccess'])){
                echo "<div class='alert alert-success my-3'>Vous avez bien ajouté un produit</div>";
            }

            if(isset($_GET['updateSuccess'])){
                 echo "<div class='alert alert-warning my-3'>Vous avez bien modifié le produit id: ".$_GET['updateSuccess']."</div>";
            }

            if(isset($_GET['deleteSuccess'])){
                 echo "<div class='alert alert-danger my-3'>Vous avez bien supprimé le produit id: ".$_GET['deleteSuccess']."</div>";
            }
        ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Date</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $req = $bdd->query("SELECT products.id AS pid, DATE_FORMAT(products.date, '%d/%m/%Y') AS pdate, categories.name AS cname, products.name AS pname FROM products INNER JOIN categories ON products.category = categories.id");
                    $datas = $req->fetchAll(PDO::FETCH_ASSOC);
                    foreach($datas as $data){
                        echo "<tr>";
                            echo "<td>".$data['pid']."</td>";
                            echo "<td>".$data['pname']."</td>";
                            echo "<td>".$data['pdate']."</td>";
                            echo "<td>".$data['cname']."</td>";
                            echo "<td>";
                                // donner l'information de qui => utiliser un GET => GET['id']
                                echo "<a href='updateProduct.php?id=".$data['pid']."' class='btn btn-warning'>Modifier</a>";
                                echo "<a href='products.php?delete=".$data['pid']."' class='btn btn-danger mx-2'>Supprimer</a>";
                            echo "</td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>

    </div>
</body>
</html>
