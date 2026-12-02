<?php

include 'header.php';

$name = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $name = "";
        $result = "";

    } else {

        $name = $_POST["name"] ?? "";

        if (trim($name) === "") {

            $result = "Please enter your name.";

        } else {

            $result = $name;
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 10.2.1</h2>

    <h3>Print Your Name</h3>

    <form method="post">

        <div class="form-group">

            <label>Enter Your Name</label>

            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($name); ?>"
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