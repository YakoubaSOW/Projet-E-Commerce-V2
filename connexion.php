<?php
include("Includes/connect.php");

if(isset($_POST["bouton_connexion"])){
    $mail = $_POST["mail"];
    $mdpSaisi = $_POST["mdp"];

    $sql = "SELECT * FROM user WHERE mail = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$mail]);
    $ligne = $stmt->fetch(PDO::FETCH_ASSOC);

    if($ligne){
        if(password_verify($mdpSaisi, $ligne["mdp"])){
            $_SESSION["idu"] = $ligne["idu"];
            $_SESSION["mail"] = $ligne["mail"];
            $_SESSION["nom"] = $ligne["nom"];
            $_SESSION["prenom"] = $ligne["prenom"];
            $_SESSION["avatar"] = $ligne["avatar"];
            
            header("location:index");
            exit();
        } else {
            $erreur = "<h3 class='text-danger'>Mot de passe incorrect.</h3>";
        }
    } else {
        $erreur = "<h3 class='text-danger'>Compte inexistant.</h3>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<?php include("Includes/head.php"); ?>
<meta charset="UTF-8">
</head>
<body class="bg-secondary">

<div class="text-center bg-light rounded m-5 p-5">
    <h1>Connexion</h1><hr>
    <a href="creationUser">Création d'un utilisateur</a><br>
    <div>
        <form action="" method="post">
            <input class="form-control" type="email" name="mail" placeholder="Entrez votre login/mail" required><br>

            <div class="input-group">
                <input class="form-control" type="password" name="mdp" id="mdp1" placeholder="Mot de passe :" required minlength="8">
                <button type="button" class="btn btn-outline-secondary toggle-mdp"
                        data-target="mdp1" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <?php if(isset($erreur)) echo $erreur ?>
            <input class="btn btn-outline-success mt-3" type="submit" value="Connexion" name="bouton_connexion">
        </form><b></b>
    </div>
    <a href="resetMotDePasse">Mot de passe oublié</a>
    
</div>
</body>
</html>