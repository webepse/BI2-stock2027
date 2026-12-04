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

            // gérer le fichier
            // vérifier si le fichier est bien là 
            // négation ! 
            // var_dump($_POST);
            // var_dump($_FILES);
            // die();
            if(!isset($_FILES['image']) || $_FILES['image']['error'] !== 0){
                header("Location: addProduct.php?error=7");
                exit();
            }

            // récup le fichier
            $tmpPath = $_FILES['image']['tmp_name'];
            $tailleMax = 2 * 1024 * 1024;

            // vérification la taille du fichier
            if($_FILES['image']['size'] > $tailleMax){
                header("Location: addProduct.php?error=8");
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
                header("Location: addProduct.php?error=9");
                exit();
            }

            if(!in_array($_FILES['image']['type'], $mimesAutorises)){
                header("Location: addProduct.php?error=10");
                exit();
            }

            // changer le nom du fichier
            $uniqNameSafe = bin2hex(random_bytes(16)).".".$extension;

            // dossier de destination
            $dossier = "../images/";

            // déplacement du fichier
            if(move_uploaded_file($tmpPath, $dossier.$uniqNameSafe)){
                // insérer les données dans la BDD
                // connexion à la bdd
                require "../config/connexion.php";
                // préparation de la req SQL
                $insert = $bdd->prepare("INSERT INTO products(name,date,description,category,introduction,cover) VALUES(:nom,:date,:descri,:cat,:intro,:cover)");
                // execution de la req
                $insert->execute([
                    ":nom" => $_POST['name'],
                    ":date" => $_POST['date'],
                    ":descri" => $_POST['description'],
                    ":cat" => $_POST['categorie'],
                    ":intro" => $_POST['introduction'],
                    ":cover" => $uniqNameSafe
                ]);

                // redirection vers la gestion de la catégorie avec une indication qu'il y a eu insertion (message flash)
                header("Location: products.php?addSuccess=1");
                exit();
            }else{
                header("Location: addProduct.php?error=11");
                exit();
            }






            

        }else{
            // erreur dans le formulaire
            header("Location: addProduct.php?error=".$error);
            exit();
        }

        
    }else{
        // pas de formulaire envoyé
        // redirection vers le formulaire
        header("LOCATION:addProduct.php");
        exit();
    }
