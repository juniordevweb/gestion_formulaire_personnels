<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion du personnel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        :root {
            --bg: #f6f8fb;
            --surface: #ffffff;
            --border: rgba(15, 23, 42, 0.08);
            --text: #0f172a;
            --muted: #64748b;
            --brand: #0f766e;
            --brand-dark: #115e59;
        }

        body {
            color: var(--text);
            background: linear-gradient(180deg, #f8fafc 0%, var(--bg) 100%);
            min-height: 100vh;
        }

        .page {
            max-width: 1120px;
        }

        .card-soft {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .page-title {
            letter-spacing: -0.03em;
        }

        .muted {
            color: var(--muted);
        }

        .label-small {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.4rem;
        }

        .required::after {
            content: " *";
            color: #dc2626;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 0.78rem 0.9rem;
            border-color: rgba(15, 23, 42, 0.12);
            box-shadow: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: rgba(15, 118, 110, 0.55);
            box-shadow: 0 0 0 0.18rem rgba(15, 118, 110, 0.14);
        }

        .btn-brand {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
            border-radius: 12px;
            font-weight: 700;
        }

        .btn-brand:hover,
        .btn-brand:focus {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
        }

        .section-title {
            font-size: 1rem;
            margin-bottom: 0;
        }

        .summary-line {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .missing-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.65rem;
            border-radius: 999px;
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid rgba(154, 52, 18, 0.14);
            font-size: 0.85rem;
            font-weight: 600;
            margin: 0 0.35rem 0.35rem 0;
        }

        .compact-meta {
            font-size: 0.9rem;
        }

        .progress {
            height: 0.6rem;
            border-radius: 999px;
            background: rgba(15, 118, 110, 0.08);
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--brand), #14b8a6);
        }
    </style>
</head>

<body>
    <div class="page container py-3 py-md-4">
        <div class="card-soft p-3 p-md-4 mb-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="label-small mb-1">Personnel</div>
                    <h1 class="h4 page-title mb-1">Formulaire de gestion</h1>
                    <p class="mb-0 muted compact-meta">Chargement rapide, saisie simple, enregistrement direct.</p>
                </div>
                <div class="text-md-end">
                    <div id="profileStatus" class="fw-bold">.......</div>
                    <div class="muted compact-meta">Suivi du profil</div>
                </div>
            </div>
        </div>

        <div id="alertBox" class="alert d-none mb-3" role="alert" aria-live="polite"></div>

        <div class="card-soft p-3 p-md-4 mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-8">
                    <label for="lookupEmail" class="form-label required">Email du personnel</label>
                    <input type="email" id="lookupEmail" class="form-control" placeholder="prenom.nom@example.com">
                    <div class="form-text">Saisir l'email .</div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="d-grid gap-2">
                        <button type="button" id="loadProfileButton" class="btn btn-brand">Charger le profil</button>
                        <button type="button" id="refreshButton" class="btn btn-outline-secondary">Recharger</button>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-12 col-md-4">
                    <div class="card-soft p-3">
                        <div class="label-small mb-1">Email chargé</div>
                        <div id="lastLoadedEmail" class="fw-semibold text-break">Aucun</div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card-soft p-3">
                        <div class="label-small mb-1">Progression</div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span id="completionLabel" class="fw-semibold">0%</span>
                            <span id="completionBadge" class="badge text-bg-secondary">0%</span>
                        </div>
                        <div class="progress">
                            <div id="completionBar" class="progress-bar" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card-soft p-3">
                        <div class="label-small mb-1">Synthèse</div>
                        <div class="d-flex justify-content-between">
                            <span>Complets</span>
                            <strong id="filledCount">0</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Manquants</span>
                            <strong id="missingCount">0</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-xl-8">
                <form id="personnelForm" class="card-soft p-3 p-md-4" novalidate>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="section-title">Fiche personnel</h2>
                        <span class="badge text-bg-light text-dark">Formulaire compact</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="prenom" class="form-label required">Prénom</label>
                            <input type="text" id="prenom" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="nom" class="form-label required">Nom</label>
                            <input type="text" id="nom" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="dateNaissance" class="form-label required">Date de naissance</label>
                            <input type="date" id="dateNaissance" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="lieuNaissance" class="form-label required">Lieu de naissance</label>
                            <input type="text" id="lieuNaissance" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="sexe" class="form-label required">Sexe</label>
                            <select id="sexe" class="form-select" required>
                                <option value="">Sélectionner</option>
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="indicatifPays" class="form-label required">Indicatif pays</label>
                            <input type="text" id="indicatifPays" class="form-control" placeholder="+221" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="numTel" class="form-label required">Téléphone</label>
                            <input type="tel" id="numTel" class="form-control" placeholder="77XXXXXXX" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="numW" class="form-label">WhatsApp</label>
                            <input type="tel" id="numW" class="form-control">
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="addMail" class="form-label">Email de référence</label>
                            <input type="email" id="addMail" class="form-control" readonly>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="nationalite" class="form-label">Nationalité</label>
                            <input type="text" id="nationalite" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="diplome" class="form-label">Diplôme</label>
                            <input type="text" id="diplome" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="certificat" class="form-label">Certificat</label>
                            <input type="text" id="certificat" class="form-control">
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="categorie_id" class="form-label required">Catégorie</label>
                            <select id="categorie_id" class="form-select" required>
                                <option value="">Chargement...</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="cycle_id" class="form-label required">Cycle</label>
                            <select id="cycle_id" class="form-select" required>
                                <option value="">Chargement...</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="id_atlas" class="form-label required">Structure Atlas</label>
                            <select id="id_atlas" class="form-select" required>
                                <option value="">Chargement...</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="zone_residence" class="form-label required">Zone de résidence</label>
                            <input type="text" id="zone_residence" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="situation_handicap" class="form-label required">Situation de handicap</label>
                            <select id="situation_handicap" class="form-select" required>
                                <option value="">Sélectionner</option>
                                <option value="Aucun">Aucun</option>
                                <option value="Visuel">Visuel</option>
                                <option value="Auditif">Auditif</option>
                                <option value="Moteur">Moteur</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                    </div>

                    <div
                        class="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center mt-4 pt-3 border-top">
                        <div class="small muted">
                            <strong>Champs manquants :</strong>
                            <div id="missingFields" class="mt-2">Aucun profil chargé.</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" id="saveButton" class="btn btn-brand">Enregistrer</button>
                            <button type="button" id="refreshButtonBottom"
                                class="btn btn-outline-secondary">Recharger</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-12 col-xl-4">
                <div class="card-soft p-3 p-md-4">
                    <div class="label-small mb-2">Aide</div>
                    <p class="mb-3 muted">Le formulaire est volontairement compact. Charge d'abord l'email, puis
                        complète uniquement les champs utiles.</p>
                    <div class="small">
                        <div class="mb-2"><strong>1.</strong> Charger le profil</div>
                        <div class="mb-2"><strong>2.</strong> Compléter les champs manquants</div>
                        <div class="mb-2"><strong>3.</strong> Enregistrer</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('personnelForm');
        const alertBox = document.getElementById('alertBox');
        const statusBadge = document.getElementById('profileStatus');
        const missingFieldsElement = document.getElementById('missingFields');
        const saveButton = document.getElementById('saveButton');
        const refreshButton = document.getElementById('refreshButton');
        const refreshButtonBottom = document.getElementById('refreshButtonBottom');
        const lookupEmail = document.getElementById('lookupEmail');
        const loadProfileButton = document.getElementById('loadProfileButton');
        const lastLoadedEmail = document.getElementById('lastLoadedEmail');
        const completionBar = document.getElementById('completionBar');
        const completionLabel = document.getElementById('completionLabel');
        const completionBadge = document.getElementById('completionBadge');
        const filledCount = document.getElementById('filledCount');
        const missingCount = document.getElementById('missingCount');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const initialEmail = new URLSearchParams(window.location.search).get('email');
        let personnelEmail = initialEmail || '';

        const labelMap = {
            prenom: 'Prénom',
            nom: 'Nom',
            dateNaissance: 'Date de naissance',
            lieuNaissance: 'Lieu de naissance',
            sexe: 'Sexe',
            indicatifPays: 'Indicatif pays',
            numTel: 'Téléphone',
            numW: 'WhatsApp',
            addMail: 'Email de référence',
            nationalite: 'Nationalité',
            diplome: 'Diplôme',
            certificat: 'Certificat',
            categorie_id: 'Catégorie',
            cycle_id: 'Cycle',
            id_atlas: 'Structure Atlas',
            zone_residence: 'Zone de résidence',
            situation_handicap: 'Situation de handicap',
        };

        if (initialEmail) {
            lookupEmail.value = initialEmail;
            personnelEmail = initialEmail;
            loadData();
        } else {
            showAlert('info', "Saisissez un email puis charger le profil.");
            setFormDisabled(true);
            updateOverview(null, []);
        }

        loadProfileButton.addEventListener('click', handleLoadProfile);
        refreshButton.addEventListener('click', handleRefresh);
        refreshButtonBottom.addEventListener('click', handleRefresh);

        lookupEmail.addEventListener('keydown', event => {
            if (event.key === 'Enter') {
                event.preventDefault();
                handleLoadProfile();
            }
        });

        form.addEventListener('submit', async event => {
            event.preventDefault();
            clearAlert();

            if (!personnelEmail) {
                showAlert('warning', "Chargez un profil avant d'enregistrer.");
                return;
            }

            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                showAlert('warning', 'Merci de compléter les champs requis.');
                return;
            }

            const payload = buildPayload();
            saveButton.disabled = true;
            saveButton.textContent = 'Enregistrement...';

            try {
                const response = await fetch(`/api/personnel/${encodeURIComponent(personnelEmail)}`, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();
                if (!response.ok) {
                    showAlert('danger', data.message || 'La mise à jour a échoué.');
                    return;
                }

                showAlert('success', 'Informations enregistrées avec succès.');
                if (data.personnel) {
                    setFormValues(data.personnel);
                }
                updateOverview(data.personnel || null, data.champs_manquants || []);
                updateStatus(data.is_complete === true || (data.personnel && data.personnel.is_complete === true));
            } catch (error) {
                console.error(error);
                showAlert('danger', 'Erreur réseau ou serveur, veuillez réessayer.');
            } finally {
                saveButton.disabled = false;
                saveButton.textContent = 'Enregistrer';
            }
        });

        function handleLoadProfile() {
            clearAlert();
            const email = lookupEmail.value.trim();
            if (!email) {
                showAlert('warning', "Veuillez saisir une adresse email.");
                return;
            }
            personnelEmail = email;
            lastLoadedEmail.textContent = email;
            loadData();
        }

        function handleRefresh() {
            if (!personnelEmail) {
                showAlert('warning', "Veuillez d'abord charger un profil.");
                return;
            }
            loadData();
        }

        function buildPayload() {
            return {
                prenom: document.getElementById('prenom').value.trim(),
                nom: document.getElementById('nom').value.trim(),
                dateNaissance: document.getElementById('dateNaissance').value,
                lieuNaissance: document.getElementById('lieuNaissance').value.trim(),
                sexe: document.getElementById('sexe').value,
                indicatifPays: document.getElementById('indicatifPays').value.trim(),
                numTel: document.getElementById('numTel').value.trim(),
                numW: document.getElementById('numW').value.trim(),
                addMail: document.getElementById('addMail').value.trim(),
                nationalite: document.getElementById('nationalite').value.trim(),
                diplome: document.getElementById('diplome').value.trim(),
                certificat: document.getElementById('certificat').value.trim(),
                categorie_id: document.getElementById('categorie_id').value,
                cycle_id: document.getElementById('cycle_id').value,
                id_atlas: document.getElementById('id_atlas').value,
                zone_residence: document.getElementById('zone_residence').value.trim(),
                situation_handicap: document.getElementById('situation_handicap').value
            };
        }

        async function loadData() {
            clearAlert();
            setFormDisabled(true);
            setLoading(true);

            try {
                const [personnelResponse, categoriesResponse, cyclesResponse, atlasResponse] = await Promise.all([
                    fetch(`/api/personnel/${encodeURIComponent(personnelEmail)}`, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } }),
                    fetch('/api/categories', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } }),
                    fetch('/api/cycles', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } }),
                    fetch('/api/atlas', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
                ]);

                if (!personnelResponse.ok) {
                    throw new Error((await safeJsonMessage(personnelResponse)) || 'Impossible de charger le profil.');
                }
                if (!categoriesResponse.ok || !cyclesResponse.ok || !atlasResponse.ok) {
                    throw new Error('Impossible de charger les listes.');
                }

                const personnelData = await personnelResponse.json();
                const categoriesData = await categoriesResponse.json();
                const cyclesData = await cyclesResponse.json();
                const atlasData = await atlasResponse.json();

                const personnel = personnelData.personnel || personnelData;
                populateSelect('categorie_id', categoriesData.categories || [], 'typeCategorie');
                populateSelect('cycle_id', cyclesData.cycles || [], 'typeCycle');
                populateSelect('id_atlas', atlasData.atlas || [], 'libelle_structure');
                setFormValues(personnel);
                updateOverview(personnel, personnelData.champs_manquants || []);
                updateStatus(personnelData.is_complete === true || personnel.is_complete === true);
                lastLoadedEmail.textContent = personnel.addMail || personnelEmail;
            } catch (error) {
                console.error(error);
                showAlert('danger', error.message);
                updateOverview(null, []);
            } finally {
                setLoading(false);
                setFormDisabled(false);
            }
        }

        function populateSelect(id, items, labelKey) {
            const select = document.getElementById(id);
            select.innerHTML = '<option value="">Sélectionner</option>';
            if (!Array.isArray(items)) return;
            items.forEach(item => {
                const option = document.createElement('option');
                option.value = item._id || item.id || item.value || '';
                option.textContent = item[labelKey] || item.libelle || item.label || option.value;
                select.appendChild(option);
            });
        }

        function setFormValues(personnel) {
            document.getElementById('prenom').value = personnel.prenom || '';
            document.getElementById('nom').value = personnel.nom || '';
            // document.getElementById('dateNaissance').value = personnel.dateNaissance || '';
            let dateNaissance = personnel.dateNaissance || '';

            if (dateNaissance.includes('/')) {
                const [jour, mois, annee] = dateNaissance.split('/');
                dateNaissance = `${annee}-${mois.padStart(2, '0')}-${jour.padStart(2, '0')}`;
            }

            document.getElementById('dateNaissance').value = dateNaissance;

            document.getElementById('lieuNaissance').value = personnel.lieuNaissance || '';

            //document.getElementById('sexe').value = personnel.sexe || '';
            const sexeMap = {
                H: 'M',
                HOMME: 'M',
                F: 'F',
                FEMME: 'F'
            };

            document.getElementById('sexe').value =
                sexeMap[(personnel.sexe || '').toUpperCase()] || '';

            document.getElementById('indicatifPays').value = personnel.indicatifPays || '';
            document.getElementById('numTel').value = personnel.numTel || '';
            document.getElementById('numW').value = personnel.numW || '';
            document.getElementById('addMail').value = personnel.addMail || personnelEmail || '';
            document.getElementById('nationalite').value = personnel.nationalite || '';
            document.getElementById('diplome').value = personnel.diplome || '';
            document.getElementById('certificat').value = personnel.certificat || '';
            document.getElementById('categorie_id').value = personnel.categorie_id || '';
            document.getElementById('cycle_id').value = personnel.cycle_id || '';
            console.log(personnel.id_atlas);
            document.getElementById('id_atlas').value = personnel.id_atlas || '';
            document.getElementById('zone_residence').value = personnel.zone_residence || '';
            console.log(personnel.situation_handicap);
            document.getElementById('situation_handicap').value = personnel.situation_handicap || '';
        }

        function updateOverview(personnel, missingFields) {
            const fields = Array.isArray(missingFields) ? missingFields : [];
            const total = Object.keys(labelMap).length;
            const missing = fields.length;
            const filled = Math.max(total - missing, 0);
            const percent = total ? Math.round((filled / total) * 100) : 0;

            completionBar.style.width = `${percent}%`;
            completionLabel.textContent = `${percent}%`;
            completionBadge.textContent = `${percent}%`;
            filledCount.textContent = filled;
            missingCount.textContent = missing;

            if (!personnel) {
                missingFieldsElement.textContent = 'Aucun profil chargé.';
                return;
            }

            if (!fields.length) {
                missingFieldsElement.textContent = 'Aucun champ manquant.';
                return;
            }

            missingFieldsElement.innerHTML = '';
            fields.forEach(field => {
                const badge = document.createElement('span');
                badge.className = 'missing-badge';
                badge.textContent = labelMap[field] || field;
                missingFieldsElement.appendChild(badge);
            });
        }

        function updateStatus(isComplete) {
            statusBadge.textContent = isComplete ? 'Profil complet' : 'Profil incomplet';
            statusBadge.className = isComplete ? 'fw-bold text-success' : 'fw-bold text-warning';
            saveButton.disabled = !!isComplete;
            saveButton.textContent = isComplete ? 'Mettre à jour' : 'Enregistrer';
        }

        function setFormDisabled(disabled) {
            Array.from(form.elements).forEach(element => {
                if (element.tagName.toLowerCase() !== 'button') {
                    element.disabled = disabled;
                }
            });
        }

        function setLoading(loading) {
            loadProfileButton.disabled = loading;
            refreshButton.disabled = loading || !personnelEmail;
            refreshButtonBottom.disabled = loading || !personnelEmail;
            loadProfileButton.textContent = loading ? 'Chargement...' : 'Charger le profil';
            refreshButton.textContent = loading ? 'Rechargement...' : 'Recharger';
            refreshButtonBottom.textContent = loading ? 'Rechargement...' : 'Recharger';
        }

        function showAlert(type, message) {
            alertBox.className = `alert alert-${type} mb-3`;
            alertBox.textContent = message;
            alertBox.classList.remove('d-none');
        }

        function clearAlert() {
            alertBox.className = 'alert d-none mb-3';
            alertBox.textContent = '';
        }

        async function safeJsonMessage(response) {
            try {
                const body = await response.json();
                return body.message || body.error || null;
            } catch (e) {
                return null;
            }
        }
    </script>
</body>

</html>