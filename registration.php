<?php

$name = $email = "";
$errors = [];
$successMessage = "";

// SHOW SUCCESS MESSAGE IF REDIRECT HAPPENED
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $successMessage = "Registration successful!";
}

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    // VALIDATIONS
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirmPassword) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // IF NO ERRORS → Save user
    if (empty($errors)) {

        $file = "users.json";

        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        $jsonData = file_get_contents($file);

        $users = json_decode($jsonData, true);
        if (!$users) $users = [];

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        $users[] = $newUser;

        $updatedJson = json_encode($users, JSON_PRETTY_PRINT);

        file_put_contents($file, $updatedJson);

        // PREVENT DUPLICATE SUBMISSION ON RELOAD
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>

    <!-- BEAUTIFUL EMBEDDED CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4C6EF5, #15AABF);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 380px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            letter-spacing: 1px;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 8px;
            border: 1px solid #bbb;
            background: #f8f8f8;
            transition: 0.3s;
        }

        input:focus {
            border-color: #4C6EF5;
            background: #fff;
            outline: none;
            box-shadow: 0 0 4px rgba(76,110,245,0.4);
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: -6px;
            margin-bottom: 8px;
        }

        .success {
            background: #d4f8d4;
            border-left: 4px solid #2b9a2b;
            padding: 10px;
            margin-bottom: 15px;
            color: #266326;
            border-radius: 6px;
            text-align: center;
            opacity: 1;
            transition: opacity 1s ease-out;
        }

        button {
            width: 100%;
            background: #4C6EF5;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            margin-top: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #3b5bdb;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Register</h2>

    <?php if ($successMessage): ?>
        <div class="success" id="successMessage"><?php echo $successMessage; ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Name</label>
        <input type="text" name="name" value="<?php echo $name; ?>">
        <div class="error"><?php echo $errors['name'] ?? ''; ?></div>

        <label>Email</label>
        <input type="text" name="email" value="<?php echo $email; ?>">
        <div class="error"><?php echo $errors['email'] ?? ''; ?></div>

        <label>Password</label>
        <input type="password" name="password">
        <div class="error"><?php echo $errors['password'] ?? ''; ?></div>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password">
        <div class="error"><?php echo $errors['confirm_password'] ?? ''; ?></div>

        <button type="submit">Register</button>

    </form>
</div>

<!-- AUTO-HIDE SUCCESS MESSAGE AFTER 4 SECONDS -->
<script>
    const msg = document.getElementById("successMessage");
    if (msg) {
        setTimeout(() => {
            msg.style.opacity = "0"; // fade out
            setTimeout(() => msg.remove(), 1000); // remove after fade
        }, 4000); // 4 seconds
    }
</script>

</body>
</html>
