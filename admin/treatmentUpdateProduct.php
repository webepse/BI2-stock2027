<?php
    session_start();
    // gardien de sécurité (as tu la session['login'] pour continuer?)
    if(!isset($_SESSION['login'])){
        // RAPPEL : ../ c'est pour sortir du dossier
        header("Location: ../403.php");
        exit();
    }

    // vérifier si le formulaire a été envoyé
    if(isset($_POST['name'])){
        // formulaire envoyé

        // vérifier l'id et vérifier si l'id existe dans la bdd
        // vérifier s'il y a bien un id dans l'URL et s'il est numérique

        // attention l'id vient du formulaire en POST et plus dans l'url (GET)
        if(isset($_POST['id']) && is_numeric($_POST['id'])){
            $id = $_POST['id'];
        }else{
            header("Location: ../404.php");
            exit();
        }

        // vérifier les données liée à l'ID de l'URL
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



        // traiter les données 
        // vérifier si les données sont ok pour nous, on va init une variable erreur qui sera à 0
        $error = 0;

        if(empty($_POST['name'])){
            $error = 1;
        }

        if(empty($_POST['date'])){
            $error = 2;
        }

        if(empty($_POST['categorie'])){
            $error = 3;
        }

        if(empty($_POST['introduction'])){
            $error = 4;
        }

        if(empty($_POST['description'])){
            $error = 5;
        }

        if(!is_numeric($_POST['categorie'])){
            $error = 6;
        }

        // comparaison ==
        // assignation = 
        if($error == 0){
            // formulaire ok

            // 2 possibilités 
            // [1] soit l'utilisateur n'a pas mis d'image pour la modifier (la cover)
            // [2] soit l'utilisateur a mis une image pour modifier la cover

            // cas [1] - l'utilisateur n'a pas mis d'image pour la modifier (la cover) => update sans image
            // error 4 => fichier non upload (pas de fichier) => les ['error'] sont générées par PHP
            if($_FILES['image']['error'] == 4 ){
                // update sans gestion d'image
                $reqUpdate = $bdd->prepare("UPDATE products SET name=:nom, date=:date, description=:descri, category=:cat, introduction=:intro WHERE id=:myid");
                $reqUpdate->execute([
                    ":nom" => $_POST['name'],
                    ":date" => $_POST['date'],
                    ":descri" => $_POST['description'],
                    ":cat" => $_POST['categorie'],
                    ":intro" => $_POST['introduction'],
                    ":myid" => $id
                ]);

                // redirection vers la gestion de la catégorie avec une indication qu'il y a eu insertion (message flash)
                header("Location: products.php?updateSuccess=".$id);
                exit();

            }else{
                // cas [2] - l'utilisateur a mis une image pour modifier la cover
                if($_FILES['image']['error'] !== 0){
                    header("Location: updateProduct.php?id=".$id."&error=7");
                    exit();
                }

                // récup le fichier
                $tmpPath = $_FILES['image']['tmp_name'];
                $tailleMax = 2 * 1024 * 1024;

                // vérification la taille du fichier
                if($_FILES['image']['size'] > $tailleMax){
                    header("Location: updateProduct.php?id=".$id."&error=8");
                    exit();
                }

                // vérifcation de l'extension
                $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $extensionAutorisees = ['jpg','jpeg','png','svg','webp','gif'];
                $mimesAutorises = [
                    "jpg" => "image/jpeg",
                    "jpeg" => "image/jpeg",
                    "png" => "image/png",
                    "svg" => "image/svg+xml",
                    "webp" => "image/webp",
                    "gif" => "image/gif"
                ];

                // fonction in_array permet de vérifier si un élément se trouve dans le tableau
                if(!in_array($extension, $extensionAutorisees)){
                    header("Location: updateProduct.php?id=".$id."&error=9");
                    exit();
                }

                if(!in_array($_FILES['image']['type'], $mimesAutorises)){
                    header("Location: updateProduct.php?id=".$id."&error=10");
                    exit();
                }

                 // changer le nom du fichier
                $uniqNameSafe = bin2hex(random_bytes(16)).".".$extension;

                // dossier de destination
                $dossier = "../images/";

                // déplacement du fichier
                if(move_uploaded_file($tmpPath, $dossier.$uniqNameSafe)){
                    // modifier les données dans la BDD
                 
                    // gérer l'ancien fichier
                        // supprimer l'ancien fichier
                        // fonction unlink(path) => permet de supprimer un fichier via son adresse
                    if($dataUpdate['cover']){
                        unlink("../images/".$dataUpdate['cover']);
                    }
                
                    // préparation de la req SQL
                    // update sans gestion d'image
                    $reqUpdate = $bdd->prepare("UPDATE products SET name=:nom, date=:date, description=:descri, category=:cat, introduction=:intro, cover=:cover WHERE id=:myid");
                    $reqUpdate->execute([
                        ":nom" => $_POST['name'],
                        ":date" => $_POST['date'],
                        ":descri" => $_POST['description'],
                        ":cat" => $_POST['categorie'],
                        ":intro" => $_POST['introduction'],
                        ":cover" => $uniqNameSafe,
                        ":myid" => $id
                    ]);

                    // redirection vers la gestion de la catégorie avec une indication qu'il y a eu insertion (message flash)
                    header("Location: products.php?updateSuccess=".$id);
                    exit();

                }else{
                    header("Location: addProduct.php?error=11");
                    exit();
                }

            }
    

        }else{
            // erreur dans le formulaire
            // mettre 2 GET dans une URL il faut un ET => &
            header("Location: updateProduct.php?id=".$id."&error=".$error);
            exit();
        }
        
    }else{
        // pas de formulaire envoyé
        // redirection vers la page 404
        header("Location: ../404.php");
        exit();
    }
