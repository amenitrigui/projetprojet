<?php
require_once 'config.php';

$db = (new connexion())->CNXbase();

// Vérifier ID
if (!isset($_GET['id'])) {
    die("ID manquant ❌");
}

$id = intval($_GET['id']);

// Récupérer produit
$req = $db->prepare("SELECT * FROM produits WHERE id = :id");
$req->execute([':id' => $id]);
$produit = $req->fetch(PDO::FETCH_OBJ);

if (!$produit) {
    die("Produit introuvable ❌");
}

// UPDATE
if (isset($_POST['update'])) {

                $id = $_POST['id'];
                $proName = $_POST['proName'];
                $descrip = $_POST['descrip'];
                $img = $_POST['img'];
                $prix = $_POST['prix'];

                try {
                    $db = (new connexion())->CNXbase();

                    $req = "UPDATE produits 
                SET proName = :proName, 
                    descrip = :descrip, 
                    prix = :prix, 
                    img = :img 
                WHERE id = :id";

                    $stmt = $db->prepare($req);

                    $stmt->execute([
                        ':id' => $id,
                        ':proName' => $proName,
                        ':descrip' => $descrip,
                        ':prix' => $prix,
                        ':img' => $img
                    ]);

                    echo "Produit modifié avec succès ✅";

                } catch (PDOException $e) {
                    echo "Erreur : " . $e->getMessage();
                }
            }
            

// DELETE
if (isset($_POST['delete'])) {

                $id = $_POST['id'];


                try {
                    $db = (new connexion())->CNXbase();

                    $req = "DELETE from  produits  WHERE id = :id";

                    $stmt = $db->prepare($req);

                    $stmt->execute([
                        ':id' => $id
                    ]);

                    echo "Produit supprime avec succès ✅";

                } catch (PDOException $e) {
                    echo "Erreur : " . $e->getMessage();
                }
            }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Details Produit</title>
</head>
<body>

<h2>Détails Produit</h2>

<!-- AFFICHAGE -->
<div style="display:flex; gap:30px;">

    <div>
        <img src="images/<?= $produit->img ?>" width="300">
    </div>

    <div>
        <h2><?= $produit->proName ?></h2>
        <p><?= $produit->descrip ?></p>
        <h3 style="color:blue"><?= $produit->prix ?> DT</h3>

        <button onclick="showUpdate()">Modifier</button>
        <button onclick="showDelete()">Supprimer</button>
    </div>

</div>

<!-- UPDATE -->
<form method="POST" id="updateForm" style="display:none; margin-top:20px;">
    <input type="hidden" name="id" value="<?= $produit->id ?>">

    <input type="text" name="proName" value="<?= $produit->proName ?>"><br>
    <input type="text" name="descrip" value="<?= $produit->descrip ?>"><br>
    <input type="text" name="img" value="<?= $produit->img ?>"><br>
    <input type="number" name="prix" value="<?= $produit->prix ?>"><br>

    <button type="submit" name="update">Modifier</button>
</form>

<!-- DELETE -->
<form method="POST" id="deleteForm" style="display:none; margin-top:20px;">
    <input type="hidden" name="id" value="<?= $produit->id ?>">
    <button type="submit" name="delete">Confirmer suppression</button>
</form>

<br>
<a href="index.php">⬅ Retour</a>

<!-- JS -->
<script>
function showUpdate() {
    document.getElementById("updateForm").style.display = "block";
    document.getElementById("deleteForm").style.display = "none";
}

function showDelete() {
    document.getElementById("deleteForm").style.display = "block";
    document.getElementById("updateForm").style.display = "none";
}
</script>

</body>
</html>