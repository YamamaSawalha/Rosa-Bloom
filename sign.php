<?php
ob_start();
require 'vendor/autoload.php';

$error = '';
$success = '';

use PHPMailer\PHPMailer\PHPMailer;
require 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isAjax = (
    isset($_SERVER['HTTP_ACCEPT']) &&
    strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['signup'])) {
            $name = $db->real_escape_string($_POST['name']);
            $email = $db->real_escape_string($_POST['email']);
            $phone = $db->real_escape_string($_POST['phone']);
            $city = $db->real_escape_string($_POST['city']);
            $street = $db->real_escape_string($_POST['street']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            if (empty($name) || empty($email) || empty($phone) || empty($city) || empty($street) || empty($_POST['password'])) {
                throw new Exception('All fields are required');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Invalid email format');
            }

            $sql = "INSERT INTO customers (name, email, phone_number, city, street, password) 
                    VALUES ('$name', '$email', '$phone', '$city', '$street', '$password')";

            if ($db->query($sql)) {
                $success = 'Registration successful! Please sign in.';
                if ($isAjax) {
                    // JS handles panel switch
                } else {
                    header("Location: sign.php?signup=success");
                    exit;
                }
            } else {
                throw new Exception($db->errno == 1062 ? 'Email already exists' : 'Registration failed');
            }
        }
        elseif (isset($_POST['signin'])) {
            $email = $db->real_escape_string($_POST['email']);
            $password = $_POST['password'];

            if (empty($email) || empty($password)) {
                throw new Exception('Email and password are required');
            }

            $sql = "SELECT * FROM customers WHERE email = '$email' LIMIT 1";
            $result = $db->query($sql);

            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION = ['is_admin' => (bool)$user['is_admin']];
                    if ($_SESSION['is_admin']) {
                        if ($isAjax) {
                            header('Content-Type: application/json');
                            echo json_encode(['status'=>'admin','redirect'=>'admin.php']);
                        } else header('Location: admin.php');
                        exit;
                    }
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['customer_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['login_success'] = true;

                    if (!$isAjax) {
                        header("Location: index.php");
                        exit;
                    }
                    $success = 'Sign in successful!';
                } else {
                    throw new Exception('Invalid password');
                }
            } else {
                throw new Exception('User not found');
            }
        }

        elseif (isset($_POST['reset_request'])) {
            $email = $db->real_escape_string($_POST['email']);
            $result = $db->query("SELECT * FROM customers WHERE email = '$email'");
            if ($result->num_rows === 0) {
                throw new Exception('Email not found');
            }

            if (!getenv('SMTP_USER') || !getenv('SMTP_PASSWORD')) throw new Exception('Email is disabled in this demo.');
            $code = random_int(100000, 999999);
            $_SESSION['reset_code'] = $code;
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_expires'] = time() + 600;

            if (sendVerificationEmail($email, $code)) {
                $success = 'Verification code sent to your email';
            } else {
                throw new Exception('Failed to send email');
            }
        }
        elseif (isset($_POST['verify_code'])) {
            $email = $db->real_escape_string($_POST['email']);
            $code = $_POST['code'];

            if (!isset($_SESSION['reset_code'])) {
                throw new Exception('No reset request found');
            }
            if ($_SESSION['reset_email'] !== $email ||
                $_SESSION['reset_code'] != $code ||
                time() > $_SESSION['reset_expires']) {
                throw new Exception('Invalid or expired code');
            }
            $success = 'Code verified. You can now reset your password.';
        }
        elseif (isset($_POST['reset_password'])) {
            $email = $db->real_escape_string($_POST['email']);
            $code = $_POST['code'];
            $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

            if (!isset($_SESSION['reset_code'])) {
                throw new Exception('No reset request found');
            }

            if ($_SESSION['reset_email'] !== $email ||
                $_SESSION['reset_code'] != $code ||
                time() > $_SESSION['reset_expires']) {
                throw new Exception('Invalid or expired code');
            }

            $sql = "UPDATE customers SET password = '$newPassword' WHERE email = '$email'";
            if ($db->query($sql)) {
                unset($_SESSION['reset_code']);
                unset($_SESSION['reset_email']);
                unset($_SESSION['reset_expires']);
                $success = 'Password reset successfully';
            } else {
                throw new Exception('Failed to reset password');
            }
        }
    } catch (Exception $e) {
        $error = $e instanceof mysqli_sql_exception ? ($e->getCode() == 1062 ? 'Email already exists' : 'Database error') : $e->getMessage();
    }

    if ($isAjax) {
        header('Content-Type: application/json');
        if ($error) {
            echo json_encode(['status' => 'error', 'message' => $error]);
        } else {
            echo json_encode(['status' => 'success', 'message' => $success ?: 'Operation successful']);
        }
        exit;
    }
}

