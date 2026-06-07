<?php
require_once(__DIR__ . '/../connexion.php');
require_once(__DIR__ . '/includes/auth_check.php');

$pageTitle = 'Messages reçus';

try {
    // Get all messages and mark non_lu as lu
    $stmt = $pdo->query('
        SELECT id, nom_expediteur, email_expediteur, message, date_envoi, statut
        FROM message_contact
        ORDER BY date_envoi DESC
    ');
    $messages = $stmt->fetchAll();
    
    // Mark all non_lu as lu
    $pdo->query('UPDATE message_contact SET statut = "lu" WHERE statut = "non_lu"');
    
} catch (PDOException $e) {
    $messages = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Administration Habitia</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png">
</head>
<body>
    <div class="admin-wrapper">
        <?php require_once(__DIR__ . '/includes/sidebar.php'); ?>
        
        <div class="admin-main">
            <?php require_once(__DIR__ . '/includes/topbar.php'); ?>
            
            <div class="admin-content">
                <div class="message-cards">
                    <?php if (count($messages) === 0): ?>
                        <div class="glass-card" style="padding: 2rem; text-align: center;">
                            <p style="color: var(--gris-soft);">Aucun message reçu.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="message-card glass-card">
                                <div class="message-header">
                                    <div class="message-sender">
                                        <div class="message-sender-name"><?php echo htmlspecialchars($msg['nom_expediteur']); ?></div>
                                        <a href="mailto:<?php echo htmlspecialchars($msg['email_expediteur']); ?>" class="message-sender-email"><?php echo htmlspecialchars($msg['email_expediteur']); ?></a>
                                    </div>
                                    <div style="display: flex; gap: 1rem; align-items: center;">
                                        <div class="message-date"><?php echo date('d/m/Y H:i', strtotime($msg['date_envoi'])); ?></div>
                                        <span class="badge <?php echo $msg['statut']; ?>"><?php echo ucfirst(str_replace('_', ' ', $msg['statut'])); ?></span>
                                    </div>
                                </div>
                                <div class="message-content"><?php echo htmlspecialchars($msg['message']); ?></div>
                                <div class="message-footer">
                                    <form method="POST" action="includes/actions/action_message.php" style="margin: 0;">
                                        <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                        <input type="hidden" name="action" value="supprimer">
                                        <button type="submit" class="btn-action supprimer" data-confirm="Supprimer ce message ?" aria-label="Supprimer le message" title="Supprimer">
                                            <svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><polyline points="3 6 5 6 21 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
