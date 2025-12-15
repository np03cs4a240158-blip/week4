<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding: 50px; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 400px; }
        h2 { text-align: center; }
        label { display: block; margin: 15px 0 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;
        }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 5px; margin-top: 20px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; font-size: 0.9em; margin-top: 5px; display: none; }
        .success { color: green; text-align: center; margin-top: 20px; }
        .show { display: block !important; }
    </style>
</head>
<body>
<div class="container">
    <h2>Create Account</h2>

    <?php
    // PHP Processing (at the top)
    $errors = [];
    $success = false;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validation
        if (empty($name)) {
            $errors['name'] = "Please enter your full name";
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Please enter a valid email address";
        }

        if (strlen($password) < 6) {
            $errors['password'] = "Password must be at least 6 characters";
        }

        if ($password !== $confirm_password) {
            $errors['confirm_password'] = "Passwords do not match";
        }

        // If no errors, process registration (save to DB or show success)
        if (empty($errors)) {
            // Here you would normally save to database
            // Example with password hashing:
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Simulate success (replace with real DB insert)
            $success = true;

            // Optional: Clear form after success
            $_POST = [];
        }
    }
    ?>

    <?php if ($success): ?>
        <p class="success">Registration successful! Welcome, <?= htmlspecialchars($name ?? '') ?>!</p>
    <?php endif; ?>

    <form id="registrationForm" method="POST" action="">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        <p class="error <?= isset($errors['name']) ? 'show' : '' ?>" id="nameError"><?= $errors['name'] ?? '' ?></p>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        <p class="error <?= isset($errors['email']) ? 'show' : '' ?>" id="emailError"><?= $errors['email'] ?? '' ?></p>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <p class="error <?= isset($errors['password']) ? 'show' : '' ?>" id="passwordError"><?= $errors['password'] ?? '' ?></p>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        <p class="error <?= isset($errors['confirm_password']) ? 'show' : '' ?>" id="confirmError"><?= $errors['confirm_password'] ?? '' ?></p>

        <button type="submit">Register</button>
    </form>
</div>
</body>
</html>