import './bootstrap';

import { ensureAuthenticated, fetchProfile, updateUserNameElement, registerLogoutHandlers } from './services/auth';
import { initDocumentsPage } from './pages/documents';
import { initLoginPage } from './pages/login';
import { initClientsPage } from './pages/clients';
import { initProductsPage } from './pages/products';
import { initPosPage } from './pages/pos';
import { initReportsPage } from './pages/reports';
import { initSettingsPage } from './pages/settings';
import { initSidebar } from './ui/sidebar';

const pageInitialisers = {
    login: initLoginPage,
    documents: initDocumentsPage,
    clients: initClientsPage,
    products: initProductsPage,
    pos: initPosPage,
    reports: initReportsPage,
    settings: initSettingsPage,
};

document.addEventListener('DOMContentLoaded', async () => {
    initSidebar();

    const user = await ensureAuthenticated();
    if (user) {
        updateUserNameElement(user);
    }

    registerLogoutHandlers();

    const pageId = document.body.dataset.page || '';
    const initialise = pageInitialisers[pageId];
    if (typeof initialise === 'function') {
        initialise();
    }
});
