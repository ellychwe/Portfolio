/* ── Config (injected by layout.php via window.ADMIN) ──────────────────────── */
const BASE   = window.ADMIN.baseUrl;
const CSRF_H = window.ADMIN.csrfHeader;
let   csrf   = window.ADMIN.csrfToken;

/* ════════════════════════════════════════════════════════════════════════════
   UTILITIES
════════════════════════════════════════════════════════════════════════════ */

/** Show a Bootstrap toast at the bottom-right */
function toast(msg, ok = true) {
    const id = 't' + Date.now();
    document.getElementById('toast-area').insertAdjacentHTML('beforeend', `
        <div id="${id}" class="toast align-items-center text-white border-0
            ${ok ? 'bg-success' : 'bg-danger'}" role="alert">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi ${ok ? 'bi-check-circle-fill' : 'bi-x-circle-fill'}"></i>${msg}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
            </div>
        </div>`);
    const el = document.getElementById(id);
    new bootstrap.Toast(el, { delay: 3000 }).show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
}

/** Toggle the loading/spinner state of a button */
function setLoading(btn, on) {
    btn.classList.toggle('saving', on);
    btn.disabled = on;
}

/** Keep CSRF token fresh after each response */
function updateCsrf(res) {
    const t = res.headers.get('X-CSRF-TOKEN');
    if (t) csrf = t;
}

/** POST JSON body */
async function postJSON(url, body) {
    const res = await fetch(BASE + url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            [CSRF_H]: csrf
        },
        body: JSON.stringify(body)
    });
    updateCsrf(res);
    return res.json();
}

/** POST FormData (for file uploads) */
async function postForm(url, fd) {
    const res = await fetch(BASE + url, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            [CSRF_H]: csrf
        },
        body: fd
    });
    updateCsrf(res);
    return res.json();
}

/** Live image preview when a file input changes */
function previewImg(input, previewId) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => document.getElementById(previewId).src = e.target.result;
    reader.readAsDataURL(file);
}

/** Get the value of an input/textarea by id */
const val = id => (document.getElementById(id) || {}).value || '';

/** Get the checked state of a checkbox by id */
const isChecked = id => !!(document.getElementById(id) || {}).checked;

/** Sidebar nav click — scroll to section, update active link */
function navClick(link, sectionId) {
    document.querySelectorAll('#sidebar .nav-link').forEach(a => a.classList.remove('active'));
    link.classList.add('active');
    document.getElementById(sectionId)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    document.getElementById('sidebar').classList.remove('show'); // close on mobile
}

/** Rename all element IDs inside a container from oldSuffix → newSuffix */
function renameIds(container, oldSuffix, newSuffix) {
    container.querySelectorAll(`[id$="-${oldSuffix}"]`).forEach(el => {
        el.id = el.id.replace('-' + oldSuffix, '-' + newSuffix);
    });
}

/** Recount items and update both stat cards and section badges */
function updateBadge() {
    const p = document.querySelectorAll('#projects-list .item-block').length;
    const e = document.querySelectorAll('#experience-list .item-block').length;
    const s = document.querySelectorAll('#skills-list [data-id]').length;

    ['stat-projects', 'badge-projects'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = p;
    });
    ['stat-exp', 'badge-exp'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = e;
    });
    ['stat-skills', 'badge-skills'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = s;
    });
}

/* ════════════════════════════════════════════════════════════════════════════
   HERO
════════════════════════════════════════════════════════════════════════════ */
async function saveHero(btn) {
    setLoading(btn, true);
    try {
        const d = await postJSON('admin/updateHero', {
            name:        val('hero-name'),
            title:       val('hero-title'),
            description: val('hero-description')
        });
        toast(d.success ? 'Hero saved!' : (d.message || 'Failed.'), d.success);
    } catch {
        toast('Error saving hero.', false);
    }
    setLoading(btn, false);
}

