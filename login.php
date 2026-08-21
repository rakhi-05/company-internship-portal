<?php
require_once 'config.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email)) {
        $errors['email'] = 'Email is required';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM companies WHERE email = ?");
        $stmt->execute([$email]);
        $company = $stmt->fetch();

        if ($company && password_verify($password, $company['password'])) {
            $_SESSION['company_id'] = $company['id'];
            $_SESSION['company_name'] = $company['company_name'];
            $_SESSION['company_email'] = $company['email'];
            redirect('dashboard.php');
        } else {
            $errors['general'] = 'Invalid email or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Login - Internship Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1>Company Login</h1>
            <p>Access your dashboard to manage internships</p>
        </div>
        <div class="auth-body">
            <?php if (isset($_GET['registered']) && $_GET['registered'] == 'true'): ?>
                <div class="alert alert-success">Registration successful! Please login.</div>
            <?php endif; ?>

            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-error"><?php echo $errors['general']; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <small style="color: #dc3545; font-size: 12px;"><?php echo $errors['email']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                    <?php if (isset($errors['password'])): ?>
                        <small style="color: #dc3545; font-size: 12px;"><?php echo $errors['password']; ?></small>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>
        </div>
        <div class="auth-footer">
            <p>Don't have an account? <a href="register.php">Register Here</a></p>
        </div>
    </div>
</body>
</html>
