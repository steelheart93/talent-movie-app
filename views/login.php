<?php
session_start();
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the data from the login form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Read the users.json file and decode the JSON content into a PHP array
    $users = json_decode(file_get_contents('../users.json'), true);

    // Search for the entered user in the users array
    foreach ($users as $user) {
        if ($user['username'] === $username && $user['password'] === $password) {
            // If the user is found and the password matches, start a session
            $_SESSION['username'] = $username;
            header('Location: movie_list.php');
            exit();
        }
    }

    // If the user is not found or the password doesn't match, display an error message
    $error = 'The username or password you entered is incorrect.';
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
            <a href="create.php" class="btn btn-link">Create an account</a>
        </form>
    </div>

    <br><br>
    <?php include_once 'templates/footer.php';?>
</body>

</html>
