import './bootstrap';

import particlesJS from 'particles.js';

window.particlesJS = particlesJS;

particlesJS.load('particles-js', '/particles.json', function () {
    console.log('Particles.js config loaded');
});
