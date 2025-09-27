<?php
require_once("db.php");
session_start();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // Validate role
    if (empty($role)) {
        $errors[] = "Please select a role.";
    } elseif (!in_array($role, ['student', 'Teacher', 'admin'])) {
        $errors[] = "Invalid role selected.";
    }

    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if (empty($errors)) {
        // Query user
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;

                // Redirect based on role
                if ($user['role'] === 'Teacher') {
                    header("Location: TeacherProfileView.php");
                    exit;
                } elseif ($user['role'] === 'student') {
                    header("Location: StudentProfileView.php");
                    exit;
                } elseif ($user['role'] === 'admin') {
                    header("Location: AdminDashboard.php");
                    exit;
                }
            } else {
                $errors[] = "Invalid password.";
            }
        } else {
            $errors[] = "No account found with those credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - Student Management System</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #e0ecff, #f3f9ff);
      color: #333;
      line-height: 1.6;
      min-height: 100vh;
    }

    .landing-header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
    }

    header {
      background-color: #004080;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    header h1 {
      font-size: 1.8rem;
      cursor: pointer;
    }

    nav {
      display: flex;
      gap: 1rem;
    }

    nav button {
      background: transparent;
      border: 1px solid white;
      padding: 0.4rem 1rem;
      color: white;
      font-weight: 500;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s, color 0.3s;
    }

    nav button:hover {
      background-color: white;
      color: #004080;
    }

    .page-layout {
      display: flex;
      justify-content: space-between;
      gap: 2rem;
      margin: 8rem auto 2rem;
      padding: 2rem;
      max-width: 1100px;
      background-color: #ffffffd9;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
    }

    .form-container,
    .side-container {
      flex: 1;
      padding: 1rem;
    }

    .form-container h2 {
      text-align: center;
      color: #004080;
      margin-bottom: 1rem;
    }

    label {
      display: block;
      margin-top: 12px;
      font-weight: 500;
      color: #003366;
    }

    input, select {
      width: 100%;
      padding: 10px;
      font-size: 1rem;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .password-container {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      cursor: pointer;
    }

    button[type="submit"] {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #004080;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
      background-color: #0059b3;
    }

    .error {
      color: red;
      font-size: 0.9rem;
      margin-top: 5px;
    }

    @media (max-width: 768px) {
      .page-layout {
        flex-direction: column;
      }

      nav {
        flex-direction: column;
        margin-top: 2%;
      }

      nav button {
        width: 100%;
        text-align: right;
      }
    }
  </style>
</head>
<body>
  <!-- Landing Header -->
  <div class="landing-header">
    <header>
      <h1 onclick="window.location.href='LandingPageView.php'">Student Management System</h1>
      <nav>
        <button onclick="window.location.href='LoginView.php'">LOGIN</button>
        <button onclick="window.location.href='signup.php'">SIGNUP</button>
        <button onclick="window.location.href='Aboutus.html'">TEAM</button>
        <button onclick="window.location.href='LandingPageView.php'">BACK</button>
      </nav>
    </header>
  </div>

  <div class="page-layout">   
    <div class="form-container" id="login">
      <h2>Login</h2>
    
      <form id="loginForm" method="POST">
        <label for="role">Login as</label>
        <select id="role" name="role" required>
          <option value="">Select Role</option>
          <option value="student" <?php echo isset($_POST['role']) && $_POST['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
          <option value="Teacher" <?php echo isset($_POST['role']) && $_POST['role'] === 'Teacher' ? 'selected' : ''; ?>>Teacher</option>
          <option value="admin" <?php echo isset($_POST['role']) && $_POST['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" />
        <div class="error" id="emailError"></div>

        <label for="password">Password</label>
        <div class="password-container">
          <input type="password" id="password" name="password" required />
          <span class="toggle-password" onclick="showOrHidePassword()">👁</span>
        </div>

        <button type="submit" id="loginBtn">Login</button>
        <p style="text-align:center;"><a href="#">Forgot Password?</a></p>
        <p style="text-align:center;">Don't have an account? <a href="signup.php">Sign up</a></p>
      </form>

      <?php
      // Show errors (if any)
      if (!empty($errors)) {
          foreach ($errors as $error) {
              echo "<p class='error' style='text-align:center;'>$error</p>";
          }
      }
      ?>
    </div>
  </div>

  <script>
    function showOrHidePassword() {
      const passwordInput = document.getElementById("password");
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
      } else {
        passwordInput.type = "password";
      }
    }

    const loginForm = document.getElementById("loginForm");
    const emailError = document.getElementById("emailError");

    if (loginForm) {
      loginForm.addEventListener("submit", function (e) {
        const role = document.getElementById("role").value.trim();
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();

        emailError.textContent = "";

        if (!role || !email || !password) {
          e.preventDefault();
          alert("Please fill in all fields.");
          return;
        }

        const emailPattern = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
        if (!emailPattern.test(email)) {
          e.preventDefault();
          emailError.textContent = "Please enter a valid email address.";
          return;
        }
      });
    }
  </script>
</body>
</html>
