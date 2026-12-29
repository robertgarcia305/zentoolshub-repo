
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSS Style Organizer | Free Online Character Count Tool</title>

    <meta name="description" content="">

    <link rel="canonical" href="https://zentoolshub.com/css-organizer">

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

        <?php include __DIR__ . '/../header.php'; ?>

        <main class="main-content css-minifier">

            <h1>CSS Formatter &amp; Organizer</h1>

            <p>
                Organize and format your CSS automatically. Combine duplicate
                selectors, group repeated media queries, and make your stylesheet
                cleaner and easier to maintain.
            </p>

            <div class="css-formatter">

                <section class="formatter-section">

                    <h2>Enter Your CSS</h2>

                    <textarea
                        id="cssInput"
                        spellcheck="false"
                        placeholder="Paste your CSS stylesheet here..."
                    ></textarea>

                    <div class="formatter-actions">

                        <button type="button" id="formatButton">
                            Format &amp; Organize CSS
                        </button>

                        <button type="button" id="clearButton">
                            Clear
                        </button>

                    </div>

                </section>

                <section class="formatter-section">

                    <h2>Organized CSS</h2>

                    <textarea
                        id="cssOutput"
                        spellcheck="false"
                        readonly
                        placeholder="Your organized CSS will appear here..."
                    ></textarea>

                    <div class="formatter-actions">

                        <button type="button" id="copyButton">
                            Copy CSS
                        </button>

                        <button type="button" id="downloadButton">
                            Download CSS
                        </button>

                    </div>

                    <p id="formatterMessage" role="status" aria-live="polite"></p>

                </section>

                <section class="formatter-section formatter-information">

                    <h2>What Does This Tool Organize?</h2>

                    <ul>
                        <li>Combines duplicate CSS selectors into one block.</li>
                        <li>Groups identical @media queries together.</li>
                        <li>Combines duplicate selectors inside media queries.</li>
                        <li>Formats indentation and spacing consistently.</li>
                        <li>Preserves different media query breakpoints separately.</li>
                    </ul>

                </section>

            </div>

        </main>

        <script>
        document.addEventListener("DOMContentLoaded", function () {

            const cssInput = document.getElementById("cssInput");
            const cssOutput = document.getElementById("cssOutput");

            const formatButton = document.getElementById("formatButton");
            const clearButton = document.getElementById("clearButton");
            const copyButton = document.getElementById("copyButton");
            const downloadButton = document.getElementById("downloadButton");

            const message = document.getElementById("formatterMessage");

            /*
            =================================
            CSS SCANNER
            =================================
            */

            function findMatchingBrace(css, start) {

                let depth = 1;
                let quote = null;
                let comment = false;

                for (let i = start + 1; i < css.length; i++) {

                    const char = css[i];
                    const next = css[i + 1];

                    if (comment) {
                        if (char === "*" && next === "/") {
                            comment = false;
                            i++;
                        }
                        continue;
                    }

                    if (quote) {
                        if (char === "\\") {
                            i++;
                            continue;
                        }

                        if (char === quote) {
                            quote = null;
                        }

                        continue;
                    }

                    if (char === "/" && next === "*") {
                        comment = true;
                        i++;
                        continue;
                    }

                    if (char === '"' || char === "'") {
                        quote = char;
                        continue;
                    }

                    if (char === "{") depth++;

                    if (char === "}") {
                        depth--;

                        if (depth === 0) {
                            return i;
                        }
                    }
                }

                throw new Error("A CSS block is missing a closing brace.");
            }

            function findRuleEnd(css, start) {

                let quote = null;
                let comment = false;
                let parentheses = 0;
                let brackets = 0;

                for (let i = start; i < css.length; i++) {

                    const char = css[i];
                    const next = css[i + 1];

                    if (comment) {
                        if (char === "*" && next === "/") {
                            comment = false;
                            i++;
                        }
                        continue;
                    }

                    if (quote) {
                        if (char === "\\") {
                            i++;
                            continue;
                        }

                        if (char === quote) {
                            quote = null;
                        }

                        continue;
                    }

                    if (char === "/" && next === "*") {
                        comment = true;
                        i++;
                        continue;
                    }

                    if (char === '"' || char === "'") {
                        quote = char;
                        continue;
                    }

                    if (char === "(") parentheses++;
                    if (char === ")") parentheses--;

                    if (char === "[") brackets++;
                    if (char === "]") brackets--;

                    if (parentheses === 0 && brackets === 0) {

                        if (char === "{" || char === ";") {
                            return i;
                        }

                    }
                }

                return css.length;
            }

            /*
            =================================
            PARSE CSS RULES
            =================================
            */

            function parseRules(css) {

                const rules = [];
                let position = 0;

                while (position < css.length) {

                    while (position < css.length &&
                        /\s/.test(css[position])) {
                        position++;
                    }

                    if (position >= css.length) break;

                    if (css.slice(position, position + 2) === "/*") {

                        const end = css.indexOf("*/", position + 2);

                        if (end === -1) {
                            throw new Error("An unclosed CSS comment was found.");
                        }

                        rules.push({
                            type: "comment",
                            value: css.slice(position, end + 2)
                        });

                        position = end + 2;
                        continue;
                    }

                    const end = findRuleEnd(css, position);
                    const prelude = css.slice(position, end).trim();

                    if (end >= css.length) {

                        if (prelude) {
                            rules.push({
                                type: "raw",
                                value: prelude
                            });
                        }

                        break;
                    }

                    if (css[end] === ";") {

                        rules.push({
                            type: "statement",
                            prelude: prelude
                        });

                        position = end + 1;
                        continue;
                    }

                    const closingBrace = findMatchingBrace(css, end);

                    const body = css.slice(end + 1, closingBrace);

                    if (!prelude) {
                        throw new Error("A CSS block has no selector or at-rule.");
                    }

                    rules.push({
                        type: "block",
                        prelude: prelude,
                        body: body
                    });

                    position = closingBrace + 1;
                }

                return rules;
            }

            /*
            =================================
            DECLARATION PARSER
            =================================
            */

            function splitDeclarations(body) {

                const declarations = [];

                let start = 0;
                let quote = null;
                let comment = false;
                let parentheses = 0;
                let brackets = 0;
                let braces = 0;

                for (let i = 0; i < body.length; i++) {

                    const char = body[i];
                    const next = body[i + 1];

                    if (comment) {
                        if (char === "*" && next === "/") {
                            comment = false;
                            i++;
                        }
                        continue;
                    }

                    if (quote) {
                        if (char === "\\") {
                            i++;
                            continue;
                        }

                        if (char === quote) {
                            quote = null;
                        }

                        continue;
                    }

                    if (char === "/" && next === "*") {
                        comment = true;
                        i++;
                        continue;
                    }

                    if (char === '"' || char === "'") {
                        quote = char;
                        continue;
                    }

                    if (char === "(") parentheses++;
                    if (char === ")") parentheses--;

                    if (char === "[") brackets++;
                    if (char === "]") brackets--;

                    if (char === "{") braces++;
                    if (char === "}") braces--;

                    if (
                        char === ";" &&
                        parentheses === 0 &&
                        brackets === 0 &&
                        braces === 0
                    ) {

                        const value = body.slice(start, i).trim();

                        if (value) declarations.push(value);

                        start = i + 1;
                    }
                }

                const remaining = body.slice(start).trim();

                if (remaining) declarations.push(remaining);

                return declarations;
            }

            /*
            =================================
            CONTAINER RULES
            =================================
            */

            function isContainerRule(prelude) {

                return /^@(media|supports|container|layer|document|scope)\b/i
                    .test(prelude);

            }

            /*
            =================================
            ORGANIZE RULES
            =================================
            */

            function organizeRules(rules) {

                const organized = [];
                const selectorMap = new Map();
                const containerMap = new Map();

                for (const rule of rules) {

                    if (rule.type !== "block") {
                        organized.push(rule);
                        continue;
                    }

                    if (isContainerRule(rule.prelude)) {

                        const key = rule.prelude
                            .replace(/\s+/g, " ")
                            .trim();

                        if (containerMap.has(key)) {

                            const existing = containerMap.get(key);

                            existing.rules.push(...parseRules(rule.body));

                        } else {

                            const container = {
                                type: "container",
                                prelude: rule.prelude,
                                rules: parseRules(rule.body)
                            };

                            containerMap.set(key, container);
                            organized.push(container);

                        }

                        continue;
                    }

                    if (rule.prelude.startsWith("@")) {

                        organized.push(rule);
                        continue;

                    }

                    const selector = rule.prelude
                        .replace(/\s+/g, " ")
                        .trim();

                    if (selectorMap.has(selector)) {

                        const existing = selectorMap.get(selector);

                        existing.declarations.push(
                            ...splitDeclarations(rule.body)
                        );

                    } else {

                        const styleRule = {
                            type: "style",
                            selector: selector,
                            declarations: splitDeclarations(rule.body)
                        };

                        selectorMap.set(selector, styleRule);
                        organized.push(styleRule);

                    }

                }

                // Organize selectors inside each grouped container.
                for (const rule of organized) {

                    if (rule.type === "container") {
                        rule.rules = organizeRules(rule.rules);
                    }

                }

                return organized;
            }

            /*
            =================================
            FORMAT CSS OUTPUT
            =================================
            */

            function formatRules(rules, level = 0) {

                const indent = "    ".repeat(level);
                const output = [];

                for (const rule of rules) {

                    if (rule.type === "comment") {

                        output.push(indent + rule.value);
                        continue;

                    }

                    if (rule.type === "raw") {

                        output.push(indent + rule.value);
                        continue;

                    }

                    if (rule.type === "statement") {

                        output.push(indent + rule.prelude + ";");
                        continue;

                    }

                    if (rule.type === "style") {

                        output.push(indent + rule.selector + " {");

                        for (const declaration of rule.declarations) {
                            output.push(
                                indent + "    " + declaration.trim() + ";"
                            );
                        }

                        output.push(indent + "}");
                        output.push("");

                        continue;

                    }

                    if (rule.type === "container") {

                        output.push(indent + rule.prelude + " {");

                        const nested = formatRules(rule.rules, level + 1);

                        if (nested) {
                            output.push(nested);
                        }

                        output.push(indent + "}");
                        output.push("");

                        continue;

                    }

                    if (rule.type === "block") {

                        output.push(indent + rule.prelude + " {");
                        output.push(
                            indent + "    " + rule.body.trim()
                        );
                        output.push(indent + "}");
                        output.push("");

                    }

                }

                return output.join("\n").replace(/\n{3,}/g, "\n\n").trim();
            }

            /*
            =================================
            FORMAT BUTTON
            =================================
            */

            formatButton.addEventListener("click", function () {

                const css = cssInput.value.trim();

                if (!css) {
                    message.textContent = "Please enter some CSS first.";
                    return;
                }

                try {

                    const rules = parseRules(css);
                    const organized = organizeRules(rules);
                    const formatted = formatRules(organized);

                    cssOutput.value = formatted;

                    message.textContent =
                        "CSS successfully formatted and organized.";

                } catch (error) {

                    cssOutput.value = "";

                    message.textContent =
                        "Unable to organize CSS: " + error.message;

                }

            });

            /*
            =================================
            CLEAR BUTTON
            =================================
            */

            clearButton.addEventListener("click", function () {

                cssInput.value = "";
                cssOutput.value = "";
                message.textContent = "";

            });

            /*
            =================================
            COPY BUTTON
            =================================
            */

            copyButton.addEventListener("click", async function () {

                if (!cssOutput.value) {
                    message.textContent = "There is no formatted CSS to copy.";
                    return;
                }

                try {

                    await navigator.clipboard.writeText(cssOutput.value);

                    message.textContent = "CSS copied to clipboard.";

                } catch (error) {

                    message.textContent =
                        "Unable to copy automatically. Please copy the output manually.";

                }

            });

            /*
            =================================
            DOWNLOAD BUTTON
            =================================
            */

            downloadButton.addEventListener("click", function () {

                if (!cssOutput.value) {
                    message.textContent = "There is no formatted CSS to download.";
                    return;
                }

                const blob = new Blob(
                    [cssOutput.value],
                    { type: "text/css" }
                );

                const url = URL.createObjectURL(blob);

                const link = document.createElement("a");

                link.href = url;
                link.download = "organized-styles.css";

                document.body.appendChild(link);
                link.click();
                link.remove();

                URL.revokeObjectURL(url);

                message.textContent = "CSS file downloaded.";

            });

        });
        </script>

        <?php include __DIR__ . '/../footer.php'; ?>

        

    </div>

    

</body>

</html>
