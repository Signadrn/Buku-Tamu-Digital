<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-dark: #2c3e50;
            --secondary-light: #ecf0f1;
            --accent-gold: #f39c12;
            --text-color: #34495e;
            --white: #ffffff;
            --gradient-start: #2c3e50;
            --gradient-end: #34495e;
            --success-color: #28a745;
            --danger-color: #dc3545;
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
            max-width: 1200px;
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

        h2 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-dark);
            font-weight: 700;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
            text-align: center;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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

        .btn-danger-custom {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            color: var(--white);
        }

        .btn-danger-custom:hover {
            background-color: #c82333;
            border-color: #bd2130;
            transform: translateY(-2px);
        }

        .btn-info-custom {
            background-color: #17a2b8;
            border-color: #17a2b8;
            color: var(--white);
        }

        .btn-info-custom:hover {
            background-color: #138496;
            border-color: #117a8b;
            transform: translateY(-2px);
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-top: 20px;
            width: 100%;
        }

        .table thead {
            background: linear-gradient(to right, var(--primary-dark) 0%, var(--gradient-end) 100%);
            color: var(--white);
        }

        .table th, .table td {
            padding: 15px;
            vertical-align: middle;
            border-color: #e0e0e0;
        }

        .table tbody tr:nth-of-type(even) {
            background-color: #f8f9fa;
        }

        .table tbody tr:hover {
            background-color: #e9ecef;
            cursor: default;
        }

        .alert-info {
            background-color: #e0f2f7;
            color: #0d6efd;
            border-color: #b3e5fc;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
        }

        @media (max-width: 767.98px) {
            .container {
                padding: 30px 20px;
            }

            h2 {
                font-size: 2rem;
            }

            .btn {
                width: 100%;
                margin-bottom: 10px;
            }

            .d-flex.flex-wrap {
                flex-direction: column;
            }

            .table th, .table td {
                font-size: 0.85rem;
                padding: 10px;
            }

            .table thead {
                display: none;
            }

            .table, .table tbody, .table tr, .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 15px;
                border: 1px solid #e0e0e0;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: calc(50% - 30px);
                text-align: left;
                font-weight: 500;
                color: var(--primary-dark);
            }

            .table td:last-child {
                text-align: center;
                padding-left: 15px;
            }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Dashboard Admin</h2>
        <div class="mb-4 d-flex justify-content-center gap-3 flex-wrap">
            <a href="index.php?page=admin_tambah" class="btn btn-primary-custom">
                <i class="fas fa-plus-circle"></i> Tambah Data Baru
            </a>
            <a href="index.php?page=admin_logout_and_redirect_home" class="btn btn-danger-custom">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <?php if (!empty($data)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $index => $d): ?>
                        <tr>
                            <td data-label="No"><?= $index + 1 ?></td>
                            <td data-label="Nama"><?= htmlspecialchars($d['name']) ?></td>
                            <td data-label="Email"><?= htmlspecialchars($d['email']) ?></td>
                            <td data-label="Pesan"><?= htmlspecialchars($d['message']) ?></td>
                            <td data-label="Aksi">
                                <a href="index.php?page=admin_edit&id=<?= $d['id'] ?>" class="btn btn-sm btn-info-custom me-2">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="index.php?page=admin_delete&id=<?= $d['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="btn btn-sm btn-danger-custom">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada data tamu yang tersedia di dashboard.
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
