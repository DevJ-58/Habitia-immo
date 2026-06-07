document.addEventListener('DOMContentLoaded', function() {
    initSidebarToggle();
    initPhotoPreview();
    initConfirmDelete();
    initConfirmLogout();
    initFlashMessages();
    initDashboardCharts();
    initTableSearch();
    initFilterTabs();
});

/* SIDEBAR TOGGLE */
function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    if (sidebar) {
        sidebar.classList.toggle('open');
    }
    if (overlay) {
        overlay.classList.toggle('open');
    }
}

function initSidebarToggle() {
    const hamburger = document.getElementById('admin-hamburger');
    const overlay = document.querySelector('.sidebar-overlay');
    
    if (hamburger) {
        hamburger.addEventListener('click', toggleSidebar);
    }
    
    if (overlay) {
        overlay.addEventListener('click', toggleSidebar);
    }
}

/* PHOTO PREVIEW */
function initPhotoPreview() {
    const photoInput = document.getElementById('photos');
    if (!photoInput) return;
    
    let fileTransfer = new DataTransfer();
    
    photoInput.addEventListener('change', function() {
        for (let file of this.files) {
            fileTransfer.items.add(file);
        }
        generatePhotoPreview();
    });
    
    function generatePhotoPreview() {
        const previewZone = document.querySelector('.photo-preview-zone');
        if (!previewZone) return;
        
        previewZone.innerHTML = '';
        
        for (let file of fileTransfer.items) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const item = document.createElement('div');
                item.className = 'photo-preview-item';
                item.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="photo-preview-remove">&times;</button>
                `;
                
                const removeBtn = item.querySelector('.photo-preview-remove');
                removeBtn.addEventListener('click', function(ev) {
                    ev.preventDefault();
                    item.remove();
                    
                    // Remove file from DataTransfer
                    for (let i = fileTransfer.items.length - 1; i >= 0; i--) {
                        if (fileTransfer.items[i].getAsFile() === file) {
                            fileTransfer.items.remove(i);
                        }
                    }
                    
                    photoInput.files = fileTransfer.files;
                });
                
                previewZone.appendChild(item);
            };
            
            reader.readAsDataURL(file);
        }
    }
}

/* CONFIRM DELETE */
function initConfirmDelete() {
    const deleteElements = document.querySelectorAll('[data-confirm]');
    
    deleteElements.forEach(element => {
        element.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm');
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
}

/* CONFIRM LOGOUT */
function initConfirmLogout() {
    const logoutLink = document.getElementById('logout-link');
    if (!logoutLink) return;

    logoutLink.addEventListener('click', function(e) {
        const ok = confirm('Voulez-vous vraiment vous déconnecter ?');
        if (!ok) {
            e.preventDefault();
            return false;
        }
    });
}

/* FLASH MESSAGES AUTO-DISMISS */
function initFlashMessages() {
    const messages = document.querySelectorAll('.flash-message');
    
    messages.forEach(message => {
        setTimeout(() => {
            message.style.animation = 'fadeOut 0.3s ease forwards';
            setTimeout(() => {
                message.remove();
            }, 300);
        }, 4000);
    });
}

/* DASHBOARD CHARTS */
function initDashboardCharts() {
    const chartBiensMois = document.getElementById('chart-biens-mois');
    const chartStatuts = document.getElementById('chart-statuts');
    
    if (!chartBiensMois && !chartStatuts) return;
    
    // Load Chart.js from CDN
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js';
    script.onload = function() {
        if (chartBiensMois && window.chartData && window.chartData.biensParMois) {
            createLineChart();
        }
        if (chartStatuts && window.chartData && window.chartData.statuts) {
            createDoughnutChart();
        }
    };
    document.head.appendChild(script);
}

function createLineChart() {
    const ctx = document.getElementById('chart-biens-mois').getContext('2d');
    const data = window.chartData.biensParMois;
    
    const labels = data.map(d => d.mois);
    const values = data.map(d => d.total);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Biens ajoutés',
                data: values,
                borderColor: 'rgb(139, 94, 60)',
                backgroundColor: 'rgba(139, 94, 60, 0.08)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgb(139, 94, 60)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

function createDoughnutChart() {
    const ctx = document.getElementById('chart-statuts').getContext('2d');
    const data = window.chartData.statuts;
    
    const labels = data.map(d => {
        if (d.statut === 'disponible') return 'Disponible';
        if (d.statut === 'vendu') return 'Vendu';
        if (d.statut === 'loue') return 'Loué';
        return d.statut;
    });
    const values = data.map(d => d.total);
    
    const colorMap = {
        'disponible': '#4CAF50',
        'vendu': '#e53935',
        'loue': '#FF9800'
    };
    
    const colors = data.map(d => colorMap[d.statut] || '#999');
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: colors,
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

/* TABLE SEARCH */
function initTableSearch() {
    const searchInput = document.querySelector('.search-input');
    const table = document.querySelector('.admin-table');
    
    if (!searchInput || !table) return;
    
    searchInput.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
}

/* FILTER TABS */
function initFilterTabs() {
    const tabs = document.querySelectorAll('.filter-tab');
    const table = document.querySelector('.admin-table');
    
    if (!tabs.length || !table) return;
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Filter rows
            const filter = this.getAttribute('data-filter');
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (filter === 'tous') {
                    row.style.display = '';
                } else {
                    const status = row.getAttribute('data-status');
                    row.style.display = (status === filter) ? '' : 'none';
                }
            });
        });
    });
}

/* ===== MODAL AJOUT BIEN ===== */
function ouvrirModalAjout() {
    const modal = document.getElementById('modalAjout');
    if (!modal) { console.warn('modalAjout introuvable'); return; }
    const form = document.getElementById('formAjout');
    if (form) form.reset();
    const preview = document.getElementById('previewAjout');
    if (preview) preview.innerHTML = '';
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function fermerModalAjout() {
    const modal = document.getElementById('modalAjout');
    if (!modal) return;
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

function afficherModalSucces(bien) {
    const modal   = document.getElementById('modalSucces');
    const resume  = document.getElementById('succesResume');
    if (!modal || !resume) return;

    const statutLabel = {
        disponible: 'Disponible',
        vendu: 'Vendu',
        loue: 'Loué'
    };

    resume.innerHTML = `
        <div class="resume-ligne">
            <span>Titre</span>
            <span>${escHtml(bien.titre)}</span>
        </div>
        <div class="resume-ligne">
            <span>Type</span>
            <span>${escHtml(bien.type_bien)}</span>
        </div>
        <div class="resume-ligne">
            <span>Localisation</span>
            <span>${escHtml(bien.localisation)}</span>
        </div>
        <div class="resume-ligne">
            <span>Prix</span>
            <span>${escHtml(bien.prix)}</span>
        </div>
        <div class="resume-ligne">
            <span>Statut</span>
            <span><em class="resume-statut ${escHtml(bien.statut)}">${escHtml(statutLabel[bien.statut] || bien.statut)}</em></span>
        </div>
    `;

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function fermerModalSucces() {
    const modal = document.getElementById('modalSucces');
    if (!modal) return;
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

/* ===== MODALE MODIFIER ===== */
function ouvrirModalModifier(bienId) {
    const overlay = document.getElementById('modalModifier');
    const body = document.getElementById('modalModifierBody');
    if (!overlay || !body) return;

    body.innerHTML = '<div class="modal-loading">Chargement...</div>';
    overlay.classList.add('open');
    overlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    fetch('includes/actions/action_bien_get.php?id=' + bienId)
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.error) {
                body.innerHTML = '<p style="color:#c62828;padding:1rem;">Erreur : ' + escHtml(data.error) + '</p>';
                return;
            }
            body.innerHTML = construireFormModifier(data.bien, data.photos);
            initUploadPreviewModifier();
        })
        .catch(function () {
            body.innerHTML = '<p style="color:#c62828;padding:1rem;">Erreur de chargement.</p>';
        });
}

function fermerModalModifier() {
    const overlay = document.getElementById('modalModifier');
    if (!overlay) return;
    overlay.classList.remove('open');
    overlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

function construireFormModifier(bien, photos) {
    const photosExistantes = photos.map(function (p) {
        return `
        <div class="photo-preview-item existing" id="photo-item-${p.id}">
            <img src="../uploads/${escHtml(p.chemin_fichier)}" alt="">
            <button type="button" class="photo-preview-remove"
                onclick="toggleSuppressionPhoto(${p.id})">×</button>
            <span class="photo-preview-label">Existante</span>
        </div>`;
    }).join('');

    const selDisponible = bien.statut === 'disponible' ? 'selected' : '';
    const selVendu      = bien.statut === 'vendu'      ? 'selected' : '';
    const selLoue       = bien.statut === 'loue'       ? 'selected' : '';

    return `
    <form id="formModifier" enctype="multipart/form-data">
        <input type="hidden" name="bien_id" value="${bien.id}">
        <div id="modifierErrorBox" class="form-feedback error" style="display:none;margin-bottom:1rem;"></div>

        <div class="form-group">
            <label>Titre du bien *</label>
            <input type="text" name="titre" value="${escHtml(bien.titre)}" required>
        </div>
        <div class="form-group">
            <label>Description *</label>
            <textarea name="description" rows="4" required>${escHtml(bien.description)}</textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Type de bien *</label>
                <input type="text" name="type_bien" value="${escHtml(bien.type_bien)}" required>
            </div>
            <div class="form-group">
                <label>Localisation *</label>
                <input type="text" name="localisation" value="${escHtml(bien.localisation)}" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Prix (FCFA) *</label>
                <input type="number" name="prix" value="${escHtml(String(bien.prix))}" min="0" step="1000" required>
            </div>
            <div class="form-group">
                <label>Statut *</label>
                <select name="statut" required>
                    <option value="disponible" ${selDisponible}>Disponible</option>
                    <option value="vendu"      ${selVendu}>Vendu</option>
                    <option value="loue"       ${selLoue}>Loué</option>
                </select>
            </div>
        </div>

        ${photos.length > 0 ? `
        <div class="form-group">
            <label>Photos actuelles <small>(× pour supprimer)</small></label>
            <div class="photo-preview-grid" id="existingPhotosGrid">${photosExistantes}</div>
            <div id="photosToDeleteContainer"></div>
        </div>` : ''}

        <div class="form-group">
            <label>Ajouter des photos</label>
            <div class="upload-zone" id="uploadZoneModifier">
                <div class="upload-zone-inner">
                    <span class="upload-icon">🖼️</span>
                    <p>Glissez vos photos ici ou <span class="upload-link">parcourir</span></p>
                    <p class="upload-hint">JPG, PNG, WEBP — max 5 Mo par photo</p>
                </div>
                <input type="file" id="mod_photos" name="photos[]"
                       multiple accept="image/jpeg,image/png,image/webp" class="upload-input">
            </div>
            <div class="photo-preview-grid" id="previewModifier"></div>
        </div>

        <div class="modal-bien-footer">
            <button type="button" class="btn outline" onclick="fermerModalModifier()">Annuler</button>
            <button type="button" class="btn primary" onclick="soumettreFormModifier()">Enregistrer les modifications</button>
        </div>
    </form>`;
}

function toggleSuppressionPhoto(photoId) {
    const item = document.getElementById('photo-item-' + photoId);
    const container = document.getElementById('photosToDeleteContainer');
    if (!item || !container) return;

    if (item.classList.contains('to-delete')) {
        item.classList.remove('to-delete');
        const input = container.querySelector('input[value="' + photoId + '"]');
        if (input) input.remove();
    } else {
        item.classList.add('to-delete');
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'supprimer_photos[]';
        input.value = photoId;
        container.appendChild(input);
    }
}

function initUploadPreviewModifier() {
    const input = document.getElementById('mod_photos');
    const preview = document.getElementById('previewModifier');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
        preview.innerHTML = '';
        Array.from(this.files).forEach(function (file) {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                const item = document.createElement('div');
                item.className = 'photo-preview-item';
                item.innerHTML = '<img src="' + e.target.result + '" alt="">'
                    + '<span class="photo-preview-label">'
                    + escHtml(file.name.substring(0, 14)) + '</span>';
                preview.appendChild(item);
            };
            reader.readAsDataURL(file);
        });
    });

    const zone = document.getElementById('uploadZoneModifier');
    if (zone) {
        zone.addEventListener('dragover',  function (e) { e.preventDefault(); zone.classList.add('dragover'); });
        zone.addEventListener('dragleave', function ()  { zone.classList.remove('dragover'); });
        zone.addEventListener('drop',      function (e) { e.preventDefault(); zone.classList.remove('dragover'); });
    }
}

function soumettreFormModifier() {
    const form = document.getElementById('formModifier');
    const errorBox = document.getElementById('modifierErrorBox');
    const submitBtn = form ? form.querySelector('button.btn.primary') : null;
    if (!form) return;

    const originalText = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) {
        submitBtn.textContent = 'Enregistrement...';
        submitBtn.disabled = true;
    }
    if (errorBox) errorBox.style.display = 'none';

    const formData = new FormData(form);

    fetch('includes/actions/action_bien_modifier.php', {
        method: 'POST',
        body: formData
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (submitBtn) {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }

        if (data.success) {
            fermerModalModifier();
            setTimeout(function () { window.location.reload(); }, 400);
        } else {
            if (errorBox) {
                errorBox.textContent = data.message || 'Une erreur est survenue.';
                errorBox.style.display = 'block';
            }
        }
    })
    .catch(function () {
        if (submitBtn) {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
        if (errorBox) {
            errorBox.textContent = 'Erreur réseau. Vérifiez votre connexion.';
            errorBox.style.display = 'block';
        }
    });
}

function escHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

/* Fermer en cliquant sur l'overlay */
document.addEventListener('DOMContentLoaded', function () {
    const modalAjout = document.getElementById('modalAjout');
    if (modalAjout) {
        modalAjout.addEventListener('click', function (e) {
            if (e.target === modalAjout) fermerModalAjout();
        });
    }

    /* Fermer avec Echap */
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') fermerModalAjout();
    });

    /* Preview photos dans la modale ajout */
    const addPhotos = document.getElementById('add_photos');
    const previewAjout = document.getElementById('previewAjout');
    if (addPhotos && previewAjout) {
        addPhotos.addEventListener('change', function () {
            previewAjout.innerHTML = '';
            Array.from(this.files).forEach(function (file) {
                if (!file.type.startsWith('image/')) return;
                const reader = new FileReader();
                reader.onload = function (e) {
                    const item = document.createElement('div');
                    item.className = 'photo-preview-item';
                    item.innerHTML = '<img src="' + e.target.result + '" alt="">'
                        + '<span class="photo-preview-label">'
                        + file.name.substring(0, 14) + '</span>';
                    previewAjout.appendChild(item);
                };
                reader.readAsDataURL(file);
            });
        });
    }

    /* Drag over sur la zone upload ajout */
    const uploadZone = document.getElementById('uploadZoneAjout');
        if (uploadZone) {
            uploadZone.addEventListener('dragover', function (e) {
                e.preventDefault();
                uploadZone.classList.add('dragover');
            });
            uploadZone.addEventListener('dragleave', function () {
                uploadZone.classList.remove('dragover');
            });
            uploadZone.addEventListener('drop', function (e) {
                e.preventDefault();
                uploadZone.classList.remove('dragover');
            });
        }

        const formAjout = document.getElementById('formAjout');
        if (formAjout) {
            formAjout.addEventListener('submit', function (e) {
                e.preventDefault();

                const submitBtn = formAjout.querySelector('button[type="submit"]');
                const originalText = submitBtn ? submitBtn.textContent : '';
                if (submitBtn) {
                    submitBtn.textContent = 'Enregistrement...';
                    submitBtn.disabled = true;
                }

                const formData = new FormData(formAjout);

                fetch(formAjout.action, {
                    method: 'POST',
                    body: formData
                })
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {
                    if (submitBtn) {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }

                    if (data.success) {
                        fermerModalAjout();
                        afficherModalSucces(data.bien);

                        setTimeout(function () {
                            window.location.reload();
                        }, 2800);
                    } else {
                        let errDiv = formAjout.querySelector('.form-error-ajax');
                        if (!errDiv) {
                            errDiv = document.createElement('div');
                            errDiv.className = 'form-feedback error form-error-ajax';
                            formAjout.insertBefore(errDiv, formAjout.firstChild);
                        }
                        errDiv.textContent = data.message || 'Une erreur est survenue.';
                        errDiv.style.display = 'block';
                    }
                })
                .catch(function () {
                    if (submitBtn) {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }
                    alert('Erreur réseau. Vérifiez votre connexion.');
                });
            });
        }

        const modalSucces = document.getElementById('modalSucces');
        if (modalSucces) {
            modalSucces.addEventListener('click', function (e) {
                if (e.target === modalSucces) fermerModalSucces();
            });
        }

        const modalModifier = document.getElementById('modalModifier');
        if (modalModifier) {
            modalModifier.addEventListener('click', function (e) {
                if (e.target === modalModifier) fermerModalModifier();
            });
        }
});

// Fade out animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(400px);
        }
    }
`;
document.head.appendChild(style);
