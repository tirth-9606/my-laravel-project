<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = !empty($_SESSION['username']);
$sessionUsername = $_SESSION['username'] ?? '';

// Student Username to ID Mapping
$usernameToStudentId = [
    'abhay_111'        => '101',
    'tirth_111'        => '102',
    'tirth_8170'       => '102',
    'vishvjitsinh_111' => '103'
];

$uNameLower = strtolower($sessionUsername);
$activeStudentId = $usernameToStudentId[$uNameLower] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GMCA Portal - PHP Practical</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>

<body vlink="purple" alink="purple" link="purple">

    <table width="100%" border="0" cellpadding="0" cellspacing="0">

        <!-- HEADER (Original Unchanged) -->
        <tr align="center" bgcolor="orange">
            <td colspan="3" style="padding: 18px 0;">
                <font color="white">
                    <h1 style="margin: 0; font-size: 36px;">
                        PHP Practicals 
                    </h1>
                    <h3 style="margin: 5px 0 0 0; font-weight: normal;">
                        Student id : 26GMCA31, 26GMCA24, 26GMCA28
                    </h3>
                </font>
            </td>
        </tr>

        <!-- NAVBAR -->
        <tr>
            <td colspan="3">
                <div class="navbar-container">
                    <div></div>

                    <div class="nav-center">
                        <a class="nav-link" href="../practical1.html">Home</a>

                        <!-- Condition 1: Guest User ke liye Dropdown -->
                        <div class="dropdown" id="aboutUsDropdown" style="<?php echo ($activeStudentId) ? 'display: none;' : 'display: inline-block;'; ?>">
                            <span class="dropbtn">AboutUs &#9662;</span>
                            <div class="dropdown-content">
                                <a href="../practical2.html?id=101">26GMCA31 (Abhay)</a>
                                <a href="../practical2.html?id=102">26GMCA24 (Tirth)</a>
                                <a href="../practical2.html?id=103">26GMCA28 (Vishvjitsinh)</a>
                            </div>
                        </div>

                        <!-- Condition 2: Logged-in Student ke liye Direct Single Link -->
                        <a class="nav-link" id="aboutUsSingleLink" href="<?php echo ($activeStudentId) ? '../practical2.html?id=' . $activeStudentId : 'javascript:void(0);'; ?>" style="<?php echo ($activeStudentId) ? 'display: inline-block;' : 'display: none;'; ?>">
                            AboutUs
                        </a>

                        <a class="nav-link" href="../practical3.html">Job Application</a>
                        <a class="nav-link" href="../practical4.html">Calculator</a>

                        <!-- My Application tabhi dikhega jab user login ho -->
                        <a class="nav-link" id="myApplicationLink" href="../view_application.html" style="<?php echo $isLoggedIn ? 'display: inline-block;' : 'display: none;'; ?>">
                            My Application
                        </a>

                        <!-- PHP PRACTICALS -->
                        <div class="dropdown">
                            <span class="dropbtn">PHP Practicals &#9662;</span>
                            <div class="dropdown-content">
                                <!-- PHP BASICS -->
                                <div class="php-menu-heading">9. PHP Basics</div>
                                <a href="php_9_1.php">9.1 Max of 3 Values</a>
                                <a href="php_9_2.php">9.2 Print 1 to N</a>
                                <a href="php_9_3.php">9.3 Pyramid Patterns</a>

                                <!-- PHP ARRAY -->
                                <div class="php-menu-heading">10. PHP Array</div>
                                <a href="php_10_1_1.php">10.1.1 Print Array</a>
                                <a href="php_10_1_2.php">10.1.2 Reverse Array</a>
                                <a href="php_10_1_3.php">10.1.3 Merge Arrays</a>
                                <a href="php_10_1_4.php">10.1.4 Array Sum</a>
                                <a href="php_10_2_1.php">10.2.1 Print Name</a>
                                <a href="php_10_2_2.php">10.2.2 String Size</a>

                                <!-- CONTROL STRUCTURES -->
                                <div class="php-menu-heading">11. Control Structures</div>
                                <a href="php_11_1.php">11.1 Maximum &amp; Minimum</a>
                                <a href="php_11_2.php">11.2 Date &amp; Time</a>
                                <a href="php_11_3.php">11.3 User Profile</a>
                                <a href="php_11_4.php">11.4 String Operations</a>
                            </div>
                        </div>
                    </div>

                    <!-- LOGIN / LOGOUT (Right Side) -->
                    <div class="nav-right">
                        <!-- Guest Buttons (Jab user login NA ho) -->
                        <div id="guestButtons" style="<?php echo $isLoggedIn ? 'display: none !important;' : 'display: flex; gap: 8px;'; ?>">
                            <a href="../login.php" class="btn-nav btn-nav-login">Login</a>
                            <a href="../register.php" class="btn-nav btn-nav-reg">Register</a>
                        </div>

                        <!-- Logged-in User Display (Jab user login HO) -->
                        <div id="userSessionDisplay" style="<?php echo $isLoggedIn ? 'display: flex !important; align-items: center; gap: 10px;' : 'display: none !important;'; ?>">
                            <span id="sessionUserTxt" style="font-weight: bold; color: #1e3c72; font-size: 13px;">
                                Welcome, <?php echo htmlspecialchars($sessionUsername); ?>
                            </span>
                            <button onclick="logoutUser()" class="btn-nav btn-nav-logout">
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
            </td>
        </tr>

        <!-- PHP PAGE CONTENT START -->
        <tr valign="top">
            <td colspan="3" style="padding: 20px 25px;">