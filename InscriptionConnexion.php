<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification Multi-Social</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="form-container">
        <div id="login-section">
            <h2>Connexion</h2>
            <div class="social-login">
                <button class="btn-social" type="button">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google">
                </button>
                <button class="btn-social" type="button">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" alt="Apple">
                </button>
                <button class="btn-social" type="button">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/91/Octicons-mark-github.svg" alt="GitHub">
                </button>
            </div>
            <div class="separator">ou</div>
            <form id="login-form">
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" placeholder="votre@email.com" required>
                </div>
                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn">Se connecter</button>
            </form>
            <p class="switch-text">Pas de compte ? <a href="#" id="go-to-register">S'inscrire</a></p>
        </div>

        <div id="register-section" class="hidden">
            <h2>Inscription</h2>
            <div class="social-login">
                <button class="btn-social" type="button">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google">
                </button>
                <button class="btn-social" type="button">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" alt="Apple">
                </button>
                <button class="btn-social" type="button">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/91/Octicons-mark-github.svg" alt="GitHub">
                </button>
            </div>
            <div class="separator">ou</div>
            <form id="register-form">
                <div class="radio-group">
                    <label><input type="radio" name="civ" value="Mme" required> Madame</label>
                    <label><input type="radio" name="civ" value="M." required> Monsieur</label>
                </div>
                <div class="input-row">
                    <div class="input-group">
                        <label>Nom</label>
                        <input type="text" placeholder="Dupont" required>
                    </div>
                    <div class="input-group">
                        <label>Prénom</label>
                        <input type="text" placeholder="Jean" required>
                    </div>
                </div>
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" placeholder="votre@email.com" required>
                </div>
                <div class="input-group">
                    <label>Téléphone</label>
                    <input type="tel" placeholder="06 12 34 56 78" required>
                </div>
                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" id="reg-password" placeholder="Votre mot de passe" required>
                </div>
                <div class="input-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" id="reg-confirm" placeholder="Répétez le mot de passe" required>
                    <span id="error-msg" class="error-text"></span>
                </div>
                <button type="submit" class="btn">Créer mon compte</button>
            </form>
            <p class="switch-text">Déjà inscrit ? <a href="#" id="go-to-login">Se connecter</a></p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>