<?php

include 'header.php';

$array1 = "";
$array2 = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $array1 = "";
        $array2 = "";
        $result = "";

    } else {

        $array1 = $_POST["array1"] ?? "";
        $array2 = $_POST["array2"] ?? "";

        if (
            trim($array1) === "" ||
            trim($array2) === ""
        ) {

            $result = "Please enter both arrays.";

        } else {

            $arr1 = array_map(
                "trim",
                explode(",", $array1)
            );

            $arr2 = array_map(
                "trim",
                explode(",", $array2)
            );

            $merged = array_merge(
                $arr1,
                $arr2
            );

            sort($merged);

            $result = implode(" | ", $merged);
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 10.1.3</h2>

    <h3>Merge Two Arrays in Sorted Manner</h3>

    <form method="post">

        <div class="form-group">

            <label>Enter First Array</label>

            <input
                type="text"
                name="array1"
                placeholder="30,10,20"
                value="<?php echo htmlspecialchars($array1); ?>"
            >

        </div>


        <div class="form-group">

            <label>Enter Second Array</label>

            <input
                type="text"
                name="array2"
                placeholder="50,40,60"
                value="<?php echo htmlspecialchars($array2); ?>"
            >

        </div>


        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Merge & Sort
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