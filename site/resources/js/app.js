import Alpine from 'alpinejs';
import heroSlider from './hero';

window.Alpine = Alpine;
Alpine.data('heroSlider', heroSlider);
Alpine.start();
