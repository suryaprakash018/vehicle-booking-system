document.addEventListener('DOMContentLoaded', () => {
    const autoHideAlerts = document.querySelectorAll('[data-autohide="true"]');

    autoHideAlerts.forEach((alert) => {
        window.setTimeout(() => {
            alert.classList.add('fade');
            alert.classList.remove('show');
        }, 3500);
    });

    const bookingForm = document.querySelector('[data-booking-form]');

    if (!bookingForm) {
        return;
    }

    const pickupDate = bookingForm.querySelector('#pickup_date');
    const returnDate = bookingForm.querySelector('#return_date');
    const totalDays = document.getElementById('bookingDays');
    const totalAmount = document.getElementById('bookingTotal');
    const pricePerDay = Number(bookingForm.dataset.price || 0);

    const updateEstimate = () => {
        if (!pickupDate || !returnDate || !pickupDate.value || !returnDate.value) {
            if (totalDays) {
                totalDays.textContent = '0';
            }

            if (totalAmount) {
                totalAmount.textContent = 'Rs. 0';
            }

            return;
        }

        if (pickupDate.value > returnDate.value) {
            returnDate.value = pickupDate.value;
        }

        returnDate.min = pickupDate.value;

        const start = new Date(pickupDate.value);
        const end = new Date(returnDate.value);
        const days = Math.max(1, Math.round((end - start) / 86400000) + 1);

        if (totalDays) {
            totalDays.textContent = String(days);
        }

        if (totalAmount) {
            totalAmount.textContent = `Rs. ${new Intl.NumberFormat('en-IN').format(days * pricePerDay)}`;
        }
    };

    pickupDate?.addEventListener('change', updateEstimate);
    returnDate?.addEventListener('change', updateEstimate);
    updateEstimate();
});
