<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Tamu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <style>
        :root {
            --primary-dark: #2c3e50;
            --accent-gold: #f39c12;
            --text-color: #34495e;
            --white: #ffffff;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(to right, #2c3e50, #34495e);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .form-container {
            background-color: var(--white);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            max-width: 500px;
            width: 100%;
            text-align: center;
            animation: fadeInSlideUp 0.8s ease-out forwards;
        }

        @keyframes fadeInSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h3 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-dark);
            font-weight: 700;
            margin-bottom: 30px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 1rem;
            color: var(--text-color);
            transition: 0.3s ease;
        }

        input:focus,
        textarea:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 0.25rem rgba(243, 156, 18, 0.25);
            outline: none;
        }

        button {
            background-color: var(--primary-dark);
            color: var(--white);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #34495e;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h3>Edit Data Tamu</h3>
        <form method="POST" action="index.php?page=admin_edit&id=<?= htmlspecialchars($item['id']) ?>">
            <input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>" placeholder="Nama Lengkap" required>
            <input type="email" name="email" value="<?= htmlspecialchars($item['email']) ?>" placeholder="Email" required>
            <textarea name="message" placeholder="Pesan Tamu" required><?= htmlspecialchars($item['message']) ?></textarea>
            <button type="submit">Perbarui Data</button>
        </form>
    </div>
</body>
</html>
