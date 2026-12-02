<?php

include 'header.php';

$n = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $n = "";
        $result = "";

    } else {

        $n = $_POST["n"] ?? "";

        if ($n === "") {

            $result = "Please enter N.";

        } elseif (!is_numeric($n) || $n < 1) {

            $result = "Please enter a positive number.";

        } else {

            $n = (int)$n;

            $numbers = [];

            for ($i = 1; $i <= $n; $i++) {
                $numbers[] = $i;
            }

            $result = implode(" ", $numbers);
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 9.2</h2>

    <h3>Print Numbers from 1 to N</h3>

    <form method="post">

        <div class="form-group">

            <label>Enter N</label>

            <input
                type="number"
                name="n"
                min="1"
                value="<?php echo htmlspecialchars($n); ?>"
            >

        </div>

        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Submit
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

            <?php echo htmlspecialchars($result); ?>

        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>