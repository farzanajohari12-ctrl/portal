<?php
session_start();

if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: index.php");
    exit;
}

require_once "database/db.php";

// DEBUG: Uncomment the line below if you see a totally white screen
// error_reporting(E_ALL); ini_set('display_errors', 1);

$username = $password = "";
$login_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    
    if(!empty($username) && !empty($password)){
        $sql = "SELECT id, username, password, role, status, form_userid FROM user WHERE username = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = $username;
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                // Check if username exists, if yes then verify password
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $role, $status, $form_userid);
                    if(mysqli_stmt_fetch($stmt)){
                        // var_dump($password, $hashed_password, password_verify($password, $hashed_password)); exit;

                        if(password_verify($password, $hashed_password)){
                            if($status == "1"){
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["username"] = $username;
                                $_SESSION["role"] = $role;
                                
                                header("location: index");
                                exit;
                            } else {
                                $login_err = "Your account is inactive.";
                            }
                        } else {
                            $login_err = "Invalid username or password.";
                        }
                    }
                } else {
                    // This was likely your missing error!
                    $login_err = "Invalid username or password.";
                }
            } else {
                $login_err = "Database error. Please try again later.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login | Portal Access</title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.2/css/all.css" />
    <link rel="stylesheet" href="assets/css/bootstrap-login-form.min.css" />
    <link rel="icon" type="image/png" href="/portal.intralogyc/uploads/img/favicon/favicon.png">

    <style>
        :root {
            --brand-color: #0b1f48;
            --brand-light: #1e3a8a;
            --soft-bg: #f4f7fa;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --error-red: #ef4444;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #fff;
            margin: 0;
            height: 100vh;
            overflow: hidden;
        }

        .split-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* Left Side: Brand Visual (Matches Register) */
        .brand-side {
            background: linear-gradient(135deg, var(--brand-color) 0%, var(--brand-light) 100%);
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 4rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .brand-side::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .brand-content {
            z-index: 1;
            max-width: 450px;
        }

        .brand-side h1 {
            font-weight: 700;
            font-size: 3.5rem;
            letter-spacing: -1px;
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }

        .brand-side p {
            font-size: 1.2rem;
            line-height: 1.6;
            opacity: 0.9;
            font-weight: 300;
        }

        /* Right Side: Form (Matches Register) */
        .form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--soft-bg);
            padding: 2rem;
        }

        .form-wrapper {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 3.5rem;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo-box {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .logo-box img {
            max-height: 100%;
            max-width: 200px;
            object-fit: contain;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brand-color);
            box-shadow: 0 0 0 4px rgba(11, 31, 72, 0.05);
        }

        .error-msg {
            background-color: #fef2f2;
            color: var(--error-red);
            padding: 0.75rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            display: block;
            font-weight: 500;
            border: 1px solid #fee2e2;
        }

        .btn-submit {
            background-color: var(--brand-color);
            color: white;
            width: 100%;
            padding: 1rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            font-size: 1rem;
            margin-top: 1.5rem;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-submit:hover {
            background-color: #1a3675;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(11, 31, 72, 0.1);
        }

        .footer-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .footer-link strong {
            color: var(--brand-color);
        }

        @media (max-width: 992px) {
            .brand-side { display: none; }
            .form-side { background-color: var(--brand-color); }
        }
    </style>
</head>
<body>

    <div class="split-container">
        <div class="brand-side">
            <div class="brand-content">
                <h1>Welcome<br>Back.</h1>
                <p>Sign in to continue to your professional dashboard and manage your projects.</p>
            </div>
        </div>

        <div class="form-side">
            <div class="form-wrapper">
                <div class="form-header">
                    <div class="logo-box">
                        <img src="uploads/img/company/main_logo.png" alt="Main Logo">
                    </div>
                    <h3 style="font-weight: 700; color: #1e293b;">Member Login</h3>
                    <p style="color: #64748b; font-size: 0.9rem;">Please enter your credentials</p>
                </div>

                <?php if(!empty($login_err)): ?>
                    <span class="error-msg"><i class="fas fa-exclamation-circle mr-2"></i> <?php echo $login_err; ?></span>
                <?php endif; ?>

                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="e.g. john_doe" value="<?php echo $username; ?>" required>
                    </div>

                    <div class="form-group">
                        <div style="display: flex; justify-content: space-between;">
                            <label>Password</label>
                            <a href="reset-password.php" style="font-size: 0.75rem; color: var(--brand-color); font-weight: 600; text-decoration: none;">Forgot?</a>
                        </div>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-submit">
                        Login Securely <i class="fas fa-lock ml-2" style="font-size: 0.8rem; opacity: 0.7;"></i>
                    </button>

                    <a href="signup" class="footer-link">
                        Don't have an account? <strong>Register Here</strong>
                    </a>
                </form>
            </div>
        </div>
    </div>

</body>
</html>

<script type="text/javascript">
    function preventBack() {
        window.history.forward();
    }
    setTimeout("preventBack()", 0);
    window.onunload = function () { null };
</script>