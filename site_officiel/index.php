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
<section id="hero" style="background: linear-gradient(rgba(245,237,224,0.82), rgba(232,213,183,0.75)), url('assets/bg.jpg') center center / cover no-repeat;">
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

      <!-- Visuel -->
      <div class="hero-visual reveal">
        <div class="hero-carousel-wrapper reveal">
          <div class="hero-carousel" id="heroCarousel">
            <div class="hero-carousel-track" id="carouselTrack">
              <div class="hero-carousel-slide active">
                <img src="assets/carroussel1.jpg" alt="Bien immobilier 1" />
              </div>
              <div class="hero-carousel-slide">
                <img src="assets/carroussel2.jpg" alt="Bien immobilier 2" />
              </div>
              <div class="hero-carousel-slide">
                <img src="assets/carroussel3.jpg" alt="Bien immobilier 3" />
              </div>
              <div class="hero-carousel-slide">
                <img src="assets/carroussel4.jpg" alt="Bien immobilier 4" />
              </div>
            </div>
            <button class="carousel-btn carousel-prev" id="carouselPrev" aria-label="Image précédente">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="20" height="20">
                <path d="M15 18l-6-6 6-6"/>
              </svg>
            </button>
            <button class="carousel-btn carousel-next" id="carouselNext" aria-label="Image suivante">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="20" height="20">
                <path d="M9 18l6-6-6-6"/>
              </svg>
            </button>
          </div>
          <div class="carousel-dots" id="carouselDots">
            <span class="carousel-dot active" data-index="0"></span>
            <span class="carousel-dot" data-index="1"></span>
            <span class="carousel-dot" data-index="2"></span>
            <span class="carousel-dot" data-index="3"></span>
          </div>
          <div class="carousel-counter">
            <span id="carouselCurrent">1</span> / <span>4</span>
          </div>
        </div>
        
        <div class="hero-card-badge">
          <div class="hero-card-badge-inner">
            <span class="dot"></span>
            <div>
              <strong style="font-size:0.95rem; color:var(--marron-profond); display:block;">Biens disponibles</strong>
              <span style="color:var(--gris-soft); font-size:0.8rem;">Mis à jour en temps réel</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     SERVICES
══════════════════════════════════════════════════════════ -->
<section id="services">
  <div class="container">
    <span class="badge">Ce que nous faisons</span>
    <h2 class="section-titre reveal">Nos services</h2>
    <p class="section-sous-titre reveal">De la recherche à la remise des clés, nous gérons tout pour vous.</p>

    <div class="services-cascade">
      <div class="sc-spine"></div>

      <!-- Carte 1 — Gauche -->
      <div class="glass-card sc-card sc-left reveal">
        <span class="sc-num" aria-hidden="true">01</span>
        <div class="sc-connector"></div>
        <div class="sc-node"></div>
        <div class="sc-icon">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 9.5L12 2l9 7.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
          </svg>
        </div>
        <div class="sc-label">Service 01</div>
        <h3>Vente de biens</h3>
        <div class="sc-divider"></div>
        <p>Maisons, terrains, appartements et villas : nous vous aidons à trouver le bien qui correspond parfaitement à vos attentes et à votre budget.</p>
      </div>

      <div class="sc-spacer"></div>

      <!-- Carte 2 — Droite -->
      <div class="glass-card sc-card sc-right reveal">
        <span class="sc-num" aria-hidden="true">02</span>
        <div class="sc-connector"></div>
        <div class="sc-node"></div>
        <div class="sc-icon">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
        </div>
        <div class="sc-label">Service 02</div>
        <h3>Gestion locative</h3>
        <div class="sc-divider"></div>
        <p>Nous prenons en charge la gestion complète de vos biens en location : sélection des locataires, suivi des loyers et entretien du bien.</p>
      </div>

      <div class="sc-spacer"></div>

      <!-- Carte 3 — Gauche -->
      <div class="glass-card sc-card sc-left reveal">
        <span class="sc-num" aria-hidden="true">03</span>
        <div class="sc-connector"></div>
        <div class="sc-node"></div>
        <div class="sc-icon">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
          </svg>
        </div>
        <div class="sc-label">Service 03</div>
        <h3>Estimation immobilière</h3>
        <div class="sc-divider"></div>
        <p>Une évaluation précise et professionnelle de votre bien, basée sur l'analyse du marché local et l'état général de la propriété.</p>
      </div>

      <div class="sc-spacer"></div>

      <!-- Carte 4 — Droite -->
      <div class="glass-card sc-card sc-right reveal">
        <span class="sc-num" aria-hidden="true">04</span>
        <div class="sc-connector"></div>
        <div class="sc-node"></div>
        <div class="sc-icon">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
          </svg>
        </div>
        <div class="sc-label">Service 04</div>
        <h3>Accompagnement personnalisé</h3>
        <div class="sc-divider"></div>
        <p>Un conseiller dédié vous guide à chaque étape, de la première visite jusqu'à la signature, pour une transaction sereine et sécurisée.</p>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     À PROPOS
