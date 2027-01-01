import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import { registerAdminLocationPicker, wireAdminLocationPickerLifecycle } from './admin-location-picker.js';
import { registerAdminLogoUpload } from './admin-logo-upload.js';
import { registerProductImageUpload } from './product-image-upload.js';
import { registerBarcodeScanner } from './barcode-scanner.js';
import { registerPosQtyStepper } from './pos-qty-stepper.js';
import { registerToastStack } from './toast-stack.js';
import { wireLivewireRequestFeedback } from './livewire-feedback.js';

window.Alpine = Alpine;

/** @type {() => number} */
window.__livewireInFlight = () => 0;

const toastCopy = window.__toastCopy ?? {};

registerToastStack(Alpine, toastCopy);
registerAdminLocationPicker(Alpine);
registerAdminLogoUpload(Alpine);
registerProductImageUpload(Alpine);
registerBarcodeScanner(Alpine);
registerPosQtyStepper(Alpine);

document.addEventListener('livewire:init', () => {
    wireAdminLocationPickerLifecycle();
    wireLivewireRequestFeedback(window.__toastCopy ?? {});

    Livewire.hook('commit', ({ succeed }) => {
        succeed(({ snapshot }) => {
            const parsed = typeof snapshot === 'string' ? JSON.parse(snapshot) : snapshot;
            const errors = parsed?.memo?.errors ?? {};
            if (Object.keys(errors).length === 0) {
                return;
            }

            requestAnimationFrame(() => {
                const container = document.querySelector('[role="dialog"]') ?? document;
                const target = container.querySelector('[aria-invalid="true"], [role="alert"]');
                if (! target) {
                    return;
                }

                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (typeof target.focus === 'function' && target.matches('input, select, textarea')) {
                    target.focus({ preventScroll: true });
                }
            });
        });
    });

    const bar = document.querySelector('.livewire-loading-bar');
    if (! bar) {
        return;
    }

    let requests = 0;

    /** @type {() => number} */
    window.__livewireInFlight = () => requests;

    Livewire.hook('request', ({ succeed, fail }) => {
        requests += 1;
        bar.classList.add('scale-x-[0.45]');

        const done = () => {
            requests = Math.max(0, requests - 1);
            if (requests === 0) {
                bar.classList.remove('scale-x-[0.45]', 'scale-x-[0.92]');
            }
        };

        succeed(done);
        fail(done);
    });
});

const hasBundledLivewire = typeof window.livewireScriptConfig !== 'undefined';

if (hasBundledLivewire) {
  Livewire.start();
} else {
    const bootStandaloneAlpine = () => {
        if (document.getElementById('toast-stack')) {
            Alpine.start();
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootStandaloneAlpine);
    } else {
        bootStandaloneAlpine();
    }
}
