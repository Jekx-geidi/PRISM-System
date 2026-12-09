import './bootstrap';
import { initForms } from './modules/forms';
import { initOffline } from './modules/offline';
import { initPwa } from './modules/pwa';
import { initSteppers } from './modules/stepper';

initOffline();
initSteppers();
initForms();
initPwa();
