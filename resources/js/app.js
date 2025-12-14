// resources/js/app.js (Add these two lines)

import './bootstrap';

import Alpine from 'alpinejs';
import Swal from 'sweetalert2'; // ADD THIS LINE

window.Alpine = Alpine;
window.Swal = Swal; // MAKE IT GLOBAL

Alpine.start();