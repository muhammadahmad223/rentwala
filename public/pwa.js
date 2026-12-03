(() => {
    const installButton = document.getElementById('pwa-install-button');
    const installLabel = installButton?.querySelector('[data-pwa-install-label]');
    const installHelp = document.getElementById('pwa-install-help');
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches
        || navigator.standalone === true;
    const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent)
        || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    let installPrompt = null;

    if ('serviceWorker' in navigator && window.isSecureContext) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js', {
                scope: '/',
                updateViaCache: 'none',
            }).catch(() => {});
        });
    }

    if (!installButton || isStandalone) {
        return;
    }

    if (isIos) {
        installButton.hidden = false;

        if (installLabel) {
            installLabel.textContent = 'How to add to Home Screen';
        }
    }

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        installPrompt = event;
        installButton.hidden = false;

        if (installLabel) {
            installLabel.textContent = 'Install RentWala';
        }
    });

    installButton.addEventListener('click', async () => {
        if (installPrompt) {
            const prompt = installPrompt;
            installPrompt = null;
            installButton.disabled = true;

            await prompt.prompt();
            await prompt.userChoice;

            installButton.hidden = true;
            installButton.disabled = false;

            return;
        }

        if (isIos && installHelp) {
            installHelp.hidden = !installHelp.hidden;
            installButton.setAttribute('aria-expanded', String(!installHelp.hidden));
        }
    });

    window.addEventListener('appinstalled', () => {
        installButton.hidden = true;

        if (installHelp) {
            installHelp.hidden = true;
        }
    });
})();
