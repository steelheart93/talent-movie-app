<?php
class User
{
    private $username;
    private $email;
    private $phone;
    private $password;

    public function __construct($username, $email, $phone, $password)
    {
        $this->username = $username;
        $this->email = $email;
        $this->phone = $phone;
        $this->password = $password;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPhone()
    {
        return $this->phone;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setPhone($phone)
    {
        $this->phone = $phone;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }
}

function validateUsername($username)
{
    if (empty($username)) {
        return "Username is required";
    } else if (!preg_match("/^[a-zA-Z ]*$/", $username)) {
        return "Only letters and white space allowed";
    } else {
        return "";
    }
}

function validateEmail($email)
{
    if (empty($email)) {
        return "Email is required";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    } else {
        return "";
    }
}

function validatePhone($phone)
{
    if (empty($phone)) {
        return "Phone number is required";
    } else if (!preg_match("/^\+\d{9}$/", $phone)) {
        return "Invalid phone number format. Use the format: +123456789";
    } else {
        return "";
    }
}

function validatePassword($password)
{
    if (empty($password)) {
        return "Password is required";
    } else if (strlen($password) < 6) {
        return "Password must have at least 6 characters";
    } else if (!preg_match("/[A-Z]/", $password)) {
        return "Password must have at least one uppercase letter";
    } else if (!preg_match("/[\*\-\.\?]/", $password)) {
        return "Password must have at least one of the following special characters: *, -, ., ?";
    } else {
        return "";
    }
}

$usernameErr = $emailErr = $phoneErr = $passwordErr = "";
$username = $email = $phone = $password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];

    $usernameErr = validateUsername($username);
    $emailErr = validateEmail($email);
    $phoneErr = validatePhone($phone);
    $passwordErr = validatePassword($password);

    if ($usernameErr == "" && $emailErr == "" && $phoneErr == "" && $passwordErr == "") {
        $user = new User($username, $email, $phone, $password);

        // Check if the user already exists
        $jsonData = file_get_contents('../users.json');
        $usersArray = json_decode($jsonData, true);
        $userExists = false;
        foreach ($usersArray as $existingUser) {
            if ($existingUser['email'] == $user->getEmail() || $existingUser['username'] == $user->getUsername()) {
                $userExists = true;
                break;
            }
        }

        if (!$userExists) {
            // Add the new user to the array
            $newUser = array(
                'username' => $user->getUsername(),
                'email' => $user->getEmail(),
                'phone' => $user->getPhone(),
                'password' => $user->getPassword(),
            );

            array_push($usersArray, $newUser);

            // Save the updated user data to the JSON file
            $jsonData = json_encode($usersArray);
            file_put_contents('../users.json', $jsonData);

            // Redirect to the success page
            header('Location: ../views/login.php');
            exit;
        } else {
            // Redirect to the create page with an error message
            $error = "The email or username is already taken";
            $user_params = "username=$username&email=$email&phone=$phone&password=$password";
            header("Location: ../views/create.php?error_type=email&error=$error&$user_params");
            exit;
        }
    } else {
        // Redirect to the create page with an error message
        $error = "";
        $error_type = "";
        if ($usernameErr != "") {
            $error = $usernameErr;
            $error_type = "user";
        }
        if ($emailErr != "") {
            $error = $emailErr;
            $error_type = "email";
        }
        if ($phoneErr != "") {
            $error = $phoneErr;
            $error_type = "phone";
        }
        if ($passwordErr != "") {
            $error = $passwordErr;
            $error_type = "password";
        }

        $user_params = "username=$username&email=$email&phone=$phone&password=$password";
        header("Location: ../views/create.php?error_type=$error_type&error=$error&$user_params");
        exit;
    }
}
