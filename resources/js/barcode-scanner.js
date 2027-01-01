import { Html5Qrcode } from 'html5-qrcode';

/**
 * Alpine component for scanning 1D/2D barcodes & IMEIs via device rear camera.
 *
 * Modes:
 * - 'append': appends each scanned code on a new line in `$wire[wireProp]` (for IMEI stock intake)
 * - 'pos': sets `$wire[wireProp]` to scanned code, calls `$wire.scanBarcode()`, and closes camera
 */
export function registerBarcodeScanner(Alpine) {
    Alpine.data('barcodeScanner', (config = {}) => ({
        mode: config.mode ?? 'pos',
        wireProp: config.wireProp ?? 'barcodeQuery',
        readerId: config.readerId ?? ('barcode-reader-' + Math.random().toString(36).slice(2, 9)),
        open: false,
        starting: false,
        error: '',
        lastScanned: '',
        _scanner: null,
        _lastCode: '',
        _lastTime: 0,

        async toggle() {
            if (this.open) {
                await this.stop();
                return;
            }
            await this.start();
        },

        async start() {
            this.error = '';
            this.lastScanned = '';
            this.open = true;
            this.starting = true;

            await this.$nextTick();

            const el = document.getElementById(this.readerId);
            if (! el) {
                this.starting = false;
                this.error = 'Scanner container not ready.';
                return;
            }

            try {
                this._scanner = new Html5Qrcode(this.readerId);
                await this._scanner.start(
                    { facingMode: 'environment' },
                    {
                        fps: 10,
                        qrbox: { width: 260, height: 120 },
                        aspectRatio: 1.6,
                    },
                    (decodedText) => this.onScan(decodedText),
                    () => {},
                );
            } catch (err) {
                this.error = 'Camera unavailable or permission denied. Please allow camera access over HTTPS.';
                this.open = false;
                await this.cleanup();
            } finally {
                this.starting = false;
            }
        },

        async onScan(rawText) {
            const code = String(rawText ?? '').trim();
            if (! code) {
                return;
            }

            const now = Date.now();
            if (code === this._lastCode && (now - this._lastTime) < 1800) {
                return;
            }
            this._lastCode = code;
            this._lastTime = now;
            this.lastScanned = code;

            if (navigator.vibrate) {
                navigator.vibrate(60);
            }

            if (this.mode === 'append') {
                const current = String(this.$wire.get(this.wireProp) ?? '');
                const lines = current
                    .split(/[\r\n,]+/)
                    .map((s) => s.trim())
                    .filter(Boolean);

                if (! lines.includes(code)) {
                    lines.push(code);
                    this.$wire.set(this.wireProp, lines.join('\n') + '\n', false);
                }

                return;
            }

            if (this.mode === 'fill') {
                await this.stop();
                await this.$wire.set(this.wireProp, code, false);

                return;
            }

            // POS mode: immediately add scanned item and close camera
            await this.stop();
            await this.$wire.set(this.wireProp, code, false);
            await this.$wire.scanBarcode();
        },

        async stop() {
            this.open = false;
            await this.cleanup();
        },

        async cleanup() {
            if (! this._scanner) {
                return;
            }
            const scanner = this._scanner;
            this._scanner = null;
            try {
                if (scanner.isScanning) {
                    await scanner.stop();
                }
            } catch (_) {
                // ignore stop errors
            }
            try {
                scanner.clear();
            } catch (_) {
                // ignore clear errors
            }
        },

        destroy() {
            this.cleanup();
        },
    }));
}
