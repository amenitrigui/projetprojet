<!DOCTYPE html>
<html>

<head>
    <title>Gestion Produits</title>

    <style>
        body {
            font-family: Arial;
            background: #f8f5f0;
        }

        .container {
            width: 80%;
            margin: auto;
            text-align: center;
        }

        h1 {
            margin: 20px;
        }

        /* BUTTONS */
        .btn-group {
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .add-btn {
            background: #4CAF50;
            color: white;
        }

        .update-btn {
            background: #2196F3;
            color: white;
        }

        .delete-btn {
            background: #f44336;
            color: white;
        }

        /* FORMS */
        .form-box {
            display: none;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .active {
            display: block;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Gestion des Produits</h1>

        <!-- BUTTONS SWITCH -->
        <div class="btn-group">
            <button type="button" class="btn add-btn" onclick="showForm('add')">Ajouter</button>
            <button type="button" class="btn update-btn" onclick="showForm('update')">Modifier</button>
            <button type="button" class="btn delete-btn" onclick="showForm('delete')">Supprimer</button>
        </div>

        <!-- AJOUT -->
        <form method="post" id="add" class="form-box active">
            <h2>Ajouter Produit</h2>

            <input type="text" name="proName" placeholder="Nom produit" required>
            <input type="text" name="descrip" placeholder="Description" required>
            <input type="text" name="img" placeholder="Image" required>
            <input type="number" name="prix" placeholder="Prix" required>

            <button type="submit" name="add" class="add-btn">Ajouter</button><a href="index.php">ajouter</a>



            <?php
            require_once 'config.php';

            $error = "";
            $success = "";

            if (isset($_POST['add'])) {
                $proName = $_POST['proName'];
                $descrip = $_POST['descrip'];
                $img = $_POST['img'];
                $prix = $_POST['prix'];

                try {
                    $db = (new connexion())->CNXbase();

                    $stmt = $db->prepare("INSERT INTO produits (proName, descrip, prix,img) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$proName, $descrip, $prix, $img]);

                    $success = "Produit ajouté avec succès ✅";

                } catch (PDOException $e) {
                    echo "Erreur : " . $e->getMessage();
                }
            }
            ?>
        </form>

        <!-- MODIFIER -->
        <form method="POST" id="update" class="form-box">
            <h2>Modifier Produit</h2>

            <input type="number" name="id" placeholder="ID" required>
            <input type="text" name="proName" placeholder="Nom" required>
            <input type="text" name="descrip" placeholder="Description" required>
            <input type="text" name="img" placeholder="Image" required>
            <input type="number" name="prix" placeholder="Prix" required>

            <button type="submit" name="update" class="update-btn">Modifier</button>


            <?php
            require_once 'config.php';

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
            ?>
        </form>

        <!-- SUPPRIMER -->
        <form method="POST" id="delete" class="form-box">
            <h2>Supprimer Produit</h2>

            <input type="number" name="id" placeholder="ID" required>

            <button type="submit" name="delete" class="delete-btn">Supprimer</button>


            <?php
            require_once 'config.php';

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
        </form>


        </form>
    </div>

    <script>
        function showForm(formId) {
            let forms = document.querySelectorAll('.form-box');
            forms.forEach(f => f.classList.remove('active'));

            document.getElementById(formId).classList.add('active');
        }
    </script>
</body>

</html>