<?php
$nameErr = $emailErr = $passwordErr = $confirmErr = "";
$successMsg = "";
$name = $email = "";

// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // NAME
    $name = trim($_POST["name"]);
    if (!$name) $nameErr = "Name is required";

    // EMAIL
    $email = trim($_POST["email"]);
    if (!$email) {
        $emailErr = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    }

    // PASSWORD
    $password = $_POST["password"] ?? "";
    if (!$password) {
        $passwordErr = "Password is required";
    } elseif (strlen($password) < 6) {
        $passwordErr = "Password must be at least 6 characters";
    }

    // CONFIRM PASSWORD
    $confirm = $_POST["confirm_password"] ?? "";
    if (!$confirm) {
        $confirmErr = "Confirm your password";
    } elseif ($confirm !== $password) {
        $confirmErr = "Passwords do not match";
    }

    // If no errors, proceed
    if (!$nameErr && !$emailErr && !$passwordErr && !$confirmErr) {

        // Read existing users
        $usersFile = "users.json";
        if (!file_exists($usersFile)) {
            file_put_contents($usersFile, json_encode([]));
        }

        $users = json_decode(file_get_contents($usersFile), true);

        // Check if email already exists
        $emailExists = false;
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $emailExists = true;
                break;
            }
        }

        if ($emailExists) {
            $emailErr = "Email is already registered";
        } else {
            // Save new user
            $users[] = [
                "name" => $name,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

            $successMsg = "Registration successful!";
            $name = $email = ""; // Clear form
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="registration.css">
</head>
<body>

<div class="registration-form">
    <h2>User Registration</h2>

    <?php if($successMsg) echo "<p class='success'>$successMsg</p>"; ?>

    <form method="POST">
        <table class="form-table">
            <tr>
                <td><label>Name:</label></td>
                <td>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
                    <span class="error"><?php echo $nameErr; ?></span>
                </td>
            </tr>

            <tr>
                <td><label>Email:</label></td>
                <td>
                    <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
                    <span class="error"><?php echo $emailErr; ?></span>
                </td>
            </tr>

            <tr>
                <td><label>Password:</label></td>
                <td>
                    <input type="password" name="password">
                    <span class="error"><?php echo $passwordErr; ?></span>
                </td>
            </tr>

            <tr>
                <td><label>Confirm Password:</label></td>
                <td>
                    <input type="password" name="confirm_password">
                    <span class="error"><?php echo $confirmErr; ?></span>
                </td>
            </tr>
        </table>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
