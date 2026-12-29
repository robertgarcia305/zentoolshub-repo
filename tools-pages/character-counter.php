
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Character Counter | Free Online Character Count Tool</title>

    <meta name="description" content="Count characters, characters without spaces, words, and sentences in your text with this free online character counter.">

    <link rel="canonical" href="https://zentoolshub.com/character-counter">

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

            <h1>Character Counter</h1>

            <p>
                Count the characters in your text instantly.
                Check character count with and without spaces,
                word count, and sentence count.
            </p>

            <div class="character-counter">

                <div class="calculator-field">

                    <label for="text-input">Enter or paste your text</label>

                    <textarea
                        id="text-input"
                        rows="10"
                        placeholder="Start typing or paste your text here..."
                    ></textarea>

                </div>

                <div class="character-results" aria-live="polite">

                    <h2>Text Statistics</h2>

                    <p id="character-count">
                        Characters: 0
                    </p>

                    <p id="character-no-spaces">
                        Characters without spaces: 0
                    </p>

                    <p id="word-count">
                        Words: 0
                    </p>

                    <p id="sentence-count">
                        Sentences: 0
                    </p>

                    <p id="paragraph-count">
                        Paragraphs: 0
                    </p>

                </div>

                <button type="button" id="clear-button">
                    Clear Text
                </button>

            </div>

        </main>

        <!-- Footer -->
        <?php include __DIR__ . '/../footer.php'; ?>

    </div>

    <script>

        const textInput = document.getElementById("text-input");
        const clearButton = document.getElementById("clear-button");

        const characterCount = document.getElementById("character-count");
        const characterNoSpaces = document.getElementById("character-no-spaces");
        const wordCount = document.getElementById("word-count");
        const sentenceCount = document.getElementById("sentence-count");
        const paragraphCount = document.getElementById("paragraph-count");


        // Count text statistics
        function countText() {

            const text = textInput.value;

            // Character count
            const characters = [...text].length;

            // Character count without whitespace
            const charactersWithoutSpaces = [...text.replace(/\s/g, "")].length;

            // Word count
            const words = text.trim() === ""
                ? 0
                : text.trim().split(/\s+/).length;

            // Sentence count
            const sentences = text.trim() === ""
                ? 0
                : (text.match(/[.!?]+(?=\s|$)/g) || []).length;

            // Paragraph count
            const paragraphs = text.trim() === ""
                ? 0
                : text.trim().split(/\n\s*\n/).filter(paragraph => paragraph.trim() !== "").length;


            // Display results
            characterCount.textContent =
                `Characters: ${characters}`;

            characterNoSpaces.textContent =
                `Characters without spaces: ${charactersWithoutSpaces}`;

            wordCount.textContent =
                `Words: ${words}`;

            sentenceCount.textContent =
                `Sentences: ${sentences}`;

            paragraphCount.textContent =
                `Paragraphs: ${paragraphs}`;

        }


        // Update counts while typing
        textInput.addEventListener("input", countText);


        // Clear text
        clearButton.addEventListener("click", () => {

            textInput.value = "";

            countText();

            textInput.focus();

        });


        // Initialize
        countText();

    </script>

</body>

</html>
