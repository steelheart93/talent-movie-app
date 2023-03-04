<?php
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario de login
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Leer el archivo users.json y decodificar el contenido JSON en un array PHP
    $users = json_decode(file_get_contents('../users.json'), true);

    // Buscar el usuario ingresado en el array de usuarios
    foreach ($users as $user) {
        if ($user['username'] === $username && $user['password'] === $password) {
            // Si se encuentra el usuario y la contraseña coincide, iniciar sesión
            session_start();
            $_SESSION['username'] = $username;
            header('Location: movie_list.php');
            exit();
        }
    }

    // Si no se encuentra el usuario o la contraseña no coincide, mostrar un mensaje de error
    $error = 'El usuario o contraseña ingresados no son válidos.';
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'templates/head.php';?>
</head>

<body>
    <div class="container mt-5">
        <h2>Login</h2>
        <?php echo $error; ?>

        <br><br>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

    <br><br>
    <?php include_once 'templates/footer.php';?>
</body>

</html>