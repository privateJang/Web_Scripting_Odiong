<?php
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $fullname = trim($_POST["fullname"]);
  $email = trim($_POST["email"]);
  $username = trim($_POST["username"]);
  $password = trim($_POST["password"]);
  $confirm_password = trim($_POST["confirm_password"]);
  $gender = $_POST["gender"] ?? "";
  $hobbies = $_POST["hobbies"] ?? [];
  $country = $_POST["country"] ?? "";

  if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($confirm_password) || empty($gender) || empty($country)) {
    $message = "<p class='text-red-600 font-semibold'>⚠️ All fields are required.</p>";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "<p class='text-red-600 font-semibold'>❌ Invalid email format.</p>";
  } elseif ($password !== $confirm_password) {
    $message = "<p class='text-red-600 font-semibold'>❌ Passwords do not match.</p>";
  } else {
    $duplicate = false;

    if (file_exists("users.txt")) {
      $lines = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
      foreach ($lines as $line) {
        $parts = explode("|", $line);
        if (count($parts) >= 3) {
          if (trim($parts[2]) === $username) {
            $duplicate = true;
            break;
          }
        }
      }
    }

    if ($duplicate) {
      $message = "<p class='text-red-600 font-semibold'>❌ Username already exists. Please choose another.</p>";
    } else {
      $data = "$fullname | $email | $username | $password | $gender | " . implode(",", $hobbies) . " | $country\n";
      file_put_contents("users.txt", $data, FILE_APPEND);
      $message = "<p class='text-green-600 font-semibold'>🌸 Registration successful! You can now login.</p>";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Registration</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: url('https://www.transparenttextures.com/patterns/flowers.png'), linear-gradient(to right, #fce7f3, #fbcfe8);
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center">

  <div class="bg-white/90 backdrop-blur-md shadow-lg rounded-2xl p-8 w-full max-w-5xl border-4 border-pink-300">
    <h1 class="text-4xl font-bold text-pink-600 mb-6 text-center">🌸Registration🌸</h1>
    <?php if (!empty($message)) echo "<div class='mb-4 text-center'>$message</div>"; ?>
    <form method="POST" class="grid grid-cols-2 gap-6">
      <!--Left Column-->
      <div class="space-y-4">
        <div>
          <label class="block text-left font-medium text-pink-700">Full Name</label>
          <input type="text" name="fullname" required class="w-full border-2 border-pink-300 rounded-lg px-3 py-2 focus:ring focus:ring-pink-200">
        </div>
        <div>
          <label class="block text-left font-medium text-pink-700">Email Address</label>
          <input type="email" name="email" required class="w-full border-2 border-pink-300 rounded-lg px-3 py-2 focus:ring focus:ring-pink-200">
        </div>
        <div>
          <label class="block text-left font-medium text-pink-700">Username</label>
          <input type="text" name="username" required class="w-full border-2 border-pink-300 rounded-lg px-3 py-2 focus:ring focus:ring-pink-200">
        </div>
        <div>
          <label class="block text-left font-medium text-pink-700">Password</label>
          <input type="password" name="password" required class="w-full border-2 border-pink-300 rounded-lg px-3 py-2 focus:ring focus:ring-pink-200">
        </div>
      </div>

      <!--Right Column-->
      <div class="space-y-4">
        <div>
          <label class="block text-left font-medium text-pink-700">Confirm Password</label>
          <input type="password" name="confirm_password" required class="w-full border-2 border-pink-300 rounded-lg px-3 py-2 focus:ring focus:ring-pink-200">
        </div>
        <div>
          <label class="block text-left font-medium text-pink-700">Gender</label>
          <div class="flex gap-4 mt-1">
            <label><input type="radio" name="gender" value="Male" required> Male</label>
            <label><input type="radio" name="gender" value="Female"> Female</label>
            <label><input type="radio" name="gender" value="Other"> Other</label>
          </div>
        </div>
        <div>
          <label class="block text-left font-medium text-pink-700">Hobbies</label>
          <div>
            <label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
            <label><input type="checkbox" name="hobbies[]" value="Coding"> Coding</label>
            <label><input type="checkbox" name="hobbies[]" value="Dancing"> Dancing</label>
            <label><input type="checkbox" name="hobbies[]" value="Singing"> Singing</label>
          </div>
        </div>
        <div>
          <label class="block text-left font-medium text-pink-700">Country</label>
          <select name="country" required class="w-full border-2 border-pink-300 rounded-lg px-3 py-2 focus:ring focus:ring-pink-200">
            <?php
            $countries = ["Afghanistan", "Argentina", "Australia", "Brazil", "Canada", "China", "Egypt", "France", "Germany", "Greece", "India", "Indonesia", "Italy", "Japan", "Malaysia", "Mexico", "Nepal", "Netherlands", "New Zealand", "Nigeria", "Norway", "Pakistan", "Philippines", "Russia", "Saudi Arabia", "Singapore", "South Africa", "South Korea", "Spain", "Sri Lanka", "Sweden", "Switzerland", "Thailand", "Turkey", "UK", "USA", "Vietnam", "Zimbabwe"];
            foreach ($countries as $country) {
              echo "<option value='$country'>$country</option>";
            }
            ?>
          </select>
        </div>
      </div>

      <div class="col-span-2 text-center space-y-3">
        <button type="submit" class="bg-pink-500 text-white px-8 py-3 rounded-lg shadow hover:bg-pink-600 transition duration-300">🌷 Register</button>
        <div><a href="login.php" class="inline-block bg-pink-200 text-pink-700 px-6 py-2 rounded-lg shadow hover:bg-pink-300 transition duration-300">🌸 Already have an account? Login</a></div>
      </div>
    </form>
  </div>
</body>

</html>