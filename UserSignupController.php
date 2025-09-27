<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once("db.php");  // make sure this points to your db.php file

    // Collect form data
    $fname       = trim($_POST["fname"]);
    $lname       = trim($_POST["lname"]); // will be stored in name column
    $email       = trim($_POST["email"]);
    $age         = intval($_POST["age"]);
    $bloodGroup  = trim($_POST["bloodGroup"]);
    $department  = trim($_POST["department"]);
    $address     = trim($_POST["address"]);
    $password    = $_POST["password"];
    $confirm     = $_POST["confirm"];

    $errors = [];

    // Validation
    if (empty($fname) || empty($lname) || empty($email) || empty($age) ||
        empty($bloodGroup) || empty($department) || empty($address) ||
        empty($password) || empty($confirm)) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if ($age < 16 || $age > 100) {
        $errors[] = "Age must be between 16 and 100.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // If there are errors, show them and stop
    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p style='color:red;'>$err</p>";
        }
        exit;
    }

    // ✅ Secure password hashing
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert into DB
  $role = trim($_POST["role"]);

$stmt = $conn->prepare("
    INSERT INTO users 
    (fname, lname, email, password, role, department, age, bloodGroup, address) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssssssiss", 
    $fname, 
    $lname, 
    $email, 
    $hashedPassword, 
    $role, 
    $department, 
    $age, 
    $bloodGroup, 
    $address
);
    if ($stmt->execute()) {
        // Redirect to login after success
        header("Location: LoginView.php?success=1");
        exit;
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }
}
?>