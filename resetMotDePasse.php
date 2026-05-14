<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
ob_start();
include("Includes/connect.php");

// AJAX
if(isset($_POST['mdp'])) {
    ob_clean();
    header('Content-Type: application/json');

    try {
        if (!isset($pdo)) {
            throw new Exception("La connexion à la base de données (\$pdo) n'existe pas.");
        }

        $mdp = $_POST['mdp'];
        $mail = $_POST['mail'];

        $sql = "UPDATE user SET mdp = :mdp WHERE mail = :mail";
        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([
            ':mdp'  => password_hash($mdp, PASSWORD_BCRYPT, ['cost' => 13]),
            ':mail' => $mail
        ]);

        if($success && $stmt->rowCount() > 0) {
            echo json_encode(['status' => 'success', 'message' => 'Mot de passe modifié avec succès']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Email inconnu ou aucun changement effectué.']);
        }
    }
    catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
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
    <h1>Réinitialisation du mot de passe</h1>
    <form action="" method="post">

      <label for="">Mail</label>
      <input class="form-control" type="email" name="mail" placeholder="Entrez votre login/mail" required>

      <div class="input-group">
          <input class="form-control" type="password" name="mdp" id="mdp1" placeholder="Mot de passe d'au moins 8 caractère : " required minlength="8">
          <button type="button" class="btn btn-outline-secondary toggle-mdp"
                  data-target="mdp1" tabindex="-1">
              <i class="bi bi-eye"></i>
          </button>
        </div>
        <input class="btn btn-outline-success mt-3" type="submit" value="Envoyer" id="btn-rest-mdp">
    </form>
  </div>

  <script>
$(document).ready(function() {

    // Script d'insertion AJAX
    $('#btn-rest-mdp').on('click', function(e) {
        e.preventDefault();

        let form = $(this).closest('form')[0];

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        let formData = new FormData(form); 

        $.ajax({
            url: 'resetMotDePasse',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Bravo !', text: response.message })
                    .then(() => {
                        window.location.href = "connexion";
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Erreur PHP', text: response.message });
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