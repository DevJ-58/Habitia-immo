<?php
// site_officiel/index.php
require_once __DIR__ . '/includes/init.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Habitia Immobilier — Votre partenaire de confiance pour l'achat, la vente et la location de biens immobiliers." />
  <title>Habitia Immobilier — Trouvez votre bien idéal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="icon" href="assets/habitia.PNG" type="image/png" />
</head>
<body>

<!-- ══════════════════════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════════════════════ -->
<nav id="navbar">
  <div class="container nav-inner">

    <a href="#" class="nav-logo">
      <img src="assets/habitia.PNG" alt="Habitia Immobilier" class="nav-brand-logo" />
      <span class="nav-brand-text">Habitia Immobilier</span>
    </a>

    <ul class="nav-links">
      <li><a href="#services">Services</a></li>
      <li><a href="#a-propos">À propos</a></li>
      <li><a href="#chiffres">Chiffres</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>

    <a href="../catalogue/index.php" class="btn btn-primary nav-cta">
      Voir les biens
    </a>

    <div class="nav-hamburger" id="hamburger" aria-label="Menu" role="button" tabindex="0">
      <span></span><span></span><span></span>
    </div>

  </div>
</nav>

<!-- Menu mobile -->
<div class="nav-mobile" id="nav-mobile">
  <span class="nav-mobile-close" id="nav-mobile-close">✕</span>
  <a href="#services">Services</a>
  <a href="#a-propos">À propos</a>
  <a href="#chiffres">Chiffres</a>
  <a href="#contact">Contact</a>
  <a href="../catalogue/index.php" class="btn btn-primary">Voir les biens</a>
</div>


<!-- ══════════════════════════════════════════════════════════
     HERO
══════════════════════════════════════════════════════════ -->
<section id="hero">
  <div class="container">
    <div class="hero-inner">

      <!-- Texte -->
      <div class="hero-texte">
        <p class="hero-tag">Agence immobilière de confiance</p>

        <h1 class="hero-title">
          Trouvez<br>
          la maison<br>
          de vos <em>rêves</em>
        </h1>

        <p class="hero-desc">
          Habitia Immobilier vous accompagne dans chaque étape de votre projet.
          <a href="#catalogue-cta" style="color: var(--marron-moyen); font-weight:600;">Découvrez notre catalogue</a>
          de biens soigneusement sélectionnés.
        </p>

        <div class="hero-actions">
          <a href="../catalogue/index.php" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
              <path d="M4 6h16M4 10h16M4 14h10"/>
            </svg>
            Découvrir les biens
          </a>
          <a href="#contact" class="btn btn-outline">Nous contacter</a>
        </div>

        <div class="hero-stats">
          <div class="hero-stat-item">
            <strong><span data-count="120" data-suffix="+">0</span></strong>
            <span>Biens vendus</span>
          </div>
          <div class="hero-stat-item">
            <strong><span data-count="8" data-suffix=" ans">0</span></strong>
            <span>D'expérience</span>
          </div>
          <div class="hero-stat-item">
            <strong><span data-count="98" data-suffix="%">0</span></strong>
            <span>Clients satisfaits</span>
          </div>
        </div>
      </div>

      <div class="hero-center reveal">
        <div class="hero-center-wrap">
          <img src="assets/hero_img.jpg" alt="Villa prestige Habitia Immobilier" class="hero-center-img" />
          <div class="hero-center-badge">
            <span class="hero-center-badge-dot"></span>
            Prestige
          </div>
          <div class="hero-center-tag">Villa · Appartement · Terrain</div>
        </div>
      </div>

      <div class="hero-deco-right reveal">
        <div class="hdr-item" style="--r:-2deg; --dur:7s; --delay:0s;">
          <span class="hdr-label">Gamme de prix</span>
          <span class="hdr-price-value">15 M — 250 M</span>
          <span class="hdr-price-sub">FCFA · Selon le type de bien</span>
        </div>

        <div class="hdr-item" style="--r:2deg; --dur:6.8s; --delay:0.8s;">
          <span class="hdr-label">Localisation</span>
          <span class="hdr-pill">Yamoussoukro · Abidjan</span>
        </div>

        <div class="hdr-item" style="--r:-1.5deg; --dur:7.4s; --delay:1.6s;">
          <span class="hdr-label">Biens disponibles</span>
          <span class="hdr-price-value">Mis à jour en temps réel</span>
        </div>

        <div class="hdr-item" style="--r:1.5deg; --dur:8.2s; --delay:2.4s;">
          <span class="hdr-rating-stars">★★★★★</span>
          <span class="hdr-rating-val">4.9 / 5</span>
          <span class="hdr-rating-sub">98% clients satisfaits</span>
        </div>
      </div>

    </div>
  </div>
