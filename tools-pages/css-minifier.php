
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSS Minifier | ZenToolsHub</title>

    <meta name="description" content="Minify CSS online for free. Remove unnecessary whitespace and comments to reduce CSS file sizes and optimize website performance.">

    <link rel="canonical" href="https://zentoolshub.com/css-minifier">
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
        <main class="main-content css-minifier">

            <h1>CSS Minifier</h1>

            <p>
                Minify CSS online for free. Remove unnecessary whitespace
                and comments from your CSS code to reduce file size
                and optimize website performance.
            </p>

            <!-- CSS Input -->
            <section>

                <h2>Enter Your CSS</h2>

                <textarea
                    id="cssInput"
                    placeholder="Paste your CSS code here..."
                    spellcheck="false"
                ></textarea>

                <div>

                    <button type="button" id="minifyButton">
                        Minify CSS
                    </button>

                    <button type="button" id="clearButton">
                        Clear
                    </button>

                </div>

            </section>

            <!-- CSS Output -->
            <section>

                <h2>Minified CSS</h2>

                <textarea
                    id="cssOutput"
                    placeholder="Your minified CSS will appear here..."
                    readonly
                    spellcheck="false"
                ></textarea>

                <div>

                    <button type="button" id="copyButton">
                        Copy CSS
                    </button>

                </div>

            </section>

            <!-- Statistics -->
            <section>

                <h2>Minification Results</h2>

                <div>

                    <p>
                        Original Size:
                        <strong id="originalSize">0 B</strong>
                    </p>

                    <p>
                        Minified Size:
                        <strong id="minifiedSize">0 B</strong>
                    </p>

                    <p>
                        Size Reduction:
                        <strong id="reduction">0%</strong>
                    </p>

                </div>

                <p id="message" role="status" aria-live="polite"></p>

            </section>

            <!-- Information -->
            <section>

                <h2>What Is CSS Minification?</h2>

                <p>
                    CSS minification is the process of removing unnecessary
                    characters from CSS code without intentionally changing
                    its formatting or functionality.
                </p>

                <p>
                    This tool removes ordinary comments, unnecessary
                    whitespace, and redundant punctuation spacing.
                    License comments beginning with /*! are preserved.
                </p>

            </section>

        </main>

        <!-- Footer -->
        <?php include __DIR__ . '/../footer.php'; ?>

    </div>

    <script>
    const cssInput = document.getElementById("cssInput");
    const cssOutput = document.getElementById("cssOutput");

    const originalSize = document.getElementById("originalSize");
    const minifiedSize = document.getElementById("minifiedSize");
    const reduction = document.getElementById("reduction");

    const message = document.getElementById("message");

    function getSize(text) {
        return new Blob([text]).size;
    }

    function formatSize(bytes) {
        if (bytes < 1024) {
            return bytes + " B";
        }

        return (bytes / 1024).toFixed(2) + " KB";
    }

    function minifyCSS(css) {

        let result = "";
        let pendingSpace = false;
        let quote = null;

        const removablePunctuation = "{}:;,>~";

        function needsSpace(previous, next) {

            if (!previous || !next) {
                return false;
            }

            if (
                removablePunctuation.includes(previous) ||
                removablePunctuation.includes(next)
            ) {
                return false;
            }

            return true;
        }

        for (let i = 0; i < css.length; i++) {

            const char = css[i];
            const next = css[i + 1];

            // Preserve strings and their contents.
            if (quote !== null) {

                result += char;

                if (char === "\\" && next !== undefined) {
                    result += next;
                    i++;
                    continue;
                }

                if (char === quote) {
                    quote = null;
                }

                continue;
            }

            // Detect the beginning of a string.
            if (char === '"' || char === "'") {

                if (pendingSpace && result.length > 0) {
                    const previous = result[result.length - 1];

                    if (needsSpace(previous, char)) {
                        result += " ";
                    }
                }

                pendingSpace = false;
                quote = char;
                result += char;

                continue;
            }

            // Remove comments but preserve license comments.
            if (char === "/" && next === "*") {

                const commentEnd = css.indexOf("*/", i + 2);

                if (commentEnd === -1) {
                    result += css.slice(i);
                    break;
                }

                const comment = css.slice(i, commentEnd + 2);

                if (comment.startsWith("/*!")) {

                    if (pendingSpace && result.length > 0) {
                        result += " ";
                    }

                    result += comment;
                    pendingSpace = false;

                } else {
                    pendingSpace = true;
                }

                i = commentEnd + 1;
                continue;
            }

            // Collapse whitespace.
            if (/\s/.test(char)) {
                pendingSpace = true;
                continue;
            }

            // Add whitespace only when needed.
            if (pendingSpace && result.length > 0) {

                const previous = result[result.length - 1];

                if (needsSpace(previous, char)) {
                    result += " ";
                }
            }

            pendingSpace = false;

            // Remove unnecessary spaces around punctuation.
            if (
                removablePunctuation.includes(char) &&
                result.endsWith(" ")
            ) {
                result = result.trimEnd();
            }

            result += char;
        }

        // Remove unnecessary trailing semicolons.
        result = result.replace(/;+\s*}/g, "}");

        return result.trim();
    }

    document.getElementById("minifyButton").addEventListener("click", function () {

        const css = cssInput.value;

        if (!css.trim()) {
            message.textContent = "Please enter some CSS first.";
            cssOutput.value = "";
            return;
        }

        const minified = minifyCSS(css);

        cssOutput.value = minified;

        const originalBytes = getSize(css);
        const minifiedBytes = getSize(minified);

        const percentage = originalBytes > 0
            ? ((originalBytes - minifiedBytes) / originalBytes) * 100
            : 0;

        originalSize.textContent = formatSize(originalBytes);
        minifiedSize.textContent = formatSize(minifiedBytes);
        reduction.textContent = percentage.toFixed(2) + "%";

        message.textContent = "CSS successfully minified.";

    });

    document.getElementById("copyButton").addEventListener("click", async function () {

        if (!cssOutput.value) {
            message.textContent = "There is no minified CSS to copy.";
            return;
        }

        try {

            await navigator.clipboard.writeText(cssOutput.value);
            message.textContent = "Minified CSS copied to clipboard.";

        } catch (error) {

            cssOutput.select();

            const copied = document.execCommand("copy");

            message.textContent = copied
                ? "Minified CSS copied to clipboard."
                : "Unable to copy automatically. Please select and copy the CSS.";

        }

    });

    document.getElementById("clearButton").addEventListener("click", function () {

        cssInput.value = "";
        cssOutput.value = "";

        originalSize.textContent = "0 B";
        minifiedSize.textContent = "0 B";
        reduction.textContent = "0%";

        message.textContent = "";

    });
    </script>

</body>

</html>
