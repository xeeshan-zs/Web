<?php
session_start();

// Database connection details (replace with your actual credentials)
$db_host = 'localhost';
$db_name = 'your_database_name';
$db_user = 'your_database_user';
$db_pass = 'your_database_password';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", 
    $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Configuration for image uploads
$upload_dir = 'uploads/'; // Directory to store uploaded images
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$max_file_size = 2 * 1024 * 1024; // 2MB

// Helper function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// --- Registration Logic ---
if (isset($_POST['register'])) {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = sanitize_input($_POST['email']);

    // Image upload handling
    $photo_name = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error']
     === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['photo']['tmp_name'];
        $file_type = $_FILES['photo']['type'];
        $file_size = $_FILES['photo']['size'];
        $file_ext = strtolower(pathinfo($_FILES['photo']['name'], 
        PATHINFO_EXTENSION));
        $photo_name = uniqid('user_') . '.' . $file_ext;
        $destination = $upload_dir . $photo_name;

        if (!in_array($file_type, $allowed_types)) {
            $error = "Invalid file type. Only JPG, PNG, and GIF are allowed.";
        } elseif ($file_size > $max_file_size) {
            $error = "File size exceeds the maximum limit of 2MB.";
        } elseif (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
            $error = "Failed to create upload directory.";
        } elseif (!move_uploaded_file($file_tmp, $destination)) {
            $error = "Failed to upload the photo.";
        }
    } elseif ($_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $error = "Error uploading the photo.";
    }

    if (empty($username) || empty($password) || empty($confirm_password) || 
    empty($email)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username 
            = :username OR email = :email");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            if ($stmt->fetchColumn() > 0) {
                $error = "Username or email already exists.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password,
                 email, photo) VALUES (:username, :password, :email, :photo)");
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':password', $hashed_password);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':photo', $photo_name);
                if ($stmt->execute()) {
                    $success = "Registration successful. <a href='login.php'>
                    Login here</a>.";
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// --- Login Logic ---
if (isset($_POST['login'])) {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Username and password are required.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role']; // Assuming you have a 'role' column in your users table
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// --- Logout Logic ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// --- Authorization Check (Example) ---
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; // Example role
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Authentication and Authorization</title>
    <style>
        .error { color: red; }
        .success { color: green; }
        .container { width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; }
        label, input { display: block; margin-bottom: 10px; width: 100%; box-sizing: border-box; }
        button { padding: 10px 15px; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Registration</h2>
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="photo">Profile Photo:</label>
            <input type="file" id="photo" name="photo" accept="image/*">

            <button type="submit" name="register">Register</button>
        </form>
    </div>

    <div class="container">
        <h2>Login</h2>
        <form method="post" action="login.php">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="login">Login</button>
        </form>
    </div>

    <div class="container">
        <h2>Dashboard (Requires Login)</h2>
        <?php if (is_logged_in()): ?>
            <p>Welcome, <?php echo $_SESSION['username']; ?>!</p>
            <?php
            try {
                $stmt = $pdo->prepare("SELECT photo FROM users WHERE id = :user_id");
                $stmt->bindParam(':user_id', $_SESSION['user_id']);
                $stmt->execute();
                $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($user_data && $user_data['photo']) {
                    echo '<img src="uploads/' . htmlspecialchars($user_data['photo']) . '" alt="Profile Photo" width="100">';
                } else {
                    echo '<p>No profile photo uploaded.</p>';
                }
            } catch (PDOException $e) {
                echo "Error fetching profile photo: " . $e->getMessage();
            }
            ?>
            <p><a href="dashboard.php">Go to Dashboard</a></p>
            <p><a href="?logout">Logout</a></p>
        <?php else: ?>
            <p class="error">You need to be logged in to access the dashboard.</p>
            <p><a href="login.php">Login here</a></p>
        <?php endif; ?>

        <?php if (is_admin()): ?>
            <h2>Admin Area</h2>
            <p>You have administrator privileges.</p>
            <?php endif; ?>
    </div>

</body>
</html>

<?php
// Create the 'users' table in your database if it doesn't exist:
/*
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    photo VARCHAR(255),
    role VARCHAR(20) DEFAULT 'user', -- Optional: for authorization roles
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
*/

// Create the 'uploads' directory if it doesn't exist:
// You can do this manually or via PHP during the registration process.
?>