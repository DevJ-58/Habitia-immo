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
      * { box-sizing: border-box; margin: 0; padding: 0; }

      body {
        min-height: 100vh;
        width: 100%;
        font-family: 'Inter', sans-serif;
        overflow: hidden;
        position: relative;
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        align-items: center;
      }

      /* ── Fond plein écran ── */
      .login-bg {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: 0;
      }

      .login-bg-overlay {
        position: fixed;
        inset: 0;
        background: linear-gradient(
          105deg,
          rgba(30, 14, 4, 0.72) 0%,
          rgba(107, 66, 38, 0.45) 40%,
          rgba(30, 14, 4, 0.68) 100%
        );
        z-index: 1;
      }

      /* ── Colonne gauche : infos agence ── */
      .login-col-left {
        position: relative;
        z-index: 2;
        padding: 3rem 2rem 3rem 3.5rem;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        height: 100vh;
      }

      .login-left-tag {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--marron-clair);
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin-bottom: 1rem;
      }
      .login-left-tag::before {
        content: '';
        width: 22px;
        height: 1.5px;
        background: var(--marron-clair);
        display: block;
      }

      .login-left-title {
        font-size: clamp(1.8rem, 2.8vw, 2.8rem);
        font-weight: 900;
        color: #fff;
        line-height: 1.08;
        margin-bottom: 1rem;
      }
      .login-left-title em {
        font-style: normal;
        color: var(--marron-clair);
      }

      .login-left-desc {
        font-size: 0.85rem;
        color: rgba(255,255,255,0.6);
        line-height: 1.7;
        max-width: 280px;
        margin-bottom: 2rem;
      }

      .login-left-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 99px;
        padding: 0.45rem 1.1rem;
        font-size: 0.73rem;
        font-weight: 600;
        color: rgba(255,255,255,0.75);
        width: fit-content;
        margin-bottom: 4rem;
      }
      .login-left-badge .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #4CAF50;
        animation: pulse-dot 2s infinite;
        flex-shrink: 0;
      }
      @keyframes pulse-dot {
        0%,100%{opacity:1} 50%{opacity:0.3}
      }

      /* ── Colonne centre : formulaire flottant ── */
      .login-col-center {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100vh;
        padding: 2rem;
      }

      .login-form-wrap {
        width: 100%;
        max-width: 340px;
        display: flex;
        flex-direction: column;
        align-items: center;
      }

      .login-logo-float {
        height: 48px;
        width: auto;
        display: block;
        margin-bottom: 0.5rem;
        filter: drop-shadow(0 2px 8px rgba(0,0,0,0.35));
      }

      .login-brand-label {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--marron-clair);
        margin-bottom: 2rem;
      }

      .login-greeting {
        font-size: 2rem;
        font-weight: 900;
        color: #fff;
        text-align: center;
        margin-bottom: 0.35rem;
        text-shadow: 0 2px 16px rgba(0,0,0,0.4);
      }

      .login-sub {
        font-size: 0.83rem;
        color: rgba(255,255,255,0.6);
        text-align: center;
        margin-bottom: 2rem;
      }

      /* Feedback erreur */
      .form-feedback.error {
        width: 100%;
        background: rgba(211,47,47,0.15);
        color: #ffcdd2;
        border: 1px solid rgba(211,47,47,0.3);
        border-radius: 8px;
        padding: 0.65rem 1rem;
        font-size: 0.83rem;
        margin-bottom: 1rem;
        display: block;
      }

      /* Inputs flottants */
      .login-field {
        width: 100%;
        margin-bottom: 1rem;
      }

      .login-field label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.55);
        margin-bottom: 0.4rem;
      }

      .login-field input {
        width: 100%;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 10px;
        padding: 0.9rem 1.1rem;
        font-size: 0.93rem;
        font-family: 'Inter', sans-serif;
        color: #fff;
        outline: none;
        transition: all 0.2s;
      }

      .login-field input::placeholder {
        color: rgba(255,255,255,0.3);
      }

      .login-field input:focus {
        border-color: var(--marron-clair);
        background: rgba(255,255,255,0.13);
        box-shadow: 0 0 0 3px rgba(196,154,108,0.18);
      }

      .login-submit {
        width: 100%;
        padding: 0.95rem;
        background: var(--marron-profond);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-size: 0.93rem;
        font-weight: 700;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 0.5rem;
        letter-spacing: 0.02em;
      }
      .login-submit:hover {
        background: var(--marron-moyen);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(107,66,38,0.45);
      }

      .login-back-link {
        margin-top: 1.5rem;
        font-size: 0.78rem;
        color: rgba(255,255,255,0.4);
        text-decoration: none;
        transition: color 0.2s;
        text-align: center;
      }
      .login-back-link:hover { color: rgba(255,255,255,0.75); }

      /* ── Colonne droite : décorations abstraites ── */
      .login-col-right {
        position: relative;
        z-index: 2;
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-end;
        padding: 2rem 3rem 2rem 1rem;
        gap: 1.25rem;
      }

      /* Ligne décorative verticale */
      .deco-vline {
        position: absolute;
        left: 0;
        top: 15%;
        bottom: 15%;
        width: 1px;
        background: linear-gradient(
          to bottom,
          transparent,
          rgba(196,154,108,0.35) 30%,
          rgba(196,154,108,0.35) 70%,
          transparent
        );
      }

      /* Cartes abstraites flottantes */
      .deco-card {
        width: 200px;
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 14px;
        padding: 1rem 1.25rem;
      }

      .deco-card-label {
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: var(--marron-clair);
        margin-bottom: 0.4rem;
      }

      .deco-card-value {
        font-size: 1.5rem;
        font-weight: 900;
        color: #fff;
        line-height: 1;
        margin-bottom: 0.2rem;
      }

      .deco-card-sub {
        font-size: 0.72rem;
        color: rgba(255,255,255,0.45);
      }

      .deco-card-bar {
        margin-top: 0.75rem;
        height: 3px;
        border-radius: 99px;
        background: rgba(255,255,255,0.1);
        overflow: hidden;
      }
      .deco-card-bar-fill {
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(to right, var(--marron-clair), var(--marron-pale));
      }

      /* Petit pill statut */
      .deco-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: rgba(255,255,255,0.07);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 99px;
        padding: 0.45rem 1rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: rgba(255,255,255,0.65);
        width: fit-content;
      }
      .deco-pill .dot-green {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: #4CAF50;
        flex-shrink: 0;
      }
      .deco-pill .dot-amber {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: #FFC107;
        flex-shrink: 0;
      }

      /* Numéro géant décoratif */
      .deco-bignum {
        font-size: 7rem;
        font-weight: 900;
        color: rgba(255,255,255,0.04);
        line-height: 1;
        user-select: none;
        pointer-events: none;
        letter-spacing: -0.04em;
        position: absolute;
        bottom: 2rem;
        right: 2.5rem;
      }

      /* Responsive */
      @media (max-width: 960px) {
        body {
          grid-template-columns: 1fr;
          overflow: auto;
        }
        .login-col-left,
        .login-col-right { display: none; }
        .login-col-center {
          min-height: 100vh;
          padding: 2rem 1.5rem;
        }
      }
    </style>
