import Alpine from 'alpinejs';
import polling from './polling';
import dashboard from './dashboard';

window.Alpine = Alpine;

Alpine.data('dashboard', dashboard);
Alpine.data('polling', polling);
Alpine.start();
