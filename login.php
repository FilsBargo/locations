<?php
//session_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

$erreur = '';
$user_type = $_POST['user_type'] ?? 'locataire'; // <-- Ajouté ici

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $user_type = $_POST['user_type'] ?? 'locataire';

    if (authentifier_utilisateur($email, $password, $user_type)) {
        $success = "Connexion réussie ! Redirection...";
        if ($user_type === 'admin') {
            $redirect_url = BASE_URL . '/pages/admin/dashboard.php';
        } elseif ($user_type === 'proprietaire') {
            $redirect_url = BASE_URL . '/pages/proprietaire/dashboard.php';
        } else {
            $redirect_url = BASE_URL . '/pages/locataire/dashboard.php';
        }
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

include_once __DIR__ . '/includes/header.php';
?>

<style>
    /* Animation slide-in */
    @keyframes slideInLeft {
        0% {
            opacity: 0;
            transform: translateX(-60px);
        }

        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInRight {
        0% {
            opacity: 0;
            transform: translateX(60px);
        }

        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(120deg, #f8fafc 0%, #e0e7ff 100%);
    }

    .login-presentation {
        background: rgba(255, 255, 255, 0.85);
        border-radius: 2rem 0 0 2rem;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        padding: 3rem 2rem;
        animation: slideInLeft 1s cubic-bezier(.68, -0.55, .27, 1.55);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .login-presentation img {
        max-width: 220px;
        border-radius: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        animation: bounceIn 1.2s;
    }

    @keyframes bounceIn {
        0% {
            transform: scale(0.8);
            opacity: 0;
        }

        60% {
            transform: scale(1.05);
        }

        80% {
            transform: scale(0.97);
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .login-presentation h2 {
        font-weight: 700;
        color: #4f46e5;
        margin-bottom: 1rem;
        letter-spacing: 1px;
    }

    .login-presentation p {
        color: #374151;
        font-size: 1.1rem;
        text-align: center;
    }

    .login-form-section {
        background: #fff;
        border-radius: 0 2rem 2rem 0;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.10);
        padding: 3rem 2.5rem;
        animation: slideInRight 1s cubic-bezier(.68, -0.55, .27, 1.55);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-form-section .card-header {
        background: transparent;
        border: none;
    }

    .login-form-section .btn-primary {
        background: linear-gradient(90deg, #6366f1 0%, #818cf8 100%);
        border: none;
        font-weight: 600;
        transition: transform 0.2s;
    }

    .login-form-section .btn-primary:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 16px rgba(99, 102, 241, 0.15);
    }

    @media (max-width: 991.98px) {

        .login-presentation,
        .login-form-section {
            border-radius: 2rem 2rem 0 0 !important;
            padding: 2rem 1rem;
        }

        .login-container {
            flex-direction: column;
            padding: 2rem 0;
        }
    }
</style>

<div class="container-fluid login-container">
    <div class="row w-100 justify-content-center align-items-center">
        <!-- Section Présentation -->
        <div class="col-lg-6 d-flex justify-content-center align-items-center p-0">
            <div class="login-presentation w-100 h-100">
                <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80"
                    alt="Présentation">
                <h2>Bienvenue sur Locations+</h2>
                <p>
                    Découvrez la meilleure plateforme pour gérer vos locations immobilières.<br>
                    Connectez-vous pour accéder à votre espace personnel, gérer vos biens, vos locations ou trouver
                    votre futur logement.<br>
                    <span style="color:#6366f1;font-weight:600;">Simplicité, sécurité et efficacité !</span>
                </p>
            </div>
        </div>
        <!-- Section Formulaire -->
        <div class="col-lg-6 d-flex justify-content-center align-items-center p-0">
            <div class="login-form-section w-100 h-100">
                <div class="card-header">
                    <h3 class="text-center">Connexion</h3>
                </div>
                <div class="card-body">
                    <?php if ($erreur): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
                    <?php endif; ?>

                    <?php if (!empty($success) && !empty($redirect_url)): ?>
                        <div class="alert alert-success text-center" id="login-success"><?= htmlspecialchars($success) ?>
                        </div>
                        <script>
                            setTimeout(function() {
                                window.location.href = "<?= $redirect_url ?>";
                            }, 1800);
                        </script>
                    <?php endif; ?>

                    <form method="POST" autocomplete="on">
                        <div class="mb-3">
                            <label for="user_type" class="form-label">Je suis</label>
                            <select class="form-select" id="user_type" name="user_type" required>
                                <option value="locataire"
                                    <?= ($user_type ?? 'locataire') === 'locataire' ? 'selected' : '' ?>>Locataire
                                </option>
                                <option value="proprietaire"
                                    <?= ($user_type ?? '') === 'proprietaire' ? 'selected' : '' ?>>Propriétaire</option>
                                <option value="admin" <?= ($user_type ?? '') === 'admin' ? 'selected' : '' ?>>
                                    Administrateur</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg shadow">Se connecter</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <a href="forgot-password.php" class="text-decoration-none"
                            style="color:#6366f1;font-weight:500;transition:color 0.2s;">Mot de passe oublié ?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>