<?php
session_start();
include "db_link.php";
include "sky_catalogue.php";

$night_code = isset($_POST["night_code"]) ? $_POST["night_code"] : "";
$seats = isset($_POST["seats"]) ? $_POST["seats"] : "";
$ride = isset($_POST["ride"]) ? $_POST["ride"] : "";
$guest_note = isset($_POST["guest_note"]) ? $_POST["guest_note"] : "";
$scope_addon = isset($_POST["scope_addon"]) ? 1 : 0;

$errors = array();
$saved = false;
$pass_id = 0;
$total_sar = 0;

if (!isset($_SESSION["stargazer_id"])) {
    $errors[] = "Log in before reserving a seat.";
}
if (!isset($sky_nights[$night_code])) {
    $errors[] = "Choose a sky night.";
}
if (!preg_match("/^[1-6]$/", $seats)) {
    $errors[] = "Seats must be a whole number from 1 to 6.";
}
if ($ride != "own" && $ride != "shuttle") {
    $errors[] = "Choose how the group travels to camp.";
}
if (!preg_match("/^[a-zA-Z0-9 .,-]{0,120}$/", $guest_note)) {
    $errors[] = "The note accepts up to 120 letters, digits, spaces, commas, periods, and hyphens.";
}
if (!isset($_POST["rules_ok"])) {
    $errors[] = "The camp rules must be accepted.";
}

if (count($errors) == 0) {
    $night = $sky_nights[$night_code];
    $night_title = $night["title"];
    $night_date = $night["date"];
    $total_sar = pass_total($night["fee"], $seats, $ride, $scope_addon);
    $stargazer_id = $_SESSION["stargazer_id"];

    $sql = "INSERT INTO night_passes (stargazer_id, night_code, night_title, night_date, seats, ride, scope_addon, total_sar, guest_note, booked_at)
        VALUES ($stargazer_id, '$night_code', '$night_title', '$night_date', $seats, '$ride', $scope_addon, $total_sar, '$guest_note', NOW())";

    if (mysqli_query($db_link, $sql)) {
        $sql = "SELECT pass_id FROM night_passes WHERE stargazer_id=$stargazer_id ORDER BY pass_id DESC";
        $result = mysqli_query($db_link, $sql);
        $row = mysqli_fetch_assoc($result);
        $pass_id = $row["pass_id"];
        $saved = true;
    } else {
        $errors[] = "Error: " . mysqli_error($db_link);
    }
}

mysqli_close($db_link);

$page_title = "Booking";
$current_page = "reserve";
include "masthead.php";
?>
    <main>
        <?php if ($saved) { ?>
        <section class="card card-blue">
            <h1>Pass number <?php echo $pass_id; ?> issued</h1>
            <p><?php echo $seats; ?> seat(s) reserved for <?php echo $night_title; ?> on <?php echo $night["day"]; ?>. Total: SAR <?php echo $total_sar; ?>.</p>
            <p class="button-row">
                <a class="button" href="my_passes.php">View my passes</a>
                <a class="button button-soft" href="nights.php">Sky Nights calendar</a>
            </p>
        </section>
        <?php } else { ?>
        <section class="card card-yellow">
            <h1>Booking not saved</h1>
            <ul>
                <?php foreach ($errors as $error) { ?>
                <li><?php echo $error; ?></li>
                <?php } ?>
            </ul>
            <p class="button-row"><a class="button" href="reserve.php">Back to the form</a></p>
        </section>
        <?php } ?>
    </main>
<?php include "footer.php"; ?>
