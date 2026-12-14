import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Live WIT (Asia/Jayapura, UTC+9) Clock Helper for NUSA TV Indonesia
window.witClock = function () {
    return {
        time: '',
        date: '',
        init() {
            this.update();
            setInterval(() => this.update(), 1000);
        },
        update() {
            const now = new Date();
            this.time = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jayapura',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now).replace(/\./g, ':') + ' WIT';

            this.date = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jayapura',
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            }).format(now);
        },
    };
};

Alpine.start();
