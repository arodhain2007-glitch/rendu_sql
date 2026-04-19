//on document tout pour tout avoir 
let form = document.querySelector('#monFormulaire');
let errorContainer = document.querySelector('.messageContainer');
let errorList = document.querySelector('#errorList');
let successMessage = document.querySelector('.message-reussite');
let passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
let sources = document.querySelectorAll('input[name="source"]');
let qcmValide = false;

form.addEventListener('submit', function(event) {
    // on nique les règles des naviguateur 
    event.preventDefault();

    // on rebout tout au début 
    errorList.innerHTML = "";
    errorContainer.classList.remove('visible');
    successMessage.classList.remove('visible');

    // on récupère tout
    let pseudo = document.querySelector('#pseudo');
    let email = document.querySelector('#email');
    let password = document.querySelector('#password');
    let password2 = document.querySelector('#password2');
    

    // pseudo
    if (pseudo.value.length < 6) {
        pseudo.classList.add('error');
        pseudo.classList.remove('success');
        let err = document.createElement('li');
        err.innerText = "Le pseudo doit contenir au moins 6 caractères.";
        errorList.appendChild(err);
    } else {
        pseudo.classList.add('success');
        pseudo.classList.remove('error');
    }

    // email
    if (email.value === "") {
        email.classList.add('error');
        email.classList.remove('success');
        let err = document.createElement('li');
        err.innerText = "Le champ email est obligatoire.";
        errorList.appendChild(err);
    } else {
        email.classList.add('success');
        email.classList.remove('error');
    }

    // mdp
    
    if (!passwordRegex.test(password.value)) {
        password.classList.add('error');
        password.classList.remove('success');
        let err = document.createElement('li');
        err.innerText = "Le mot de passe doit contenir 8 caractères, une majuscule et un chiffre.";
        errorList.appendChild(err);
    } else {
        password.classList.add('success');
        password.classList.remove('error');
    }

    // comfirmation mpd
    if (password2.value !== password.value || password2.value === "") {
        password2.classList.add('error');
        password2.classList.remove('success');
        let err = document.createElement('li');
        err.innerText = "Les mots de passe ne correspondent pas.";
        errorList.appendChild(err);
    } else {
        password2.classList.add('success');
        password2.classList.remove('error');
    }

    //final
    if (errorList.children.length > 0) {
        errorContainer.classList.add('visible');
    } else {
        successMessage.classList.add('visible');
    }
    //QCM
    for (let i = 0; i < sources.length; i++) {
    if (sources[i].checked) {
        qcmValide = true;
        break;
    }
    }
    if (!qcmValide) {
        let err = document.createElement('li');
        err.innerText = "Veuillez répondre au QCM (Comment nous avez-vous connu ?).";
        errorList.appendChild(err);
        document.querySelector('#qcm-section p').style.color = "red";
    } else {
        document.querySelector('#qcm-section p').style.color = "black";
    }
});