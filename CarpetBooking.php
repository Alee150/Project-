<?php include'header.php';?>
        <style>
        
        .booking-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .form-section, .summary-section {
            flex: 1;
            margin: 0 10px;
        }
        
        .summary-section {
            padding: 20px;
            background-color: #f0f8ff;
            border-radius: 10px;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.5s ease;
        }
        
        h2, h3 {
            color: #007acc;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }
        
        input[type="number"], select, input[type="text"], input[type="email"], input[type="tel"], input[type="date"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }
        
        input[type="checkbox"] {
            margin-right: 5px;
        }
        
        button {
            background-color: #007acc;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
        }
        
        button:hover {
            background-color: #005f99;
        }
        
        button.hidden {
            display: none;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: #007acc;
            box-shadow: 0 0 5px rgba(0, 122, 204, 0.5);
        }
        
        .summary-section p {
            font-size: 16px;
            margin: 10px 0;
            color: #333;
            opacity: 0;
            transform: translateX(-20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        
        .summary-section p.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .discount-icon {
            color: #ff6347;
            margin-right: 5px;
        }
        
        .discount-text {
            font-weight: bold;
            color: #ff6347;
            animation: pulse 1s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        .contact-section {
            margin-top: 20px;
        }
        
        .contact-section h3 {
            margin-bottom: 10px;
        }
        
        .contact-section button {
            margin-right: 10px;
        }
        
        .contact-section button:hover {
            background-color: #005f99;
        }
        
        @media (max-width: 768px) {
            .booking-container {
                flex-direction: column;
            }
        
            .form-section, .summary-section {
                margin-bottom: 20px;
            }
        
            button {
                padding: 12px;
            }
        }
        
        @media (max-width: 480px) {
            .form-section, .summary-section {
                padding: 10px;
            }
        
            input[type="number"], select, input[type="text"], button {
                font-size: 14px;
            }
        
            .summary-section {
                transform: none;
                opacity: 1;
            }
        }
        
        .hidden {
            display: none;
        }
        .discount-info {
            color: #007acc;
            font-weight: bold;
        }
        
        .discount-message {
            color: #ff6347;
        }
        
        .discount-message.hidden {
            display: none;
        }
        </style>


    <div class="booking-container">
        <div class="form-section">
            <h2>Carpet Cleaning Services</h2>
            <form id="bookingForm" method="post" action="submit_booking.php">
                <input type="hidden" id="services" name="services" value="Carpet Cleaning Services">
                <label for="cleaners">How many cleaners do you need?</label>
                <input type="number" id="cleaners" name="cleaners" min="1" value="1">

                <label for="hours">How many hours should they stay? (Minimum 2 hours)</label>
                <input type="number" id="hours" name="hours" min="2" value="2">

                <label for="frequency">How often do you need cleaning?</label>
                <select id="frequency" name="frequency">
                    <option value="one-time">One-Time</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>

                <label for="materials">Do you need cleaning materials?</label>
                <input type="checkbox" id="materials" name="materials">

                <label for="coupon">Coupon Code</label>
                <input placeholder="Enter The Coupon Code here !" type="text" id="coupon" name="coupon">

                <button type="button" id="nextButton">Next</button>

                <div id="personalDetails" class="hidden">
                    <h3>Enter Your Personal Details</h3>

                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullName" required>

                    <label for="phoneNumber">Phone Number</label>
                    <input type="tel" id="phoneNumber" name="phoneNumber" required>

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>

                    <label for="cleaningDate">Date of Cleaning</label>
                    <input type="date" id="cleaningDate" name="cleaningDate" required>

                    <label for="cleaningTime">Time</label>
                    <input style="width: 100%;" type="time" id="cleaningTime" name="cleaningTime" required>


                    <label for="address">Full Address</label>
                    <textarea id="address" name="address" required></textarea>

                    <label for="postalCode">Postal Code</label>
                    <input type="text" id="postalCode" name="postalCode" required>

                    <label for="specialInstructions">Special Instructions</label>
                    <textarea id="specialInstructions" name="specialInstructions"></textarea>

                    <button type="submit">Submit Booking</button>
                </div>
            </form>
        </div>

        <div class="summary-section" id="summary">
            <h2>Booking Summary</h2>
            <p style="font-size: 18px; font-weight: bold;" id="serviceDescription">Service Description</p>
            <p id="cleanersSummary"></p>
            <p id="hoursSummary"></p>
            <p id="frequencySummary"></p>
            <p id="materialsSummary"></p>
            <p id="discountInfo"></p>
            <p id="totalPrice"></p>

            <div class="contact-section">
                <h3>Inquiry Now!</h3>
                <button style="background-color: green;" id="whatsappButton">WhatsApp Now</button><br><br>
                <button id="callButton">Call Now</button>
            </div>
        </div>
    </div>

 
        <script>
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
            window.location.href = 'https://wa.me/+971509640024';
        });
    
        document.getElementById('callButton').addEventListener('click', function () {
            window.location.href = 'tel:+971509640024';
        });
    
        updateSummary();
    });
    
        </script>
        <script async src='https://d2mpatx37cqexb.cloudfront.net/delightchat-whatsapp-widget/embeds/embed.min.js'></script>
        <script>
          var wa_btnSetting = {"btnColor":"#16BE45","ctaText":"WhatsApp Us","cornerRadius":40,"marginBottom":20,"marginLeft":20,"marginRight":20,"btnPosition":"right","whatsAppNumber":"971509640024","welcomeMessage":"Hello Welcome to our ES Cleaning Company Website ..","zIndex":999999,"btnColorScheme":"light"};
          window.onload = () => {
            _waEmbed(wa_btnSetting);
          };
        </script>

		<?php include'footer.php';?>
