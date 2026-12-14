import Alpine from 'alpinejs';
import heroSlider from './hero';

window.Alpine = Alpine;

Alpine.data('heroSlider', heroSlider);

Alpine.data('enrolForm', (whatsappNumber) => ({
    name: '',
    courseClass: '',
    startDate: '',
    error: '',

    submit() {
        this.error = '';

        const trimmedName = this.name.trim();
        if (!trimmedName) {
            this.error = 'Please enter your name.';
            return;
        }
        if (!this.courseClass) {
            this.error = 'Please select a class or endorsement.';
            return;
        }
        if (!this.startDate) {
            this.error = 'Please pick your preferred start date.';
            return;
        }

        const text = `Hello Shujaa Driving School, my name is ${trimmedName}. I would like to enrol for ${this.courseClass} starting on ${this.startDate}.`;
        const url = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(text)}`;
        window.open(url, '_blank', 'noopener,noreferrer');
    },
}));

Alpine.start();