</section>


<section id="services">
  <div class="container">
    <span class="badge">Ce que nous faisons</span>
    <h2 class="section-titre reveal">Nos services</h2>
    <p class="section-sous-titre reveal">De la recherche à la remise des clés, nous gérons tout pour vous.</p>
  </div>

  <div class="sf-list">

    <!-- Strip 1 — titre à DROITE -->
    <div class="sf-strip sf-odd" data-sf="0">
      <div class="sf-header">
        <span class="sf-num">01</span>
        <h3 class="sf-title">Vente de biens</h3>
      </div>
      <div class="sf-body">
        <div class="sf-body-inner">
          <div class="sf-body-text">
            <div class="sf-body-divider"></div>
            <p>Maisons, terrains, appartements et villas : nous vous aidons à trouver le bien qui correspond parfaitement à vos attentes et à votre budget.</p>
          </div>
          <div class="sf-body-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M3 9.5L12 2l9 7.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Strip 2 — titre à GAUCHE -->
    <div class="sf-strip sf-even" data-sf="1">
      <div class="sf-header">
        <h3 class="sf-title">Gestion locative</h3>
        <span class="sf-num">02</span>
      </div>
      <div class="sf-body">
        <div class="sf-body-inner">
          <div class="sf-body-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
          </div>
          <div class="sf-body-text">
            <div class="sf-body-divider"></div>
            <p>Nous prenons en charge la gestion complète de vos biens en location : sélection des locataires, suivi des loyers et entretien du bien.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Strip 3 — titre à DROITE -->
    <div class="sf-strip sf-odd" data-sf="2">
      <div class="sf-header">
        <span class="sf-num">03</span>
        <h3 class="sf-title">Estimation immobilière</h3>
      </div>
      <div class="sf-body">
        <div class="sf-body-inner">
          <div class="sf-body-text">
            <div class="sf-body-divider"></div>
            <p>Une évaluation précise et professionnelle de votre bien, basée sur l'analyse du marché local et l'état général de la propriété.</p>
          </div>
          <div class="sf-body-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Strip 4 — titre à GAUCHE -->
    <div class="sf-strip sf-even" data-sf="3">
      <div class="sf-header">
        <h3 class="sf-title">Accompagnement personnalisé</h3>
        <span class="sf-num">04</span>
      </div>
      <div class="sf-body">
        <div class="sf-body-inner">
          <div class="sf-body-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
            </svg>
          </div>
          <div class="sf-body-text">
            <div class="sf-body-divider"></div>
            <p>Un conseiller dédié vous guide à chaque étape, de la première visite jusqu'à la signature, pour une transaction sereine et sécurisée.</p>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>



<!-- ══════════════════════════════════════════════════════════
     À PROPOS
