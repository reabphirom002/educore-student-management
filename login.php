<?php
// We don't need a full config require_once here, just the connection and session start.
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'school_management_db';
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
$conn->set_charset("utf8mb4");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Language setup for this page only
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'kh') {
        $_SESSION['lang'] = $_GET['lang'];
    }
    header("Location: login.php");
    exit();
}
require_once 'lang/' . $_SESSION['lang'] . '.php';

$error_message = '';
$success_message = '';

if (isset($_GET['reg_success'])) {
    $success_message = $lang['reg_success_message'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, full_name FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: index.php");
            exit();
        } else {
            $error_message = $lang['invalid_credentials'];
        }
    } else {
        $error_message = $lang['invalid_credentials'];
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['login_title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- ======================================================= -->
    <!-- THE FIX IS HERE: ADDING KHMER FONT -->
    <!-- ======================================================= -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container-fluid vh-100">
        <div class="position-absolute top-0 end-0 p-3">
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-translate"></i> <?php echo $lang['language']; ?>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="?lang=en"><?php echo $lang['english']; ?></a></li>
                    <li><a class="dropdown-item" href="?lang=kh"><?php echo $lang['khmer']; ?></a></li>
                </ul>
            </div>
        </div>
        <div class="row h-100">
            <div class="col-lg-7 d-none d-lg-block p-0 h-100">
                <div class="bg-image-login h-100"></div>
            </div>
            <div class="col-lg-5 d-flex align-items-center justify-content-center">
                <div class="form-container">
                    <div class="text-center mb-4">
                        <i class="bi bi-person-video2 fs-1 text-primary"></i>
                        <h3 class="mt-2"><?php echo $lang['page_title']; ?></h3>
                        <p class="text-muted"><?php echo $lang['welcome_back']; ?></p>
                    </div>

                    <?php if ($error_message): ?><div class="alert alert-danger"><?php echo $error_message; ?></div><?php endif; ?>
                    <?php if ($success_message): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>

                    <form action="login.php" method="POST">
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control p-2" name="username" placeholder="<?php echo $lang['username']; ?>" required>
                        </div>
                        <div class="input-group mb-4">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control p-2" name="password" placeholder="<?php echo $lang['password']; ?>" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg"><?php echo $lang['login_button']; ?></button>
                        </div>
                        <div class="text-center mt-3">
                            <p class="text-muted"><?php echo $lang['no_account_question']; ?> <a href="register.php"><?php echo $lang['sign_up']; ?></a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>