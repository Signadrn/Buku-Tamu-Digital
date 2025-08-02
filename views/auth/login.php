<style>
    :root {
        --primary-dark: #2c3e50;
        --secondary-light: #ecf0f1;
        --accent-gold: #f39c12;
        --text-color: #34495e;
        --white: #ffffff;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background: linear-gradient(to right, #2c3e50 0%, #34495e 100%);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
        box-sizing: border-box;
    }

    .login-container {
        background-color: var(--white);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        max-width: 400px;
        width: 100%;
        text-align: center;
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
    }

    input[type="text"],
    input[type="password"] {
        width: calc(100% - 24px);
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ced4da;
        border-radius: 8px;
        font-family: 'Roboto', sans-serif;
        font-size: 1rem;
        color: var(--text-color);
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
        border-color: var(--accent-gold);
        box-shadow: 0 0 0 0.25rem rgba(243, 156, 18, 0.25);
        background-color: #fffaf0;
        outline: none;
    }

    button[type="submit"] {
        background-color: var(--primary-dark);
        color: var(--white);
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 10px;
    }

    button[type="submit"]:hover {
        background-color: #34495e;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 600px) {
        .login-container {
            padding: 25px;
        }
        h2 {
            font-size: 1.8rem;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
        }
    }
</style>

<div class="login-container">
    <h2>Login Admin</h2>
    <form method="POST" action="index.php?page=admin_login">
        <input type="text" name="username" placeholder="Nama Pengguna" required><br>
        <input type="password" name="password" placeholder="Kata Sandi" required><br>
        <button type="submit">Masuk</button>
    </form>
</div>