══════════════════════════════════════════════════════════ -->
<section id="a-propos">
  <div class="apropos-layout">

    <!-- Colonne gauche : image + badge flottant -->
    <div class="apropos-left reveal">
      <div class="apropos-img-wrap">
        <img src="assets/who.jpg" alt="L'équipe Habitia Immobilier" class="apropos-img" />
        <!-- Badge flottant années expérience -->
        <div class="apropos-float-badge">
          <span class="apropos-float-num">8</span>
          <span class="apropos-float-text">ans<br>d'expertise</span>
        </div>
        <!-- Tag flottant bas -->
        <div class="apropos-float-tag">
          <span class="apropos-float-dot"></span>
          Yamoussoukro · Côte d'Ivoire
        </div>
      </div>
    </div>

    <!-- Colonne droite : texte éditorial -->
    <div class="apropos-right">

      <div class="apropos-eyebrow reveal">
        <span class="badge">Qui sommes-nous</span>
      </div>

      <h2 class="apropos-title reveal">
        Une agence<br>
        <em>humaine</em> &amp;<br>
        professionnelle
      </h2>

      <p class="apropos-intro reveal">
        Habitia Immobilier est née de la conviction que chaque personne mérite
        un accompagnement sincère dans son projet immobilier — de la recherche
        jusqu'à la remise des clés.
      </p>

      <!-- Points forts en grille 2x2 -->
      <div class="apropos-points reveal">
        <div class="apropos-point">
          <div class="apropos-point-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
              <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
            </svg>
          </div>
          <div>
            <strong>Équipe expérimentée</strong>
            <p>Conseillers disponibles et à l'écoute de chaque besoin.</p>
          </div>
        </div>
        <div class="apropos-point">
          <div class="apropos-point-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
              <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
          </div>
          <div>
            <strong>Catalogue vérifié</strong>
            <p>Biens référencés localement, mis à jour en temps réel.</p>
          </div>
        </div>
        <div class="apropos-point">
          <div class="apropos-point-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
          </div>
          <div>
            <strong>Transparence totale</strong>
            <p>Prix, conditions et démarches sans surprise.</p>
          </div>
        </div>
        <div class="apropos-point">
          <div class="apropos-point-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
              <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
              <path d="M22 4L12 14.01l-3-3"/>
            </svg>
          </div>
          <div>
            <strong>Suivi après-vente</strong>
            <p>Accompagnement jusqu'à votre installation complète.</p>
          </div>
        </div>
      </div>

      <div class="apropos-cta reveal">
        <a href="../catalogue/index.php" class="btn btn-primary">
          Découvrir nos biens →
        </a>
        <a href="#contact" class="btn btn-outline">
          Nous contacter
        </a>
      </div>

    </div>

  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     CHIFFRES CLÉS
══════════════════════════════════════════════════════════ -->
<section id="chiffres">
  <div class="chiffres-bg-overlay"></div>
  <div class="container">
    <div class="chiffres-header">
      <span class="badge chiffres-badge">En chiffres</span>
      <p class="chiffres-headline">Des résultats<br>qui parlent.</p>
    </div>
    <div class="chiffres-frise">

      <div class="chiffre-item reveal">
        <span class="chiffre-valeur">
          <span data-count="120" data-suffix="">0</span>
          <sup class="chiffre-sup">+</sup>
        </span>
        <div class="chiffre-meta">
          <span class="chiffre-label">Biens vendus</span>
          <span class="chiffre-sub">depuis 2016</span>
        </div>
      </div>

      <div class="chiffre-sep"></div>

      <div class="chiffre-item reveal">
        <span class="chiffre-valeur">
          <span data-count="8" data-suffix="">0</span>
          <sup class="chiffre-sup">ans</sup>
        </span>
        <div class="chiffre-meta">
          <span class="chiffre-label">D'expérience</span>
          <span class="chiffre-sub">sur le marché local</span>
        </div>
      </div>

      <div class="chiffre-sep"></div>

      <div class="chiffre-item reveal">
        <span class="chiffre-valeur">
          <span data-count="350" data-suffix="">0</span>
          <sup class="chiffre-sup">+</sup>
        </span>
        <div class="chiffre-meta">
          <span class="chiffre-label">Clients accompagnés</span>
          <span class="chiffre-sub">achat · vente · location</span>
        </div>
      </div>

      <div class="chiffre-sep"></div>

      <div class="chiffre-item reveal">
        <span class="chiffre-valeur">
          <span data-count="98" data-suffix="">0</span>
          <sup class="chiffre-sup">%</sup>
        </span>
        <div class="chiffre-meta">
          <span class="chiffre-label">Satisfaction client</span>
          <span class="chiffre-sub">évalué par nos clients</span>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     APERÇU BIENS
