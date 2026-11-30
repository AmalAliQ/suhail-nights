<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $page_title; ?> | Suhail Nights</title>
    <link rel="stylesheet" href="css/suhail.css">
</head>
<body>
    <header class="masthead">
        <a class="brand" href="index.php">
            <img src="images/suhail-mark.svg" alt="Suhail Nights logo" width="56" height="56">
            <span class="brand-text">
                <span class="brand-name">Suhail Nights</span>
                <span class="brand-line">Desert stargazing sessions in the Eastern Region</span>
            </span>
        </a>
        <p class="greeting">
            <?php
            if (isset($_SESSION["stargazer_name"])) {
                echo "Signed in as " . $_SESSION["stargazer_name"];
            } else {
                echo "Not signed in";
            }
            ?>
        </p>
    </header>
    <nav class="sky-nav">
        <ul>
            <li><a href="index.php" <?php if ($current_page == "home") { echo 'class="here"'; } ?>>Home</a></li>
            <li><a href="nights.php" <?php if ($current_page == "nights") { echo 'class="here"'; } ?>>Sky Nights</a></li>
            <li><a href="reserve.php" <?php if ($current_page == "reserve") { echo 'class="here"'; } ?>>Reserve a Seat</a></li>
            <li><a href="my_passes.php" <?php if ($current_page == "passes") { echo 'class="here"'; } ?>>My Passes</a></li>
            <?php if (isset($_SESSION["stargazer_id"])) { ?>
            <li><a href="leave.php">Sign Out</a></li>
            <?php } else { ?>
            <li><a href="gate.php" <?php if ($current_page == "gate") { echo 'class="here"'; } ?>>Register / Login</a></li>
            <?php } ?>
        </ul>
    </nav>
