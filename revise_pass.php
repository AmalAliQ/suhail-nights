<?php
session_start();
include "db_link.php";
include "sky_catalogue.php";

$pass_id = isset($_POST["pass_id"]) ? $_POST["pass_id"] : "";
$seats = isset($_POST["seats"]) ? $_POST["seats"] : "";
$ride = isset($_POST["ride"]) ? $_POST["ride"] : "";
$guest_note = isset($_POST["guest_note"]) ? $_POST["guest_note"] : "";
$scope_addon = isset($_POST["scope_addon"]) ? 1 : 0;

$errors = array();
$saved = false;
$total_sar = 0;

if (!isset($_SESSION["stargazer_id"])) {
    $errors[] = "Log in before editing a pass.";
}
if (!preg_match("/^[0-9]+$/", $pass_id)) {
    $errors[] = "The pass number is not valid.";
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
    $stargazer_id = $_SESSION["stargazer_id"];
    $sql = "SELECT night_code FROM night_passes WHERE pass_id=$pass_id AND stargazer_id=$stargazer_id";
    $result = mysqli_query($db_link, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $total_sar = pass_total($sky_nights[$row["night_code"]]["fee"], $seats, $ride, $scope_addon);

        $sql = "UPDATE night_passes SET seats=$seats, ride='$ride', scope_addon=$scope_addon, total_sar=$total_sar, guest_note='$guest_note' WHERE pass_id=$pass_id AND stargazer_id=$stargazer_id";

        if (mysqli_query($db_link, $sql)) {
            $saved = true;
        } else {
            $errors[] = "Error updating record: " . mysqli_error($db_link);
        }
    } else {
        $errors[] = "That pass does not belong to the signed-in account.";
    }
}

mysqli_close($db_link);

$page_title = "Pass Update";
$current_page = "passes";
include "masthead.php";
?>
    <main>
        <?php if ($saved) { ?>
        <section class="card card-blue">
            <h1>Pass number <?php echo $pass_id; ?> updated</h1>
            <p>The pass now covers <?php echo $seats; ?> seat(s). New total: SAR <?php echo $total_sar; ?>.</p>
            <p class="button-row"><a class="button" href="my_passes.php">View my passes</a></p>
        </section>
        <?php } else { ?>
        <section class="card card-yellow">
            <h1>Pass not updated</h1>
            <ul>
                <?php foreach ($errors as $error) { ?>
                <li><?php echo $error; ?></li>
                <?php } ?>
            </ul>
            <p class="button-row"><a class="button" href="my_passes.php">Back to My Passes</a></p>
        </section>
        <?php } ?>
    </main>
<?php include "footer.php"; ?>
