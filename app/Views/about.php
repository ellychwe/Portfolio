<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Karylle Portfolio</title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.2.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bs-primary: #6e06f2;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .mt-xl {
            margin-top: 6rem;
        }

        .mt-xll {
            margin-top: 9rem;
        }

        img.rounded-circle {
            max-width: 350px;
        }

        .profile-border {
            border: 5px solid var(--bs-primary);
            padding: 8px;
            border-radius: 50%;
        }

        .text-primary {
            color: #6f42c1 !important;
        }

        .btn-outline-primary {
            color: black;
            border-color: black;
        }

        .btn-outline-primary:hover {
            color: #fff !important;
            background-color: black !important;
            border-color: black !important;
        }

        .btn-primary,
        .border-primary {
            background-color: #6f42c1 !important;
            border-color: #6f42c1 !important;
            color: #fff !important;

        }

        .btn-primary:hover {
            background-color: #59359c !important;
            border-color: #59359c !important;
        }

        #experienceTab .nav-link {
            font-size: 1.2rem;
        }

        .border-pill {
            border: 1px solid black;
            background-color: white;
            color: black;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .border-pill:hover {
            background-color: #f0f8ff;
            border-color: var(--bs-primary);
            transform: translateY(-2px);
        }

        .skill-row {
            display: flex;
            align-items: center;
            margin: 25px;
        }

        .skill-name {
            width: 25%;
            font-weight: 600;
            text-align: left;
            margin-right: 15px;
        }

        .skill-bar-wrapper {
            width: 75%;
            position: relative;
        }

        .skill-bar {
            height: 15px;
            border-radius: 10px;
            background: var(--bs-primary);
            overflow: hidden;
        }

        .skill-fill {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--bs-primary), #a78bfa);
            width: 0;
            transition: width 1.5s ease-in-out;
        }

        .skill-percent {
            position: absolute;
            right: 10px;
            top: -25px;
            font-weight: 500;
            color: var(--bs-primary);
        }

        .accordion-button:after {
            font-family: 'Font Awesome 7 Free';
            content: "\f078";
            font-weight: 900;
        }
        .navbar-nav .nav-link {
            transition: color 0.3s, border-bottom 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: var(--bs-primary);
            border-bottom: 2px solid var(--bs-primary);
        }

        .navbar-nav .nav-link.active {
            border-bottom: 2px solid var(--bs-primary);
        }
    </style>

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="<?= base_url('login') ?>">K.</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="<?= base_url('home') ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="<?= base_url('projects') ?>">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-primary active" href="<?= base_url('about') ?>">About</a>
                    </li>
                </ul>

                <div class="d-flex">
                    <a href="<?= base_url('contact') ?>"
                        class="btn btn-dark rounded-circle d-flex justify-content-center align-items-center"
                        style="width:35px; height:35px;">
                        <i class="bi bi-chat-fill fs-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <h1 class="display-3 fw-bold text-primary mb-4">About Me.</h1>
        <?php if (!empty($about['content'])): ?>
            <?php
            $paragraphs = preg_split('/\r\n|\r|\n/', $about['content']);
            ?>
            <?php foreach ($paragraphs as $p): ?>
                <?php if(trim($p) !== ''): ?>
                    <p class="lead text-muted color-black"><?= esc($p) ?></p>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="lead text-muted color-black">
                    <?= esc($about['content'] ?? 'I’m <strong>Karylle</strong>, a Computer Science student passionate about web development and design.') ?>
                </p>
        <?php endif; ?>
        <h3 class="fw-bold mb-3 mt-5">My Skills.</h3>
        <div id="skills-container">
            <?php foreach($skills ?? [] as $sk): ?>
            <div class="skill-row">
                <div class="skill-name"><?= esc($sk['name']) ?></div>
                <div class="skill-bar-wrapper">
                    <div class="skill-bar">
                        <div class="skill-fill" data-width="<?= esc($sk['percent']) ?>%"></div>
                    </div>
                    <div class="skill-percent"><?= esc($sk['percent']) ?>%</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <h3 class="fw-bold mb-3 mt-5">My Experience.</h3>
        <div class="row">
            <div class="col-md-3">
                <ul class="list-unstyled nav flex-column" id="experienceTab" role="tablist">

                    <?php foreach ($experience as $index => $exp): ?>

                    <li class="nav-item mb-2">
                        <a class="nav-link <?= $index == 0 ? 'active text-primary fw-bold' : 'text-dark' ?>"
                        id="experience<?= $exp['id'] ?>-tab"
                        data-bs-toggle="tab"
                        href="#experience<?= $exp['id'] ?>"
                        role="tab">

                            <?= esc($exp['title']) ?>

                        </a>
                    </li>

                    <?php endforeach; ?>

                </ul>
            </div>

            <div class="col-md-9">
                <div class="tab-content" id="experienceTabContent">

                    <?php foreach ($experience as $index => $exp): ?>

                    <div class="tab-pane fade <?= $index == 0 ? 'show active' : '' ?>"
                        id="experience<?= $exp['id'] ?>"
                        role="tabpanel">

                        <h5 class="fw-bold"><?= esc($exp['title']) ?></h5>

                        <p class="text-muted">
                            <?= esc($exp['start_date']) ?> - <?= esc($exp['end_date']) ?>
                        </p>

                        <p><strong><?= esc($exp['role']) ?></strong></p>

                        <p><?= esc($exp['details']) ?></p>

                    </div>

                    <?php endforeach; ?>

                </div>
            </div>
        
            
        </div>

        </div>

        <div class="row align-items-center">
            <footer class="text-center mt-5 mb-3 text-muted">
                <div class="mb-2">
                    <a href="<?= esc($socialMap['instagram'] ?? '#') ?>" target="_blank" class="text-decoration-none text-muted mx-2">
                        <i class="bi bi-instagram fs-4"></i>
                    </a>
                    <a href="<?= esc($socialMap['linkedin'] ?? '#') ?>" target="_blank" class="text-decoration-none text-muted mx-2">
                        <i class="bi bi-linkedin fs-4"></i>
                    </a>
                    <a href="<?= esc($socialMap['github'] ?? '#') ?>" target="_blank" class="text-decoration-none text-muted mx-2">
                        <i class="bi bi-github fs-4"></i>
                    </a>
                </div>
                &copy; 2026 Karylle Portfolio. All rights reserved. | <a href="#"
                    class="text-decoration-none text-muted">Privacy Policy</a> | <a href="#"
                    class="text-decoration-none text-muted">Terms of Service</a>
            </footer>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                const skillBars = document.querySelectorAll(".skill-fill");

                skillBars.forEach(bar => {
                    const percent = bar.getAttribute("data-width");
                    bar.style.width = percent;
                });

            });
            </script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>

</html>