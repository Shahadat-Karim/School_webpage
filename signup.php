<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up</title>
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

    .form-container h2,
    .side-container h2 {
      text-align: center;
      color: #004080;
      margin-bottom: 1rem;
    }

    form label {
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

    .row-fields {
      display: flex;
      justify-content: space-between;
      gap: 1rem;
    }

    .field {
      flex: 1;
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
      margin-bottom: 10px;
    }

    .success {
      color: green;
      font-size: 0.9rem;
      margin-top: 5px;
      margin-bottom: 10px;
    }

    .info-section {
      margin-bottom: 1.5rem;
    }

    .info-section h3 {
      font-size: 1.1rem;
      margin-bottom: 0.5rem;
      color: #003366;
    }

    .info-section ul {
      list-style: disc;
      padding-left: 1.5rem;
    }

    .info-section li {
      margin-bottom: 0.5rem;
      color: #444;
    }

    @media (max-width: 768px) {
      .page-layout {
        flex-direction: column;
      }

      nav {
        flex-direction: column;
        margin-top: 1rem;
      }

      nav button {
        width: 100%;
        text-align: left;
      }

      .row-fields {
        flex-direction: column;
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

  <!-- Sign Up Form and Info Panel -->
  <div class="page-layout">
    <!-- Sign Up Form -->
    <div class="form-container" id="signup">
      <h2>Sign Up</h2>

      <?php
      // Display PHP errors/success messages
      if ($_SERVER["REQUEST_METHOD"] === "POST") {
          $fname = trim($_POST["fname"]);
          $lname = trim($_POST["lname"]);
          $email = trim($_POST["email"]);
          $age = intval($_POST["age"]);
          $bloodGroup = trim($_POST["bloodGroup"]);
          $department = trim($_POST["department"]);
          $address = trim($_POST["address"]);
          $password = $_POST["password"];
          $confirm = $_POST["confirm"];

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
              $errors[] = "Password must be at least 6 characters long.";
          }

          if (!empty($errors)) {
              echo '<div class="error">';
              foreach ($errors as $err) {
                  echo "⚠️ " . htmlspecialchars($err) . "<br>";
              }
              echo '</div>';
          } else {
              // Hash password securely
              $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

              // Insert into database
              try {
                  // Include database connection - adjust path as needed
                  require_once("db.php");

                  // Check if email already exists
                  $checkEmail = $conn->prepare("SELECT email FROM users WHERE email = ?");
                  $checkEmail->bind_param("s", $email);
                  $checkEmail->execute();
                  $result = $checkEmail->get_result();
                  
                  if ($result->num_rows > 0) {
                      echo '<div class="error">⚠️ Email already exists. Please use a different email.</div>';
                  } else {
                      // Insert new user
                      $stmt = $conn->prepare("INSERT INTO users (fname, lname, email, age, bloodGroup, department, address, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                      
                      if ($stmt) {
                          $stmt->bind_param("sssissss", $fname, $lname, $email, $age, $bloodGroup, $department, $address, $hashedPassword);
                          
                          if ($stmt->execute()) {
                              echo '<div class="success">✅ Registration successful! You can now <a href="LoginView.php">login here</a></div>';
                              // Clear form data after successful registration
                              unset($_POST);
                          } else {
                              echo '<div class="error">⚠️ Database error: ' . htmlspecialchars($stmt->error) . '</div>';
                          }
                          $stmt->close();
                      } else {
                          echo '<div class="error">⚠️ Failed to prepare statement: ' . htmlspecialchars($conn->error) . '</div>';
                      }
                  }
                  $checkEmail->close();
                  
              } catch (Exception $e) {
                  echo '<div class="error">⚠️ Connection error: ' . htmlspecialchars($e->getMessage()) . '</div>';
              }
          }
      }
      ?>

    <form id="signupForm" method="POST" action="UserSignupController.php">
        <div class="error" id="errorMsg"></div>

        <label for="fname">First Name</label>
        <input type="text" id="fname" name="fname" required value="<?php echo isset($_POST['fname']) ? htmlspecialchars($_POST['fname']) : ''; ?>" />

        <label for="lname">Last Name</label>
        <input type="text" id="lname" name="lname" required value="<?php echo isset($_POST['lname']) ? htmlspecialchars($_POST['lname']) : ''; ?>" />

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" />

        <label for="age">Age</label>
        <input type="number" id="age" name="age" min="16" max="100" required value="<?php echo isset($_POST['age']) ? htmlspecialchars($_POST['age']) : ''; ?>" />

        <div class="row-fields">
          <div class="field">
            <label for="bloodGroup"><strong>Blood Group</strong></label>
            <select id="bloodGroup" name="bloodGroup" required>
              <option value="">Select</option>
              <option value="A+" <?php echo isset($_POST['bloodGroup']) && $_POST['bloodGroup'] === 'A+' ? 'selected' : ''; ?>>A+</option>
              <option value="A-" <?php echo isset($_POST['bloodGroup']) && $_POST['bloodGroup'] === 'A-' ? 'selected' : ''; ?>>A-</option>
              <option value="B+" <?php echo isset($_POST['bloodGroup']) && $_POST['bloodGroup'] === 'B+' ? 'selected' : ''; ?>>B+</option>
              <option value="B-" <?php echo isset($_POST['bloodGroup']) && $_POST['bloodGroup'] === 'B-' ? 'selected' : ''; ?>>B-</option>
              <option value="O+" <?php echo isset($_POST['bloodGroup']) && $_POST['bloodGroup'] === 'O+' ? 'selected' : ''; ?>>O+</option>
              <option value="O-" <?php echo isset($_POST['bloodGroup']) && $_POST['bloodGroup'] === 'O-' ? 'selected' : ''; ?>>O-</option>
              <option value="AB+" <?php echo isset($_POST['bloodGroup']) && $_POST['bloodGroup'] === 'AB+' ? 'selected' : ''; ?>>AB+</option>
              <option value="AB-" <?php echo isset($_POST['bloodGroup']) && $_POST['bloodGroup'] === 'AB-' ? 'selected' : ''; ?>>AB-</option>
            </select>
          </div>
          <div class="field">
            <label for="department"><strong>Department</strong></label>
            <select id="department" name="department" required>
              <option value="">Select</option>
              <option value="CSE" <?php echo isset($_POST['department']) && $_POST['department'] === 'CSE' ? 'selected' : ''; ?>>CSE</option>
              <option value="BBA" <?php echo isset($_POST['department']) && $_POST['department'] === 'BBA' ? 'selected' : ''; ?>>BBA</option>
              <option value="EEE" <?php echo isset($_POST['department']) && $_POST['department'] === 'EEE' ? 'selected' : ''; ?>>EEE</option>
              <option value="ENGLISH" <?php echo isset($_POST['department']) && $_POST['department'] === 'ENGLISH' ? 'selected' : ''; ?>>ENGLISH</option>
              <option value="DATA SCIENCE" <?php echo isset($_POST['department']) && $_POST['department'] === 'DATA SCIENCE' ? 'selected' : ''; ?>>DATA SCIENCE</option>
              <option value="LLB" <?php echo isset($_POST['department']) && $_POST['department'] === 'LLB' ? 'selected' : ''; ?>>LLB</option>
            </select>
          </div>  
          <div class="field">
          <label for="role"><strong>Role</strong></label>
          <select id="role" name="role" required>
          <option value="">Select Role</option>
          <option value="student" <?php echo (isset($_POST['role']) && $_POST['role'] === 'student') ? 'selected' : ''; ?>>Student</option>
          <option value="Teacher" <?php echo (isset($_POST['role']) && $_POST['role'] === 'Teacher') ? 'selected' : ''; ?>>Teacher</option>
          <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
           </select>
          </div>
        </div>

        <label for="address">Address</label>
        <input type="text" id="address" name="address" required value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>" />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />

        <label for="confirm">Confirm Password</label>
        <input type="password" id="confirm" name="confirm" required />

        <button type="submit">Sign Up</button>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const signupForm = document.getElementById("signupForm");
      const errorMsg = document.getElementById("errorMsg");

      signupForm.addEventListener("submit", function (e) {
        const fname = document.getElementById("fname").value.trim();
        const lname = document.getElementById("lname").value.trim();
        const email = document.getElementById("email").value.trim();
        const age = document.getElementById("age").value.trim();
        const bloodGroup = document.getElementById("bloodGroup").value;
        const department = document.getElementById("department").value;
        const address = document.getElementById("address").value.trim();
        const password = document.getElementById("password").value;
        const confirm = document.getElementById("confirm").value;

        errorMsg.textContent = ""; // clear previous errors

        // Required fields check
        if (
          !fname || !lname || !email || !age || !bloodGroup || !department ||
          !address || !password || !confirm
        ) {
          e.preventDefault();
          errorMsg.textContent = "⚠️ Please fill out all fields.";
          return;
        }

        // Email validation
        const emailPattern = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
        if (!emailPattern.test(email)) {
          e.preventDefault();
          errorMsg.textContent = "⚠️ Please enter a valid email address.";
          return;
        }

        // Age validation
        if (age < 16 || age > 100) {
          e.preventDefault();
          errorMsg.textContent = "⚠️ Age must be between 16 and 100.";
          return;
        }

        // Password validation
        if (password.length < 6) {
          e.preventDefault();
          errorMsg.textContent = "⚠️ Password must be at least 6 characters.";
          return;
        }

        if (password !== confirm) {
          e.preventDefault();
          errorMsg.textContent = "⚠️ Passwords do not match.";
          return;
        }
      });
    });
  </script>

</body>
</html>