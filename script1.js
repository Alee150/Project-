document.addEventListener('DOMContentLoaded', function () {
    const cleanersInput = document.getElementById('cleaners');
    const hoursInput = document.getElementById('hours');
    const frequencyInput = document.getElementById('frequency');
    const materialsInput = document.getElementById('materials');
    const couponInput = document.getElementById('coupon');
    const nextButton = document.getElementById('nextButton');
    const personalDetails = document.getElementById('personalDetails');
    const bookingSubmit = document.getElementById('bookingSubmit');

    const cleanersSummary = document.getElementById('cleanersSummary');
    const hoursSummary = document.getElementById('hoursSummary');
    const frequencySummary = document.getElementById('frequencySummary');
    const materialsSummary = document.getElementById('materialsSummary');
    const totalPriceElement = document.getElementById('totalPrice');
    const discountInfoElement = document.getElementById('discountInfo');
    const summarySection = document.getElementById('summary');
    const serviceDescription = document.getElementById('serviceDescription');

    const basePricePerCleaner = 35;
    const materialCost = 10;

    function updateSummary() {
        const cleaners = parseInt(cleanersInput.value) || 1;
        const hours = parseInt(hoursInput.value) || 2;
        const frequency = frequencyInput.value;
        const materials = materialsInput.checked;
        const couponCode = couponInput.value;

        let basePrice = cleaners * hours * basePricePerCleaner;
        let discount = 0;

        // Update discount information
        const cleanersDiscount = cleaners > 1 ? 5 : 0;
        const hoursDiscount = hours >= 4 ? 5 : 0;
        const frequencyDiscount = frequency === 'weekly' ? 5 : (frequency === 'monthly' ? 10 : 0);
        const totalDiscount = cleanersDiscount + hoursDiscount + frequencyDiscount;

        // Display discount messages
        const cleanersDiscountMsg = cleanersDiscount > 0 ? `5% discount applied` : '';
        const hoursDiscountMsg = hoursDiscount > 0 ? `5% discount applied` : '';
        const frequencyDiscountMsg = frequencyDiscount > 0 ? `${frequencyDiscount}% discount applied` : '';

        cleanersSummary.innerHTML = `<b>Cleaners Staff:</b> ${cleaners} (${basePricePerCleaner * cleaners} AED/hour) <span class="discount-message ${cleanersDiscountMsg ? '' : 'hidden'}">${cleanersDiscountMsg}</span>`;
        hoursSummary.innerHTML = `<b>Services Hours:</b> ${hours} <span class="discount-message ${hoursDiscountMsg ? '' : 'hidden'}">${hoursDiscountMsg}</span>`;
        frequencySummary.innerHTML = `<b>Frequency:</b> ${frequency.charAt(0).toUpperCase() + frequency.slice(1)} <span class="discount-message ${frequencyDiscountMsg ? '' : 'hidden'}">${frequencyDiscountMsg}</span>`;
        materialsSummary.innerHTML = `<b>Cleaning Materials:</b> ${materials ? `Yes (${materialCost} AED)` : 'No'}`;

        // Update service image and description based on frequency
        if (frequency === 'one-time') {
            
            serviceDescription.textContent = 'You Select The Once Time Subscription.';
        } else if (frequency === 'weekly') {
            
            serviceDescription.textContent = 'You Select The Weekly Subscription.';
        } else if (frequency === 'monthly') {
            
            serviceDescription.textContent = 'You Select The Monthly Subscription.';
        }

        if (cleaners > 1) discount += cleanersDiscount;
        if (hours >= 4) discount += hoursDiscount;
        if (frequency === 'weekly') discount += frequencyDiscount;
        if (frequency === 'monthly') discount += frequencyDiscount;

        let discountAmount = (basePrice * discount) / 100;
        let totalPrice = basePrice - discountAmount;

        if (materials) {
            totalPrice += materialCost;
        }

        if (couponCode.toUpperCase() === 'WAQAR') {
            discountAmount += (totalPrice * 20) / 100;
            totalPrice -= (totalPrice * 20) / 100;
            discountInfoElement.innerHTML = `<span class="discount-icon">🔥</span> <span class="discount-text">Coupon Applied: 20% off (WAQAR)</span>`;
            discountInfoElement.style.color = '#28a745'; // Green for correct coupon
        } else if (couponCode) {
            discountInfoElement.innerHTML = `<span class="discount-icon">❌</span> <span class="discount-text">Invalid Coupon Code</span>`;
            discountInfoElement.style.color = '#dc3545'; // Red for incorrect coupon
        } else {
            discountInfoElement.textContent = '';
        }

        totalPriceElement.textContent = `Total Price: ${totalPrice.toFixed(2)} AED`;

        summarySection.style.opacity = 1;
        const summaryParagraphs = summarySection.querySelectorAll('p');
        summaryParagraphs.forEach((p, index) => {
            setTimeout(() => {
                p.classList.add('show');
            }, index * 100);
        });
        
        bookingSubmit.classList.remove('hidden');
    }

    cleanersInput.addEventListener('input', updateSummary);
    hoursInput.addEventListener('input', updateSummary);
    frequencyInput.addEventListener('change', updateSummary);
    materialsInput.addEventListener('change', updateSummary);
    couponInput.addEventListener('input', updateSummary);

    nextButton.addEventListener('click', function () {
        personalDetails.classList.remove('hidden');
        window.scrollTo(0, document.body.scrollHeight);
    });

    document.getElementById('whatsappButton').addEventListener('click', function () {
        window.location.href = 'https://wa.me/1234567890';
    });

    document.getElementById('callButton').addEventListener('click', function () {
        window.location.href = 'tel:+1234567890';
    });

    updateSummary();
});