</head>
<body>

  <!-- Fond image plein écran -->
  <img src="assets/log.jpg" alt="" class="login-bg" />
  <div class="login-bg-overlay"></div>

  <!-- Colonne gauche -->
  <div class="login-col-left">
    <p class="login-left-tag">Espace administration</p>
    <h2 class="login-left-title">
      Gérez vos biens<br>
      en toute <em>sérénité</em>
    </h2>
    <p class="login-left-desc">
      Tableau de bord centralisé pour piloter votre catalogue,
      suivre les demandes clients et administrer votre agence.
    </p>
    <div class="login-left-badge">
      <span class="dot"></span>
      Habitia Immobilier · Yamoussoukro
    </div>
  </div>

  <!-- Colonne centre : formulaire flottant -->
  <div class="login-col-center">
    <div class="login-form-wrap">

      <img src="../site_officiel/assets/habitia.PNG"
           alt="Habitia" class="login-logo-float" />
      <span class="login-brand-label">Administration</span>

      <h1 class="login-greeting">Bon retour </h1>
      <p class="login-sub">Connectez-vous pour accéder au tableau de bord.</p>

      <form method="POST" style="width:100%;">
        <?php if ($error): ?>
          <div class="form-feedback error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="login-field">
          <label for="email">Adresse email</label>
          <input type="email" id="email" name="email"
                 placeholder="votre@email.com" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
        </div>

        <div class="login-field">
          <label for="password">Mot de passe</label>
          <input type="password" id="password" name="password"
                 placeholder="••••••••" required />
        </div>

        <button type="submit" class="login-submit">
          Se connecter →
        </button>
      </form>

      <a href="../site_officiel/index.php" class="login-back-link">
        ← Retour au site public
      </a>

    </div>
  </div>

  <!-- Colonne droite : éléments abstraits -->
  <div class="login-col-right">
    <div class="deco-vline"></div>

    <div class="deco-card">
      <div class="deco-card-label">Biens actifs</div>
      <div class="deco-card-value">120+</div>
      <div class="deco-card-sub">Dans le catalogue</div>
      <div class="deco-card-bar">
        <div class="deco-card-bar-fill" style="width:82%"></div>
      </div>
    </div>

    <div class="deco-pill">
      <span class="dot-green"></span>
      Plateforme opérationnelle
    </div>

    <div class="deco-card">
      <div class="deco-card-label">Satisfaction client</div>
      <div class="deco-card-value">98%</div>
      <div class="deco-card-sub">Sur 350+ clients</div>
      <div class="deco-card-bar">
        <div class="deco-card-bar-fill" style="width:98%"></div>
      </div>
    </div>

    <div class="deco-pill">
      <span class="dot-amber"></span>
      Nouvelles demandes en attente
    </div>

    <div class="deco-card">
      <div class="deco-card-label">Expérience</div>
      <div class="deco-card-value">8 ans</div>
      <div class="deco-card-sub">Au service de l'immobilier</div>
      <div class="deco-card-bar">
        <div class="deco-card-bar-fill" style="width:65%"></div>
      </div>
    </div>

    <div class="deco-bignum" aria-hidden="true">H</div>
  </div>

</body>
</html>
