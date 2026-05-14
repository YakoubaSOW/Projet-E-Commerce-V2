<?php
session_start();
include("connect.php");

if(!isset($_SESSION["mail"])){
    header("location:connexion.php");
    exit();
}

$idu = $_SESSION["idu"];
$mon_mail = $_SESSION["mail"];
$dest_par_defaut = isset($_GET['destinataire']) ? $_GET['destinataire'] : '';

if(isset($_GET['destinataire'])) {
    // On marque les messages reçus de cet utilisateur comme "lus"
    $sql_update = "UPDATE message SET lu = 1 WHERE destinataire = :mon_mail AND mail = :expediteur";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([
        'mon_mail' => $_SESSION['mail'],
        'expediteur' => $_GET['destinataire']
    ]);
}

// --- TRAITEMENT DE L'ENVOI (TEXTE + PHOTO) ---
if(isset($_POST["bout"])){
    $msg = $_POST["message"];
    $dest = $_POST["destinataire"];
    $nom_photo = null;

    // Gestion du téléchargement de la photo
    if(!empty($_FILES['photo']['name'])){
        $nom_photo = time() . "_" . $_FILES['photo']['name']; // Nom unique
        move_uploaded_file($_FILES['photo']['tmp_name'], "image/" . $nom_photo);
    }
    
    $req = "INSERT INTO message (idu, mail, message, date, destinataire, photo) 
            VALUES (:idu, :mail, :msg, NOW(), :dest, :photo)";
    $stmt = $pdo->prepare($req);
    $stmt->execute([
        'idu' => $idu,
        'mail' => $mon_mail,
        'msg' => $msg,
        'dest' => $dest,
        'photo' => $nom_photo
    ]);
    
    header("Location: message?destinataire=" . urlencode($dest));
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include("Includes/head.php"); ?>
    <style>
        .chat-container { height: 450px; overflow-y: auto; background: #f0f2f5; padding: 20px; border-radius: 15px; }
        .bubble { max-width: 70%; padding: 10px 15px; border-radius: 18px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
        .bubble-sent { background: #0084ff; color: white; margin-left: auto; border-bottom-right-radius: 2px; }
        .bubble-received { background: #ffffff; color: #1c1e21; margin-right: auto; border-bottom-left-radius: 2px; }
        .chat-img { max-width: 100%; border-radius: 10px; margin-top: 5px; cursor: pointer; }
        .time-msg { font-size: 0.65rem; opacity: 0.7; display: block; margin-top: 4px; }
    </style>
</head>
<body class="bg-light">
<?php include("Includes/navbar.php"); ?>
<?php include("Includes/sidebar.php"); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-bottom p-3 d-flex align-items-center">
                    <a href="listeDesMessages.php" class="btn btn-sm btn-outline-secondary me-3"><i class="fas fa-chevron-left"></i></a>
                    <h6 class="mb-0 fw-bold">Conversation avec <?php echo $dest_par_defaut ? htmlspecialchars($dest_par_defaut) : "Contact"; ?></h6>
                </div>
                
                <div class="chat-container" id="chatBox">
                    <?php
                    if($dest_par_defaut) {
                        $sql = "SELECT * FROM message 
                                WHERE (mail = :me AND destinataire = :other) 
                                OR (mail = :other AND destinataire = :me) 
                                ORDER BY date ASC";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute(['me' => $mon_mail, 'other' => $dest_par_defaut]);
                        
                        while($m = $stmt->fetch()) {
                            $is_me = ($m['mail'] == $mon_mail);
                            ?>
                            <div class="bubble <?php echo $is_me ? 'bubble-sent' : 'bubble-received'; ?>">
                                <?php if($m['photo']): ?>
                                    <a href="image/<?php echo $m['photo']; ?>" target="_blank">
                                        <img src="image/<?php echo $m['photo']; ?>" class="chat-img mb-2">
                                    </a>
                                <?php endif; ?>
                                
                                <div class="message-text"><?php echo htmlspecialchars($m['message']); ?></div>
                                <span class="time-msg text-end">
                                    <?php echo date('H:i', strtotime($m['date'])); ?>
                                </span>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>

                <div class="card-footer bg-white p-3">
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="destinataire" value="<?php echo htmlspecialchars($dest_par_defaut); ?>">
                        
                        <?php if(!$dest_par_defaut): ?>
                            <select name="destinataire" class="form-select mb-2" required>
                                <option value="">Choisir un destinataire...</option>
                                <?php
                                $users = $pdo->query("SELECT mail FROM user WHERE mail != '$mon_mail' ORDER BY mail")->fetchAll();
                                foreach($users as $u) echo "<option value='".$u['mail']."'>".$u['mail']."</option>";
                                ?>
                            </select>
                        <?php endif; ?>

                        <div class="input-group">
                            <label class="btn btn-outline-secondary" for="photoInput">
                                <i class="fas fa-paperclip"></i>
                            </label>
                            <input type="file" name="photo" id="photoInput" hidden accept="image/*">
                            
                            <input type="text" name="message" class="form-control" placeholder="Votre message..." required>
                            <button class="btn btn-primary px-4" type="submit" name="bout">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <div id="file-name" class="small text-muted mt-1" style="display:none;"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Faire défiler vers le bas
    var chat = document.getElementById("chatBox");
    chat.scrollTop = chat.scrollHeight;

    // Afficher le nom du fichier sélectionné
    document.getElementById('photoInput').onchange = function () {
        document.getElementById('file-name').innerHTML = "<i class='fas fa-image'></i> Photo sélectionnée : " + this.files[0].name;
        document.getElementById('file-name').style.display = 'block';
    };
</script>

</body>
</html>