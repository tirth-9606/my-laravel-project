<?php

include 'header.php';

$name = "";
$email = "";
$phone = "";
$city = "";
$course = "";

$result = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["reset"])) {

        $name = "";
        $email = "";
        $phone = "";
        $city = "";
        $course = "";

        $result = false;

    } else {

        $name = $_POST["name"] ?? "";
        $email = $_POST["email"] ?? "";
        $phone = $_POST["phone"] ?? "";
        $city = $_POST["city"] ?? "";
        $course = $_POST["course"] ?? "";

        if (
            trim($name) === "" ||
            trim($email) === "" ||
            trim($phone) === "" ||
            trim($city) === "" ||
            trim($course) === ""
        ) {

            $result =
                "Please fill all fields.";

        } else {

            $result = true;
        }
    }
}
?>

<div class="practical-container">

    <h2>PHP Practical 11.3</h2>

    <h3>User Profile Webpage</h3>

    <form method="post">

        <div class="form-group">

            <label>Name</label>

            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($name); ?>"
            >

        </div>


        <div class="form-group">

            <label>Email</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($email); ?>"
            >

        </div>


        <div class="form-group">

            <label>Phone</label>

            <input
                type="text"
                name="phone"
                value="<?php echo htmlspecialchars($phone); ?>"
            >

        </div>


        <div class="form-group">

            <label>City</label>

            <input
                type="text"
                name="city"
                value="<?php echo htmlspecialchars($city); ?>"
            >

        </div>


        <div class="form-group">

            <label>Course</label>

            <input
                type="text"
                name="course"
                value="<?php echo htmlspecialchars($course); ?>"
            >

        </div>


        <button
            type="submit"
            name="submit"
            class="btn-submit"
        >
            Submit Profile
        </button>

        <button
            type="submit"
            name="reset"
            class="btn-reset"
        >
            Reset
        </button>

    </form>


    <?php if ($result === true): ?>

        <div class="output-box">

            <h3>Profile</h3>

            <div class="profile-output">

                <strong>Name:</strong>
                <?php echo htmlspecialchars($name); ?>

                <br>

                <strong>Email:</strong>
                <?php echo htmlspecialchars($email); ?>

                <br>

                <strong>Phone:</strong>
                <?php echo htmlspecialchars($phone); ?>

                <br>

                <strong>City:</strong>
                <?php echo htmlspecialchars($city); ?>

                <br>

                <strong>Course:</strong>
                <?php echo htmlspecialchars($course); ?>

            </div>

        </div>

    <?php elseif ($result !== false): ?>

        <div class="error-box">

            <?php echo htmlspecialchars($result); ?>

        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>