// Clock
function pad(n) {
    return n.toString().padStart(2, '0');
}
setInterval(() => {
    const d = new Date();
    document.getElementById('clock').innerText =
        `${pad(d.getHours())} : ${pad(d.getMinutes())} : ${pad(d.getSeconds())}`;
}, 1000);

// Mobile menu
const btn = document.getElementById('mobileMenuBtn');
const menu = document.getElementById('mobileMenu');

btn?.addEventListener('click', () => {
    menu.classList.toggle('hidden');
});
