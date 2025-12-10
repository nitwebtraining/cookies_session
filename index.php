<?php
    $email  = $password  = "";
    $errors = [];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($email = trim($_POST["email"]))) {
            $errors["email"] = "Email is required.";
        } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format.";
        } else {
            $email = htmlspecialchars($email);
        }

        if (empty($password = trim($_POST["password"]))) {
            $errors["password"] = "Password is required.";
        } else {
            $password = htmlspecialchars($password);
        }

        $email    = $_POST["email"];
        $password = $_POST["password"];

        if (empty($errors)) {
            if ($email == "admin@admin.com" && $password == "password") {
                session_start();
                $_SESSION["email"] = $email;
                header("Location: dashboard.php");
            } else {
                $errors["general"] = "Invalid email or password.";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
<div class="container mx-auto p-4 pt-8 md:p-8">
    <div class="w-full max-w-md mx-auto rounded-lg bg-white shadow-md p-8">
        <h2 class="text-3xl font-semibold text-center">Login</h2>
        <?php if (isset($errors["general"])): ?>
            <p class="text-red-500 text-center my-4"><?php echo $errors["general"]; ?></p>
        <?php endif; ?>
        <form action="" method="POST" class="mt-4">
            <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="email" name="email" class="block w-full px-3 py-2 text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-200">
            <p class="text-red-500 text-xs mt-1 mb-2"><?php echo isset($errors["email"]) ? $errors["email"] : ""; ?></p>
            <label for="password" class="block mb-2 text-sm font-medium text-gray-700">Password</label>
            <input type="password" id="password" name="password" class="block w-full px-3 py-2 text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-200">
            <p class="text-red-500 text-xs mt-1 mb-2"><?php echo isset($errors["password"]) ? $errors["password"] : ""; ?></p>
            <button type="submit" class="w-full px-3 py-2 mt-4 text-white bg-blue-500 rounded-md hover:bg-blue-600">Login</button>
        </form>
    </div>
</body>
</html>