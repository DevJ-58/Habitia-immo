<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Administration';
}
?>
<div class="admin-topbar">
    <div class="topbar-left">
        <button class="admin-hamburger" id="admin-hamburger">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <h1 class="page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
    </div>
    <div class="topbar-right">
        <span><?php echo htmlspecialchars($_SESSION['admin_email'] ?? 'Admin'); ?></span>
        <a href="logout.php" class="logout-link" id="logout-link" title="Déconnexion">
            <svg class="logout-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M16 17l5-5-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="logout-text">Déconnexion</span>
        </a>
    </div>
</div>
