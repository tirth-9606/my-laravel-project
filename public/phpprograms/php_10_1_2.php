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

            $array = array_reverse($array);

            $result = implode(" | ", $array);
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 10.1.2</h2>

    <h3>Reverse Array</h3>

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
            Reverse Array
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