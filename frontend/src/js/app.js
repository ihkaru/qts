import { getDevice } from 'framework7/lite-bundle';
import { createPinia } from 'pinia';
import { createApp, h } from 'vue';

import Framework7Vue, { registerComponents } from 'framework7-vue/bundle';

import AppVue from '../components/app.vue';

// Framework7 styles
import 'framework7/css/bundle';

// Icons
import '../css/icons.css';

// App styles
import '../css/app.scss';

// Capacitor
import { Capacitor } from '@capacitor/core';
import { SplashScreen } from '@capacitor/splash-screen';
import { StatusBar, Style } from '@capacitor/status-bar';

// Demo
if (document.location.href.includes('safe-areas')) {
  document.documentElement.classList.add('config-safe-areas');
}

// Dark mode
if (localStorage.getItem('f7-dark-mode') === 'true') {
  document.documentElement.classList.add('dark');
}

// Device information
const device = getDevice();

// Init Framework7 Parameters
const f7params = {
  name: 'QTA', // App name
  theme: 'auto', // Automatic theme detection
  darkMode: function () {
    return !!(device.desktop && localStorage.getItem('f7-dark-mode') === 'true');
  },
  
  // Capacitor specific settings
  ...(Capacitor.isNativePlatform() && {
    statusbar: {
      iosOverlaysWebView: true,
      androidOverlaysWebView: false,
    },
  }),

  // PWA settings
  serviceWorker: Capacitor.isNativePlatform() ? {} : {
    path: '/service-worker.js',
    scope: '/',
  },

  // Touch settings for better mobile experience
  touch: {
    fastClicks: true,
    disableContextMenu: false,
  },

  // Routes would go here
  // routes: routes,
  
  // Store would go here
  // store: store,
};

// Init Vue App (use createApp, not createSSRApp for client-side)
const app = createApp(() => h(AppVue));

// Init Pinia
const pinia = createPinia();
app.use(pinia);

// Init Framework7 Vue
app.use(Framework7Vue, f7params);

// Register Framework7 Vue components
registerComponents(app);

// Capacitor platform detection and setup
const initCapacitor = async () => {
  if (Capacitor.isNativePlatform()) {
    // Hide splash screen
    await SplashScreen.hide();
    
    // Set status bar
    if (Capacitor.getPlatform() === 'ios') {
      await StatusBar.setStyle({ style: Style.Default });
    } else {
      await StatusBar.setStyle({ style: Style.Light });
      await StatusBar.setBackgroundColor({ color: '#000000' });
    }
  }
};

// Initialize Framework7 app
app.config.globalProperties.$f7ready = (callback) => {
  if (device.cordova || device.capacitor) {
    document.addEventListener('deviceready', callback, false);
  } else {
    callback();
  }
};

// Mount the app
app.mount('#app');

// Initialize Capacitor after app is mounted
initCapacitor();