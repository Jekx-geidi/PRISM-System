import './bootstrap';
import { initAppearance } from './modules/appearance';
import { initForms } from './modules/forms';
import { initOffline } from './modules/offline';
import { initPwa } from './modules/pwa';
import { initSteppers } from './modules/stepper';

initOffline();
initAppearance();
initSteppers();
initForms();
initPwa();
