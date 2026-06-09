let lightboxPhotos = [];
let lightboxIndex  = 0;

document.addEventListener('DOMContentLoaded', function () {
  // Sidebar toggle (mobile)
  const sidebarToggleBtn = document.getElementById('sidebar-toggle-btn');
  const catalogueSidebar = document.getElementById('catalogue-sidebar');

  // Create overlay element
  const sidebarOverlay = document.createElement('div');
  sidebarOverlay.className = 'sidebar-overlay';
  document.body.appendChild(sidebarOverlay);

  sidebarToggleBtn?.addEventListener('click', () => {
    catalogueSidebar.classList.toggle('open');
    sidebarOverlay.classList.toggle('open');
  });
  sidebarOverlay.addEventListener('click', () => {
    catalogueSidebar.classList.remove('open');
    sidebarOverlay.classList.remove('open');
  });

  // Recherche en temps réel (filtre client-side sur les titres)
  const searchInput = document.getElementById('search-input');
  const biensGrid   = document.getElementById('biens-grid');

  searchInput?.addEventListener('input', () => {
    const query = searchInput.value.trim().toLowerCase();
    const cards = biensGrid?.querySelectorAll('.bien-card');
    cards?.forEach(card => {
      const titre = card.dataset.titre || '';
      card.style.display = titre.includes(query) ? '' : 'none';
    });
  });

  // Barre de scroll custom
  const scrollTrack = document.getElementById('scroll-track');
  const scrollThumb = document.getElementById('scroll-thumb');

  function updateScrollThumb() {
    if (!scrollThumb || !scrollTrack) return;
    const scrollTop    = window.scrollY;
    const docHeight    = document.documentElement.scrollHeight - window.innerHeight;
    const trackHeight  = scrollTrack.offsetHeight;
    const thumbHeight  = Math.max(32, (window.innerHeight / document.documentElement.scrollHeight) * trackHeight);
    const thumbTop     = docHeight > 0 ? (scrollTop / docHeight) * (trackHeight - thumbHeight) : 0;
    scrollThumb.style.height = thumbHeight + 'px';
    scrollThumb.style.top    = thumbTop + 'px';
  }

  window.addEventListener('scroll', updateScrollThumb, { passive: true });
  window.addEventListener('resize', updateScrollThumb);
  updateScrollThumb();

  // Click sur la barre pour scroller
  scrollTrack?.addEventListener('click', (e) => {
    const rect      = scrollTrack.getBoundingClientRect();
    const clickPos  = (e.clientY - rect.top) / rect.height;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    window.scrollTo({ top: clickPos * docHeight, behavior: 'smooth' });
  });

  const navbar = document.getElementById('navbar');
  const modal = document.getElementById('modal-bien');
  const modalBox = modal.querySelector('.modal-box');
  const commentForm = document.getElementById('comment-form');
  const commentFeedback = document.getElementById('comment-feedback');

  window.addEventListener('scroll', function () {
    if (window.scrollY > 24) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });

  modal.addEventListener('click', function (event) {
    if (event.target === modal) {
      fermerModal();
    }
  });

  modalBox.addEventListener('click', function (event) {
    event.stopPropagation();
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && modal.classList.contains('open')) {
      fermerModal();
    }
  });

  const reservationForm = document.getElementById('form-reservation');
  const reservationFeedback = document.getElementById('resa-feedback');
  const tabButtons = document.querySelectorAll('.modal-tabs .modal-tab');

  if (tabButtons.length) {
    tabButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        setActiveTab('tab-' + btn.dataset.tab);
      });
    });
  }

  if (commentForm) {
    commentForm.addEventListener('submit', async function (event) {
      event.preventDefault();
      commentFeedback.className = 'comment-feedback';
      commentFeedback.textContent = '';

      const formData = new FormData(commentForm);

      try {
        const response = await fetch('includes/traitement_commentaire.php', {
          method: 'POST',
          body: formData,
        });
        const data = await response.json();

        if (data.success) {
          commentFeedback.classList.add('success');
          commentFeedback.textContent = data.message;
          commentForm.reset();
          syncResaBienId(document.getElementById('comment-bien-id').value);
        } else {
          commentFeedback.classList.add('error');
          commentFeedback.textContent = data.message;
        }
      } catch (error) {
        commentFeedback.classList.add('error');
        commentFeedback.textContent = 'Une erreur est survenue. Veuillez réessayer.';
      }
    });
  }

  if (reservationForm) {
    reservationForm.addEventListener('submit', async function (event) {
      event.preventDefault();
      reservationFeedback.className = 'comment-feedback';
      reservationFeedback.textContent = '';

      const formData = new FormData(reservationForm);

      try {
        const response = await fetch('includes/traitement_reservation.php', {
          method: 'POST',
          body: formData,
        });
        const data = await response.json();

        if (data.success) {
          reservationFeedback.classList.add('success');
          reservationFeedback.textContent = data.message;
          reservationForm.reset();
          syncResaBienId(document.getElementById('resa-bien-id').value);
          setActiveTab('tab-details');
        } else {
          reservationFeedback.classList.add('error');
          reservationFeedback.textContent = data.message;
        }
      } catch (error) {
        reservationFeedback.classList.add('error');
        reservationFeedback.textContent = 'Une erreur est survenue. Veuillez réessayer.';
      }
    });
  }
});

