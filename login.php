<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap + FontAwesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">

    <link rel="stylesheet" href="css_user_admin/login.css">
    <title>Login</title>
</head>

<body>
    <div class="login-card">
        <h2>Sign In</h2>

        <!-- Formulaire Login -->
        <form id="loginForm" method="post">
            <div class="form-group">
                <input type="email" name="email" id="email" required>
                <label for="email">Email</label>
            </div>

            <div class="form-group">
                <input type="password" name="password" id="password" required>
                <label for="password">Password</label>
            </div>



            <button type="submit" name="submit" class="login-btn">Login</button>

            <p style="text-align:center;margin-top:10px;">
                Pas encore de compte ? <a href="register.php">Inscrivez-vous</a>
            </p>

            <?php


            $error = "";

            if (isset($_POST['submit'])) {
                $email = $_POST['email'];
                $password = $_POST['password'];

                try {
                    $db = (new connexion())->CNXbase();
                    $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email= :email AND  password = :password");
                    $stmt->execute(['email' => $email, 'password' => $password]);
                     header("Location: index.php");


                } catch (PDOException $e) {
                    $error = "Erreur : " . $e->getMessage();
                }
            }
            ?>

        </form>


    </div>


</body>

</html>