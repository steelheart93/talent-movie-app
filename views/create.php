<?php
$error_type = "";
if (isset($_GET['error_type'])) {
    $error_type = $_GET['error_type'];
}

$error = "";
if (isset($_GET['error'])) {
    $error = $_GET['error'];
    $error = "<p>Error: $error</p>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'templates/head.php';?>

</head>

<body>
    <div class="container mt-5">
        <h2>Create Account</h2>
        <?php echo $error; ?>

        <br><br>
        <form method="post" action="../controllers/AccountController.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo $_GET["username"] ?? ""; ?>">
                <div class="<?php if ($error_type != "user") {echo "invalid-feedback";}?>">
                    Please enter a valid username.
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $_GET["email"] ?? ""; ?>">
                <div class="<?php if ($error_type != "email") {echo "invalid-feedback";}?>">
                    Please enter a valid email address.
                </div>
            </div>
            <div class="form-group">
                <label for="phone">Phone number</label>
                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $_GET["phone"] ?? ""; ?>">
                <div class="<?php if ($error_type != "phone") {echo "invalid-feedback";}?>">
                    Please enter a valid phone number (e.g. +123456789).
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" value="<?php echo $_GET["password"] ?? ""; ?>">
                <div class="<?php if ($error_type != "password") {echo "invalid-feedback";}?>">
                    Please enter a password that meets the requirements.
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="login.php" class="btn btn-link">Return to login</a>
        </form>
    </div>

    <br><br>
    <?php include_once 'templates/footer.php';?>
</body>

</html>