const menuBtn = document.getElementById('menu-btn');
const closeBtn = document.getElementById('close-menu');
const sideMenu = document.getElementById('side-menu');
const themeToggle = document.getElementById('theme-toggle');
const body = document.body;

// va chercher si il y avait déjà un mode 
const currentTheme = localStorage.getItem('theme');


//swiper
var swiper = new Swiper(".mySwiper", {
    navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
    },
});
// ouvrir le menu joliement et le fermer 
if (menuBtn) {
    menuBtn.addEventListener('click', (e) => {
        e.stopPropagation(); 
        sideMenu.classList.add('active');
        console.log('tu clique')
    });
}

if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        sideMenu.classList.remove('active');
    });
}
window.addEventListener('click', (e) => {
    if (sideMenu && sideMenu.classList.contains('active')) {
        if (!sideMenu.contains(e.target) && e.target !== menuBtn) {
            sideMenu.classList.remove('active');
        }
    }
});
// mode nuit
if (localStorage.getItem('night-mode') === 'enabled') {
    body.classList.add('night-mode');
    themeToggle.innerText = "Mode Normal";
}

themeToggle.addEventListener('click', () => {
    body.classList.toggle('night-mode');
    if (body.classList.contains('night-mode')) {
        localStorage.setItem('night-mode', 'enabled');
        themeToggle.innerText = "Mode Normal";
    } else {
        localStorage.setItem('night-mode', 'disabled');
        themeToggle.innerText = "Mode Confort";
    }
});

const lightbox = GLightbox({
    selector: '.glightbox',
    touchNavigation: true,
    loop: true,
    autoplayVideos: false
});

