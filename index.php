<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Web Application</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <header>
            <h1 class="splash">MY WEB APPLICATION</h1>
        </header>
        <section class="section-input">
            <form action="index.php" method="post">
                <label for="grade"><b>Grade Validation</b></label>
                <input type="number" name="grade" min="50" max="100" placeholder="Enter your grade (50-100)" required>
                <button type="submit"><b>Submit</b></button>
                <a class="btn-reset" href="index.php"><b>Reset</b></a>
            </form>
        </section>
        <section class="section-output">
            <?php

            // Initial values
            $grade = $fgrade = $result = null;
            $color = "forestgreen";

            // Checks if the request was sent ONLY using the POST method
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $grade = $_POST["grade"];
                if ($grade <= 100 && $grade >= 99) {
                    $fgrade = "- 1.00 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 98 && $grade >= 97) {
                    $fgrade = "- 1.25 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 96 && $grade >= 94) {
                    $fgrade = "- 1.50 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 93 && $grade >= 90) {
                    $fgrade = "- 1.75 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 89 && $grade >= 87) {
                    $fgrade = "- 2.00 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 86 && $grade >= 84) {
                    $fgrade = "- 2.25 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 83 && $grade >= 81) {
                    $fgrade = "- 2.50 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 80 && $grade >= 78) {
                    $fgrade = "- 2.75 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 77 && $grade >= 75) {
                    $fgrade = "- 3.00 -";
                    $result = "[PASSED]";
                } elseif ($grade <= 74 && $grade >= 50) {
                    $fgrade = "- 5.00 -";
                    $result = "[FAILED]";
                    $color = "crimson";
                }
            }

            // Ctrl + Shift + R to refresh and clear the browser cache
            echo "<h1 class='grade' style='color: {$color};'>{$grade}</h1>";
            echo "<h1 class='fgrade' style='color: {$color};'>{$fgrade}</h1>";
            echo "<h1 class='result' style='color: {$color};'>{$result}</h1>";

            ?>
        </section>
    </main>
</body>

</html>