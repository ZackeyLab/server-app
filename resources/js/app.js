import Alpine from 'alpinejs';
import polling from './components/polling';
import dashboard from './dashboard';

window.Alpine = Alpine;

Alpine.data('dashboard', dashboard);
Alpine.data('polling', polling);
Alpine.start();