let currentBienId = null;

function setActiveTab(targetId) {
  document.querySelectorAll('.modal-tabs .modal-tab').forEach((btn) => {
    btn.classList.toggle('active', 'tab-' + btn.dataset.tab === targetId);
  });
  document.querySelectorAll('.modal-tab-panel').forEach((panel) => {
    panel.classList.toggle('active', panel.id === targetId);
  });
}

function syncResaBienId(id) {
  currentBienId = id;
  const commentBienId = document.getElementById('comment-bien-id');
  const reservationBienId = document.getElementById('resa-bien-id');
  if (commentBienId) {
    commentBienId.value = id;
  }
  if (reservationBienId) {
    reservationBienId.value = id;
  }
}

function ouvrirModal(id) {
  fetch('includes/charger_bien.php?id=' + id)
    .then(r => r.json())
    .then(data => {
      if (!data.bien) return;
      const b = data.bien;

      // Titre + meta
      document.getElementById('modal-bien-title').textContent = b.titre || '';
      document.getElementById('modal-type').textContent       = b.type_bien || '';
      document.getElementById('modal-localisation').textContent = b.localisation || '';
      document.getElementById('modal-description').textContent  = b.description || '';

      // Prix avec label
      const prixEl = document.getElementById('modal-prix');
      prixEl.textContent = Number(b.prix).toLocaleString('fr-FR') + ' FCFA';

      // Wrap prix dans le bloc visuel si pas déjà fait
      const prixBloc = prixEl.closest('.modal-prix-bloc');
      if (!prixBloc) {
        const bloc = document.createElement('div');
        bloc.className = 'modal-prix-bloc';
        const label = document.createElement('span');
        label.className = 'modal-prix-label';
        label.textContent = 'Prix';
        prixEl.parentNode.insertBefore(bloc, prixEl);
        bloc.appendChild(label);
        bloc.appendChild(prixEl);
      }

      // Statut
      const statutEl = document.getElementById('modal-statut');
      statutEl.textContent = b.statut ? b.statut.charAt(0).toUpperCase() + b.statut.slice(1) : '';
      statutEl.className = 'status-badge status-' + (b.statut || '');

      // WhatsApp
      const waLink = document.getElementById('modal-whatsapp');
      const titrEnc = encodeURIComponent('Je suis intéressé par : ' + (b.titre || ''));
      waLink.href = 'https://wa.me/2250767998373?text=' + titrEnc;

      // Galerie photos
      const photos = data.photos || [];
      lightboxPhotos = photos.map(p => '../uploads/' + p);
      lightboxIndex  = 0;

      const mainPhoto  = document.getElementById('modal-main-photo');
      const thumbsZone = document.getElementById('modal-thumbnails');
      mainPhoto.innerHTML  = '';
      thumbsZone.innerHTML = '';

      if (photos.length > 0) {
        // Photo principale
        const mainImg = document.createElement('img');
        mainImg.src = '../uploads/' + photos[0];
        mainImg.alt = b.titre || '';
        mainPhoto.appendChild(mainImg);

        // Compteur
        const counter = document.createElement('span');
        counter.className = 'modal-photo-count';
        counter.textContent = '1 / ' + photos.length;
        counter.id = 'modal-photo-counter';
        mainPhoto.appendChild(counter);

        // Bouton loupe
        const zoomBtn = document.createElement('button');
        zoomBtn.className = 'modal-zoom-btn';
        zoomBtn.setAttribute('aria-label', 'Voir en grand');
        zoomBtn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
          <path d="M11 8v6M8 11h6"/>
        </svg>`;
        zoomBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          ouvrirLightbox(lightboxIndex);
        });
        mainPhoto.appendChild(zoomBtn);

        // Click sur photo principale = lightbox
        mainPhoto.addEventListener('click', () => ouvrirLightbox(lightboxIndex));

        // Thumbnails
        photos.forEach((photo, i) => {
          const thumb = document.createElement('div');
          thumb.className = 'modal-thumbnail' + (i === 0 ? ' active' : '');
          const img = document.createElement('img');
          img.src = '../uploads/' + photo;
          img.alt = 'Photo ' + (i + 1);
          img.loading = 'lazy';
          thumb.appendChild(img);
          thumb.addEventListener('click', () => {
            lightboxIndex = i;
            mainImg.src = '../uploads/' + photo;
            document.getElementById('modal-photo-counter').textContent = (i + 1) + ' / ' + photos.length;
            thumbsZone.querySelectorAll('.modal-thumbnail').forEach((t, j) => {
              t.classList.toggle('active', j === i);
            });
          });
          thumbsZone.appendChild(thumb);
        });
      } else {
        // Placeholder si pas de photo
        mainPhoto.innerHTML = `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:var(--marron-clair);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="48" height="48">
            <path d="M3 9.5L12 2l9 7.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
          </svg>
        </div>`;
      }

      // Commentaires
      const commentsList = document.getElementById('modal-comments-list');
      commentsList.innerHTML = '';
      if (data.commentaires && data.commentaires.length > 0) {
        data.commentaires.forEach(c => {
          const item = document.createElement('div');
          item.className = 'comment-item';
          const date = new Date(c.date_soumission);
          const dateStr = date.toLocaleDateString('fr-FR');
          item.innerHTML = `
            <div class="comment-author">${escapeHtml(c.nom_visiteur)}</div>
            <div class="comment-meta">${dateStr}</div>
            <p class="comment-message">${escapeHtml(c.message)}</p>`;
          commentsList.appendChild(item);
        });
      } else {
        commentsList.innerHTML = '<p class="no-comments">Aucun commentaire pour ce bien.</p>';
      }

      // ID bien dans les formulaires
      syncResaBienId(id);
      setActiveTab('tab-details');

      // Afficher la modale
      const modal = document.getElementById('modal-bien');
      modal.classList.add('open');
      modal.classList.remove('hidden');
      modal.removeAttribute('aria-hidden');
      document.body.style.overflow = 'hidden';
    })
    .catch(() => console.error('Erreur chargement bien'));
}

function ouvrirLightbox(index) {
  if (!lightboxPhotos.length) return;
  lightboxIndex = index;
  let lb = document.getElementById('lightbox-overlay');
  if (!lb) {
    lb = document.createElement('div');
    lb.id = 'lightbox-overlay';
    lb.className = 'lightbox-overlay';
    lb.innerHTML = `
      <button class="lightbox-close" id="lb-close">✕</button>
      <button class="lightbox-nav lightbox-prev" id="lb-prev">&#8592;</button>
      <img class="lightbox-img" id="lb-img" src="" alt="" />
      <button class="lightbox-nav lightbox-next" id="lb-next">&#8594;</button>
      <span class="lightbox-counter" id="lb-counter"></span>`;
    document.body.appendChild(lb);
    document.getElementById('lb-close').addEventListener('click', fermerLightbox);
    document.getElementById('lb-prev').addEventListener('click', () => { lightboxIndex = (lightboxIndex - 1 + lightboxPhotos.length) % lightboxPhotos.length; majLightbox(); });
    document.getElementById('lb-next').addEventListener('click', () => { lightboxIndex = (lightboxIndex + 1) % lightboxPhotos.length; majLightbox(); });
    lb.addEventListener('click', (e) => { if (e.target === lb) fermerLightbox(); });
    document.addEventListener('keydown', (e) => {
      if (!lb.classList.contains('open')) return;
      if (e.key === 'Escape') fermerLightbox();
      if (e.key === 'ArrowLeft')  { lightboxIndex = (lightboxIndex - 1 + lightboxPhotos.length) % lightboxPhotos.length; majLightbox(); }
      if (e.key === 'ArrowRight') { lightboxIndex = (lightboxIndex + 1) % lightboxPhotos.length; majLightbox(); }
    });
  }
  lb.classList.add('open');
  majLightbox();
}

function majLightbox() {
  document.getElementById('lb-img').src = lightboxPhotos[lightboxIndex];
  document.getElementById('lb-counter').textContent = (lightboxIndex + 1) + ' / ' + lightboxPhotos.length;
  const prevBtn = document.getElementById('lb-prev');
  const nextBtn = document.getElementById('lb-next');
  if (prevBtn) prevBtn.style.display = lightboxPhotos.length > 1 ? 'flex' : 'none';
  if (nextBtn) nextBtn.style.display = lightboxPhotos.length > 1 ? 'flex' : 'none';
}

function fermerLightbox() {
  const lb = document.getElementById('lightbox-overlay');
  if (lb) lb.classList.remove('open');
}

function fermerModal() {
  const modal = document.getElementById('modal-bien');
  modal.classList.remove('open');
  modal.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
  fermerLightbox();
}

function escapeHtml(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}
