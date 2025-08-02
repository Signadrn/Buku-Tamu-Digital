<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Elegan & Interaktif</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #2c3e50;
            --secondary-light: #ecf0f1;
            --accent-gold: #f39c12;
            --text-color: #34495e;
            --white: #ffffff;
            --gradient-start: #2c3e50;
            --gradient-end: #34495e;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(to right, var(--gradient-start) 0%, var(--gradient-end) 100%);
            color: var(--text-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
            overflow-x: hidden;
        }

        .container {
            background-color: var(--white);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            padding: 50px;
            max-width: 900px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInSlideUp 0.8s ease-out forwards;
        }

        @keyframes fadeInSlideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-dark);
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
        }

        p {
            color: var(--text-color);
            font-weight: 300;
            line-height: 1.6;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(to right, var(--primary-dark) 0%, var(--gradient-end) 100%);
            color: var(--white);
            font-weight: 500;
            padding: 18px 25px;
            border-bottom: none;
            font-size: 1.15rem;
        }

        .btn {
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary-custom {
            background-color: var(--accent-gold);
            border-color: var(--accent-gold);
            color: var(--white);
        }

        .btn-primary-custom:hover {
            background-color: #d68910;
            border-color: #d68910;
            transform: translateY(-2px);
        }

        .btn-secondary-custom {
            background-color: var(--secondary-light);
            border-color: var(--secondary-light);
            color: var(--primary-dark);
        }

        .btn-secondary-custom:hover {
            background-color: #dde1e2;
            border-color: #dde1e2;
            transform: translateY(-2px);
        }

        .btn-outline-primary-custom {
            color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-outline-primary-custom:hover {
            background-color: var(--primary-dark);
            color: var(--white);
            transform: translateY(-2px);
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #ced4da;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 0.25rem rgba(243, 156, 18, 0.25);
            background-color: #fffaf0;
        }

        textarea.form-control {
            resize: vertical;
        }

        @media (max-width: 767.98px) {
            .container {
                padding: 30px 20px;
                margin-top: 20px;
                margin-bottom: 20px;
            }

            .mt-md-0 {
                margin-top: 2rem !important;
            }

            h1 {
                font-size: 2rem;
            }

            .card-header {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="text-center mb-5">
            <h1>Selamat Datang di Buku Tamu Digital</h1>
            <p class="lead">Ceritakan pengalamanmu bersama kami!</p>
        </div>

        <div class="row g-4">
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-header">Kirim Pesan Anda</div>
                    <div class="card-body">
                        <form action="index.php?page=guest_submit_home" method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" id="name" placeholder="Contoh: Andrean Signa" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email</label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="Contoh: Signa@email.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan Anda</label>
                                <textarea name="message" class="form-control" id="message" rows="5" placeholder="Tulis pesan Anda di sini..." required></textarea>
                            </div>
                            <div class="d-grid gap-2 d-md-block">
                                <button type="submit" class="btn btn-primary-custom me-md-2 mb-2 mb-md-0">Kirim Pesan</button>
                                <a href="index.php?page=guest_list" class="btn btn-secondary-custom">Lihat Daftar Pesan</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 d-flex flex-column">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <h5 class="card-title mb-3">Halo Admin!</h5>
                        <p class="card-text mb-4">Kelola semua data tamu dengan mudah disini.</p>
                        <div class="mt-auto">
                            <a href="index.php?page=admin_login" class="btn btn-outline-primary-custom w-100">Login Admin</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
