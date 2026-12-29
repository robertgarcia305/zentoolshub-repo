
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Currency Converter | Free Online Tool</title>

    <meta name="description" content="Convert currencies using up-to-date exchange rates with our free online currency converter.">

    <link rel="canonical" href="https://zentoolshub.com/currency-converter">

    <meta name="robots" content="index, follow">

    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/assets/favicon-192.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/favicon-180.png">
    <link rel="icon" href="/favicon.ico">

    <link rel="stylesheet" href="/styles/styles.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <div class="page-wrap">

        <!-- Header -->
        <?php include __DIR__ . '/../header.php'; ?>

        <!-- Main content -->
        <main class="main-content">

            <h1>Currency Converter</h1>

            <p>Convert between currencies using the latest available exchange rates.</p>

            <div class="converter">

                <div class="converter-field">
                    <label for="amount">Amount</label>
                    <input
                        type="number"
                        id="amount"
                        value="1"
                        min="0"
                        step="any"
                    >
                </div>

                <div class="converter-field">
                    <label for="from-currency">From</label>
                    <select id="from-currency">
                        <option value="USD">USD - US Dollar</option>
                    </select>
                </div>

                <button
                    type="button"
                    id="swap-currencies"
                    aria-label="Swap currencies"
                >
                    Swap currencies
                </button>

                <div class="converter-field">
                    <label for="to-currency">To</label>
                    <select id="to-currency">
                        <option value="EUR">EUR - Euro</option>
                    </select>
                </div>

                <button type="button" id="convert-button">
                    Convert
                </button>

                <div id="result" aria-live="polite">
                    Enter an amount and select your currencies.
                </div>

                <p id="exchange-rate"></p>

                <p id="rate-date"></p>

                <p id="error-message" role="alert"></p>

            </div>

        </main>

        <!-- Footer -->
        <?php include __DIR__ . '/../footer.php'; ?>

    </div>

    <script>

        const API_URL = "https://api.frankfurter.dev/v1";

        const amountInput = document.getElementById("amount");
        const fromCurrency = document.getElementById("from-currency");
        const toCurrency = document.getElementById("to-currency");

        const swapButton = document.getElementById("swap-currencies");
        const convertButton = document.getElementById("convert-button");

        const result = document.getElementById("result");
        const exchangeRate = document.getElementById("exchange-rate");
        const rateDate = document.getElementById("rate-date");
        const errorMessage = document.getElementById("error-message");


        // Load available currencies
        async function loadCurrencies() {

            try {

                const response = await fetch(`${API_URL}/currencies`);

                if (!response.ok) {
                    throw new Error("Unable to load currencies.");
                }

                const currencies = await response.json();

                const currencyCodes = Object.keys(currencies).sort();

                fromCurrency.innerHTML = "";
                toCurrency.innerHTML = "";

                currencyCodes.forEach(code => {

                    const optionFrom = document.createElement("option");
                    const optionTo = document.createElement("option");

                    optionFrom.value = code;
                    optionFrom.textContent = `${code} - ${currencies[code]}`;

                    optionTo.value = code;
                    optionTo.textContent = `${code} - ${currencies[code]}`;

                    fromCurrency.appendChild(optionFrom);
                    toCurrency.appendChild(optionTo);

                });

                fromCurrency.value = "USD";
                toCurrency.value = "EUR";

                convertCurrency();

            } catch (error) {

                errorMessage.textContent = error.message;

            }

        }


        // Convert currencies
        async function convertCurrency() {

            const amount = Number(amountInput.value);

            const from = fromCurrency.value;
            const to = toCurrency.value;

            errorMessage.textContent = "";
            exchangeRate.textContent = "";
            rateDate.textContent = "";

            if (!Number.isFinite(amount) || amount <= 0) {

                result.textContent = "Please enter an amount greater than zero.";
                return;

            }

            if (!from || !to) {

                result.textContent = "Please select both currencies.";
                return;

            }

            convertButton.disabled = true;
            result.textContent = "Converting...";

            try {

                if (from === to) {

                    result.textContent =
                        `${amount.toLocaleString()} ${from} = ${amount.toLocaleString()} ${to}`;

                    exchangeRate.textContent = `1 ${from} = 1 ${to}`;

                    return;

                }

                const url = `${API_URL}/latest?base=${encodeURIComponent(from)}&symbols=${encodeURIComponent(to)}`;

                const response = await fetch(url);

                if (!response.ok) {
                    throw new Error("Unable to retrieve exchange rates.");
                }

                const data = await response.json();

                const rate = data.rates[to];

                if (typeof rate !== "number") {
                    throw new Error("Exchange rate unavailable for this currency pair.");
                }

                const convertedAmount = amount * rate;

                result.textContent =
                    `${amount.toLocaleString()} ${from} = ${convertedAmount.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 4
                    })} ${to}`;

                exchangeRate.textContent =
                    `1 ${from} = ${rate.toLocaleString(undefined, {
                        maximumFractionDigits: 6
                    })} ${to}`;

                rateDate.textContent = `Exchange rate date: ${data.date}`;

            } catch (error) {

                result.textContent = "Conversion failed.";

                errorMessage.textContent = error.message;

            } finally {

                convertButton.disabled = false;

            }

        }


        // Swap currencies
        swapButton.addEventListener("click", () => {

            const previousFrom = fromCurrency.value;

            fromCurrency.value = toCurrency.value;
            toCurrency.value = previousFrom;

            convertCurrency();

        });


        // Convert button
        convertButton.addEventListener("click", convertCurrency);


        // Initialize
        loadCurrencies();

    </script>

</body>

</html>