function sendVerificationEmail($email, $code) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username = getenv('SMTP_USER');
        $mail->Password = getenv('SMTP_PASSWORD');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom($mail->Username, 'Rosa Bloom');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Your Password Reset Code';
        $mail->Body    = "Your verification code is: <b>$code</b><br><br>
                         This code will expire in 10 minutes.";

        return $mail->send();
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

if (isset($_GET['signup']) && $_GET['signup'] === 'success') {
    $success = 'Registration successful! Please sign in.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sign in Rosa Bloom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="sign.css" rel="stylesheet">
    <link href="style1.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<section>
    <div class="container1" id="container1">
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Sign Up -->
        <div class="form-container1 sign-up-container1">
            <form id="signupForm" method="post">
                <h2><span class="rosa-bloom"></span>Create Account</h2>
                <span class="instruction">Please fill in the information below</span>
                <input type="text" name="name" placeholder="Name" required />
                <input type="email" name="email" placeholder="Email" required
                       pattern="[a-zA-Z0-9._%+.-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                       title="Please enter a valid email address (e.g. user@example.com)" />
                <input type="tel" name="phone" placeholder="Phone Number" required />
                <select name="city" required>
                    <option value="" disabled selected>Select Your City</option>
                    <option value="Jerusalem">Jerusalem</option>
                    <option value="Hebron">Hebron</option>
                    <option value="Bethlehem">Bethlehem</option>
                    <option value="Ramallah">Ramallah</option>
                    <option value="Nablus">Nablus</option>
                    <option value="Jenin">Jenin</option>
                    <option value="Tulkarem">Tulkarem</option>
                    <option value="Qalqilya">Qalqilya</option>
                    <option value="Tubas">Tubas</option>
                    <option value="Salfit">Salfit</option>
                    <option value="Green-line">Green-line occupied cities</option>
                </select>
                <input type="text" name="street" placeholder="Street" required />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit" class="btn" name="signup">Sign Up</button>
            </form>
        </div>

        <!-- Sign In -->
        <div class="form-container1 sign-in-container1">
            <form id="signinForm" method="post">
                <h2>Sign In</h2>
                <span class="instruction">Use your email and password</span>
                <input type="email" name="email" placeholder="Email" required
                       pattern="[a-zA-Z0-9._%+.-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                       title="Please enter a valid email address (e.g. user@example.com)" />
                <input type="password" name="password" placeholder="Password" required />
                <a href="#" data-bs-toggle="modal" data-bs-target="#passwordResetModal">Forgot your password?</a>
                <button type="submit" class="btn" name="signin">Sign In</button>
            </form>
        </div>

        <!-- Overlay -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h2>Welcome Back!</h2>
                    <p>To stay connected with us, please log in with your personal info</p>
                    <button class="ghost btn" id="signIn">Sign In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h2>Hello, <span class="rosa-bloom">Rosa Bloom</span> Lover!</h2>
                    <p>Enter your personal details and start your journey with us</p>
                    <button class="ghost btn" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="space"></div>

<!-- Password Reset Modal -->
<div class="modal fade" id="passwordResetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Step 1: Email Input -->
                <div id="resetStep1">
                    <p>Enter your email address to receive a verification code</p>
                    <div class="mb-3">
                        <input type="email" id="resetEmail" class="form-control" placeholder="Your email" required>
                    </div>
                </div>
                <!-- Step 2: Code Verification -->
                <div id="resetStep2" style="display:none;">
                    <p>We've sent a 6-digit code to your email. Please enter it below:</p>
                    <div class="mb-3">
                        <input type="text" id="resetCode" class="form-control" placeholder="6-digit code" maxlength="6" required>
                    </div>
                </div>
                <!-- Step 3: New Password -->
                <div id="resetStep3" style="display:none;">
                    <p>Enter your new password</p>
                    <div class="mb-3">
                        <input type="password" id="newPassword" class="form-control" placeholder="New password" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm new password" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="resetNextBtn" class="btn btn-primary">Next</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
<script src="sign.js"></script>
</body>
</html>
