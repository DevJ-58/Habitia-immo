<?php
// Determine current page for active link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-sidebar">
    <div class="sidebar-logo">
        <img src="../site_officiel/assets/habitia.PNG" alt="Habitia" class="sidebar-logo-img" />
        <span class="logo-text">Habitia</span>
        <span class="admin-badge">Admin</span>
    </div>
    
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/>
            </svg>
            Tableau de bord
        </a>
        <a href="biens.php" class="<?php echo ($current_page === 'biens.php') ? 'active' : ''; ?>">
            <svg viewBox="0 0 24 24">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            Biens
        </a>
        <a href="commentaires.php" class="<?php echo ($current_page === 'commentaires.php') ? 'active' : ''; ?>">
            <svg viewBox="0 0 24 24">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            Commentaires
        </a>
        <a href="messages.php" class="<?php echo ($current_page === 'messages.php') ? 'active' : ''; ?>">
            <svg viewBox="0 0 24 24">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M2 6l10 7 10-7"/>
            </svg>
            Messages
        </a>
        <a href="reservations.php" class="<?php echo ($current_page === 'reservations.php') ? 'active' : ''; ?>">
            <svg viewBox="0 0 24 24">
                <path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/>
                <path d="M7 9h10M7 13h10M7 17h4" stroke="#fff" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Reservations
        </a>
        <a href="compte.php" class="<?php echo ($current_page === 'compte.php') ? 'active' : ''; ?>">
            <svg viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            Mon compte
        </a>
    </nav>
    
    <div class="sidebar-bottom">
        <!-- Logout moved to topbar; sidebar entry intentionally removed to avoid duplication -->
    </div>
</div>

<div class="sidebar-overlay"></div>
