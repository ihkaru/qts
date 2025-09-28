<template>
  <f7-app v-bind="f7params">
    <!-- Left panel with cover effect when hidden -->
    <f7-panel
      left
      cover
      dark
      :visible-breakpoint="960"
    >
      <f7-view>
        <f7-page>
          <f7-navbar title="Left Panel" />
          <f7-block-title>Left View Navigation</f7-block-title>
          <f7-list>
            <f7-list-item
              link="/left-page-1/"
              title="Left Page 1"
            />
            <f7-list-item
              link="/left-page-2/"
              title="Left Page 2"
            />
          </f7-list>
          <f7-block-title>Control Main View</f7-block-title>
          <f7-list>
            <f7-list-item
              link="/about/"
              view=".view-main"
              panel-close
              title="About"
            />
            <f7-list-item
              link="/form/"
              view=".view-main"
              panel-close
              title="Form"
            />
            <f7-list-item
              link="#"
              view=".view-main"
              back
              panel-close
              title="Back in history"
            />
          </f7-list>
        </f7-page>
      </f7-view>
    </f7-panel>


    <!-- Right panel with reveal effect-->
    <f7-panel
      right
      reveal
      dark
    >
      <f7-view>
        <f7-page>
          <f7-navbar title="Right Panel" />
          <f7-block>Right panel content goes here</f7-block>
        </f7-page>
      </f7-view>
    </f7-panel>


    <!-- Your main view, should have "view-main" class -->
    <f7-view
      main
      class="safe-areas"
      url="/"
    />


    <!-- Popup -->
    <f7-popup id="my-popup">
      <f7-view>
        <f7-page>
          <f7-navbar title="Popup">
            <f7-nav-right>
              <f7-link popup-close>
                Close
              </f7-link>
            </f7-nav-right>
          </f7-navbar>
          <f7-block>
            <p>Popup content goes here.</p>
          </f7-block>
        </f7-page>
      </f7-view>
    </f7-popup>

    <f7-login-screen id="my-login-screen">
      <f7-view>
        <f7-page login-screen>
          <f7-login-screen-title>Login</f7-login-screen-title>
          <f7-list form>
            <f7-list-input
              v-model:value="username"
              type="text"
              name="username"
              placeholder="Your username"
            />
            <f7-list-input
              v-model:value="password"
              type="password"
              name="password"
              placeholder="Your password"
            />
          </f7-list>
          <f7-list>
            <f7-list-button
              title="Sign In"
              @click="alertLoginData"
            />
            <f7-block-footer>
              Some text about login information.<br>Click "Sign In" to close Login Screen
            </f7-block-footer>
          </f7-list>
        </f7-page>
      </f7-view>
    </f7-login-screen>
  </f7-app>
</template>
<script setup>
  import { ref, onMounted } from 'vue';
  import { f7, f7ready } from 'framework7-vue';

  import { getDevice }  from 'framework7/lite-bundle';
  import capacitorApp from '../js/capacitor-app.js';
  import routes from '../js/routes.js';
  import store from '../js/store';

  const device = getDevice();
  // Framework7 Parameters
  const f7params = {
    name: 'QTA', // App name
    theme: 'auto', // Automatic theme detection




    // App store
    store: store,
    // App routes
    routes: routes,

    // Register service worker (only on production build)
    serviceWorker: process.env.NODE_ENV ==='production' ? {
      path: '/service-worker.js',
    } : {},
    // Input settings
    input: {
      scrollIntoViewOnFocus: device.capacitor,
      scrollIntoViewCentered: device.capacitor,
    },
    // Capacitor Statusbar settings
    statusbar: {
      iosOverlaysWebView: true,
      androidOverlaysWebView: false,
    },
  };
  // Login screen data
  const username = ref('');
  const password = ref('');

  const alertLoginData = () => {
    f7.dialog.alert('Username: ' + username.value + '<br>Password: ' + password.value, () => {
      f7.loginScreen.close();
    });
  }
  onMounted(() => {
    f7ready(() => {

      // Init capacitor APIs (see capacitor-app.js)
      if (device.capacitor) {
        capacitorApp.init(f7);
      }
      // Call F7 APIs here
    });
  });
</script>