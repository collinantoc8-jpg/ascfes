<!DOCTYPE html>
<html lang="en">
<?php
session_start();
include('./db_connect.php');
ob_start();

$system = $conn->query("SELECT * FROM system_settings")->fetch_array();
foreach ($system as $k => $v) {
    $_SESSION['system'][$k] = $v;
}

ob_end_flush();

include_once 'admin_class.php';
$action = new Action();

// Check for a remember_me cookie
if (!isset($_SESSION['login_id']) && isset($_COOKIE['remember_me'])) {
    if ($action->login_with_cookie()) {
        header('Location: index.php?page=home');
        exit;
    }
}

if (isset($_SESSION['login_id'])) {
    header("location:index.php?page=home");
    exit;
}

// This PHP block handles direct form submissions (if JavaScript is disabled).
// The primary login logic for AJAX requests is in ajax.php and admin_class.php.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    extract($_POST);
    $stmt = $conn->prepare("SELECT * FROM `users` WHERE `email` = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        if (password_verify($password, $data['password'])) {
            foreach ($data as $k => $v) {
                if ($k != 'password') {
                    $_SESSION[$k] = $v;
                }
            }
            $_SESSION['msg']['success'] = "You have logged in successfully.";
            header("location:index.php?page=home");
            exit;
        } else {
            $error = "Incorrect Email or Password"; // Fallback error for non-AJAX submission
        }
    } else {
        $error = "Incorrect Email or Password"; // Fallback error for non-AJAX submission
    }
}
?>
<?php include 'header.php' ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    
    /* Keyframes for modern animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-8px);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    * {
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #ffd700 0%, #ffeb3b 25%, #2196f3 75%, #1976d2 100%);
        background-size: 400% 400%;
        animation: artisticFlow 20s ease-in-out infinite;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        overflow-x: hidden;
        padding: 20px;
        position: relative;
    }
    
    body::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(33, 150, 243, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 40% 40%, rgba(255, 235, 59, 0.2) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }
    
    @keyframes artisticFlow {
        0%, 100% {
            background-position: 0% 50%;
        }
        25% {
            background-position: 100% 50%;
        }
        50% {
            background-position: 50% 100%;
        }
        75% {
            background-position: 50% 0%;
        }
    }

    .system-title-box {
        text-align: center;
        margin-bottom: 40px;
        color: #fff;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        animation: fadeInUp 0.8s ease-out 0.2s both;
        position: relative;
        z-index: 1;
    }

    .system-title-box img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        margin-bottom: 20px;
        animation: float 4s ease-in-out infinite;
        transition: transform 0.3s ease;
    }
    
    .system-title-box img:hover {
        transform: scale(1.05);
    }

    .system-title-box h2 {
        font-size: 2.2em;
        font-weight: 600;
        margin: 0;
        letter-spacing: -0.02em;
    }

    .login-box {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 8px 32px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 48px;
        width: 100%;
        max-width: 440px;
        color: #1f2937;
        text-align: center;
        animation: fadeInUp 0.8s ease-out 0.4s both;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        z-index: 1;
        box-sizing: border-box;
    }
    
    .login-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        z-index: 0;
        border-radius: 24px;
    }
    
    .login-box .card,
    .login-box .card-body {
        position: relative;
        z-index: 1;
        width: 100%;
        box-sizing: border-box;
    }
    
    .login-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.2), 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    @keyframes fadeInSlideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-box .card {
        background-color: transparent !important;
        box-shadow: none;
        border: none;
        overflow: visible !important;
    }

    .login-box .card-body {
        background-color: transparent !important;
        padding: 0;
        overflow: visible !important;
        margin: 0;
    }
    
    .login-logo {
        margin-bottom: 40px;
    }

    .login-logo h2 {
        color: #1f2937;
        font-size: 2em;
        font-weight: 700;
        margin-bottom: 8px;
        letter-spacing: -0.02em;
    }

    .login-logo img {
        display: none;
    }

    .card-body.login-card-body {
        background: transparent;
        padding: 0;
        overflow: visible !important;
    }

    form {
        overflow: visible !important;
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0;
    }

    .underline-input-wrapper {
        position: relative;
        margin-bottom: 40px;
        width: 100%;
    }
    
    .input-label {
        position: absolute;
        left: 0;
        top: 12px;
        font-size: 16px;
        color: #9ca3af;
        font-weight: 400;
        pointer-events: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: transparent;
    }
    
    .underline-input {
        width: 100%;
        padding: 12px 0;
        border: none;
        border-bottom: 2px solid #d1d5db;
        background: transparent;
        font-size: 16px;
        color: #1f2937;
        outline: none;
        transition: border-color 0.3s ease;
        box-sizing: border-box;
        text-align: left;
    }
    
    .underline-input::placeholder {
        color: transparent;
    }
    
    .underline-input:focus ~ .input-label,
    .underline-input:not(:placeholder-shown) ~ .input-label {
        top: -24px;
        font-size: 18px;
        color: #2196f3;
        font-weight: 500;
    }
    
    .underline-input[type="password"],
    .underline-input[type="text"][name="password"] {
        padding-right: 40px;
    }
    
    .underline-input:focus {
        border-bottom-color: #2196f3;
    }
    
    .password-toggle {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #9ca3af;
        transition: color 0.3s ease;
        padding: 8px;
    }
    
    .password-toggle:hover {
        color: #2196f3;
    }
    
    .input-group {
        position: relative;
        margin-bottom: 32px;
        overflow: visible !important;
        width: 100%;
        box-sizing: border-box;
    }
    
    .input-group.mb-3 {
        margin-bottom: 24px !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 0 !important;
        width: 100%;
    }


    .input-group .form-control {
        background: #f9fafb;
        border: 2px solid #e5e7eb;
        color: #1f2937;
        padding: 16px 48px 16px 16px;
        border-radius: 12px;
        transition: all 0.3s ease;
        width: 100%;
        max-width: 100%;
        font-size: 15px;
        box-sizing: border-box;
        line-height: 1.5;
        display: block;
        min-width: 0;
        margin: 0 !important;
    }

    .input-group .form-control::placeholder {
        color: #9ca3af;
        transition: color 0.3s ease;
        overflow: visible;
        text-overflow: clip;
    }

    .input-group .form-control:focus {
        background: #fff;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        outline: none;
    }

    .input-group .form-control:focus::placeholder {
        color: transparent;
    }

    .form-group label {
        color: #374151;
        text-align: left;
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
    }

    .custom-select {
        background: #f9fafb url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") no-repeat right 1rem center/12px 12px;
        border: 2px solid #e5e7eb;
        color: #1f2937;
        border-radius: 12px;
        padding: 16px 48px 16px 20px;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        width: 100%;
        transition: all 0.3s ease;
        font-size: 16px;
        font-weight: 500;
        box-sizing: border-box;
    }

    .custom-select:focus {
        border-color: #6366f1;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        outline: none;
    }
    
    .custom-select option {
        background-color: #fff;
        color: #1f2937;
        padding: 12px;
        font-weight: 500;
    }

    .icheck-primary input:checked + label::before {
        background-color: #007bff;
        border-color: #007bff;
    }

    .icheck-primary label {
        color: #374151;
        font-weight: 500;
        transition: color 0.3s ease;
        font-size: 14px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #d4af37 0%, #daa520 100%);
        border: none;
        border-radius: 16px;
        padding: 16px 32px;
        font-weight: 600;
        font-size: 16px;
        color: #1976d2;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        position: relative;
        overflow: hidden;
    }
    
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(212, 175, 55, 0.5);
        background: linear-gradient(135deg, #b8860b 0%, #cd853f 100%);
        color: #0d47a1;
    }

    .btn-primary:active {
        transform: translateY(0);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
    }

    .alert {
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 24px;
        font-weight: 500;
        text-shadow: none;
        animation: fadeInUp 0.5s ease-out forwards;
        border: none;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .alert-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #fff;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
    }

    .alert-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #fff;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    p.mb-1 {
        margin-top: 24px;
        color: #6b7280;
        font-size: 14px;
    }

    p.mb-1 a {
        color: #6366f1;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    p.mb-1 a:hover {
        color: #5b5ff0;
        text-decoration: underline;
    }

    .hold-transition.login-page {
        background: none;
    }
    
    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .login-box {
            padding: 32px 24px;
            margin: 16px;
            max-width: 100%;
        }
        
        .system-title-box h2 {
            font-size: 1.8em;
        }
        
        .system-title-box img {
            width: 100px;
            height: 100px;
        }
        
        .login-logo h2 {
            font-size: 1.6em;
        }
    }
    
    @media (max-width: 480px) {
        body {
            padding: 16px;
        }
        
        .login-box {
            padding: 24px 20px;
            max-width: 100%;
        }
        
        .underline-input {
            font-size: 16px;
            padding: 10px 0;
            text-align: left;
        }
        
        .input-label {
            font-size: 16px;
        }
        
        .underline-input:focus ~ .input-label,
        .underline-input:not(:placeholder-shown) ~ .input-label {
            top: -22px;
            font-size: 17px;
        }
        
        .custom-select {
            padding: 14px 16px;
            font-size: 16px;
        }
        
        .underline-input-wrapper {
            margin-bottom: 36px;
        }
        
        .btn-primary {
            padding: 14px 24px;
        }
    }

    .form-group {
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100%;
        padding: 0;
    }

    .form-group .custom-select {
        height: auto;
        margin: 0 !important;
    }
    
    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    
    .row {
        align-items: center;
        margin-top: 24px;
        margin-bottom: 0;
    }
    
    .col-8 {
        display: flex;
        align-items: center;
        padding-right: 8px;
    }
    
    .col-4 {
        padding-left: 8px;
    }
    
    .loading-spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 2px solid #ffffff;
        border-top: 2px solid transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-right: 8px;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

</style>

<body class="hold-transition login-page bg-white">
    <div class="system-title-box">
        <img src="asc_png.png" alt="ASC Faculty Evaluation System Logo">
        <h2><b>FACULTY EVALUATION SYSTEM</b></h2>
    </div>

    <div class="login-box">
        <div class="card">
            <div class="card-body login-card-body">
                <div class="login-logo">
                    <h2><b>ASCFES</b></h2>
                </div>
                <?php if (isset($error) && !empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['msg']['success']) && !empty($_SESSION['msg']['success'])): ?>
                    <div class="alert alert-success">
                        <?php
                        echo $_SESSION['msg']['success'];
                        unset($_SESSION['msg']);
                        ?>
                    </div>
                <?php endif; ?>
                <form action="" method="POST" id="login-form">
                    <div class="underline-input-wrapper">
                        <input type="email" class="underline-input" value="" name="email" required placeholder="&nbsp;">
                        <label class="input-label">Email</label>
                    </div>
                    <div class="underline-input-wrapper">
                        <div style="position: relative;">
                            <input type="password" class="underline-input" name="password" value="" required placeholder="&nbsp;">
                            <label class="input-label">Password</label>
                            <span class="password-toggle" onclick="togglePasswordVisibility()">
                                <i class="fas fa-eye-slash" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Login As</label>
                        <select name="login" class="custom-select custom-select-sm">
                            <option value="3">Student</option>
                            <option value="4">Supervisor</option>
                            <option value="1">Administrator</option>
                        </select>
                    </div>
                    <div class="form-row" style="display: flex; align-items: center; justify-content: space-between; margin-top: 16px; margin-bottom: 24px;">
                        <div class="icheck-primary" style="flex: 0 0 auto;">
                                                        <input type="checkbox" id="remember" name="remember" value="1">
                            <label for="remember">Remember Me</label>
                        </div>
                    </div>
                    <div style="width: 100%;">
                        <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Include jQuery from a CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#login-form').submit(function (e) {
                e.preventDefault()
                start_load()
                if ($(this).find('.alert-danger').length > 0)
                    $(this).find('.alert-danger').remove();
                $.ajax({
                    url: 'ajax.php?action=login',
                    method: 'POST',
                    data: $(this).serialize(),
                    error: err => {
                        console.log(err)
                        end_load();
                        // Generic error for AJAX issues, not specific login errors
                        $('#login-form').prepend('<div class="alert alert-danger">An error occurred during login. Please try again.</div>');
                    },
                    success: function (resp) {
                        // Trim whitespace from the response
                        resp = resp.trim(); 
                        if (resp == 1) {
                            location.href = 'index.php?page=home';
                        } else {
                            // Display the specific error message returned by ajax.php
                            let errorMessage = resp; // ajax.php now returns specific strings
                            $('#login-form').prepend('<div class="alert alert-danger">' + errorMessage + '</div>');
                            end_load();
                        }
                    }
                })
            })
        })
    </script>

    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.querySelector('[name="password"]');
            var toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'fas fa-eye';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'fas fa-eye-slash';
            }
        }
    </script>

    <?php include 'footer.php' ?>
</body>
</html>
