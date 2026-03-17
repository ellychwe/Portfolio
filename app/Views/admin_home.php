<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard – Karylle Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f2fd;
        }

        :root {
            --bs-primary: #6f42c1;
            --bs-primary-rgb: 111, 66, 193;
        }

        .bg-primary {
            background-color: #6f42c1 !important;
        }

        .btn-primary {
            background-color: #6f42c1 !important;
            border-color: #6f42c1 !important;
        }

        .btn-primary:hover {
            background-color: #59359c !important;
            border-color: #59359c !important;
        }

        .btn-outline-primary {
            color: #6f42c1 !important;
            border-color: #6f42c1 !important;
        }

        .btn-outline-primary:hover {
            background-color: #6f42c1 !important;
            color: #fff !important;
        }

        .text-primary {
            color: #6f42c1 !important;
        }

        .border-primary {
            border-color: #6f42c1 !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6f42c1;
            box-shadow: 0 0 0 .2rem rgba(111, 66, 193, .2);
        }

        .form-check-input:checked {
            background-color: #6f42c1;
            border-color: #6f42c1;
        }

        #sidebar {
            width: 250px;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #e9e4f5;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
        }

        #sidebar .nav-link {
            font-size: .875rem;
            font-weight: 500;
            color: #555;
            border-radius: .5rem;
            padding: .55rem 1rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        #sidebar .nav-link:hover {
            background: #f0eafa;
            color: #6f42c1;
        }

        #sidebar .nav-link.active {
            background: #ede9f8;
            color: #6f42c1;
            font-weight: 600;
        }

        #sidebar .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 1rem;
        }

        #main-wrap {
            margin-left: 250px;
        }

        #topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: #fff;
            border-bottom: 1px solid #e9e4f5;
        }

        .section-card {
            border: 1px solid #e9e4f5 !important;
            border-radius: 1rem !important;
        }

        .item-block {
            background: #faf8ff;
            border: 1px solid #e9e4f5;
            border-radius: .75rem;
        }

        .img-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: .5rem;
            border: 2px solid #e9e4f5;
        }

        .img-thumb-sm {
            width: 52px;
            height: 52px;
            object-fit: contain;
            border-radius: .4rem;
            border: 2px solid #e9e4f5;
        }

        .btn .spinner-border {
            display: none;
            width: 1rem;
            height: 1rem;
        }

        .btn.saving .spinner-border {
            display: inline-block;
        }

        .btn.saving .btn-label {
            display: none;
        }

        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform .25s;
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #main-wrap {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div id="sidebar" class="p-0">
        <div class="d-flex align-items-center gap-2 px-3 py-3 border-bottom" style="border-color:#e9e4f5!important">
            <div class="bg-primary rounded-2 d-flex align-items-center justify-content-center text-white fw-bold"
                style="width:36px;height:36px;font-size:.95rem">K.</div>
            <div>
                <div class="fw-semibold" style="font-size:.9rem;line-height:1.2">Portfolio Admin</div>
                <div class="text-muted" style="font-size:.7rem">Dashboard</div>
            </div>
        </div>
        <div class="flex-grow-1 p-2 overflow-auto">
            <div class="text-uppercase text-muted px-2 py-2"
                style="font-size:.65rem;letter-spacing:.08em;font-weight:600">Content</div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link active" href="#section-hero" onclick="navClick(this,'section-hero');return false"><i
                        class="bi bi-person-circle"></i> Hero</a>
                <a class="nav-link" href="#section-projects" onclick="navClick(this,'section-projects');return false"><i
                        class="bi bi-folder2-open"></i> Projects</a>
                <a class="nav-link" href="#section-experience"
                    onclick="navClick(this,'section-experience');return false"><i class="bi bi-briefcase"></i>
                    Experience</a>
                <a class="nav-link" href="#section-skills" onclick="navClick(this,'section-skills');return false"><i
                        class="bi bi-stars"></i> Skills</a>
            </nav>
            <div class="text-uppercase text-muted px-2 py-2 mt-2"
                style="font-size:.65rem;letter-spacing:.08em;font-weight:600">Settings</div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link" href="#section-about" onclick="navClick(this,'section-about');return false"><i
                        class="bi bi-info-circle"></i> About Me</a>
                <a class="nav-link" href="#section-contact" onclick="navClick(this,'section-contact');return false"><i
                        class="bi bi-info-circle"></i> Contact</a>
                <a class="nav-link" href="#section-social" onclick="navClick(this,'section-social');return false"><i
                        class="bi bi-share"></i> Social Links</a>
            </nav>
            <div class="text-uppercase text-muted px-2 py-2 mt-2"
                style="font-size:.65rem;letter-spacing:.08em;font-weight:600">Site</div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link" href="<?= base_url('home') ?>" target="_blank"><i class="bi bi-eye"></i> View Live
                    Site</a>
                <a class="nav-link text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i>
                    Logout</a>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-2 px-3 py-3 border-top" style="border-color:#e9e4f5!important">
            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center text-primary fw-bold"
                style="width:34px;height:34px;font-size:.8rem">K</div>
            <div>
                <div style="font-size:.8rem;font-weight:600">Karylle</div>
                <div class="text-muted" style="font-size:.7rem">Administrator</div>
            </div>
        </div>
    </div>

    <div id="main-wrap">
        <nav id="topbar" class="navbar px-4 py-0" style="height:60px">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-md-none border-0"
                    onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <span class="fw-semibold" style="font-size:.95rem">Dashboard</span>
                </div>
            </div>
            <div class="ms-auto">
                <a href="<?= base_url('home') ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Preview Site
                </a>
            </div>
        </nav>

        <div class="container-fluid px-4 py-4">


            <div class="card section-card shadow-none mb-4" id="section-hero">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between"
                    style="border-color:#e9e4f5;border-radius:1rem 1rem 0 0!important">
                    <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-person-circle text-primary"></i> Hero Section
                    </h6>
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveHero(this)">
                        <span class="spinner-border spinner-border-sm me-1" style="display:none;"></span>
                        <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save Changes</span>
                    </button>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Name</label>
                            <input type="text" class="form-control" id="hero-name"
                                value="<?= esc($hero['name'] ?? 'Karylle') ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Role</label>
                            <input type="text" class="form-control" id="hero-role"
                                value="<?= esc($hero['role'] ?? 'Web Developer') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Short Bio</label>
                            <textarea class="form-control" id="hero-description"
                                rows="3"><?= esc($hero['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PROJECTS -->
            <div class="card section-card shadow-none mb-4" id="section-projects">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between"
                    style="border-color:#e9e4f5;border-radius:1rem 1rem 0 0!important">

                    <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-folder2-open text-primary"></i> Projects
                    </h6>

                    <button class="btn btn-outline-primary btn-sm" onclick="addProjectRow()">
                        <i class="bi bi-plus-lg me-1"></i>Add Project
                    </button>
                </div>

                <div class="card-body">
                    <div id="projects-list" class="d-flex flex-column gap-3">

                        <?php foreach ($projects ?? [] as $p): ?>

                        <?php endforeach; ?>

                    </div>
                </div>

                <div class="card-body">
                    <?php if(!empty($projects)): ?>
                        <div class="row g-4">
                        <?php foreach($projects as $p): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <?php if (!empty($p['image']) && file_exists(FCPATH . 'uploads/' . $p['image'])): ?>
                                        <img src="<?= base_url('uploads/' . $p['image']) ?>" 
                                            alt="<?= esc($p['title']) ?>" 
                                            class="card-img-top img-fluid rounded-top">
                                    <?php endif; ?>

                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title text-primary fw-bold"><?= esc($p['title']) ?></h5>
                                        <p class="card-text text-muted flex-grow-1"><?= esc($p['description']) ?></p>

                                        <?php
                                        $features = !empty($p['features']) ? json_decode($p['features'], true) : [];
                                        ?>
                                        <?php if (!empty($features)): ?>
                                            <div class="mt-3 d-flex flex-wrap gap-2">
                                                <?php foreach ($features as $f): ?>
                                                    <span class="badge rounded-pill border border-primary text-primary py-1 px-3">
                                                        <i class="fa-solid fa-check me-1"></i><?= esc($f) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if(!empty($p['link'])): ?>
                                            <a href="<?= esc($p['link']) ?>" target="_blank" class="btn btn-outline-primary btn-sm mt-3 w-100">
                                                View Project
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No projects found.</p>
                    <?php endif; ?>
                </div>
        </div>

            <!-- EXPERIENCE -->
            <div class="card section-card shadow-none mb-4" id="section-experience">

                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between"
                    style="border-color:#e9e4f5;border-radius:1rem 1rem 0 0!important">
                    <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-briefcase text-primary"></i> Experience
                    </h6>
                        <button type="button" class="btn btn-success btn-sm" onclick="addExperience()">
                            <span class="spinner-border spinner-border-sm me-1" style="display:none;"></span>
                            <span class="btn-label">
                            <i class="bi bi-plus me-1"></i> Add Experience
                            </span>
                        </button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveExperience(this)">
                        <span class="spinner-border spinner-border-sm me-1" style="display:none;"></span>
                        <span class="btn-label">
                            <i class="bi bi-check2 me-1"></i>Save Experience
                        </span>
                    </button>
                </div>
                    </form>
                

                <div class="card-body">
                    <?php if(!empty($experiences)): ?>
                        <div class="row g-4">
                            <?php foreach($experiences as $exp): ?>
                                <div class="col-md-12">
                                    <div class="card h-100 shadow-sm border-0">
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title text-primary fw-bold"><?= esc($exp['title']) ?></h5>
                                            <?php if(!empty($exp['role'])): ?>
                                                <p class="text-muted mb-2"><strong>Role:</strong> <?= esc($exp['role']) ?></p>
                                            <?php endif; ?>

                                            <?php if(!empty($exp['start_date']) || !empty($exp['end_date'])): ?>
                                                <p class="text-muted mb-2">
                                                    <i class="fa-regular fa-calendar me-1"></i>
                                                    <?= esc($exp['start_date'] ?? '') ?> - <?= esc($exp['end_date'] ?? 'Present') ?>
                                                </p>
                                            <?php endif; ?>

                                            <?php if(!empty($exp['details'])): ?>
                                                <p class="card-text text-muted flex-grow-1"><?= esc($exp['details']) ?></p>
                                            <?php endif; ?>

                                            <?php if(!empty($exp['skills'])): ?>
                                                <?php
                                                $skills = json_decode($exp['skills'], true) ?? [];
                                                ?>
                                                <div class="mt-3 d-flex flex-wrap gap-2">
                                                    <?php foreach($skills as $skill): ?>
                                                        <span class="badge rounded-pill border border-primary text-primary py-1 px-3">
                                                            <?= esc($skill) ?>
                                                        </span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No experience entries found.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- SKILLS -->
            <div class="card section-card shadow-none mb-4" id="section-skills">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between"
                    style="border-color:#e9e4f5;border-radius:1rem 1rem 0 0!important">
                    <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-stars text-primary"></i> Skills
                    </h6>
                    <button class="btn btn-outline-primary btn-sm" onclick="addSkillRow()">
                        <i class="bi bi-plus-lg me-1"></i>Add Skill
                    </button>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3" id="skills-list">
                        <?php foreach ($skills ?? [] as $sk): ?>
                        <div class="col-12" data-id="<?= $sk['id'] ?>" id="skill-row-<?= $sk['id'] ?>">
                            <div class="d-flex align-items-center gap-2">
                                <input type="text" class="form-control form-control-sm" 
                                    id="skill-name-<?= $sk['id'] ?>" value="<?= esc($sk['name']) ?>" placeholder="Skill Name">
                                <input type="number" class="form-control form-control-sm" 
                                    id="skill-percent-<?= $sk['id'] ?>" value="<?= esc($sk['percent']) ?>" placeholder="%" min="0" max="100">
                                <button class="btn btn-primary btn-sm" onclick="saveSkill(this,<?= $sk['id'] ?>)">
                                    Save
                                </button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteSkill(<?= $sk['id'] ?>, this)">
                                    Delete
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ABOUT -->
                <div class="card section-card shadow-none mb-4" id="section-about">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between"
                    style="border-color:#e9e4f5;border-radius:1rem 1rem 0 0!important">
                    <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle text-primary"></i> About Me
                    </h6>
                    <button class="btn btn-primary btn-sm" onclick="saveAbout(this)">
                        <span class="spinner-border spinner-border-sm" style="display:none"></span>
                        <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save Changes</span>
                    </button>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 align-items-start">
                        <div class="col-md-3 text-center">
                            <img src="<?= !empty($about['image']) ? base_url('uploads/' . $about['image']) : base_url('images/me.png') ?>"
                                id="about-preview" class="rounded-3 border mb-2"
                                style="width:130px;height:150px;object-fit:cover;border-color:#e9e4f5!important">
                            <label class="form-label fw-semibold small d-block">About Photo</label>
                            <input type="file" class="form-control form-control-sm" id="about-image" accept="image/*"
                                onchange="previewImg(this,'about-preview')">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label fw-semibold small">About Content</label>
                            <textarea class="form-control" id="about-content" rows="8"><?= esc($about['content'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card section-card shadow-none mb-4" id="section-contact">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between"
                style="border-color:#e9e4f5;border-radius:1rem 1rem 0 0!important">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle text-primary"></i> Contact
                </h6>
                <button class="btn btn-primary btn-sm" onclick="saveContacts(this)">
                    <span class="spinner-border spinner-border-sm" style="display:none"></span>
                    <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save Changes</span>
                </button>
            </div>

            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3" id="contact-list">
                    <?php foreach ($social ?? [] as $idx => $item): ?>
                        <div class="input-group contact-item" data-index="<?= $idx ?>">
                            <span class="input-group-text bg-primary bg-opacity-10 border-0 text-primary"
                                style="width:44px;justify-content:center">
                                <i class="bi <?= $item['icon'] ?? 'bi-link-45deg' ?>"></i>
                            </span>
                            <input type="text" class="form-control contact-platform" 
                                placeholder="Platform" value="<?= esc($item['platform'] ?? '') ?>">
                            <input type="url" class="form-control contact-url" 
                                placeholder="https://example.com" value="<?= esc($item['url'] ?? '') ?>">
                            <button class="btn btn-outline-danger" type="button" onclick="removeContact(this)">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="btn btn-sm btn-outline-primary mt-3" type="button" onclick="addContact()">
                    <i class="bi bi-plus"></i> Add Contact
                </button>
            </div>

            <div class="card-body">
                <?php if(!empty($contacts)): ?>
                    <div class="row g-4">
                        <?php foreach($contacts as $c): ?>
                            <div class="col-md-6 col-lg-6">
                                <div class="card h-100 shadow-sm border-0 d-flex flex-column align-items-start p-3">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <i class="<?= esc($c['icon']) ?> text-primary fs-4"></i>
                                        <h6 class="mb-0 fw-bold"><?= ucfirst(esc($c['platform'])) ?></h6>
                                    </div>

                                    <?php if(!empty($c['url'])): ?>
                                        <a href="<?= esc($c['url']) ?>" target="_blank" class="text-decoration-none text-muted mb-2">
                                            <?= esc($c['url']) ?>
                                        </a>
                                    <?php endif; ?>

                                    <div class="mt-auto d-flex gap-2">
                                        <!-- Edit / Save button -->
                                        <button class="btn btn-primary btn-sm" onclick="saveContact(this,<?= $c['id'] ?>)">
                                            <i class="bi bi-check2 me-1"></i>Save
                                        </button>

                                        <!-- Delete button -->
                                        <button class="btn btn-outline-danger btn-sm" onclick="deleteItem('contact',<?= $c['id'] ?>,this)">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No contacts found.</p>
                <?php endif; ?>
            </div>
        </div>
                   
        
            <!-- SOCIAL -->
            <div class="card section-card shadow-none mb-4" id="section-social">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between"
                    style="border-color:#e9e4f5;border-radius:1rem 1rem 0 0!important">
                    <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-share text-primary"></i> Social Links
                    </h6>
                    <button class="btn btn-primary btn-sm" onclick="saveSocial(this)">
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save Changes</span>
                    </button>
                </div>
                <div class="card-body p-4">
                    <?php
                    $platforms = [
                        'instagram' => ['icon' => 'bi-instagram', 'label' => 'Instagram'],
                        'linkedin' => ['icon' => 'bi-linkedin', 'label' => 'LinkedIn'],
                        'github' => ['icon' => 'bi-github', 'label' => 'GitHub'],
                    ];
                    $socialMap = [];
                    foreach ($social ?? [] as $s) {
                        $socialMap[$s['platform']] = $s['url'];
                    }
                    ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($platforms as $key => $meta): ?>
                            <div class="input-group">
                                <span class="input-group-text bg-primary bg-opacity-10 border-0 text-primary"
                                    style="width:44px;justify-content:center">
                                    <i class="bi <?= $meta['icon'] ?>"></i>
                                </span>
                                <span class="input-group-text bg-white" style="font-size:.82rem;min-width:90px">
                                    <?= $meta['label'] ?>
                                </span>
                                <input type="url" class="form-control" id="social-<?= $key ?>"
                                    value="<?= esc($socialMap[$key] ?? '#') ?>"
                                    placeholder="https://<?= $key ?>.com/yourprofile">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div id="toast-area" class="position-fixed bottom-0 end-0 p-3" style="z-index:1050"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const BASE = '<?= base_url() ?>';
        const CSRF_H = '<?= csrf_header() ?>';
        let csrf = '<?= csrf_hash() ?>';

        function toast(msg, ok = true) {
            const id = 't' + Date.now();
            document.getElementById('toast-area').insertAdjacentHTML('beforeend',
                `<div id="${id}" class="toast align-items-center text-white border-0 ${ok ? 'bg-success' : 'bg-danger'}" role="alert">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi ${ok ? 'bi-check-circle-fill' : 'bi-x-circle-fill'}"></i>${msg}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`);
            const el = document.getElementById(id);
            new bootstrap.Toast(el, { delay: 3000 }).show();
            el.addEventListener('hidden.bs.toast', () => el.remove());
        }
        function setLoading(btn, on) { btn.classList.toggle('saving', on); btn.disabled = on; }
        function updateCsrf(res) { const t = res.headers.get('X-CSRF-TOKEN'); if (t) csrf = t; }
        async function postJSON(url, body) {
            const res = await fetch(BASE + url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', [CSRF_H]: csrf },
                body: JSON.stringify(body)
            });
            updateCsrf(res); return res.json();
        }
        async function postForm(url, fd) {
            const res = await fetch(BASE + url, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', [CSRF_H]: csrf }, body: fd
            });
            updateCsrf(res); return res.json();
        }
        function previewImg(input, id) {
            const f = input.files[0]; if (!f) return;
            const r = new FileReader();
            r.onload = e => document.getElementById(id).src = e.target.result;
            r.readAsDataURL(f);
        }
        const val = id => (document.getElementById(id) || {}).value || '';
        const checked = id => !!(document.getElementById(id) || {}).checked;
        function navClick(link, sid) {
            document.querySelectorAll('#sidebar .nav-link').forEach(a => a.classList.remove('active'));
            link.classList.add('active');
            document.getElementById(sid)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.getElementById('sidebar').classList.remove('show');
        }
        function renameIds(el, o, n) {
            el.querySelectorAll(`[id$="-${o}"]`).forEach(e => { e.id = e.id.replace('-' + o, '-' + n); });
        }
        function updateBadge() {
            const p = document.querySelectorAll('#projects-list .item-block').length;
            const e = document.querySelectorAll('#experience-list .item-block').length;
            const s = document.querySelectorAll('#skills-list [data-id], #skills-list [id^="skill-col-"]').length;
            ['stat-projects', 'badge-projects'].forEach(id => document.getElementById(id).textContent = p);
            ['stat-exp', 'badge-exp'].forEach(id => document.getElementById(id).textContent = e);
            ['stat-skills', 'badge-skills'].forEach(id => document.getElementById(id).textContent = s);
        }

        function saveHero(button) {

            const name = document.getElementById('hero-name').value;
            const role = document.getElementById('hero-role').value;
            const description = document.getElementById('hero-description').value;

            fetch('<?= base_url("admin/saveHero") ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    name: name,
                    role: role,
                    description: description
                })
            })
                .then(res => res.json())
                .then(data => {
                    console.log(data);
                    alert("Saved successfully!");
                });
        }
        /* Projects */
        function saveProject(button, id) {
            const title = document.getElementById(`proj-title-${id}`).value;
            const description = document.getElementById(`proj-desc-${id}`).value;
            const link = document.getElementById(`proj-link-${id}`).value;
            const features = document.getElementById(`proj-features-${id}`).value.split('\n');
            const group_label = document.getElementById(`proj-group-${id}`).value;
            const is_major = document.getElementById(`proj-major-${id}`).checked;

            fetch('<?= base_url("admin/saveProject") ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, title, description, link, features, group_label, is_major })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) alert('Project saved!');
                })
                .catch(err => console.error(err));
        }


        function addProjectRow() {
            const tmp = '__new_' + Date.now();
            document.getElementById('projects-list').insertAdjacentHTML('beforeend', `
            <form action="<?= base_url('admin/addProject') ?>" method="post">
                <div class="item-block p-3" data-id="${tmp}" id="proj-row-${tmp}">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fw-semibold small text-primary"><i class="bi bi-folder me-1"></i>New Project</span>
                        <div class="d-flex gap-2">
                           <button class="btn btn-primary btn-sm" onclick="createProject(this,'${tmp}')">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                <span class="btn-label"><i class="bi bi-check2 me-1"></i>Save</span>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" onclick="this.closest('.item-block').remove();updateBadge()">
                                <i class="bi bi-trash3"></i></button>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-2 d-flex flex-column align-items-center gap-2">
                            <img src="" class="img-thumb" id="proj-preview-${tmp}" style="background:#f5f2fd">
                            <input type="file" class="form-control form-control-sm" id="proj-image-${tmp}" accept="image/*"
                                onchange="previewImg(this,'proj-preview-${tmp}')">
                        </div>
                        <div class="col-md-10">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Title</label>
                                    <input type="text" class="form-control form-control-sm" id="proj-title-${tmp}" placeholder="Project title">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Project URL</label>
                                    <input type="text" class="form-control form-control-sm" id="proj-link-${tmp}" placeholder="https://...">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Description</label>
                                    <textarea class="form-control form-control-sm" id="proj-desc-${tmp}" rows="2"></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Features</label>
                                    <textarea class="form-control form-control-sm" id="proj-features-${tmp}" rows="2"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Group Label</label>
                                    <input type="text" class="form-control form-control-sm" id="proj-group-${tmp}" placeholder="Major Project: ...">
                                </div>
                                <div class="col-md-6 d-flex align-items-end pb-1">
                                    <div class="form-check form-switch ms-2">
                                        <input class="form-check-input" type="checkbox" id="proj-major-${tmp}">
                                        <label class="form-check-label small fw-semibold" for="proj-major-${tmp}">Major project</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            `);
        }

        function createProject(button, tmp) {
            setLoading(button, true);

            const title = document.getElementById(`proj-title-${tmp}`).value;
            const description = document.getElementById(`proj-desc-${tmp}`).value;
            const link = document.getElementById(`proj-link-${tmp}`).value;
            const features = document.getElementById(`proj-features-${tmp}`).value.split('\n');
            const groupLabel = document.getElementById(`proj-group-${tmp}`).value;
            const isMajor = document.getElementById(`proj-major-${tmp}`).checked;

            const formData = new FormData();
            formData.append('title', title);
            formData.append('description', description);
            formData.append('link', link);
            formData.append('features', JSON.stringify(features));
            formData.append('group_label', groupLabel);
            formData.append('is_major', isMajor ? 1 : 0);
            if (imageInput.files[0]) formData.append('image', imageInput.files[0]);

            fetch('/admin/addProject', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                setLoading(button);
                if (data.success) alert('Project saved!');
            })
            .catch(err => {
                setLoading(button, false);
                console.error(err);
            });

            document.getElementById('proj-row-' + tmp)?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        async function createProject(btn, tmp) {
            setLoading(btn, true);
            const fd = new FormData();
            fd.append('title', val('proj-title-' + tmp)); fd.append('description', val('proj-desc-' + tmp));fd.append('features', val('proj-features-' + tmp));
            fd.append('link', val('proj-link-' + tmp)); fd.append('is_major', checked('proj-major-' + tmp) ? 1 : 0);
            fd.append('group_label', val('proj-group-' + tmp));
            const img = document.getElementById('proj-image-' + tmp)?.files[0]; if (img) fd.append('image', img);
            try {
                const d = await postForm('admin/addProject', fd);
                if (d.success && d.id) {
                    const row = btn.closest('.item-block'); row.dataset.id = d.id;
                    renameIds(row, tmp, d.id);
                    btn.setAttribute('onclick', `saveProject(this,${d.id})`);
                    row.querySelector('.btn-outline-danger').setAttribute('onclick', `deleteItem('project',${d.id},this)`);
                    row.removeAttribute('id');
                }
                toast(d.success ? 'Project added!' : (d.message || 'Failed.'), d.success);
                updateBadge();
            } catch { toast( false); }
            setLoading(btn, false);
        }

        async function createProject(btn, tmp) {
            setLoading(btn, true);
            const fd = new FormData();
            fd.append('title', val('proj-title-' + tmp));
            fd.append('description', val('proj-desc-' + tmp));
            fd.append('features', val('proj-features-' + tmp));
            fd.append('link', val('proj-link-' + tmp));
            fd.append('is_major', checked('proj-major-' + tmp) ? 1 : 0);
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
                    row.querySelector('.btn-outline-danger').setAttribute('onclick', `deleteItem('project',${d.id},this)`);
                    row.removeAttribute('id');
                }
                toast(d.success ? 'Project added!' : (d.message || 'Failed.'), d.success);
                updateBadge();
            } catch {
                toast(false);
            }
            setLoading(btn, false);
        }

        /* Experience */
        function saveExperience(button) {
            // Disable the button and show spinner
            const spinner = button.querySelector('.spinner-border');
            const btnLabel = button.querySelector('.btn-label');
            spinner.style.display = 'inline-block';
            btnLabel.style.display = 'none';
            button.disabled = true;

            // Collect data from the form
            const name = document.getElementById('experience-title').value;
            const role = document.getElementById('experience-role').value;
            const start_date = document.getElementById('experience-start_date').value;
            const end_date = document.getElementById('experience-end_date').value;
            const details = document.getElementById('experience-details').value;

            fetch('<?= base_url("admin/saveExperience") ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, role, start_date, end_date, details })
            })
            .then(res => res.json())
            .then(data => {
                console.log(data);
                alert("Saved successfully!");
                // optional: reload page or refresh experience list
                location.reload();
            })
            .catch(err => {
                console.error(err);
                alert("Error saving experience!");
            })
            .finally(() => {
                // Re-enable button
                spinner.style.display = 'none';
                btnLabel.style.display = 'inline-block';
                button.disabled = false;
            });
        }
        function addExperience() {
            const container = document.querySelector('#section-experience .card-body:last-child .row.g-4');
            
            if (!container) return;

            const newCard = document.createElement('div');
            newCard.classList.add('col-md-12');
            newCard.innerHTML = `
                 <div class="card-body p-4">
                    <form id="experience-form" onsubmit="event.preventDefault(); saveExperience(this.querySelector('button'));">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Organization/Company</label>
                            <input type="text" class="form-control" id="experience-title"
                                value="<?= esc($hero['title'] ?? 'USC') ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Role</label>
                            <input type="text" class="form-control" id="experience-role"
                                value="<?= esc($hero['role'] ?? 'Web Developer') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Start Date</label>
                            <input type="text" class="form-control" id="experience-start_date"
                                value="<?= esc($hero['start_date'] ?? 'Web Developer') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">End Date</label>
                            <input type="text" class="form-control" id="experience-end_date"
                                value="<?= esc($hero['end_date'] ?? 'Web Developer') ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold small">Details</label>
                            <textarea class="form-control" id="experience-details" rows="3"><?= esc($hero['details'] ?? 'Web Developer') ?></textarea>
                        </div>
                    </div>
                    </form>
                </div>
            `;
            container.prepend(newCard); // adds to top
        }

        /* Skills */
        function addSkillRow() {
            const tmp = 'new_' + Date.now();
            const container = document.getElementById('skills-list');

            container.insertAdjacentHTML('beforeend', `
            <div class="col-12" id="skill-row-${tmp}">
                <div class="d-flex align-items-center gap-2">
                    <input type="text" class="form-control form-control-sm" id="skill-name-${tmp}" placeholder="Skill Name">
                    <input type="number" class="form-control form-control-sm" id="skill-percent-${tmp}" placeholder="%" min="0" max="100">
                    <button class="btn btn-primary btn-sm" onclick="saveSkill(this,'${tmp}')">Save</button>
                    <button class="btn btn-outline-danger btn-sm" onclick="document.getElementById('skill-row-${tmp}').remove()">Delete</button>
                </div>
            </div>`);
        }

        async function saveSkill(btn, id) {
            btn.disabled = true;

            const fd = new FormData();
            fd.append('id', id.startsWith('new_') ? '' : id);
            fd.append('name', document.getElementById('skill-name-' + id).value);
            fd.append('percent', document.getElementById('skill-percent-' + id).value);

            try {
                const res = await fetch('<?= base_url("admin/saveSkill") ?>', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.success) {
                    alert('Skill saved!');
                    if (id.startsWith('new_')) {
                        const row = document.getElementById('skill-row-' + id);
                        row.id = 'skill-row-' + data.id;
                        row.dataset.id = data.id;
                    }
                } else {
                    alert(data.message || 'Failed to save skill.');
                }
            } catch (err) {
                alert('Error saving skill.');
                console.error(err);
            }

            btn.disabled = false;
        }

        async function deleteSkill(id, btn) {
            if (!confirm('Delete this skill?')) return;
            try {
                const res = await fetch('<?= base_url("admin/deleteSkill") ?>/' + id);
                const data = await res.json();
                if (data.success) btn.closest('[data-id]').remove();
            } catch {
                alert('Failed to delete skill.');
            }
        }
        /* About */
        // Save About Section
        async function saveAbout(btn) {
            setLoading(btn, true);

            const fd = new FormData();
            fd.append('content', document.getElementById('about-content').value);

            const imgFile = document.getElementById('about-image')?.files[0];
            if (imgFile) fd.append('image', imgFile);

            try {
                const res = await fetch('<?= base_url("admin/saveAbout") ?>', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.success) {
                    toast('About section saved!', true);
                    if (data.image) document.getElementById('about-preview').src = '<?= base_url('uploads/') ?>' + data.image;
                } else {
                    toast(data.message || 'Failed to save.', false);
                }
            } catch (err) {
                console.error(err);
                toast('Error saving About section.', false);
            }

            setLoading(btn, false);
        }

        // Show/Hide Spinner
        function setLoading(btn, loading = true) {
            const spinner = btn.querySelector('.spinner-border');
            spinner.style.display = loading ? 'inline-block' : 'none';
        }

        // Simple toast (replace with your UI toast)
        function toast(msg, success = true) {
            alert(msg);
        }

        // Preview image before upload
        function previewImg(input, previewId) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => document.getElementById(previewId).src = e.target.result;
                reader.readAsDataURL(file);
            }
        }

        function addContact() {
            const container = document.getElementById('contact-list');
            const idx = container.children.length;
            const div = document.createElement('div');
            div.className = 'input-group contact-item mt-2';
            div.dataset.index = idx;
            div.innerHTML = `
                <span class="input-group-text bg-primary bg-opacity-10 border-0 text-primary" style="width:44px;justify-content:center">
                    <i class="bi bi-link-45deg"></i>
                </span>
                <input type="text" class="form-control contact-platform" placeholder="Platform">
                <input type="url" class="form-control contact-url" placeholder="https://example.com">
                <button class="btn btn-outline-danger" type="button" onclick="removeContact(this)">
                    <i class="bi bi-trash"></i>
                </button>
            `;
            container.appendChild(div);
        }

        function removeContact(button) {
            button.closest('.contact-item').remove();
        }

        function saveContacts(button) {
            const spinner = button.querySelector('.spinner-border');
            spinner.style.display = 'inline-block';

            const contacts = [...document.querySelectorAll('.contact-item')].map(item => ({
                platform: item.querySelector('.contact-platform').value,
                url: item.querySelector('.contact-url').value
            }));

            // Send via AJAX/fetch
            fetch('<?= base_url("admin/saveContacts") ?>', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({contacts})
            }).then(res => res.json()).then(data => {
                spinner.style.display = 'none';
                alert('Contacts saved successfully!');
            }).catch(err => {
                spinner.style.display = 'none';
                console.error(err);
                alert('Error saving contacts!');
            });
        }
        /* Social */
        function saveSocial(button) {
            button.disabled = true;
            const spinner = button.querySelector('.spinner-border');
            spinner.style.display = 'inline-block';

            const platforms = ['instagram', 'linkedin', 'github'];
            const formData = new FormData();

            platforms.forEach(platform => {
                const input = document.getElementById('social-' + platform);
                formData.append('social_' + platform, input.value);
            });

            fetch('/admin/saveSocial', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                button.disabled = false;
                spinner.style.display = 'none';
            })
            .catch(err => {
                console.error(err);
                alert('Failed to save social links.');
                button.disabled = false;
                spinner.style.display = 'none';
            });
        }

        /* Delete */
        async function deleteItem(type, id, btn) {
            if (!confirm(`Delete this ${type}? This cannot be undone.`)) return;
            try {
                const d = await postJSON(`admin/delete/${type}/${id}`, {});
                if (d.success) {
                    (btn.closest('[data-id]') || btn.closest('[id^="skill-col-"]'))?.remove();
                    toast(type.charAt(0).toUpperCase() + type.slice(1) + ' deleted.');
                    updateBadge();
                } else { toast(d.message || 'Delete failed.', false); }
            } catch { toast('Error.', false); }
        }

        /* Scroll spy */
        window.addEventListener('scroll', () => {
            let cur = 'hero';
            ['hero', 'projects', 'experience', 'skills', 'about', 'social'].forEach(s => {
                const el = document.getElementById('section-' + s);
                if (el && el.getBoundingClientRect().top < 100) cur = s;
            });
            document.querySelectorAll('#sidebar .nav-link').forEach(a => {
                a.classList.toggle('active', a.getAttribute('href') === '#section-' + cur);
            });
        }, { passive: true });
    </script>

</body>

</html>