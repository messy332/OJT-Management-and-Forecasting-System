import './bootstrap';
import initAdminDashboardSearchVoice from './admin/dashboard-search-voice';
import './notifications';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

initAdminDashboardSearchVoice();
