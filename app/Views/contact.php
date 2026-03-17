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
                        <a class="nav-link text-dark" href="<?= base_url('about') ?>">About</a>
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
    <div class="container mt-xl">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold text-primary">Get in touch.</h1>
                <p class="lead text-muted">I’d love to hear from you! Whether it’s a project idea, collaboration, or
                    just a
                    friendly hello, feel free to reach out and let’s create something amazing together.</p>
                <div class="contact-section">
                    <?php if(!empty($contacts)): ?>
                        <?php foreach($contacts as $c): ?>
                            <div class="d-flex gap-3 mt-4 align-items-center">
                                <a href="<?= $c['platform'] === 'email' ? 'mailto:'.$c['url'] : ($c['platform'] === 'phone' ? 'tel:'.$c['url'] : $c['url']) ?>" 
                                class="text-decoration-none text-muted mx-2" 
                                target="<?= $c['platform'] === 'email' || $c['platform'] === 'phone' ? '_self' : '_blank' ?>">
                                    <i class="bi <?= esc($c['icon']) ?> fs-4"></i>
                                </a>
                                <p class="lead text-muted mb-0"><?= esc($c['url']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No contacts available.</p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <img src="<?= base_url('images/profile.png') ?>" alt="Profile Picture"
                    class="img-fluid rounded-circle shadow profile-border" style="width:70%;">
            </div>
        </div>
    </div>

    <div class="row align-items-center mt-xl">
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>

</html>