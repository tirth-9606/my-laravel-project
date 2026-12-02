<?php

include 'header.php';

$arrayInput = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $arrayInput = "";
        $result = "";

    } else {

        $arrayInput = $_POST["arrayInput"] ?? "";

        if (trim($arrayInput) === "") {

            $result = "Please enter array values.";

        } else {

            $array = array_map(
                "trim",
                explode(",", $arrayInput)
            );

            $sum = 0;
            $valid = true;

            foreach ($array as $value) {

                if (!is_numeric($value)) {

                    $valid = false;
                    break;
                }

                $sum += (float)$value;
            }

            if ($valid) {

                $result = "Sum of Array Elements = " . $sum;

            } else {

                $result =
                    "Please enter only numeric values.";
            }
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 10.1.4</h2>

    <h3>Find Sum of All Array Elements</h3>

    <form method="post">

        <div class="form-group">

            <label>Enter Array Elements</label>

            <input
                type="text"
                name="arrayInput"
                placeholder="10,20,30,40"
                value="<?php echo htmlspecialchars($arrayInput); ?>"
            >

        </div>

        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Find Sum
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