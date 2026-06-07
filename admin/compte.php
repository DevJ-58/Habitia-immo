<?php
require_once(__DIR__ . '/../connexion.php');
require_once(__DIR__ . '/includes/auth_check.php');

$pageTitle = 'Mon compte';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once(__DIR__ . '/includes/actions/action_compte.php');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte - Administration Habitia</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png">
</head>
<body>
    <div class="admin-wrapper">
        <?php require_once(__DIR__ . '/includes/sidebar.php'); ?>
        
        <div class="admin-main">
            <?php require_once(__DIR__ . '/includes/topbar.php'); ?>
            
            <div class="admin-content">
                <div class="form-card glass-card">
                    <h2 style="font-size: 1.1rem; font-weight: 700; color: var(--marron-profond); margin-bottom: 1.5rem;">Paramètres du compte</h2>
                    
                    <?php if ($error): ?>
                        <div class="form-feedback error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="form-feedback success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" value="<?php echo htmlspecialchars($_SESSION['admin_email']); ?>" readonly style="background: rgba(232, 213, 183, 0.3); cursor: not-allowed;">
                        </div>
                        
                        <hr style="border: none; border-top: 1px solid var(--glass-border); margin: 2rem 0;">
                        
                        <h3 style="font-size: 0.95rem; font-weight: 700; color: var(--marron-profond); margin-bottom: 1rem;">Modifier le mot de passe</h3>
                        
                        <div class="form-group">
                            <label for="nouveau_mdp">Nouveau mot de passe</label>
                            <input type="password" id="nouveau_mdp" name="nouveau_mdp" placeholder="Minimum 8 caractères" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmer_mdp">Confirmer le mot de passe</label>
                            <input type="password" id="confirmer_mdp" name="confirmer_mdp" placeholder="Répétez le mot de passe" required>
                        </div>
                        
                        <button type="submit" class="btn primary">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
