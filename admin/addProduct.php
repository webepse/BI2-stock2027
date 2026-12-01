<?php
    session_start();
    // gardien de sécurité (as tu la session['login'] pour continuer?)
    // ! négation
    if(!isset($_SESSION['login'])){
        // RAPPEL : ../ c'est pour sortir du dossier
        header("Location: ../403.php");
        exit();
    }

    require "../config/connexion.php";

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Stock - Administration : Ajouter un produit</title>
</head>
<body>
    <?php
        include("partials/header.php");
    ?>
    <div class="container">
        <h1>Ajouter un produit</h1>
        <a href="products.php" class="btn btn-secondary">Retour</a>
        <form action="treatmentAddProduct.php" method="POST" enctype="multipart/form-data">
            <?php
                if(isset($_GET['error'])){
                    echo "<div class='alert alert-danger my-3'>Une erreur est survenue (code erreur: ".$_GET['error'].")</div>";
                }
            ?>
            <div class="my-3">
                <label for="name">Nom: </label>
                <input type="text" name="name" id="name" class="form-control">
            </div>
            <div class="my-3">
                <label for="date">Date: </label>
                <input type="date" name="date" id="date" class="form-control">
            </div>
            <div class="my-3">
                <label for="categorie">Catégorie: </label>
                <select name="categorie" id="categorie" class="form-control">
                    <?php
                        $cat = $bdd->query("SELECT * FROM categories");
                        $datas = $cat->fetchAll(PDO::FETCH_ASSOC);
                        foreach($datas as $data){
                            echo "<option value='".$data['id']."'>".$data['name']."</option>";
                        }
                    ?>
                </select>
            </div>
            <div class="my-3">
                <label for="introduction">Introduction: </label>
                <textarea name="introduction" id="introduction" class="form-control"></textarea>
            </div>
            <div class="my-3">
                <label for="description">Description: </label>
                <textarea name="description" id="description" class="form-control"></textarea>
            </div>
            <div class="my-3">
                <label for="image">Image de couverture: </label>
                <input type="file" name="image" id="image" class="form-control">
            </div>
            <div class="my-3">
                <input type="submit" value="Envoyer" class="btn btn-primary">
            </div>
        </form>
    </div>
</body>
</html>