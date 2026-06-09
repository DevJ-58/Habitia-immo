<?php
require_once(__DIR__ . '/../connexion.php');
require_once(__DIR__ . '/includes/auth_check.php');

$pageTitle = 'Mon compte';
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once(__DIR__ . '/includes/actions/action_compte.php');
}

// Date de création du compte admin
$stmt = $pdo->prepare('SELECT date_creation FROM administrateur WHERE id = ?');
$stmt->execute([$_SESSION['admin_id']]);
$row          = $stmt->fetch();
$dateCreation = $row ? date('d/m/Y', strtotime($row['date_creation'])) : '—';
$emailInitial = strtoupper(substr($_SESSION['admin_email'], 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte — Administration Habitia</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png">
    <style>
        /* ── Styles propres à cette page uniquement ── */
        .compte-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 1.5rem;
            align-items: start;
            max-width: 820px;
        }
        .profil-card { border-radius: 20px; overflow: hidden; padding: 0; }
        .profil-top {
            background: linear-gradient(145deg, var(--marron-profond), var(--marron-moyen));
            padding: 2rem 1.5rem 3rem;
            text-align: center;
            position: relative;
        }
        .profil-top::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0; right: 0;
            height: 28px;
            background: rgba(255,255,255,0.55);
            clip-path: ellipse(55% 100% at 50% 100%);
        }
        .profil-avatar {
            width: 74px; height: 74px; border-radius: 50%;
            background: rgba(255,255,255,0.18);
            border: 3px solid rgba(255,255,255,0.35);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.9rem; font-weight: 800; color: #fff;
            margin: 0 auto 0.85rem;
            box-shadow: 0 8px 22px rgba(0,0,0,0.18);
        }
        .profil-email { font-size: 0.8rem; font-weight: 700; color: #fff; word-break: break-all; }
        .profil-badge {
            display: inline-block; margin-top: 6px;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.3);
            color: rgba(255,255,255,0.9);
            font-size: 0.62rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 2px 12px; border-radius: 20px;
        }
        .profil-bottom { padding: 1.25rem; }
        .profil-row {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 0;
            border-bottom: 1px solid rgba(196,154,108,0.15);
        }
        .profil-row:last-child { border-bottom: none; }
        .profil-row-icon {
            width: 30px; height: 30px; border-radius: 8px;
            background: var(--marron-pale);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .profil-row-icon svg { width: 14px; height: 14px; fill: var(--marron-profond); }
        .profil-row-lbl {
            font-size: 0.63rem; color: var(--gris-soft); font-weight: 600;
            letter-spacing: 0.05em; text-transform: uppercase; display: block;
        }
        .profil-row-val {
            font-size: 0.8rem; color: var(--marron-profond); font-weight: 600;
            word-break: break-all; display: block;
        }
        .mdp-section { border-radius: 20px; padding: 2rem; }
        .mdp-header { display: flex; align-items: center; gap: 12px; margin-bottom: 1.75rem; }
        .mdp-header-icon {
            width: 44px; height: 44px; border-radius: 12px;
            background: linear-gradient(135deg, var(--marron-profond), var(--marron-moyen));
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .mdp-header-icon svg { width: 20px; height: 20px; fill: #fff; }
        .mdp-header h2 { font-size: 1rem; font-weight: 800; color: var(--marron-profond); margin: 0; }
        .mdp-header p  { font-size: 0.78rem; color: var(--gris-soft); margin-top: 2px; }
        .input-toggle { position: relative; }
        .input-toggle input { padding-right: 3rem; }
        .toggle-eye {
            position: absolute; right: 11px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--gris-soft); padding: 4px;
            display: flex; align-items: center; transition: color 0.2s;
        }
        .toggle-eye:hover { color: var(--marron-profond); }
        .toggle-eye svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 2; }
        .strength-track {
            height: 4px; background: rgba(196,154,108,0.18);
            border-radius: 2px; overflow: hidden; margin-top: 6px;
        }
        .strength-fill { height: 100%; width: 0; border-radius: 2px; transition: width 0.3s, background 0.3s; }
        .mini-label { font-size: 0.7rem; font-weight: 600; margin-top: 4px; display: block; min-height: 15px; }
        .btn-save {
            width: 100%; justify-content: center;
            background: linear-gradient(135deg, var(--marron-profond), var(--marron-moyen));
            color: #fff; padding: 0.95rem; border-radius: 12px;
            font-size: 0.95rem; font-weight: 700;
            box-shadow: 0 6px 18px rgba(107,66,38,0.28);
            margin-top: 0.5rem; transition: all 0.22s;
            border: none; cursor: pointer; font-family: 'Inter', sans-serif;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-save:hover { box-shadow: 0 8px 26px rgba(107,66,38,0.38); transform: translateY(-2px); }
        .btn-save svg  { width: 16px; height: 16px; stroke: #fff; fill: none; stroke-width: 2.5; }
        @media (max-width: 780px) {
            .compte-layout { grid-template-columns: 1fr; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php require_once(__DIR__ . '/includes/sidebar.php'); ?>

        <div class="admin-main">
            <?php require_once(__DIR__ . '/includes/topbar.php'); ?>

            <div class="admin-content">

                <div style="margin-bottom:1.75rem">
                    <h1 style="font-size:1.35rem;font-weight:800;color:var(--marron-profond);margin-bottom:3px">Mon compte</h1>
                    <p style="font-size:0.85rem;color:var(--gris-soft)">Gérez vos informations et votre mot de passe.</p>
                </div>

                <div class="compte-layout">

                    <!-- Carte profil -->
                    <div class="glass-card profil-card">
                        <div class="profil-top">
                            <div class="profil-avatar"><?php echo $emailInitial; ?></div>
                            <div class="profil-email"><?php echo htmlspecialchars($_SESSION['admin_email']); ?></div>
                            <span class="profil-badge">Administrateur</span>
                        </div>
                        <div class="profil-bottom">
                            <div class="profil-row">
                                <div class="profil-row-icon">
                                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"/></svg>
                                </div>
                                <div>
                                    <span class="profil-row-lbl">Identifiant</span>
                                    <span class="profil-row-val"><?php echo htmlspecialchars(explode('@', $_SESSION['admin_email'])[0]); ?></span>
                                </div>
                            </div>
                            <div class="profil-row">
                                <div class="profil-row-icon">
                                    <svg viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="profil-row-lbl">Email</span>
                                    <span class="profil-row-val"><?php echo htmlspecialchars($_SESSION['admin_email']); ?></span>
                                </div>
                            </div>
                            <div class="profil-row">
                                <div class="profil-row-icon">
                                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                </div>
                                <div>
                                    <span class="profil-row-lbl">Créé le</span>
                                    <span class="profil-row-val"><?php echo $dateCreation; ?></span>
                                </div>
                            </div>
                            <div class="profil-row">
                                <div class="profil-row-icon">
                                    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                </div>
                                <div>
                                    <span class="profil-row-lbl">Niveau d'accès</span>
                                    <span class="profil-row-val" style="color:#16a34a">Accès complet</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Carte mot de passe -->
                    <div class="glass-card mdp-section">
                        <div class="mdp-header">
                            <div class="mdp-header-icon">
                                <svg viewBox="0 0 24 24"><path d="M19 11H5a2 2 0 00-2 2v7a2 2 0 002 2h14a2 2 0 002-2v-7a2 2 0 00-2-2zM7 11V7a5 5 0 0110 0v4"/></svg>
                            </div>
                            <div>
                                <h2>Modifier le mot de passe</h2>
                                <p>Minimum 8 caractères recommandé.</p>
                            </div>
                        </div>

                        <?php if ($error): ?>
                            <div class="form-feedback error"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="form-feedback success"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>

                        <form method="POST" autocomplete="off">
                            <div class="form-group">
                                <label for="nouveau_mdp">Nouveau mot de passe</label>
                                <div class="input-toggle">
                                    <input type="password" id="nouveau_mdp" name="nouveau_mdp"
                                           placeholder="Minimum 8 caractères" required autocomplete="new-password">
                                    <button type="button" class="toggle-eye" data-target="nouveau_mdp">
                                        <svg class="ico-open"   viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg class="ico-closed" viewBox="0 0 24 24" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                    </button>
                                </div>
                                <div class="strength-track"><div class="strength-fill" id="sf"></div></div>
                                <span class="mini-label" id="sl"></span>
                            </div>

                            <div class="form-group">
                                <label for="confirmer_mdp">Confirmer le mot de passe</label>
                                <div class="input-toggle">
                                    <input type="password" id="confirmer_mdp" name="confirmer_mdp"
                                           placeholder="Répétez le mot de passe" required autocomplete="new-password">
                                    <button type="button" class="toggle-eye" data-target="confirmer_mdp">
                                        <svg class="ico-open"   viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg class="ico-closed" viewBox="0 0 24 24" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                    </button>
                                </div>
                                <span class="mini-label" id="ml"></span>
                            </div>

                            <button type="submit" class="btn-save">
                                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                Mettre à jour
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/admin.js"></script>
    <script>
    (function(){
      document.querySelectorAll('.toggle-eye').forEach(function(btn){
        btn.addEventListener('click',function(){
          var inp=document.getElementById(this.dataset.target);
          var o=this.querySelector('.ico-open'),c=this.querySelector('.ico-closed');
          if(inp.type==='password'){inp.type='text';o.style.display='none';c.style.display='';}
          else{inp.type='password';o.style.display='';c.style.display='none';}
        });
      });
      var i1=document.getElementById('nouveau_mdp'),
          i2=document.getElementById('confirmer_mdp'),
          sf=document.getElementById('sf'),
          sl=document.getElementById('sl'),
          ml=document.getElementById('ml');
      function score(v){var s=0;if(v.length>=8)s++;if(v.length>=12)s++;if(/[A-Z]/.test(v))s++;if(/[0-9]/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;return s;}
      i1.addEventListener('input',function(){
        var v=this.value;if(!v){sf.style.width='0';sl.textContent='';return;}
        var s=score(v),c=['#ef4444','#f97316','#eab308','#22c55e','#16a34a'],l=['Très faible','Faible','Moyen','Fort','Très fort'];
        sf.style.width=Math.min(100,s*20)+'%';sf.style.background=c[Math.min(s-1,4)];
        sl.style.color=c[Math.min(s-1,4)];sl.textContent=l[Math.min(s-1,4)];chk();
      });
      i2.addEventListener('input',chk);
      function chk(){if(!i2.value){ml.textContent='';return;}
        if(i1.value===i2.value){ml.textContent='✓ Correspondent';ml.style.color='#16a34a';}
        else{ml.textContent='✗ Ne correspondent pas';ml.style.color='#ef4444';}}
    })();
    </script>
</body>
</html>
