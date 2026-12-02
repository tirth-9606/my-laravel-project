<?php

include 'header.php';

$string = "";
$result = "";

function stringSize($str)
{
    return strlen($str);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $string = "";
        $result = "";

    } else {

        $string = $_POST["string"] ?? "";

        if ($string === "") {

            $result = "Please enter a string.";

        } else {

            $length = stringSize($string);

            $result =
                "Size of String = " . $length;
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 10.2.2</h2>

    <h3>Find Size of String by Passing String as Argument</h3>

    <form method="post">

        <div class="form-group">

            <label>Enter String</label>

            <input
                type="text"
                name="string"
                value="<?php echo htmlspecialchars($string); ?>"
            >

        </div>

        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Find Size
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