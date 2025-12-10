<?php 

session_start();
if (!isset($_SESSION["email"])) {
    header("Location: index.php");
    exit();
}else {
    $email = $_SESSION["email"];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-8 md:p-8">
        <div class="w-full max-w-md mx-auto rounded-lg bg-white shadow-md p-8">
            <h1 class="text-3xl font-semibold text-center">Welcome to the Dashboard, <span class="text-blue-500"><?php echo htmlspecialchars($email); ?></span>!</h1>
            <div class="flex justify-center mt-4">
                <button onclick="logout()" class="px-4 py-2 text-white bg-red-500 rounded-md hover:bg-red-600">Logout</button>
            </div>
        </div>
    </div>

    <script>
        function logout() {
            if (confirm("Are you sure you want to logout?")) {
                window.location.href = "logout.php";
            }
        }
    </script>
</html>