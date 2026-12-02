
<?php

include 'header.php';

$string1 = "";
$string2 = "";
$case = "";
$search = "";
$result = "";


/* FUNCTIONS */

function getStringSize($str)
{
    return strlen($str);
}

function concatenateStrings($a, $b)
{
    return $a . $b;
}

function convertStringCase($str, $case)
{
    if ($case == "upper") {
        return strtoupper($str);
    }

    if ($case == "lower") {
        return strtolower($str);
    }

    return $str;
}

function findOneString($main, $search)
{
    if (stripos($main, $search) !== false) {
        return "Word Found";
    }

    return "Word Not Found";
}


/* FORM PROCESSING */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $string1 = "";
        $string2 = "";
        $case = "";
        $search = "";
        $result = "";

    } else {

        $string1 = trim($_POST["string1"] ?? "");
        $string2 = trim($_POST["string2"] ?? "");
        $case = $_POST["case"] ?? "";
        $search = trim($_POST["search"] ?? "");

        if (
            $string1 === "" ||
            $string2 === "" ||
            ($case !== "upper" && $case !== "lower") ||
            $search === ""
        ) {

            $result = "Please complete all fields and select a text format.";

        } else {

            $size = getStringSize($string1);

            $concatenated = concatenateStrings(
                $string1,
                $string2
            );

            $converted = convertStringCase(
                $string1,
                $case
            );

            $found = findOneString(
                $string1,
                $search
            );

            $result =
                "<b>1. First Text:</b><br>" .
                htmlspecialchars($string1) .

                "<br><br><b>2. Length of First Text:</b><br>" .
                $size . " characters" .

                "<br><br><b>3. Combined Text:</b><br>" .
                htmlspecialchars($concatenated) .

                "<br><br><b>4. Converted First Text:</b><br>" .
                htmlspecialchars($converted) .

                "<br><br><b>5. Word Search Result:</b><br>" .
                htmlspecialchars($found);
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 11.4</h2>

    <h3>PHP String Operations Using Functions</h3>

    <form method="post">

        <div class="form-group">

            <label>1. Enter the First Text</label>

            <input
                type="text"
                name="string1"
                placeholder="Example: Hello World"
                value="<?php echo htmlspecialchars($string1); ?>"
            >

            <small>
                This text will be used to calculate its length,
                change its letter case, and search for a word.
            </small>

        </div>


        <div class="form-group">

            <label>2. Enter the Second Text to Join</label>

            <input
                type="text"
                name="string2"
                placeholder="Example: Welcome to PHP"
                value="<?php echo htmlspecialchars($string2); ?>"
            >

            <small>
                This text will be added directly after the first text.
            </small>

        </div>


        <div class="form-group">

            <label>3. Choose How to Change the First Text</label>

            <select name="case">

                <option value="">
                    -- Select Text Format --
                </option>

                <option
                    value="upper"
                    <?php if ($case == "upper") echo "selected"; ?>
                >
                    Convert to UPPERCASE (HELLO WORLD)
                </option>

                <option
                    value="lower"
                    <?php if ($case == "lower") echo "selected"; ?>
                >
                    Convert to lowercase (hello world)
                </option>

            </select>

            <small>
                Select whether all letters in the first text
                should become uppercase or lowercase.
            </small>

        </div>


        <div class="form-group">

            <label>4. Enter a Word to Search in the First Text</label>

            <input
                type="text"
                name="search"
                placeholder="Example: World"
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <small>
                The program will check whether this word exists
                inside the first text.
            </small>

        </div>


        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Perform String Operations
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