/* ════════════════════════════════════════════════════════════════════════════
   PROJECTS
════════════════════════════════════════════════════════════════════════════ */
async function saveProject(btn, id) {
    setLoading(btn, true);
    const fd = new FormData();
    fd.append('title',       val('proj-title-' + id));
    fd.append('description', val('proj-desc-'  + id));
    fd.append('link',        val('proj-link-'  + id));
    fd.append('is_major',    isChecked('proj-major-' + id) ? 1 : 0);
    fd.append('group_label', val('proj-group-' + id));
    const img = document.getElementById('proj-image-' + id)?.files[0];
    if (img) fd.append('image', img);
    try {
        const d = await postForm('admin/updateProject/' + id, fd);
        if (d.success) {
            btn.closest('.item-block').querySelector('.fw-semibold.small').innerHTML =
                `<i class="bi bi-folder me-1"></i>${val('proj-title-' + id)}`;
        }
        toast(d.success ? 'Project saved!' : (d.message || 'Failed.'), d.success);
    } catch {
        toast('Error saving project.', false);
    }
    setLoading(btn, false);
}

function addProjectRow() {
    const tmp = '__new_' + Date.now();
    document.getElementById('projects-list').insertAdjacentHTML('beforeend', `
    <div class="item-block p-3" data-id="${tmp}" id="proj-row-${tmp}">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="fw-semibold small text-primary">
                <i class="bi bi-folder me-1"></i>New Project
            </span>
            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm" onclick="createProject(this,'${tmp}')">
                    <span class="spinner-border spinner-border-sm me-1"></span>
                    <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save</span>
                </button>
                <button class="btn btn-outline-danger btn-sm"
                    onclick="this.closest('.item-block').remove();updateBadge()">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-2 d-flex flex-column align-items-center gap-2">
                <img src="" class="img-thumb" id="proj-preview-${tmp}" style="background:#f5f2fd">
                <input type="file" class="form-control form-control-sm"
                    id="proj-image-${tmp}" accept="image/*"
                    onchange="previewImg(this,'proj-preview-${tmp}')">
            </div>
            <div class="col-md-10"><div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Title</label>
                    <input type="text" class="form-control form-control-sm"
                        id="proj-title-${tmp}" placeholder="Project title">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Project URL</label>
                    <input type="text" class="form-control form-control-sm"
                        id="proj-link-${tmp}" placeholder="https://...">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Description</label>
                    <textarea class="form-control form-control-sm"
                        id="proj-desc-${tmp}" rows="2"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Group Label</label>
                    <input type="text" class="form-control form-control-sm"
                        id="proj-group-${tmp}" placeholder="Major Project: ...">
                </div>
                <div class="col-md-6 d-flex align-items-end pb-1">
                    <div class="form-check form-switch ms-2">
                        <input class="form-check-input" type="checkbox" id="proj-major-${tmp}">
                        <label class="form-check-label small fw-semibold"
                            for="proj-major-${tmp}">Major project</label>
                    </div>
                </div>
            </div></div>
        </div>
    </div>`);
    document.getElementById('proj-row-' + tmp)?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

async function createProject(btn, tmp) {
    setLoading(btn, true);
    const fd = new FormData();
    fd.append('title',       val('proj-title-' + tmp));
    fd.append('description', val('proj-desc-'  + tmp));
    fd.append('link',        val('proj-link-'  + tmp));
    fd.append('is_major',    isChecked('proj-major-' + tmp) ? 1 : 0);
    fd.append('group_label', val('proj-group-' + tmp));
    const img = document.getElementById('proj-image-' + tmp)?.files[0];
    if (img) fd.append('image', img);
    try {
        const d = await postForm('admin/addProject', fd);
        if (d.success && d.id) {
            const row = btn.closest('.item-block');
            row.dataset.id = d.id;
            renameIds(row, tmp, d.id);
            btn.setAttribute('onclick', `saveProject(this,${d.id})`);
            row.querySelector('.btn-outline-danger')
               .setAttribute('onclick', `deleteItem('project',${d.id},this)`);
            row.removeAttribute('id');
        }
        toast(d.success ? 'Project added!' : (d.message || 'Failed.'), d.success);
        updateBadge();
    } catch {
        toast('Error adding project.', false);
    }
    setLoading(btn, false);
}

/* ════════════════════════════════════════════════════════════════════════════
   EXPERIENCE
════════════════════════════════════════════════════════════════════════════ */
async function saveExperience(btn, id) {
    setLoading(btn, true);
    try {
        const d = await postJSON('admin/updateExperience/' + id, {
            title:      val('exp-title-'   + id),
            role:       val('exp-role-'    + id),
            start_date: val('exp-start-'   + id),
            end_date:   val('exp-end-'     + id),
            details:    val('exp-details-' + id)
        });
        if (d.success) {
            btn.closest('.item-block').querySelector('.fw-semibold.small').innerHTML =
                `<i class="bi bi-briefcase me-1"></i>${val('exp-role-' + id)} — ${val('exp-title-' + id)}`;
        }
        toast(d.success ? 'Experience saved!' : (d.message || 'Failed.'), d.success);
    } catch {
        toast('Error saving experience.', false);
    }
    setLoading(btn, false);
}

function addExpRow() {
    const tmp = '__new_' + Date.now();
    document.getElementById('experience-list').insertAdjacentHTML('beforeend', `
    <div class="item-block p-3" data-id="${tmp}" id="exp-row-${tmp}">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="fw-semibold small text-primary">
                <i class="bi bi-briefcase me-1"></i>New Entry
            </span>
            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm" onclick="createExperience(this,'${tmp}')">
                    <span class="spinner-border spinner-border-sm me-1"></span>
                    <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save</span>
                </button>
                <button class="btn btn-outline-danger btn-sm"
                    onclick="this.closest('.item-block').remove();updateBadge()">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>
        </div>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Organisation / Company</label>
                <input type="text" class="form-control form-control-sm"
                    id="exp-title-${tmp}" placeholder="e.g. The Panicle">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Your Role</label>
                <input type="text" class="form-control form-control-sm"
                    id="exp-role-${tmp}" placeholder="e.g. Managing Editor">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Start Date</label>
                <input type="text" class="form-control form-control-sm"
                    id="exp-start-${tmp}" placeholder="August 2022">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">End Date</label>
                <input type="text" class="form-control form-control-sm"
                    id="exp-end-${tmp}" placeholder="Present">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">
                    Details — one bullet point per line
                </label>
                <textarea class="form-control form-control-sm"
                    id="exp-details-${tmp}" rows="4"
                    placeholder="Developed a full-stack system.&#10;Built responsive interfaces."></textarea>
            </div>
        </div>
    </div>`);
    document.getElementById('exp-row-' + tmp)?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

async function createExperience(btn, tmp) {
    setLoading(btn, true);
    try {
        const d = await postJSON('admin/addExperience', {
            title:      val('exp-title-'   + tmp),
            role:       val('exp-role-'    + tmp),
            start_date: val('exp-start-'   + tmp),
            end_date:   val('exp-end-'     + tmp),
            details:    val('exp-details-' + tmp)
        });
        if (d.success && d.id) {
            const row = btn.closest('.item-block');
            row.dataset.id = d.id;
            renameIds(row, tmp, d.id);
            btn.setAttribute('onclick', `saveExperience(this,${d.id})`);
            row.querySelector('.btn-outline-danger')
               .setAttribute('onclick', `deleteItem('experience',${d.id},this)`);
            row.removeAttribute('id');
        }
        toast(d.success ? 'Experience added!' : (d.message || 'Failed.'), d.success);
        updateBadge();
    } catch {
        toast('Error adding experience.', false);
    }
    setLoading(btn, false);
}

/* ════════════════════════════════════════════════════════════════════════════
   SKILLS
════════════════════════════════════════════════════════════════════════════ */
async function saveSkill(btn, id) {
    setLoading(btn, true);
    const fd = new FormData();
    fd.append('name', val('skill-name-' + id));
    const img = document.getElementById('skill-image-' + id)?.files[0];
    if (img) fd.append('image', img);
    try {
        const d = await postForm('admin/updateSkill/' + id, fd);
        toast(d.success ? 'Skill saved!' : (d.message || 'Failed.'), d.success);
    } catch {
        toast('Error saving skill.', false);
    }
    setLoading(btn, false);
}

function addSkillRow() {
    const tmp = '__new_' + Date.now();
    document.getElementById('skills-list').insertAdjacentHTML('beforeend', `
    <div class="col-6 col-sm-4 col-md-3 col-xl-2" id="skill-col-${tmp}">
        <div class="item-block p-3 text-center h-100 d-flex flex-column align-items-center gap-2">
            <div class="d-flex justify-content-end w-100">
                <button class="btn btn-outline-danger btn-sm py-0 px-1"
                    onclick="document.getElementById('skill-col-${tmp}').remove();updateBadge()">
                    <i class="bi bi-trash3" style="font-size:.8rem"></i>
                </button>
            </div>
            <img src="" class="img-thumb-sm" id="skill-preview-${tmp}" style="background:#f5f2fd">
            <input type="text" class="form-control form-control-sm text-center"
                id="skill-name-${tmp}" placeholder="Skill name">
            <input type="file" class="form-control form-control-sm"
                id="skill-image-${tmp}" accept="image/*"
                onchange="previewImg(this,'skill-preview-${tmp}')">
            <button class="btn btn-primary btn-sm w-100" onclick="createSkill(this,'${tmp}')">
                <span class="spinner-border spinner-border-sm me-1"></span>
                <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save</span>
            </button>
        </div>
    </div>`);
}

async function createSkill(btn, tmp) {
    setLoading(btn, true);
    const fd = new FormData();
    fd.append('name', val('skill-name-' + tmp));
    const img = document.getElementById('skill-image-' + tmp)?.files[0];
    if (img) fd.append('image', img);
    try {
        const d = await postForm('admin/addSkill', fd);
        if (d.success && d.id) {
            const col = document.getElementById('skill-col-' + tmp);
            col.id = 'skill-col-' + d.id;
            col.dataset.id = d.id;
            renameIds(col, tmp, d.id);
            btn.setAttribute('onclick', `saveSkill(this,${d.id})`);
            col.querySelector('.btn-outline-danger')
               .setAttribute('onclick', `deleteItem('skill',${d.id},this)`);
        }
        toast(d.success ? 'Skill added!' : (d.message || 'Failed.'), d.success);
        updateBadge();
    } catch {
        toast('Error adding skill.', false);
    }
    setLoading(btn, false);
}

/* ════════════════════════════════════════════════════════════════════════════
   ABOUT
════════════════════════════════════════════════════════════════════════════ */
async function saveAbout(btn) {
    setLoading(btn, true);
    const fd = new FormData();
    fd.append('content', val('about-content'));
    const img = document.getElementById('about-image')?.files[0];
    if (img) fd.append('image', img);
    try {
        const d = await postForm('admin/updateAbout', fd);
        toast(d.success ? 'About saved!' : (d.message || 'Failed.'), d.success);
    } catch {
        toast('Error saving about.', false);
    }
    setLoading(btn, false);
}

/* ════════════════════════════════════════════════════════════════════════════
   SOCIAL LINKS
════════════════════════════════════════════════════════════════════════════ */
async function saveSocial(btn) {
    setLoading(btn, true);
    try {
        const d = await postJSON('admin/updateSocial', {
            instagram: val('social-instagram'),
            linkedin:  val('social-linkedin'),
            github:    val('social-github')
        });
        toast(d.success ? 'Social links saved!' : (d.message || 'Failed.'), d.success);
    } catch {
        toast('Error saving social links.', false);
    }
    setLoading(btn, false);
}

/* ════════════════════════════════════════════════════════════════════════════
   DELETE
════════════════════════════════════════════════════════════════════════════ */
async function deleteItem(type, id, btn) {
    if (!confirm(`Delete this ${type}? This cannot be undone.`)) return;
    try {
        const d = await postJSON(`admin/delete/${type}/${id}`, {});
        if (d.success) {
            const target = btn.closest('[data-id]') || btn.closest('[id^="skill-col-"]');
            target?.remove();
            toast(type.charAt(0).toUpperCase() + type.slice(1) + ' deleted.');
            updateBadge();
        } else {
            toast(d.message || 'Delete failed.', false);
        }
    } catch {
        toast('Error deleting.', false);
    }
}

/* ════════════════════════════════════════════════════════════════════════════
   SCROLL SPY — highlight sidebar link for the visible section
════════════════════════════════════════════════════════════════════════════ */
window.addEventListener('scroll', () => {
    let current = 'hero';
    ['hero', 'projects', 'experience', 'skills', 'about', 'social'].forEach(s => {
        const el = document.getElementById('section-' + s);
        if (el && el.getBoundingClientRect().top < 100) current = s;
    });
    document.querySelectorAll('#sidebar .nav-link').forEach(a => {
        a.classList.toggle('active', a.getAttribute('href') === '#section-' + current);
    });
}, { passive: true });