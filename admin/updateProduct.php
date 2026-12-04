<?php
    session_start();
    // gardien de sécurité (as tu la session['login'] pour continuer?)
    // ! négation
    if(!isset($_SESSION['login'])){
        // RAPPEL : ../ c'est pour sortir du dossier
        header("Location: ../403.php");
        exit();
    }

    // dépendance -> l'id donc qui on modifie

    // vérifier s'il y a bien un id dans l'URL et s'il est numérique
    if(isset($_GET['id']) && is_numeric($_GET['id'])){
        $id = $_GET['id'];
    }else{
        header("Location: ../404.php");
        exit();
    }

    // vérifier (et récup) les données liée à l'ID de l'URL

    require "../config/connexion.php";
    $update = $bdd->prepare("SELECT * FROM products WHERE id=?");
    $update->execute([$id]);
    // je sais que je vais récup qu'une entrée (techniquement) donc fetch (fetchAll -> récup plusieurs entrées)
    $dataUpdate = $update->fetch(PDO::FETCH_ASSOC);
   
    // vérifie s'il y a PAS de données dans $data
    if(!$dataUpdate){
        header("Location: ../404.php");
        exit();
    }

    // si j'arrive ici c'est que j'ai bien les données et $data possède les données du produit
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Stock - Administration : Modifier le produit: <?= $dataUpdate['name'] ?></title>
</head>
<body>
    <?php
        include("partials/header.php");
    ?>
    <div class="container">
        <h1>Modifier le produit: <?= $dataUpdate['name'] ?></h1>
        <a href="products.php" class="btn btn-secondary">Retour</a>
        <form action="treatmentUpdateProduct.php" method="POST" enctype="multipart/form-data">
            <?php
                if(isset($_GET['error'])){
                    echo "<div class='alert alert-danger my-3'>Une erreur est survenue (code erreur: ".$_GET['error'].")</div>";
                }
            ?>
            <input type="hidden" name="id" value="<?= $dataUpdate['id'] ?>">
            <div class="my-3">
                <label for="name">Nom: </label>
                <input type="text" name="name" id="name" class="form-control" value="<?= $dataUpdate['name'] ?>">
            </div>
            <div class="my-3">
                <label for="date">Date: </label>
                <input type="date" name="date" id="date" class="form-control" value="<?= $dataUpdate['date'] ?>">
            </div>
            <div class="my-3">
                <label for="categorie">Catégorie: </label>
                <select name="categorie" id="categorie" class="form-control">
                    <?php
                        $cat = $bdd->query("SELECT * FROM categories");
                        $datas = $cat->fetchAll(PDO::FETCH_ASSOC);
                        foreach($datas as $dataCat){
                            if($dataCat['id'] == $dataUpdate['category'])
                            {
                                echo "<option value='".$dataCat['id']."' selected>".$dataCat['name']."</option>";
                            }else{
                                echo "<option value='".$dataCat['id']."'>".$dataCat['name']."</option>";
                            }
                        }
                    ?>
                </select>
            </div>
            <div class="my-3">
                <label for="introduction">Introduction: </label>
                <textarea name="introduction" id="introduction" class="form-control"><?= $dataUpdate["introduction"] ?></textarea>
            </div>
            <div class="my-3">
                <label for="description">Description: </label>
                <textarea name="description" id="description" class="form-control"><?= $dataUpdate["description"] ?></textarea>
            </div>
            <div class="my-3">
                <label for="image">Image de couverture (ajouter une image pour modifier): </label>
                <div class="col-4 my-2">
                    <img src="../images/<?= $dataUpdate["cover"] ?>" alt="image de <?= $dataUpdate["name"] ?>" class="img-fluid">
                </div>
                <input type="file" name="image" id="image" class="form-control">
            </div>
            <div class="my-3">
                <input type="submit" value="Modifier" class="btn btn-warning">
            </div>
        </form>
    </div>
</body>
</html>