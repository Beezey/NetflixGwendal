const loginSection = document.getElementById('login-section');
const registerSection = document.getElementById('register-section');
const goToRegister = document.getElementById('go-to-register');
const goToLogin = document.getElementById('go-to-login');

// Switch entre les sections
goToRegister.onclick = (e) => { 
    e.preventDefault(); 
    loginSection.classList.add('hidden'); 
    registerSection.classList.remove('hidden'); 
};
goToLogin.onclick = (e) => { 
    e.preventDefault(); 
    registerSection.classList.add('hidden'); 
    loginSection.classList.remove('hidden'); 
};

// Vérification des mots de passe
const registerForm = document.getElementById('register-form');
const pwd = document.getElementById('reg-password');
const pwdConfirm = document.getElementById('reg-confirm');
const errorMsg = document.getElementById('error-msg');

registerForm.onsubmit = (e) => {
    if (pwd.value !== pwdConfirm.value) {
        e.preventDefault(); 
        errorMsg.innerText = "Les mots de passe ne sont pas identiques";
        pwdConfirm.classList.add('error-field');
    }
};

// Supprime l'erreur quand l'utilisateur tape à nouveau
pwdConfirm.oninput = () => {
    errorMsg.innerText = "";
    pwdConfirm.classList.remove('error-field');
};