import Alpine from 'alpinejs';
import heroSlider from './hero';

window.Alpine = Alpine;
Alpine.data('heroSlider', heroSlider);

Alpine.data('enquiryForm', function (variant = 'full', endpoint = '') {
    return {
        variant,
        endpoint,
        full_name: '',
        phone: '',
        email: '',
        course_class: '',
        preferred_start: '',
        message: '',
        consent: false,
        errors: {},
        sent: false,

        validate() {
            this.errors = {};
            const digits = this.phone.replace(/\D/g, '');

            if (this.full_name.trim().length < 2) {
                this.errors.full_name = 'Please enter your full name.';
            }
            if (digits.length < 9) {
                this.errors.phone = 'Please enter a valid phone number.';
            }
            if (this.email.trim() !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email.trim())) {
                this.errors.email = 'Please enter a valid email address.';
            }
            if (this.variant === 'full' && this.course_class === '') {
                this.errors.course_class = 'Please choose a class or service.';
            }
            if (!this.consent) {
                this.errors.consent = 'Please confirm that Shujaa Driving School may contact you about your enquiry.';
            }

            return Object.keys(this.errors).length === 0;
        },

        whatsappUrl() {
            const lines = [
                'Hello Shujaa Driving School, I would like to enquire.',
                `Name: ${this.full_name.trim()}`,
                `Phone: ${this.phone.trim()}`,
            ];
            if (this.email.trim() !== '') lines.push(`Email: ${this.email.trim()}`);
            if (this.variant === 'full' && this.course_class !== '') {
                lines.push(`Class: ${this.course_class === 'Not sure' ? 'Not sure' : 'Class ' + this.course_class}`);
            }
            if (this.preferred_start !== '') lines.push(`Preferred start: ${this.preferred_start}`);
            if (this.message.trim() !== '') lines.push(`Message: ${this.message.trim()}`);

            return 'https://wa.me/254713636664?text=' + encodeURIComponent(lines.join('\n'));
        },

        submit() {
            if (!this.validate()) return;

            const url = this.whatsappUrl();
            window.open(url, '_blank', 'noopener,noreferrer');
            this.sent = true;

            if (this.endpoint) {
                fetch(this.endpoint, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        full_name: this.full_name,
                        phone: this.phone,
                        email: this.email,
                        course_class: this.course_class,
                        preferred_start: this.preferred_start,
                        message: this.message,
                        consent: this.consent,
                    }),
                }).catch(() => {});
            }
        },
    };
});

Alpine.start();
