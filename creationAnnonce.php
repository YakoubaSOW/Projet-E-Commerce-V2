<?php
session_start();
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy(); // Détruit la session
    header("location:connexion.php"); // Redirige vers la page de connexion
    exit();
}

$idu = $_SESSION["idu"];
include("connect.php");

if(!isset($_SESSION["idu"])){
    header("location:connexion.php");
    exit();
}

if(isset($_POST["bouton_creation"])){
    ob_clean();
    header('Content-Type: application/json');

    try {
        $produit = trim($_POST["produit"]);
        $description = trim($_POST["description"]);
        $prix = $_POST["prix"];
        $categorie = trim($_POST["categorie"]);

        $photoName = $_FILES['photo']['name'];
        $dossier = 'Image/';

        if (!file_exists($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $cheminDossier = $dossier . $photoName;

        $sql = "INSERT INTO annonce (idu, mail, produit, description, prix, photo, categorie, date)
                VALUES (:idu, :mail, :produit, :description, :prix, :photo, :categorie, now())";
        $stmt = $pdo->prepare($sql);

        $success = $stmt->execute([
            ':idu'          => $idu,
            ':mail'         => $mail,
            ':produit'      => $produit,
            ':description'  => $description,
            ':prix'         => $prix,
            ':photo'        => $photoName,
            ':categorie'    => $categorie,
        ]);

        if($success){
            move_uploaded_file($_FILES['photo']['tmp_name'], $cheminDossier);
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

</head>
<?php include("Includes/head.php"); ?>
<meta charset="UTF-8">
<body class="bg-secondary">
<?php include("Includes/navbar.php"); ?>
<?php include("Includes/sidebar.php"); ?>


<div class="text-center bg-light rounded m-5 p-5">
    <h1>Création d'une annonce </h1>
    <form action="" method="post">
        <label for="">Produit</label>
        <input class="form-control" type="text" name="produit" id="">

        <label for="">Description du produit</label>
        <input class="form-control" type="text" name="description" id="">

        <label for="">Prix</label>
        <input class="form-control" type="text" name="prix" id="">

        <label for="">Photo du produit</label>
        <input class="form-control" type="file" name="photo" id="">

        <label for="">Catégorie</label>
        <select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" name="categorie">
            <?php
                $req = "select distinct categorie from annonce";
                $res = mysqli_query($id,$req);
                while($ligne = mysqli_fetch_assoc($res)){
                    echo "<option>".$ligne["categorie"]."</option>";
                }
            ?>
        </select>

        <input type="submit" class="btn btn-outline-success mt-3" value="Envoyer" name="bouton_creation">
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
            url: 'creationAnnonce.php',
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
                        window.location.href = "mesAnnonces";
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