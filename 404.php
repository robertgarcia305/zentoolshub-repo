
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Page Not Found | ZenToolsHub</title>

    <meta name="description" content="The page you're looking for could not be found. Visit ZenToolsHub to explore our free online tools and calculators.">

    <meta name="robots" content="noindex, follow">

    <link rel="icon" type="image/png" href="/assets/favicon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/assets/favicon-192.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/favicon-180.png">
    <link rel="icon" href="/favicon.ico">

    <link rel="stylesheet" href="/styles/styles.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <?php
    http_response_code(404);
    include __DIR__ . '/header.php';
    ?>

    <div class="page-wrap">

        <main class="main-content">

            <section class="error-page">

                <h1>404</h1>

                <h2>Page Not Found</h2>

                <p>
                    Sorry, the page you're looking for doesn't exist
                    or may have been moved.
                </p>

                <a href="/" class="error-home-link">
                    Return to Homepage
                </a>

            </section>

        </main>

    </div>

    <?php include __DIR__ . '/footer.php'; ?>

</body>
</html>
