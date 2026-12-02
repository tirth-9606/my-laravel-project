<?php

include 'header.php';

date_default_timezone_set("Asia/Kolkata");

$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $result = "";

    } else {

        $currentTime = date("H");

        if ($currentTime < 12) {

            $greeting = "Good Morning";

        } elseif ($currentTime < 17) {

            $greeting = "Good Afternoon";

        } else {

            $greeting = "Good Evening";
        }

        $date = date("d-m-Y");
        $time = date("h:i:s A");

        $result =
            $greeting .
            "<br><br>" .
            "Current Date: " . $date .
            "<br>" .
            "Current Time: " . $time;
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 11.2</h2>

    <h3>Display Current Date, Time and Greeting</h3>

    <form method="post">

        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Show Date & Time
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