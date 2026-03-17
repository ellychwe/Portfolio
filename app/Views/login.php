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

        .login-container {
            max-width: 400px;
            margin: auto;
            margin-top: 5%;
            padding: 2rem;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .login-btn {
            width: 100%;
        }

        .form-label {
            font-weight: 500;
        }

        .error-msg {
            color: red;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="<?= base_url('login') ?>">K.</a>
        
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link text-primary active" href="<?= base_url('home') ?>">Home</a>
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
    </nav>

    <div class="login-container">
        <h1 class="display-5 fw-bold text-primary text-center mb-4">Login</h1>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form method="post" action="/login">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary login-btn">Login</button>
        </form>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>

</html>