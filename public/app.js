/* Pangisha: small helpers that make the pages feel like an app. No build step needed. */

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => console.error('Service worker registration failed:', error));
    });
}

/* ---------- Install the app ---------- */
let installPrompt;
const installPanels = document.querySelectorAll('[data-install-panel]');
const isIos = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
const isInstalled = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;

if (!isInstalled) {
    installPanels.forEach((panel) => {
        panel.hidden = false;
        panel.querySelector('.install-button').hidden = isIos;
        panel.querySelector('[data-ios-install-help]').hidden = !isIos;
    });
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    installPrompt = event;
});

window.addEventListener('appinstalled', () => installPanels.forEach((panel) => { panel.hidden = true; }));

document.querySelectorAll('.install-button').forEach((button) => button.addEventListener('click', async () => {
    if (!installPrompt) {
        button.closest('[data-install-panel]')?.querySelector('[data-browser-install-help]')?.removeAttribute('hidden');
        return;
    }
    const prompt = installPrompt;
    installPrompt = null;
    prompt.prompt();
    await prompt.userChoice;
}));

/* ---------- Confirm before deleting ---------- */
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

/* ---------- Toast fades away ---------- */
document.querySelectorAll('.toast').forEach((toast) => {
    setTimeout(() => toast.classList.add('toast-hide'), 4000);
    toast.addEventListener('click', () => toast.classList.add('toast-hide'));
});

/* ---------- Region → district ---------- */
const regionsData = document.getElementById('regions-data');
const regions = regionsData ? JSON.parse(regionsData.textContent) : {};

document.querySelectorAll('[data-location-form]').forEach((form) => {
    const regionSelect = form.querySelector('[data-region]');
    const districtSelect = form.querySelector('[data-district]');
    if (!regionSelect || !districtSelect) {
        return;
    }
    const firstOption = districtSelect.options[0].cloneNode(true);

    const fillDistricts = (selected) => {
        districtSelect.replaceChildren(firstOption.cloneNode(true));
        (regions[regionSelect.value] || []).forEach((district) => {
            const option = new Option(district, district, false, district === selected);
            districtSelect.add(option);
        });
        districtSelect.disabled = !regionSelect.value && districtSelect.required;
    };

    fillDistricts(districtSelect.dataset.selected || '');
    regionSelect.addEventListener('change', () => fillDistricts(''));

    /* Ward and street suggestions from places other landlords typed. */
    form.querySelectorAll('[data-place]').forEach((input) => {
        const list = document.getElementById(input.getAttribute('list'));
        let lastKey = '';
        const load = async () => {
            const params = new URLSearchParams({ field: input.dataset.place, region: regionSelect.value, district: districtSelect.value });
            const ward = form.querySelector('[data-place="ward"]');
            if (input.dataset.place === 'street' && ward) {
                params.set('ward', ward.value);
            }
            if (!districtSelect.value || params.toString() === lastKey) {
                return;
            }
            lastKey = params.toString();
            try {
                const response = await fetch(`/places?${params}`, { headers: { Accept: 'application/json' } });
                const names = response.ok ? await response.json() : [];
                list.replaceChildren(...names.map((name) => new Option(name)));
            } catch (error) {
                /* Offline: no suggestions, typing still works. */
            }
        };
        input.addEventListener('focus', load);
    });
});

/* ---------- Expense / repair: show only the units of the chosen property ---------- */
document.querySelectorAll('[data-property-units]').forEach((row) => {
    const propertySelect = row.querySelector('[data-property-select]');
    const unitSelect = row.querySelector('[data-unit-of-property]');
    const filter = () => {
        [...unitSelect.options].forEach((option) => {
            if (!option.dataset.property) {
                return;
            }
            const belongs = option.dataset.property === propertySelect.value;
            option.hidden = !belongs;
            option.disabled = !belongs;
            if (!belongs && option.selected) {
                unitSelect.value = '';
            }
        });
    };
    filter();
    propertySelect.addEventListener('change', filter);
});

/* ---------- Rent amount = months × rent ---------- */
document.querySelectorAll('[data-payment-form]').forEach((form) => {
    const rentInput = form.querySelector('[data-rent]');
    const monthsInput = form.querySelector('[data-months]');
    const amountInput = form.querySelector('[data-amount]');
    const unitSelect = form.querySelector('[data-unit-select]');
    let amountTouched = false;

    const update = () => {
        const rent = parseInt(rentInput?.value, 10);
        const months = parseInt(monthsInput?.value, 10);
        if (!amountTouched && rent > 0 && months > 0 && amountInput) {
            amountInput.value = rent * months;
        }
    };

    amountInput?.addEventListener('input', () => { amountTouched = true; });
    monthsInput?.addEventListener('input', () => { amountTouched = false; update(); });
    rentInput?.addEventListener('input', update);

    unitSelect?.addEventListener('change', () => {
        const option = unitSelect.selectedOptions[0];
        if (option?.dataset.rent) {
            rentInput.value = option.dataset.rent;
            monthsInput.value = option.dataset.months;
            amountTouched = false;
            update();
        }
    });
});

/* ---------- Listing gallery ---------- */
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const main = gallery.querySelector('[data-gallery-main]');
    gallery.querySelectorAll('[data-gallery-thumb]').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            main.src = thumb.dataset.galleryThumb;
            gallery.querySelectorAll('[data-gallery-thumb]').forEach((other) => other.classList.toggle('active', other === thumb));
        });
    });
});

/* ---------- Shrink photos before upload (phone photos are big, data is expensive) ---------- */
const shrinkImage = (file, maxSide = 1600, quality = 0.82) => new Promise((resolve) => {
    if (!file.type.startsWith('image/') || file.type === 'image/gif') {
        resolve(file);
        return;
    }
    const url = URL.createObjectURL(file);
    const image = new Image();
    image.onload = () => {
        URL.revokeObjectURL(url);
        const scale = Math.min(1, maxSide / Math.max(image.width, image.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(image.width * scale);
        canvas.height = Math.round(image.height * scale);
        canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
        canvas.toBlob((blob) => {
            if (!blob || blob.size >= file.size) {
                resolve(file);
                return;
            }
            resolve(new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }));
        }, 'image/jpeg', quality);
    };
    image.onerror = () => {
        URL.revokeObjectURL(url);
        resolve(file);
    };
    image.src = url;
});

document.querySelectorAll('input[type="file"][data-shrink]').forEach((input) => {
    const preview = input.closest('fieldset')?.querySelector('[data-photo-preview]');
    input.addEventListener('change', async () => {
        const files = [...input.files].slice(0, 12);
        preview?.replaceChildren();
        files.forEach((file) => {
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = '';
            preview?.append(image);
        });
        if (typeof DataTransfer === 'undefined') {
            return;
        }
        const form = input.form;
        const submit = form?.querySelectorAll('button[type="submit"]');
        submit?.forEach((button) => { button.disabled = true; });
        try {
            const shrunk = await Promise.all(files.map((file) => shrinkImage(file)));
            const transfer = new DataTransfer();
            shrunk.forEach((file) => transfer.items.add(file));
            input.files = transfer.files;
        } finally {
            submit?.forEach((button) => { button.disabled = false; });
        }
    });
});
