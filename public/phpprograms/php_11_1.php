<?php

include 'header.php';

$num1 = "";
$num2 = "";
$num3 = "";

$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $num1 = "";
        $num2 = "";
        $num3 = "";
        $result = "";

    } else {

        $num1 = $_POST["num1"] ?? "";
        $num2 = $_POST["num2"] ?? "";
        $num3 = $_POST["num3"] ?? "";

        if (
            $num1 === "" ||
            $num2 === "" ||
            $num3 === ""
        ) {

            $result =
                "Please enter all three numbers.";

        } elseif (
            !is_numeric($num1) ||
            !is_numeric($num2) ||
            !is_numeric($num3)
        ) {

            $result =
                "Please enter valid numbers.";

        } else {

            $numbers = [
                (float)$num1,
                (float)$num2,
                (float)$num3
            ];

            $maximum = max($numbers);
            $minimum = min($numbers);

            $result =
                "Maximum Number = " . $maximum .
                "<br>" .
                "Minimum Number = " . $minimum;
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 11.1</h2>

    <h3>Find Maximum and Minimum Number</h3>

    <form method="post">

        <div class="form-group">

            <label>Enter Number 1</label>

            <input
                type="number"
                step="any"
                name="num1"
                value="<?php echo htmlspecialchars($num1); ?>"
            >

        </div>


        <div class="form-group">

            <label>Enter Number 2</label>

            <input
                type="number"
                step="any"
                name="num2"
                value="<?php echo htmlspecialchars($num2); ?>"
            >

        </div>


        <div class="form-group">

            <label>Enter Number 3</label>

            <input
                type="number"
                step="any"
                name="num3"
                value="<?php echo htmlspecialchars($num3); ?>"
            >

        </div>


        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Find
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

            <?php echo $result; ?>

        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>