(function () {
    let selectedService = 'Custom Design';
    let basePrice = 750;

    function formatLKR(value) {
        return 'LKR ' + Number(value || 0).toLocaleString();
    }

    function calculatePrice(size, format) {
        const normalizedSize = String(size || '').toUpperCase();
        const normalizedFormat = String(format || '').toUpperCase();

        const sizeBase = normalizedSize === 'A3' ? 1000 : 750;
        if (normalizedFormat === 'PSD') {
            return { numeric: 1300, display: formatLKR(1300) };
        }
        if (normalizedFormat === 'WEB') {
            return { numeric: 15000, display: 'LKR 15,000 Up' };
        }
        if (normalizedFormat === 'PDF' || normalizedFormat === 'PNG') {
            return { numeric: sizeBase, display: formatLKR(sizeBase) };
        }
        return { numeric: sizeBase || basePrice, display: formatLKR(sizeBase || basePrice) };
    }

    function updatePrice() {
        const sizeEl = document.getElementById('checkoutDesignSize');
        const formatEl = document.getElementById('checkoutFileFormat');
        const priceEl = document.getElementById('checkoutPrice');
        if (!sizeEl || !formatEl || !priceEl) return;

        const price = calculatePrice(sizeEl.value, formatEl.value);
        basePrice = price.numeric;
        priceEl.value = price.display;
    }

    async function handleCheckoutSubmit(event) {
        event.preventDefault();

        const orderData = {
            fullName: document.getElementById('checkoutName')?.value?.trim() || '',
            phone: document.getElementById('checkoutPhone')?.value?.trim() || '',
            email: document.getElementById('checkoutEmail')?.value?.trim() || '',
            designSize: document.getElementById('checkoutDesignSize')?.value || 'A4',
            fileFormat: document.getElementById('checkoutFileFormat')?.value || 'PNG',
            coverDetails: document.getElementById('checkoutDetails')?.value?.trim() || '',
            printMood: '',
            deliveryMethod: 'WhatsApp',
            service: selectedService,
            price: basePrice
        };

        sessionStorage.setItem('orderData', JSON.stringify(orderData));
        window.location.href = 'payment.php';
    }

    function init() {
        const url = new URL(window.location.href);
        const service = url.searchParams.get('service');
        const price = Number(url.searchParams.get('price') || 0);

        selectedService = service || 'Custom Design';
        basePrice = price > 0 ? price : 750;

        const serviceEl = document.getElementById('checkoutService');
        if (serviceEl) serviceEl.value = selectedService;

        const sizeEl = document.getElementById('checkoutDesignSize');
        const formatEl = document.getElementById('checkoutFileFormat');
        if (sizeEl) sizeEl.addEventListener('change', updatePrice);
        if (formatEl) formatEl.addEventListener('change', updatePrice);

        updatePrice();
    }

    window.handleCheckoutSubmit = handleCheckoutSubmit;
    document.addEventListener('DOMContentLoaded', init);
})();
