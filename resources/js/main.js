// Fix for "Added non-passive event listener" warning
(function() {
  const originalAddEventListener = EventTarget.prototype.addEventListener;
  EventTarget.prototype.addEventListener = function(type, listener, options) {
    let newOptions = options;
    if (type === 'wheel' || type === 'touchstart' || type === 'touchmove') {
      if (typeof options === 'boolean') {
        newOptions = { capture: options, passive: true };
      } else if (typeof options === 'object') {
        newOptions = { ...options };
        if (newOptions.passive === undefined) {
          newOptions.passive = true;
        }
      } else {
        newOptions = { passive: true };
      }
    }
    return originalAddEventListener.call(this, type, listener, newOptions);
  };
})();

import App from '@/App.vue';
import { registerPlugins } from '@core/utils/plugins';
import { createApp } from 'vue';

// Styles
import '@core-scss/template/index.scss';
import '@styles/styles.scss';

// Create vue app
const app = createApp(App)


// Register plugins
registerPlugins(app)

// Mount vue app
app.mount('#app')
