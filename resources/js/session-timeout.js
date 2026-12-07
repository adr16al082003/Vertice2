let timeout;
const sessionLifetime = 120 * 60 * 1000; // 120 minutos en milisegundos (ajusta según tu configuración)

function resetTimeout() {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        window.location.href = '/login?expired=1';
    }, sessionLifetime);
}

document.addEventListener('mousemove', resetTimeout);
document.addEventListener('keypress', resetTimeout);
document.addEventListener('click', resetTimeout);
document.addEventListener('scroll', resetTimeout);

resetTimeout();