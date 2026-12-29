
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Emergency Fund Calculator | Free Online Tool</title>

    <meta name="description" content="Calculate how much you need in your emergency fund based on your monthly expenses and savings goals.">

    <link rel="canonical" href="https://zentoolshub.com/emergency-calculator">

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

            <h1>Emergency Fund Calculator</h1>

            <p>
                Estimate how much money you need in your emergency fund.
                Enter your monthly essential expenses, current savings,
                and desired coverage period.
            </p>

            <div class="emergency-calculator">

                <!-- Monthly expenses -->
                <div class="calculator-field">

                    <label for="monthly-expenses">Monthly Essential Expenses ($)</label>

                    <input
                        type="number"
                        id="monthly-expenses"
                        value="2500"
                        min="0"
                        step="any"
                    >

                </div>

                <!-- Emergency fund coverage -->
                <div class="calculator-field">

                    <label for="coverage-months">Emergency Fund Coverage</label>

                    <select id="coverage-months">

                        <option value="3">3 Months</option>
                        <option value="6" selected>6 Months</option>
                        <option value="9">9 Months</option>
                        <option value="12">12 Months</option>

                    </select>

                </div>

                <!-- Current savings -->
                <div class="calculator-field">

                    <label for="current-savings">Current Emergency Savings ($)</label>

                    <input
                        type="number"
                        id="current-savings"
                        value="5000"
                        min="0"
                        step="any"
                    >

                </div>

                <!-- Monthly savings contribution -->
                <div class="calculator-field">

                    <label for="monthly-contribution">Monthly Savings Contribution ($)</label>

                    <input
                        type="number"
                        id="monthly-contribution"
                        value="500"
                        min="0"
                        step="any"
                    >

                </div>

                <!-- Calculate button -->
                <button type="button" id="calculate-button">
                    Calculate Emergency Fund
                </button>

                <!-- Results -->
                <div id="emergency-results" aria-live="polite">

                    <h2>Your Emergency Fund Results</h2>

                    <p id="target-fund">
                        Target Emergency Fund: $0.00
                    </p>

                    <p id="current-fund">
                        Current Savings: $0.00
                    </p>

                    <p id="remaining-fund">
                        Additional Savings Needed: $0.00
                    </p>

                    <p id="completion-time">
                        Estimated Time to Goal: 0 months
                    </p>

                    <p id="fund-progress">
                        Savings Progress: 0%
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

        const expensesInput = document.getElementById("monthly-expenses");
        const coverageInput = document.getElementById("coverage-months");
        const savingsInput = document.getElementById("current-savings");
        const contributionInput = document.getElementById("monthly-contribution");

        const calculateButton = document.getElementById("calculate-button");

        const targetFund = document.getElementById("target-fund");
        const currentFund = document.getElementById("current-fund");
        const remainingFund = document.getElementById("remaining-fund");
        const completionTime = document.getElementById("completion-time");
        const fundProgress = document.getElementById("fund-progress");

        const errorMessage = document.getElementById("error-message");


        // Format currency
        function formatCurrency(value) {

            return value.toLocaleString("en-US", {
                style: "currency",
                currency: "USD"
            });

        }


        // Calculate emergency fund
        function calculateEmergencyFund() {

            const monthlyExpenses = Number(expensesInput.value);
            const coverageMonths = Number(coverageInput.value);
            const currentSavings = Number(savingsInput.value);
            const monthlyContribution = Number(contributionInput.value);

            errorMessage.textContent = "";


            // Validate inputs
            if (
                !Number.isFinite(monthlyExpenses) ||
                !Number.isFinite(coverageMonths) ||
                !Number.isFinite(currentSavings) ||
                !Number.isFinite(monthlyContribution) ||
                monthlyExpenses <= 0 ||
                coverageMonths <= 0 ||
                currentSavings < 0 ||
                monthlyContribution < 0
            ) {

                errorMessage.textContent =
                    "Please enter valid expenses, savings, and monthly contributions.";

                return;

            }


            // Calculate target emergency fund
            const target = monthlyExpenses * coverageMonths;


            // Calculate remaining savings needed
            const remaining = Math.max(target - currentSavings, 0);


            // Calculate savings progress
            const progress = Math.min((currentSavings / target) * 100, 100);


            // Calculate time to reach goal
            let monthsToGoal;

            if (remaining === 0) {

                monthsToGoal = 0;

            } else if (monthlyContribution === 0) {

                monthsToGoal = null;

            } else {

                monthsToGoal = Math.ceil(remaining / monthlyContribution);

            }


            // Display results
            targetFund.textContent =
                `Target Emergency Fund: ${formatCurrency(target)}`;

            currentFund.textContent =
                `Current Savings: ${formatCurrency(currentSavings)}`;

            remainingFund.textContent =
                `Additional Savings Needed: ${formatCurrency(remaining)}`;

            completionTime.textContent =
                monthsToGoal === null
                    ? "Estimated Time to Goal: Add a monthly savings contribution."
                    : `Estimated Time to Goal: ${monthsToGoal} months`;

            fundProgress.textContent =
                `Savings Progress: ${progress.toFixed(1)}%`;

        }


        // Calculate button
        calculateButton.addEventListener("click", calculateEmergencyFund);


        // Initial calculation
        calculateEmergencyFund();

    </script>

</body>

</html>
