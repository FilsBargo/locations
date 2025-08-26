<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (!function_exists('sanitize_input')) {
    function sanitize_input($data)
    {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}

if (est_connecte()) {
    redirect_by_user_type();
}

$errors = [];
$success = '';
$user_type = $_POST['user_type'] ?? 'locataire';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // [Votre logique d'inscription existante...]
}

include_once __DIR__ . '/includes/header.php';
?>

<style>
    :root {
        --primary-color: #4f46e5;
        --primary-light: #818cf8;
        --primary-dark: #4338ca;
        --gray-light: #f8fafc;
        --gray-medium: #e2e8f0;
        --text-color: #1e293b;
        --text-light: #64748b;
    }

    body {
        background: linear-gradient(135deg, var(--gray-light) 0%, #f0f4ff 100%);
        font-family: 'Inter', sans-serif;
        color: var(--text-color);
        line-height: 1.6;
    }

    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .register-card {
        width: 100%;
        max-width: 1200px;
        min-height: 700px;
        box-shadow: 0 10px 40px rgba(31, 38, 135, 0.1);
        border-radius: 1.5rem;
        overflow: hidden;
        background: white;
        display: flex;
        flex-wrap: wrap;
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Section de présentation */
    .register-hero {
        flex: 1 1 45%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        color: white;
        padding: 3rem 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .register-hero::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .register-hero::after {
        content: '';
        position: absolute;
        bottom: -80px;
        left: -80px;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 400px;
        margin: 0 auto;
    }

    .hero-image {
        width: 180px;
        height: 180px;
        border-radius: 1rem;
        object-fit: cover;
        margin: 0 auto 2rem;
        display: block;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 3px solid rgba(255, 255, 255, 0.2);
    }

    .hero-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-align: center;
        line-height: 1.3;
    }

    .hero-text {
        font-size: 1.05rem;
        text-align: center;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 2rem;
    }

    .hero-features {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .hero-features li {
        display: flex;
        align-items: center;
        margin-bottom: 0.8rem;
        font-size: 0.95rem;
    }

    .hero-features li::before {
        content: '✓';
        margin-right: 0.7rem;
        color: white;
        font-weight: bold;
    }

    /* Section du formulaire */
    .register-form-container {
        flex: 1 1 55%;
        padding: 4rem 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .form-header {
        margin-bottom: 2.5rem;
        text-align: center;
    }

    .form-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 0.5rem;
    }

    .form-subtitle {
        color: var(--text-light);
        font-size: 1rem;
    }

    /* Styles du formulaire */
    .register-form {
        max-width: 400px;
        margin: 0 auto;
        width: 100%;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--text-color);
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1px solid var(--gray-medium);
        border-radius: 0.75rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: white;
    }

    .form-control:focus {
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        outline: none;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234f46e5' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px;
    }

    .btn-primary {
        width: 100%;
        padding: 1rem;
        border-radius: 0.75rem;
        background: linear-gradient(to right, var(--primary-color), var(--primary-light));
        border: none;
        color: white;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(79, 70, 229, 0.2);
    }

    .btn-primary:hover {
        background: linear-gradient(to right, var(--primary-dark), var(--primary-color));
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.3);
    }

    .btn-primary:active {
        transform: translateY(0);
    }

    .login-link {
        text-align: center;
        margin-top: 1.5rem;
        color: var(--text-light);
        font-size: 0.95rem;
    }

    .login-link a {
        color: var(--primary-color);
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s;
    }

    .login-link a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

    /* Alertes */
    .alert {
        padding: 1rem;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .alert-danger {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }

    .alert-danger ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .alert-success {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .register-card {
            flex-direction: column;
            min-height: auto;
        }

        .register-hero,
        .register-form-container {
            flex: 1 1 100%;
            padding: 2.5rem 2rem;
        }

        .register-hero {
            order: -1;
            border-radius: 0 0 1.5rem 1.5rem;
        }

        .hero-content {
            max-width: 100%;
        }
    }

    @media (max-width: 576px) {
        .register-container {
            padding: 1rem;
        }

        .register-hero,
        .register-form-container {
            padding: 2rem 1.5rem;
        }

        .hero-title {
            font-size: 1.6rem;
        }

        .form-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="register-container">
    <div class="register-card">
        <!-- Section de présentation -->
        <div class="register-hero">
            <div class="hero-content">
                <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=600&q=80"
                    alt="Bienvenue" class="hero-image">
                <h1 class="hero-title">Gérez vos locations en toute simplicité</h1>
                <p class="hero-text">
                    Rejoignez notre plateforme et simplifiez la gestion de vos biens immobiliers ou trouvez le logement
                    parfait.
                </p>
                <ul class="hero-features">
                    <li>Interface intuitive et moderne</li>
                    <li>Sécurité des données garantie</li>
                    <li>Gestion simplifiée des paiements</li>
                    <li>Support réactif 7j/7</li>
                </ul>
            </div>
        </div>

        <!-- Section du formulaire -->
        <div class="register-form-container">
            <div class="form-header">
                <h2 class="form-title">Créer un compte</h2>
                <p class="form-subtitle">Commencez votre expérience dès maintenant</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <script>
                    setTimeout(function() {
                        window.location.href = "<?= BASE_URL ?>/login.php";
                    }, 2500);
                </script>
            <?php endif; ?>

            <form method="POST" class="register-form" autocomplete="off">
                <div class="form-group">
                    <label for="user_type" class="form-label">Type de compte</label>
                    <select class="form-control form-select" id="user_type" name="user_type" required
                        onchange="toggleTelephoneField()">
                        <option value="locataire" <?= ($user_type === 'locataire' ? 'selected' : '') ?>>Locataire
                        </option>
                        <option value="proprietaire" <?= ($user_type === 'proprietaire' ? 'selected' : '') ?>>
                            Propriétaire</option>
                        <option value="admin" <?= ($user_type === 'admin' ? 'selected' : '') ?>>Administrateur</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom"
                        value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom"
                        value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="form-group" id="telephone-field-group">
                    <label for="telephone" class="form-label">Numéro de téléphone</label>
                    <input type="tel" class="form-control" id="telephone" name="telephone"
                        value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </form>

            <div class="login-link">
                Vous avez déjà un compte ? <a href="login.php">Connectez-vous</a>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleTelephoneField() {
        const userType = document.getElementById('user_type').value;
        const telephoneFieldGroup = document.getElementById('telephone-field-group');
        const telephoneInput = document.getElementById('telephone');

        if (userType === 'locataire' || userType === 'proprietaire') {
            telephoneFieldGroup.style.display = 'block';
            telephoneInput.setAttribute('required', 'required');
        } else {
            telephoneFieldGroup.style.display = 'none';
            telephoneInput.removeAttribute('required');
        }
    }
    document.addEventListener('DOMContentLoaded', toggleTelephoneField);
</script>

<?php include_once __DIR__ . '/includes/footer.php'; ?>