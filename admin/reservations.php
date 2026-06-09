<?php
require_once(__DIR__ . '/../connexion.php');
require_once(__DIR__ . '/includes/auth_check.php');

$pageTitle = 'Réservations visites';
$feedbackMessage = '';
$feedbackType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reservation_id'], $_POST['statut'])) {
    $reservationId = (int) $_POST['reservation_id'];
    $statut = $_POST['statut'];
    $allowed = ['en_attente', 'confirmee', 'annulee'];

    if ($reservationId > 0 && in_array($statut, $allowed, true)) {
        try {
            $update = $pdo->prepare('UPDATE reservation_visite SET statut = :statut WHERE id = :id');
            $update->execute([':statut' => $statut, ':id' => $reservationId]);
            $feedbackMessage = 'Le statut de la réservation a été mis à jour.';
            $feedbackType = 'success';
        } catch (PDOException $e) {
            $feedbackMessage = 'Impossible de mettre à jour la réservation.';
            $feedbackType = 'error';
        }
    }
}

try {
    $stmt = $pdo->query('SELECT r.*, b.titre AS bien_titre FROM reservation_visite r JOIN bien b ON r.bien_id = b.id ORDER BY r.date_creation DESC');
    $reservations = $stmt->fetchAll();
} catch (PDOException $e) {
    $reservations = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations - Administration Habitia</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png">
</head>
<body>
    <div class="admin-wrapper">
        <?php require_once(__DIR__ . '/includes/sidebar.php'); ?>
        <div class="admin-main">
            <?php require_once(__DIR__ . '/includes/topbar.php'); ?>
            <div class="admin-content">
                <div class="page-header">
                    <h2>Réservations de visite</h2>
                    <p>Gérez toutes les demandes de visites et mettez à jour leur statut.</p>
                </div>

                <?php if ($feedbackMessage): ?>
                    <div class="admin-alert <?php echo $feedbackType === 'success' ? 'success' : 'error'; ?>">
                        <?php echo htmlspecialchars($feedbackMessage); ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($reservations)): ?>
                    <div class="glass-card" style="padding: 2rem; text-align: center;">
                        <p style="color: var(--gris-soft);">Aucune réservation enregistrée pour le moment.</p>
                    </div>
                <?php else: ?>
                    <div class="table-wrapper glass-card">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Bien</th>
                                    <th>Client</th>
                                    <th>Contact</th>
                                    <th>Date visite</th>
                                    <th>Statut</th>
                                    <th>Créé le</th>
                                    <th>Message</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reservations as $reservation): ?>
                                    <tr>
                                        <td><?php echo (int) $reservation['id']; ?></td>
                                        <td><?php echo htmlspecialchars($reservation['bien_titre']); ?></td>
                                        <td><?php echo htmlspecialchars($reservation['nom']); ?></td>
                                        <td>
                                            <div><?php echo htmlspecialchars($reservation['email']); ?></div>
                                            <div><?php echo htmlspecialchars($reservation['telephone']); ?></div>
                                        </td>
                                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($reservation['date_visite']))); ?></td>
                                        <td><span class="badge <?php echo htmlspecialchars($reservation['statut']); ?>"><?php echo ucfirst(str_replace('_', ' ', $reservation['statut'])); ?></span></td>
                                        <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($reservation['date_creation']))); ?></td>
                                        <td><?php echo nl2br(htmlspecialchars($reservation['message'])); ?></td>
                                        <td>
                                            <form method="POST" action="reservations.php" class="action-form">
                                                <input type="hidden" name="reservation_id" value="<?php echo (int) $reservation['id']; ?>">
                                                <select name="statut" class="status-select">
                                                    <option value="en_attente" <?php echo $reservation['statut'] === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                                    <option value="confirmee" <?php echo $reservation['statut'] === 'confirmee' ? 'selected' : ''; ?>>Confirmée</option>
                                                    <option value="annulee" <?php echo $reservation['statut'] === 'annulee' ? 'selected' : ''; ?>>Annulée</option>
                                                </select>
                                                <button type="submit" class="btn btn-secondary">Mettre à jour</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="assets/js/admin.js"></script>
</body>
</html>
