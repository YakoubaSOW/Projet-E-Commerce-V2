<?php
session_start();
include("connect.php");

if (!isset($_SESSION["idu"])) {
    header("location:connexion.php");
    exit();
}

$idu = $_SESSION["idu"];

// --- 1. TRAITEMENT DES REQUÊTES AJAX (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $response = ['status' => 'error', 'message' => 'Action inconnue.'];

    // Action : Mise à jour Nom/Prénom
    if ($_POST['action'] === 'update_profile') {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $update = $bdd->prepare("UPDATE user SET nom = ?, prenom = ? WHERE idu = ?");
        if ($update->execute([$nom, $prenom, $idu])) {
            $response = ['status' => 'success', 'message' => 'Profil mis à jour !'];
        }
    }
    $options = [
        // Augmente le coût de bcrypt de 12 à 13.
        'cost' => 13,
    ];

    // Action : Changement de mot de passe
    if ($_POST['action'] === 'update_password') {
        $old = $_POST['old_mdp'];
        $new = $_POST['new_mdp'];
        
        $userReq = $bdd->prepare("SELECT mdp FROM user WHERE idu = ?");
        $userReq->execute([$idu]);
        $user = $userReq->fetch();

        if (password_verify($old, $user['mdp'])) {
            $hash = password_hash($new, PASSWORD_BCRYPT, $options);
            $update = $bdd->prepare("UPDATE user SET mdp = ? WHERE idu = ?");
            $update->execute([$hash, $idu]);
            $response = ['status' => 'success', 'message' => 'Mot de passe modifié !'];
        } else {
            $response = ['status' => 'error', 'message' => 'Ancien mot de passe incorrect.'];
        }
    }

    // Action : Changement d'avatar
    if ($_POST['action'] === 'update_avatar' && isset($_FILES['avatar'])) {
        $imgName = $_FILES['avatar']['name'];
        $tmpName = $_FILES['avatar']['tmp_name'];
        $dest = "img/" . time() . "_" . $imgName; // On ajoute un timestamp pour éviter les doublons

        if (move_uploaded_file($tmpName, $dest)) {
            $fileName = basename($dest);
            $update = $bdd->prepare("UPDATE user SET avatar = ? WHERE idu = ?");
            $update->execute([$fileName, $idu]);
            $response = ['status' => 'success', 'message' => 'Avatar mis à jour !', 'new_img' => $dest];
        }
    }

    echo json_encode($response);
    exit();
}

// --- 2. RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE ---
$reqUser = $bdd->prepare("SELECT * FROM user WHERE idu = ?");
$reqUser->execute([$idu]);
$user = $reqUser->fetch();

$reqCount = $bdd->prepare("SELECT COUNT(*) as nb FROM annonce WHERE idu = ?");
$reqCount->execute([$idu]);
$stats = $reqCount->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include("Includes/head.php"); ?>
</head>
<body class="bg-secondary text-white">
<?php include("Includes/navbar.php"); ?>
<?php include("Includes/sidebar.php"); ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-dark text-white p-3 text-center shadow">
                <img id="displayAvatar" src="img/<?php echo $user['avatar']; ?>" class="rounded-circle mb-3" style="width:120px; height:120px; object-fit: cover;">
                <h5><?php echo $user['prenom']; ?></h5>
                <p class="badge bg-primary"><?php echo $stats['nb']; ?> annonces créées</p>
                
                <form id="formAvatar" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_avatar">
                    <input type="file" name="avatar" id="inputAvatar" class="form-control form-control-sm mb-2">
                    <button type="submit" class="btn btn-sm btn-outline-light">Changer la photo</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div id="feedback"></div>

            <div class="card p-4 text-dark mb-3">
                <h4>Mes Informations</h4>
                <form class="ajaxForm">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="row">
                        <div class="col"><label>Nom</label><input type="text" name="nom" class="form-control" value="<?php echo $user['nom']; ?>"></div>
                        <div class="col"><label>Prénom</label><input type="text" name="prenom" class="form-control" value="<?php echo $user['prenom']; ?>"></div>
                    </div>
                    <button type="submit" class="btn btn-success mt-3">Enregistrer les modifs</button>
                </form>
            </div>

            <div class="card p-4 text-dark">
                <h4>Sécurité</h4>
                <form class="ajaxForm">
                    <input type="hidden" name="action" value="update_password">
                    <input type="password" name="old_mdp" class="form-control mb-2" placeholder="Ancien mot de passe" required>
                    <input type="password" name="new_mdp" class="form-control mb-2" placeholder="Nouveau mot de passe" required>
                    <button type="submit" class="btn btn-warning">Modifier le mot de passe</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Gestion des info
    $('.ajaxForm').on('submit', function(e) {
        e.preventDefault();
        $.post('', $(this).serialize(), function(data) {
            let res = JSON.parse(data);
            $('#feedback').html('<div class="alert alert-' + (res.status === 'success' ? 'success' : 'danger') + '">' + res.message + '</div>');
        });
    });

    // Gestion de l'avatar
    $('#formAvatar').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: '',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(data) {
                let res = JSON.parse(data);
                if(res.status === 'success') {
                    $('#displayAvatar').attr('src', res.new_img);
                    alert(res.message);
                }
            }
        });
    });
});
</script>
</body>
</html>