<?php

include 'header.php';

$rows = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $rows = "";
        $result = "";

    } else {

        $rows = $_POST["rows"] ?? "";

        if ($rows === "") {

            $result = "Please enter number of rows.";

        } elseif (!is_numeric($rows) || $rows < 1) {

            $result = "Please enter a positive number.";

        } else {

            $rows = (int)$rows;

            $output = "";


            /* STAR PYRAMID */

            $output .= "STAR PYRAMID\n\n";

            for ($i = 1; $i <= $rows; $i++) {

                $output .=
                    str_repeat(" ", $rows - $i);

                $output .=
                    str_repeat("* ", $i);

                $output .= "\n";
            }


            /* NUMBER PYRAMID */

            $output .= "\nNUMBER PYRAMID\n\n";

            for ($i = 1; $i <= $rows; $i++) {

                $output .=
                    str_repeat(" ", $rows - $i);

                for ($j = 1; $j <= $i; $j++) {

                    $output .= $j . " ";
                }

                $output .= "\n";
            }


            /* INVERTED PYRAMID */

            $output .= "\nINVERTED PYRAMID\n\n";

            for ($i = $rows; $i >= 1; $i--) {

                $output .=
                    str_repeat(" ", $rows - $i);

                $output .=
                    str_repeat("* ", $i);

                $output .= "\n";
            }

            $result = $output;
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 9.3</h2>

    <h3>Generate Three Different Pyramid Patterns</h3>

    <form method="post">

        <div class="form-group">

            <label>Enter Number of Rows</label>

            <input
                type="number"
                name="rows"
                min="1"
                value="<?php echo htmlspecialchars($rows); ?>"
            >

        </div>

        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Generate
        </button>

        <button
            type="submit"
            name="reset"
            class="btn-reset"
        >
            Reset
        </button>

    </form>


    <?php if ($result != ""): ?>

        <div class="output-box">

            <h3>Output</h3>

            <pre><?php echo htmlspecialchars($result); ?></pre>

        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>