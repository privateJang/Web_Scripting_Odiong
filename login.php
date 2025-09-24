<?php
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        $message = "<p class='text-red-600 font-semibold'>⚠️ All fields are required.</p>";
    } else {
        $found = false;

        if (file_exists("users.txt")) {
            $lines = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                $parts = explode("|", $line);
                if (count($parts) >= 4) {
                    $storedUser = trim($parts[2]);
                    $storedPass = trim($parts[3]);

                    if ($storedUser === $username && $storedPass === $password) {
                        $_SESSION["user"] = $username;
                        $found = true;
                        break;
                    }
                }
            }
        }

        if ($found) {
            header("Location: welcome.php");
            exit;
        } else {
            $message = "<p class='text-red-600 font-semibold'>❌ Invalid username or password.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: url('https://www.transparenttextures.com/patterns/flowers.png'), linear-gradient(to right, #fce7f3, #fbcfe8);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="bg-white/90 backdrop-blur-md shadow-lg rounded-2xl p-8 w-full max-w-md border-4 border-pink-300">
        <h1 class="text-3xl font-bold text-pink-600 mb-6 text-center">🌺 User Login 🌺</h1>

        <?php if (!empty($message)) echo "<div class='mb-4 text-center'>$message</div>"; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-left font-medium text-pink-700">Username</label>
                <input type="text" name="username" required class="w-full border-2 border-pink-300 rounded-lg px-3 py-2 focus:ring focus:ring-pink-200">
            </div>

            <div>
                <label class="block text-left font-medium text-pink-700">Password</label>
                <input type="password" name="password" required class="w-full border-2 border-pink-300 rounded-lg px-3 py-2 focus:ring focus:ring-pink-200">
            </div>

            <div class="text-center space-y-3">
                <button type="submit" class="bg-pink-500 text-white px-6 py-2 rounded-lg shadow hover:bg-pink-600 transition duration-300">🌷 Login</button>
                <div>
                    <a href="register.php" class="inline-block bg-pink-200 text-pink-700 px-6 py-2 rounded-lg shadow hover:bg-pink-300 transition duration-300">🌸 Don’t have an account? Register</a>
                </div>
            </div>
        </form>
    </div>
</body>

</html>