══════════════════════════════════════════════════════════ -->
<?php
$apercuStmt = $pdo->prepare(
    'SELECT bien.*, 
     (SELECT chemin_fichier FROM photo WHERE bien_id = bien.id ORDER BY ordre ASC LIMIT 1) AS photo_principale 
     FROM bien WHERE statut = "disponible" ORDER BY date_creation DESC LIMIT 10'
);
$apercuStmt->execute();
$apercuBiens = $apercuStmt->fetchAll();
?>

<section id="apercu-biens">
  <div class="container">
    <div class="apercu-header">
      <div>
        <span class="badge">Aperçu</span>
        <h2 class="section-titre">Quelques biens disponibles</h2>
        <p class="section-sous-titre">
          Survolez un bien pour en voir les détails. Cliquez pour accéder au catalogue complet.
        </p>
      </div>
      <a href="../catalogue/index.php" class="btn btn-outline apercu-header-btn">
        Voir tous les biens →
      </a>
    </div>
  </div>

  <?php if (!empty($apercuBiens)): ?>
  <div class="apercu-masonry" id="apercu-masonry">
    <?php foreach ($apercuBiens as $index => $bien): ?>
      <a href="../catalogue/index.php"
         class="apercu-masonry-item"
         data-index="<?= $index ?>">

        <?php if ($bien['photo_principale']): ?>
          <img
            src="../uploads/<?= htmlspecialchars($bien['photo_principale']) ?>"
            alt="<?= htmlspecialchars($bien['titre']) ?>"
            loading="lazy"
          />
        <?php else: ?>
          <div class="apercu-masonry-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" width="36" height="36">
              <path d="M3 9.5L12 2l9 7.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
            </svg>
          </div>
        <?php endif; ?>

        <div class="apercu-masonry-overlay">
          <div class="apercu-masonry-info">
            <div class="apercu-masonry-top">
              <span class="apercu-masonry-type"><?= htmlspecialchars($bien['type_bien']) ?></span>
              <span class="apercu-masonry-statut apercu-statut-<?= $bien['statut'] ?>">
                <?= ucfirst($bien['statut']) ?>
              </span>
            </div>
            <h3 class="apercu-masonry-titre"><?= htmlspecialchars($bien['titre']) ?></h3>
            <div class="apercu-masonry-bottom">
              <span class="apercu-masonry-loc">
                <svg viewBox="0 0 24 24" fill="currentColor" width="11" height="11">
                  <path d="M12 2C7.58 2 4 5.58 4 10c0 5.25 8 13 8 13s8-7.75 8-13c0-4.42-3.58-8-8-8zm0 11c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"/>
                </svg>
                <?= htmlspecialchars($bien['localisation']) ?>
              </span>
              <span class="apercu-masonry-prix">
                <?= number_format($bien['prix'], 0, ',', ' ') ?> FCFA
              </span>
            </div>
          </div>
        </div>

      </a>
    <?php endforeach; ?>
  </div>

  <div class="apercu-footer-cta">
    <a href="../catalogue/index.php" class="btn btn-primary">
      Explorer tout le catalogue →
    </a>
  </div>

  <?php else: ?>
  <div class="container">
    <p class="apercu-vide">Aucun bien disponible pour le moment.</p>
  </div>
  <?php endif; ?>
</section>


<!-- ══════════════════════════════════════════════════════════
     CTA CATALOGUE
══════════════════════════════════════════════════════════ -->
<section id="catalogue-cta" style="position:relative; overflow:hidden;">
  <div class="cta-bg-overlay"></div>
  <div class="container">
    <div class="cta-inner">
      <span class="badge">Notre catalogue</span>
      <h2 class="section-titre">Trouvez votre bien idéal</h2>
      <p class="section-sous-titre">
        Parcourez notre sélection de maisons, terrains, appartements et villas.
        Filtrez par type, prix ou localisation et <a href="../catalogue/index.php" style="color:var(--marron-pale); font-weight:600;">contactez-nous directement via WhatsApp</a>.
      </p>
      <div class="cta-actions">
        <a href="../catalogue/index.php" class="btn btn-glass">
          Parcourir le catalogue
        </a>
        <a href="#contact" class="btn" style="background:var(--marron-pale); color:var(--marron-profond);">
          Nous écrire
        </a>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     CONTACT
