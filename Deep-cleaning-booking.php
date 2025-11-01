<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deep Cleaning Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            display: flex;
            justify-content: space-between;
            padding: 20px;
        }
        .form-container, .summary-container {
            width: 48%;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .summary-container {
            padding-top: 0;
        }
        h2 {
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .radio-group {
            display: flex;
            justify-content: space-between;
        }
        .radio-group input {
            margin-right: 5px;
        }
        .summary-table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }
        .summary-table th, .summary-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .summary-table th {
            background-color: #f2f2f2;
        }
        .total {
            font-weight: bold;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Booking Form -->
    <div class="form-container">
        <h2>Book Your Deep Cleaning Service</h2>
        <form id="bookingForm" method="post" action="DeepBooking.php">
            <div class="form-group">
                <label>Select Service Type:</label>
                <div class="radio-group">
                    <label><input type="radio" name="serviceType" value="Apartment" onclick="showServices('apartment')" required> Apartment</label>
                    <label><input type="radio" name="serviceType" value="Villa" onclick="showServices('villa')" required> Villa</label>
                </div>
            </div>

            <div class="form-group">
                <label for="serviceDropdown">Select Service:</label>
                <select id="serviceDropdown" name="service" required>
                    <option value="">Please select</option>
                </select>
            </div>

            <div class="form-group">
                <label for="fullName">Full Name:</label>
                <input type="text" id="fullName" name="fullName" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="phone" required>
            </div>

            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required>
            </div>

            <div class="form-group">
                <label for="time">Time:</label>
                <input type="time" id="time" name="time" required>
            </div>

            <div class="form-group">
                <label for="address">Full Address:</label>
                <input type="text" id="address" name="address" required>
            </div>

            <div class="form-group">
                <label for="postalCode">Postal Code:</label>
                <input type="text" id="postalCode" name="postalCode" required>
            </div>
                 
            <input type="hidden" id="hiddenPrice" name="price">
            <input type="hidden" id="hiddenVat" name="vat">
            <input type="hidden" id="hiddenTotal" name="total">

            <button type="submit" class="submit-btn">Submit Booking</button>
        </form>
    </div>

    <!-- Booking Summary -->
    <div class="summary-container">
        <h2>Booking Summary</h2>
        <table class="summary-table">
            <tr>
                <th>Service Type</th>
                <td id="summaryServiceType">-</td>
            </tr>
            <tr>
                <th>Service</th>
                <td id="summaryService">-</td>
            </tr>
            <tr>
                <th>Price</th>
                <td id="summaryPrice">-</td>
            </tr>
            <tr>
                <th>VAT (5%)</th>
                <td id="summaryVat">-</td>
            </tr>
            <tr class="total">
                <th>Total Price</th>
                <td id="summaryTotal">-</td>
            </tr>
        </table>
    </div>
</div>

<script>
    const apartmentPrices = {
        'Studio': 249,
        '1 BR': 349,
        '2 BR': 449,
        '3 BR': 549,
        '4 BR': 649,
        '5 BR': 749
    };

    const villaPrices = {
        '2 BR Villa': 749,
        '3 BR Villa': 849,
        '4 BR Villa': 949,
        '5 BR Villa': 1049,
        'Commercial': 'Subject for Inspection',
        'Post Construction': 'Subject for Inspection'
    };

    function showServices(type) {
        const serviceDropdown = document.getElementById('serviceDropdown');
        serviceDropdown.innerHTML = ''; // Clear dropdown
        let options = '';

        const prices = type === 'apartment' ? apartmentPrices : villaPrices;

        for (let service in prices) {
            options += `<option value="${service}" data-price="${prices[service]}">${service}</option>`;
        }

        serviceDropdown.innerHTML = options;
        updateSummary();
    }

    document.getElementById('serviceDropdown').addEventListener('change', updateSummary);

       // Add function to dynamically populate hidden fields with price, VAT, and total
    function updateSummary() {
        const serviceType = document.querySelector('input[name="serviceType"]:checked');
        const serviceDropdown = document.getElementById('serviceDropdown');
        const selectedService = serviceDropdown.value;
        const selectedPrice = serviceDropdown.selectedOptions[0].dataset.price;

        if (!serviceType || !selectedService) return;

        const vat = (selectedPrice === 'Subject for Inspection') ? '-' : (selectedPrice * 0.05).toFixed(2);
        const total = (selectedPrice === 'Subject for Inspection') ? '-' : (+selectedPrice + +vat).toFixed(2);

        // Update summary on the right
        document.getElementById('summaryServiceType').textContent = serviceType.value;
        document.getElementById('summaryService').textContent = selectedService;
        document.getElementById('summaryPrice').textContent = selectedPrice + ' AED';
        document.getElementById('summaryVat').textContent = vat + ' AED';
        document.getElementById('summaryTotal').textContent = total + ' AED';

        // Populate hidden fields for submission
        document.getElementById('hiddenPrice').value = selectedPrice;
        document.getElementById('hiddenVat').value = vat;
        document.getElementById('hiddenTotal').value = total;
    }

    document.getElementById('serviceDropdown').addEventListener('change', updateSummary);
</script>

</body>
</html>
