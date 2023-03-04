<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'templates/head.php';?>

</head>

<body>
    <div class="container mt-5">
        <h2>Create Account</h2>

        <form method="post" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
                <div class="invalid-feedback">Please enter a valid username.</div>
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>
            <div class="form-group">
                <label for="phone">Phone number</label>
                <input type="tel" class="form-control" id="phone" name="phone"
                    pattern="\+\d{1,3}\s\d{1,3}\s\d{2}\s\d{2}" required>
                <div class="invalid-feedback">Please enter a valid phone number (e.g. +1 617 44 99).</div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                    pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[\*\-\.])[a-zA-Z\d\*\-\.]{6,}$" required>
                <div class="invalid-feedback">Please enter a password that meets the requirements.</div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>


    <br><br>
    <?php include_once 'templates/footer.php';?>

    <script>

    </script>
</body>

</html>