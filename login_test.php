<?php
// Simple login test page
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    
    if (!empty($email) && !empty($password)) {
        try {
            require_once("db.php");
            
            $stmt = $conn->prepare("SELECT id, fname, lname, email, password FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['fname'] = $user['fname'];
                    $_SESSION['lname'] = $user['lname'];
                    $_SESSION['email'] = $user['email'];
                    
                    echo "<div style='color: green; margin: 20px;'>✅ Login successful! Welcome " . htmlspecialchars($user['fname']) . " " . htmlspecialchars($user['lname']) . "</div>";
                    echo "<div style='margin: 20px;'><a href='dashboard.php'>Go to Dashboard</a></div>";
                } else {
                    echo "<div style='color: red; margin: 20px;'>❌ Invalid password</div>";
                }
            } else {
                echo "<div style='color: red; margin: 20px;'>❌ No user found with this email</div>";
            }
            $stmt->close();
        } catch (Exception $e) {
            echo "<div style='color: red; margin: 20px;'>❌ Database error: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        echo "<div style='color: red; margin: 20px;'>❌ Please fill in all fields</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        .container { max-width: 400px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login Test</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p style="text-align: center; margin-top: 20px;">
            <a href="signup.php">Don't have an account? Sign up</a>
        </p>
    </div>
</body>
</html>