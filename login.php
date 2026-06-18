<?php
session_start();
include 'library/opendb.php';
$errorMessage = '';

if (isset($_POST['btnLogin'])) {
    $username = $_POST['txtUserId'];
    $password = $_POST['txtPassword'];

    $sql = "SELECT * FROM data_mahasiswa WHERE username = $1";
    $result = pg_query_params($conn, $sql, array($username));
    $user = pg_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_is_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        
        header('Location: main_admin.php');
        exit;
    } else {
        $errorMessage = "User ID atau Password Salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="text-center mb-4">Silahkan Login</h5>
                        
                        <?php if($errorMessage != ''): ?>
                            <div class="alert alert-danger text-center"><?php echo $errorMessage; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="txtUserId" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="txtPassword" class="form-control" required>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <a href="formdaftar.php" class="text-decoration-none">Daftar</a>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="btnLogin" class="btn btn-primary">Sign in</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
