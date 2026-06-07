<?php
require_once(__DIR__ . '/../connexion.php');

session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $email = trim($email);
    
    if (empty($email) || empty($password)) {
        $error = 'Email et mot de passe requis.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id, email, mot_de_passe FROM administrateur WHERE email = :email');
            $stmt->execute([':email' => $email]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['mot_de_passe'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Email ou mot de passe incorrect.';
            }
        } catch (PDOException $e) {
            $error = 'Erreur de connexion.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Administration Habitia</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png">
    <style>
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1rem;
        }
        
        .login-card {
            width: 100%;
            max-width: 420px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-header svg {
            width: 48px;
            height: 48px;
            margin-bottom: 1rem;
            fill: var(--marron-profond);
        }
        
        .login-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--marron-profond);
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            font-size: 0.9rem;
            color: var(--gris-soft);
        }
        
        .login-form {
            padding: 2rem;
        }
        
        @media (max-width: 480px) {
            .login-form {
                padding: 1.5rem;
            }
            
            .login-card {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card glass-card">
            <div class="login-header">
                    <img src="../site_officiel/assets/habitia.PNG" alt="Habitia" class="login-logo" />
            </div>
            
            <form method="POST" class="login-form">
                <?php if ($error): ?>
                    <div class="form-feedback error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn primary" style="width: 100%; justify-content: center;">
                    Se connecter
                </button>
            </form>
        </div>
    </div>
</body>
</html>
