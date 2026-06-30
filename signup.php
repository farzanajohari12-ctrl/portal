<?php 
    require_once "database/db.php"; 

    // 1. Identify "Stale" records (Status 1 and older than 24 hours)
    // We use NOW() to be precise with the 24-hour window
    $stale_condition = "status_reg = '1' AND date_register < DATE_SUB(NOW(), INTERVAL 1 DAY)";

    // 2. Fetch physical filenames from the signature table before we delete the DB records
    $file_query = "SELECT s.signature_name 
                FROM signature s
                JOIN register r ON s.user_id_s = r.user_id
                WHERE r.$stale_condition";

    $file_result = mysqli_query($link, $file_query);

    if ($file_result) {
        while ($row = mysqli_fetch_assoc($file_result)) {
            $file_path = "sigs/" . $row['signature_name'];
            
            // Physically delete the file from the server
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
    }

    // 3. Delete from the 'signature' table first (to maintain referential integrity)
    $cleanup_sig = "DELETE FROM signature 
                    WHERE user_id_s IN (
                        SELECT user_id FROM register WHERE $stale_condition
                    )";
    mysqli_query($link, $cleanup_sig);

    // 4. Finally, delete from the 'register' table
    $cleanup_reg = "DELETE FROM register WHERE $stale_condition";
    mysqli_query($link, $cleanup_reg);
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Join the Portal | Registration</title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.2/css/all.css" />
    <link rel="stylesheet" href="assets/css/bootstrap-login-form.min.css" />

    <link rel="icon" type="image/png" href="/portal.intralogyc/uploads/img/favicon/favicon.png">

    <style>
        :root {
            --brand-color: #0b1f48;
            --soft-bg: #f4f7fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #fff;
            margin: 0;
            height: 100vh;
        }

        /* Split Screen Layout */
        .split-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* Left Side: Brand/Visual */
        .brand-side {
            background: linear-gradient(135deg, #0b1f48 0%, #1e3a8a 100%);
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

        /* Decorative circles for a modern look */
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
        }

        .brand-side p {
            font-size: 1.2rem;
            line-height: 1.6;
            opacity: 0.9;
            font-weight: 300;
        }

        /* Right Side: Form */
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
            padding: 3rem;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo-box {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .logo-box img {
            max-height: 100%;
            max-width: 200px;
            object-fit: contain;
        }

        /* Styled Select */
        .custom-select-wrapper label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        .styled-select {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            appearance: none;
            background-color: #fff;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .styled-select:focus {
            outline: none;
            border-color: var(--brand-color);
            box-shadow: 0 0 0 4px rgba(11, 31, 72, 0.05);
        }

        .btn-submit {
            background-color: var(--brand-color);
            color: white;
            width: 100%;
            padding: 1rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            margin-top: 1.5rem;
            transition: transform 0.2s, background 0.3s;
        }

        .btn-submit:hover {
            background-color: #1a3675;
            transform: translateY(-1px);
        }

        .login-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .login-link strong {
            color: var(--brand-color);
        }

        /* Mobile adjustments */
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
                <h1>Step into<br>the future.</h1>
                <p>Access your professional dashboard and collaborate with your team in one unified space.</p>
            </div>
        </div>

        <div class="form-side">
            <div class="form-wrapper">
                <div class="form-header">
                    <div class="logo-box" id="logo-container">
                        <img src="uploads/img/company/main_logo.png" alt="Main Logo">
                    </div>
                    <h3 style="font-weight: 700; color: #1e293b;">Create Account</h3>
                    <p style="color: #64748b; font-size: 0.9rem;">Please select your organization below</p>
                </div>

                <form id="registerForm" action="../portal.intralogyc/register/submit_register_form.php" method="POST">
                    
                    <div class="custom-select-wrapper">
                        <label>ORGANIZATION</label>
                        <?php $result = mysqli_query($link, "SELECT * FROM company"); ?>
                        <select class="styled-select" id="c_id" name="c_id" onchange="updateLogo()" required>
                            <option value="" selected disabled>Choose your company...</option>
                            <?php while($row = mysqli_fetch_array($result)):;?>
                                <option value="<?php echo $row['c_id'];?>"><?php echo $row['c_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <button type="submit" name="submit_form_signup" class="btn-submit">
                        Get Started <i class="fas fa-arrow-right ml-2"></i>
                    </button>

                    <a href="login_nosaml" class="login-link">
                        Already a member? <strong>Login</strong>
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateLogo() {
            const select = document.getElementById('c_id');
            const logoContainer = document.getElementById('logo-container');
            
            // Modern fade out
            logoContainer.style.opacity = '0';
            logoContainer.style.transform = 'scale(0.95)';
            
            setTimeout(() => {
                if(select.value == "1") {
                    logoContainer.innerHTML = '<img src="uploads/img/company/fronix_logo.png" alt="Fronix">';
                } else if(select.value == "2"){
                    logoContainer.innerHTML = '<img src="uploads/img/company/intralogyc_logo.png" alt="Intralogyc">';
                }else{
                    logoContainer.innerHTML = '<img src="uploads/img/company/1st_mical_logo.jpg" alt="1stmical">';
                }
                // Modern fade in
                logoContainer.style.opacity = '1';
                logoContainer.style.transform = 'scale(1)';
            }, 250);
        }
    </script>
</body>
</html>