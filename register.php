<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

    <link rel="stylesheet" href="css_user_admin/login.css">
    <title>Register</title>
</head>

<body>

    <div class="login-card">
        <h2>Sign up</h2>

        <form id="registerForm" method="post">

            <div class="form-group">
                <input type="text" name="firstname" id="firstname" required>
                <label>Name</label>
            </div>

            <div class="form-group">
                <input type="text" name="lastname" id="lastname" required>
                <label>LastName</label>
            </div>

            <div class="form-group">
                <input type="email" name="email" id="email" required>
                <label>Email</label>
            </div>

            <div class="form-group">
                <input type="password" name="password" id="password" required>
                <label>Password</label>
            </div>

            <div class="form-group">
                <input type="password" name="confipassword" id="confirmPassword" required>
                <label>Confirm Password</label>
            </div>


            <button type="submit" name="submit" class="login-btn">Register</button>
            
            <p style="text-align:center;margin-top:10px;">
                Déjà inscrit ? <a href="login.php">Connectez-vous ici</a>
            </p>

            <?php



            $success = "";
            $error = "";

            if (isset($_POST['submit'])) {
                $firstname = $_POST['firstname'];
                $lastname = $_POST['lastname'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $confipassword = $_POST['confipassword'];

                if ($password !== $confipassword) {
                    $error = "Les mots de passe ne correspondent pas !";
                } else {
                    $hashPassword = password_hash($password, PASSWORD_DEFAULT);

                    try {
                        $db = (new connexion())->CNXbase();
                        $stmt = $db->prepare("INSERT INTO utilisateur (firstname, lastname, email, password) VALUES (?, ?, ?, ?)");

                        $stmt->execute([$firstname, $lastname, $email, $hashPassword]);
                        echo "connexion resue";
                        header("Location: login.php");
                        exit();




                    } catch (PDOException $e) {
                        $error = "Erreur : " . $e->getMessage();
                    }
                }
            }
            ?>


        </form>
    </div>
    

</body>

</html>