══════════════════════════════════════════════════════════ -->
<section id="a-propos">
  <div class="container">
    <div class="apropos-inner">

      <!-- Visuel abstrait -->
      <div class="apropos-visuel reveal">
        <img src="assets/who.jpg" alt="Notre équipe" class="apropos-photo" />
      </div>

      <!-- Texte -->
      <div class="apropos-texte">
        <span class="badge">Qui sommes-nous</span>
        <h2 class="section-titre reveal">Une agence à votre service depuis 2016</h2>
        <p class="section-sous-titre reveal">
          Habitia Immobilier est née de la conviction que chaque personne mérite un accompagnement
          humain et professionnel dans son projet immobilier.
        </p>

        <ul class="apropos-liste">
          <li class="apropos-item reveal">
            <div class="apropos-item-icon">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <p>Une équipe de conseillers expérimentés, disponibles et à l'écoute de vos besoins.</p>
          </li>
          <li class="apropos-item reveal">
            <div class="apropos-item-icon">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <p>Un catalogue mis à jour régulièrement avec des biens vérifiés et référencés localement.</p>
          </li>
          <li class="apropos-item reveal">
            <div class="apropos-item-icon">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <p>Une transparence totale sur les prix, les conditions et les démarches administratives.</p>
          </li>
          <li class="apropos-item reveal">
            <div class="apropos-item-icon">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <p>Un suivi après-vente pour que votre installation se passe dans les meilleures conditions.</p>
          </li>
        </ul>

        <a href="../catalogue/index.php" class="btn btn-primary reveal">
          Découvrir nos biens disponibles →
        </a>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     CHIFFRES CLÉS
══════════════════════════════════════════════════════════ -->
<section id="chiffres">
  <div class="container">
    <span class="badge">En chiffres</span>
    <h2 class="section-titre reveal">Notre bilan</h2>
    <p class="section-sous-titre reveal">Des résultats qui parlent d'eux-mêmes.</p>

    <div class="chiffres-grid">
      <div class="glass-card chiffre-card reveal">
        <strong class="valeur"><span data-count="120" data-suffix="+">0</span></strong>
        <span class="label">Biens vendus</span>
      </div>
      <div class="glass-card chiffre-card reveal">
        <strong class="valeur"><span data-count="8" data-suffix=" ans">0</span></strong>
        <span class="label">D'expérience</span>
      </div>
      <div class="glass-card chiffre-card reveal">
        <strong class="valeur"><span data-count="350" data-suffix="+">0</span></strong>
        <span class="label">Clients accompagnés</span>
      </div>
      <div class="glass-card chiffre-card reveal">
        <strong class="valeur"><span data-count="98" data-suffix="%">0</span></strong>
        <span class="label">Taux de satisfaction</span>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     APERÇU BIENS
══════════════════════════════════════════════════════════ -->
<?php
$apercuStmt = $pdo->prepare(
    'SELECT bien.*, (SELECT chemin_fichier FROM photo WHERE bien_id = bien.id ORDER BY ordre ASC LIMIT 1) AS photo_principale FROM bien WHERE statut = :statut ORDER BY date_creation DESC LIMIT 3'
);
$apercuStmt->execute([':statut' => 'disponible']);
$apercuBiens = $apercuStmt->fetchAll();
?>
<section id="apercu-biens">
  <div class="container">
    <span class="badge">Aperçu</span>
    <h2 class="section-titre">Quelques biens disponibles</h2>
    <p class="section-sous-titre">Un avant-goût de notre catalogue. Cliquez sur un bien pour découvrir le catalogue complet.</p>

    <?php if (!empty($apercuBiens)): ?>
      <div class="apercu-grid">
        <?php foreach ($apercuBiens as $bien): ?>
          <a href="../catalogue/index.php" class="apercu-card glass-card">
            <div class="apercu-card-photo">
              <?php if ($bien['photo_principale']): ?>
                <img src="../uploads/<?= htmlspecialchars($bien['photo_principale']) ?>" alt="<?= htmlspecialchars($bien['titre']) ?>" />
              <?php else: ?>
                <div class="apercu-card-placeholder">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="40" height="40">
                    <path d="M3 9.5L12 2l9 7.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                  </svg>
                </div>
              <?php endif; ?>
            </div>
            <div class="apercu-card-body">
              <span class="badge"><?= htmlspecialchars($bien['type_bien']) ?></span>
              <h3><?= htmlspecialchars($bien['titre']) ?></h3>
              <p class="apercu-localisation"><?= htmlspecialchars($bien['localisation']) ?></p>
              <p class="apercu-prix"><?= number_format($bien['prix'], 0, ',', ' ') ?> FCFA</p>
              <span class="statut-badge statut-<?= $bien['statut'] ?>">
                <?= ucfirst($bien['statut']) ?>
              </span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="section-sous-titre">Aucun bien disponible pour le moment.</p>
    <?php endif; ?>

    <div class="cta-actions">
      <a href="../catalogue/index.php" class="btn btn-primary">Voir tous les biens →</a>
    </div>
  </div>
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
