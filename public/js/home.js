// Particles.js básico
// Verificar se o elemento particles-js existe antes de inicializar
document.addEventListener('DOMContentLoaded', function() {
    const particlesElement = document.getElementById('particles-js');
    if (particlesElement && typeof particlesJS !== 'undefined') {
        particlesJS("particles-js", {
    "particles": {
        "number": {
            "value": 80
        },
        "color": {
            "value": "#39FF14"
        },
        "shape": {
            "type": "circle"
        },
        "opacity": {
            "value": 0.5
        },
        "size": {
            "value": 3
        },
        "line_linked": {
            "enable": true,
            "distance": 150,
            "color": "#39FF14",
            "opacity": 0.4,
            "width": 1
        },
        "move": {
            "enable": true,
            "speed": 2
        }
    },
    "interactivity": {
        "detect_on": "window",
        "events": {
            "onhover": {
                "enable": true,
                "mode": "repulse"
            }
        },
        "modes": {
            "repulse": { "distance": 180, "duration": 0.4 }
        }
    }
});
    }
});

// Navegação suave
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function(e){
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target){
            window.scrollTo({
                top: target.offsetTop - 50,
                behavior: 'smooth'
            });
        }
    });
});