══════════════════════════════════════════════════════════ -->
<section id="contact">
  <div class="container">
    <span class="badge">Contactez-nous</span>
    <h2 class="section-titre reveal">Parlons de votre projet</h2>
    <p class="section-sous-titre reveal">Nous répondons à chaque message dans les 24 heures.</p>

    <div class="contact-inner">

      <!-- Infos -->
      <div class="contact-info reveal">
        <h3>Habitia Immobilier</h3>
        <p>Basée à Yamoussoukro, nous intervenons sur l'ensemble du territoire ivoirien.</p>

        <div class="contact-details">
          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </div>
            <span>Yamoussoukro, Côte d'Ivoire</span>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498A1 1 0 0121 15.72V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
            </div>
            <span>+225 07 67 99 83 73</span>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </div>
            <span>contact@habitia-immobilier.ci</span>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <!-- Icône WhatsApp -->
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
              </svg>
            </div>
            <a href="https://wa.me/2250767998373" target="_blank" rel="noopener" style="color:var(--marron-moyen); font-weight:600;">
              Discuter sur WhatsApp
            </a>
          </div>
        </div>
      </div>

      <!-- Formulaire -->
      <div class="glass-card contact-form reveal">
        <div id="form-feedback"></div>
        <form id="form-contact" novalidate>
          <div class="form-row">
            <div class="form-group">
              <label for="nom">Votre nom</label>
              <input type="text" id="nom" name="nom" placeholder="Ex. : Kouadio Fréjus" required />
            </div>
            <div class="form-group">
              <label for="email">Votre email</label>
              <input type="email" id="email" name="email" placeholder="exemple@mail.com" required />
            </div>
          </div>
          <div class="form-group full">
            <label for="message">Votre message</label>
            <textarea id="message" name="message" placeholder="Décrivez votre projet ou posez votre question…" required></textarea>
          </div>
          <button type="submit" id="btn-submit" class="btn btn-primary" style="width:100%; justify-content:center;">
            Envoyer le message
          </button>
        </form>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════════════ -->
<footer id="footer">
  <div class="container">
    <div class="footer-inner">

      <div class="footer-brand">
        <div class="nav-logo">
          <img src="assets/habitia.PNG" alt="Habitia Immobilier" class="nav-brand-logo" />
          <span class="nav-brand-text">Habitia Immobilier</span>
        </div>
        <p>Votre partenaire de confiance pour l'achat, la vente et la location de biens immobiliers en Côte d'Ivoire.</p>
      </div>

      <div class="footer-col">
        <h4>Navigation</h4>
        <ul>
          <li><a href="#services">Services</a></li>
          <li><a href="#a-propos">À propos</a></li>
          <li><a href="#chiffres">Chiffres clés</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="../catalogue/index.php">Catalogue</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Contact</h4>
        <ul>
          <li>Yamoussoukro, CI</li>
          <li>+225 07 67 99 83 73</li>
          <li>contact@habitia-immobilier.ci</li>
          <li>
            <a href="https://wa.me/2250767998373" target="_blank" rel="noopener" style="color: #4CAF50;">
              WhatsApp
            </a>
          </li>
        </ul>
      </div>

    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Habitia Immobilier. Tous droits réservés.</span>
      <span>Conçu avec soin en Côte d'Ivoire</span>
    </div>
  </div>
</footer>

<!-- Scroll to top -->
<button id="scroll-top" aria-label="Retour en haut">
  <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
    <path d="M5 15l7-7 7 7"/>
  </svg>
</button>

<script src="assets/js/main.js"></script>
</body>
</html>
