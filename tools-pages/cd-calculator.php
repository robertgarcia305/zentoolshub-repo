
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CD Calculator | Free Certificate of Deposit Calculator</title>

    <meta name="description" content="Calculate how much interest you can earn with a Certificate of Deposit. Estimate your CD maturity balance using APY, deposit amount, and term.">

    <link rel="canonical" href="https://zentoolshub.com/cd-calculator">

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

    <script src="/scripts/cd-calculator.js" defer></script>

</head>

<body>

    <div class="page-wrap">

        <!-- Header -->
        <?php include __DIR__ . '/../header.php'; ?>

        <!-- Main content -->
        <main class="main-content">

            <h1>CD Calculator</h1>

            <p>
                Calculate how much your Certificate of Deposit (CD) could
                earn over time. Enter your deposit, interest rate, and
                investment term to estimate your maturity balance.
            </p>

            <div class="cd-calculator">

                <!-- Initial deposit -->
                <div class="calculator-field">

                    <label for="deposit">Initial Deposit ($)</label>

                    <input
                        type="number"
                        id="deposit"
                        value="10000"
                        min="0"
                        step="any"
                    >

                </div>

                <!-- Interest rate -->
                <div class="calculator-field">

                    <label for="apy">Annual Percentage Yield (APY %)</label>

                    <input
                        type="number"
                        id="apy"
                        value="4.50"
                        min="0"
                        step="any"
                    >

                </div>

                <!-- CD term -->
                <div class="calculator-field">

                    <label for="term">CD Term</label>

                    <input
                        type="number"
                        id="term"
                        value="12"
                        min="0"
                        step="any"
                    >

                </div>

                <!-- Term unit -->
                <div class="calculator-field">

                    <label for="term-unit">Term Unit</label>

                    <select id="term-unit">

                        <option value="months">Months</option>
                        <option value="years">Years</option>

                    </select>

                </div>

                <!-- Calculate button -->
                <button type="button" id="calculate-button">
                    Calculate CD Returns
                </button>

                <!-- Results -->
                <div id="cd-results" aria-live="polite">

                    <h2>CD Results</h2>

                    <p id="maturity-balance">
                        Maturity Balance: $0.00
                    </p>

                    <p id="interest-earned">
                        Interest Earned: $0.00
                    </p>

                    <p id="total-deposit">
                        Initial Deposit: $0.00
                    </p>

                </div>

                <!-- Error message -->
                <p id="error-message" role="alert"></p>

            </div>

        </main>

        <!-- Footer -->
        <?php include __DIR__ . '/../footer.php'; ?>

    </div>

    <script>

        const depositInput = document.getElementById("deposit");
        const apyInput = document.getElementById("apy");
        const termInput = document.getElementById("term");
        const termUnit = document.getElementById("term-unit");

        const calculateButton = document.getElementById("calculate-button");

        const maturityBalance = document.getElementById("maturity-balance");
        const interestEarned = document.getElementById("interest-earned");
        const totalDeposit = document.getElementById("total-deposit");

        const errorMessage = document.getElementById("error-message");


        // Format currency
        function formatCurrency(value) {

            return value.toLocaleString("en-US", {
                style: "currency",
                currency: "USD"
            });

        }


        // Calculate CD returns
        function calculateCD() {

            const deposit = Number(depositInput.value);
            const apy = Number(apyInput.value);
            const term = Number(termInput.value);

            const unit = termUnit.value;

            errorMessage.textContent = "";

            // Validate inputs
            if (
                !Number.isFinite(deposit) ||
                !Number.isFinite(apy) ||
                !Number.isFinite(term) ||
                deposit <= 0 ||
                apy < 0 ||
                term <= 0
            ) {

                errorMessage.textContent =
                    "Please enter a valid deposit, interest rate, and term.";

                return;

            }


            // Convert term into years
            const years = unit === "months" ? term / 12 : term;

            // Convert APY percentage into decimal
            const annualRate = apy / 100;

            // Calculate maturity balance using APY
            const balance = deposit * Math.pow(1 + annualRate, years);

            // Calculate interest earned
            const interest = balance - deposit;


            // Display results
            maturityBalance.textContent =
                `Maturity Balance: ${formatCurrency(balance)}`;

            interestEarned.textContent =
                `Interest Earned: ${formatCurrency(interest)}`;

            totalDeposit.textContent =
                `Initial Deposit: ${formatCurrency(deposit)}`;

        }


        // Calculate button
        calculateButton.addEventListener("click", calculateCD);


        // Initial calculation
        calculateCD();

    </script>

</body>

</html>
