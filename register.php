<?php
require_once 'config.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = cleanInput($_POST['company_name']);
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = cleanInput($_POST['phone']);
    $address = cleanInput($_POST['address']);
    $website = cleanInput($_POST['website']);

    if (empty($company_name)) {
        $errors['company_name'] = 'Company name is required';
    }

    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM companies WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $errors['email'] = 'Email is already registered';
        }
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters';
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO companies (company_name, email, password, phone, address, website) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$company_name, $email, $hashed_password, $phone, $address, $website])) {
            $success = 'Registration successful! Please login.';
        } else {
            $errors['general'] = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Registration - Internship Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1>Company Registration</h1>
            <p>Register your company to post internship opportunities</p>
        </div>
        <div class="auth-body">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-error"><?php echo $errors['general']; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Company Name *</label>
                    <input type="text" name="company_name" value="<?php echo isset($_POST['company_name']) ? $_POST['company_name'] : ''; ?>" required>
                    <?php if (isset($errors['company_name'])): ?>
                        <small style="color: #dc3545; font-size: 12px;"><?php echo $errors['company_name']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <small style="color: #dc3545; font-size: 12px;"><?php echo $errors['email']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required>
                        <?php if (isset($errors['password'])): ?>
                            <small style="color: #dc3545; font-size: 12px;"><?php echo $errors['password']; ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password *</label>
                        <input type="password" name="confirm_password" required>
                        <?php if (isset($errors['confirm_password'])): ?>
                            <small style="color: #dc3545; font-size: 12px;"><?php echo $errors['confirm_password']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Website</label>
                        <input type="url" name="website" placeholder="https://example.com" value="<?php echo isset($_POST['website']) ? $_POST['website'] : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Office Address</label>
                    <textarea name="address" rows="3"><?php echo isset($_POST['address']) ? $_POST['address'] : ''; ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Register Company</button>
            </form>
        </div>
        <div class="auth-footer">
            <p>Already have an account? <a href="login.php">Login Here</a></p>
        </div>
    </div>
</body>
</html>
