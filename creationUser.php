<?php
include("Includes/connect.php");

if (isset($_POST['nom'])) {
    ob_clean();
    header('Content-Type: application/json');

    try {
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $mail = trim($_POST['mail']);
        $mdp = $_POST['mdp'];

        $options = [
             // Augmente le coût de bcrypt de 12 à 13.
            'cost' => 13,
        ];
        
        $avatarName = $_FILES['avatar']['name'];
        $dossier = 'Avatar/';

        if (!file_exists($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $cheminDossier = $dossier . $avatarName;

        $sql = "INSERT INTO user (nom, prenom, mail, mdp, avatar) 
                VALUES (:nom, :prenom, :mail, :mdp, :avatar)";
        $stmt = $pdo->prepare($sql);
        
        $success = $stmt->execute([
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':mail'   => $mail,
            ':mdp'    => password_hash($mdp, PASSWORD_BCRYPT, $options),
            ':avatar' => $avatarName,
        ]);

        if($success){
            move_uploaded_file($_FILES['avatar']['tmp_name'], $cheminDossier);
            echo json_encode(['status' => 'success', 'message' => 'Utilisateur créé avec succès']);
        }
    }
    catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => "Erreur : " . $e->getMessage()]);
    }
    exit;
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
        <h1>Inscription </h1>
        <form action="" method="post" enctype="multipart/form-data">
            <label for="">Nom</label>
            <input class="form-control" type="text" name="nom" placeholder="Nom : " required>

            <label for="">Prenom</label>
            <input class="form-control" type="text" name="prenom" placeholder="Prenom : " required>

            <label for="">Mail</label>
            <input class="form-control" type="email" name="mail" placeholder="Mail : " required>

            <div class="input-group">
                <label for="">Mot de passe</label>
                <input class="form-control" type="password" name="mdp" id="mdp1" placeholder="Mot de passe d'au moins 8 caractère : " required minlength="8">
                <button type="button" class="btn btn-outline-secondary toggle-mdp"
                        data-target="mdp1" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <label for="">Photo du profil</label>
            <input class="form-control" type="file" name="avatar">

            <input class="btn btn-outline-success mt-3" type="submit" value="Envoyer" id="btn-creer-user">>
        </form>
    </div>

<script>
$(document).ready(function() {

    // Script d'insertion AJAX
    $('#btn-creer-user').on('click', function(e) {
        e.preventDefault(); // Empêche le rechargement de la page par défaut
        e.stopPropagation();

        let form = $(this).closest('form')[0];
        
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Utilisation de FormData pour inclure le fichier image
        let formData = new FormData(form);

        $.ajax({
            url: 'creationUser.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès !',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "connexion";
                    });
                }
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur Serveur',
                    text: 'Impossible de traiter la requête d\'insertion.'
                });
            }
        });
    });
});
</script>
</body>
</html>