<?php
session_start();
include "db_link.php";
include "sky_catalogue.php";

$pass_id = isset($_GET["pass_id"]) ? $_GET["pass_id"] : "";
$found = false;

if (isset($_SESSION["stargazer_id"]) && preg_match("/^[0-9]+$/", $pass_id)) {
    $stargazer_id = $_SESSION["stargazer_id"];
    $sql = "SELECT pass_id, night_code, night_title, seats, ride, scope_addon, guest_note FROM night_passes WHERE pass_id=$pass_id AND stargazer_id=$stargazer_id";
    $result = mysqli_query($db_link, $sql);

    if (mysqli_num_rows($result) > 0) {
        $pass = mysqli_fetch_assoc($result);
        $night = $sky_nights[$pass["night_code"]];
        $found = true;
    }
}

mysqli_close($db_link);

$page_title = "Edit Pass";
$current_page = "passes";
include "masthead.php";
?>
    <main>
        <?php if (!$found) { ?>
        <section class="card card-yellow">
            <h1>Pass not found</h1>
            <p>That pass does not belong to the signed-in account. <a href="my_passes.php">Return to My Passes</a>.</p>
        </section>
        <?php } else { ?>
        <p class="trail"><a href="my_passes.php">My Passes</a> / Pass number <?php echo $pass["pass_id"]; ?></p>
        <h1>Edit pass number <?php echo $pass["pass_id"]; ?></h1>
        <p class="lead">Seats, travel, extras, and the note can change. The night stays the same.</p>

        <div class="form-pair">
            <form id="pass_form" class="panel card-purple" action="revise_pass.php" method="post">
                <fieldset>
                    <legend>Booking details</legend>
                    <input type="hidden" name="pass_id" value="<?php echo $pass["pass_id"]; ?>">
                    <p>
                        <label for="night_code">Sky night</label>
                        <select id="night_code" name="night_code">
                            <option id="night_<?php echo $pass["night_code"]; ?>" value="<?php echo $pass["night_code"]; ?>" data-fee="<?php echo $night["fee"]; ?>" selected><?php echo $pass["night_title"]; ?> (<?php echo $night["day"]; ?>)</option>
                        </select>
                    </p>
                    <p>
                        <label for="seats">Number of seats (1 to <?php echo $seat_limit; ?>)</label>
                        <input type="text" id="seats" name="seats" maxlength="2" value="<?php echo $pass["seats"]; ?>">
                    </p>
                    <p class="choice-group">
                        <span class="group-label">Travel to camp</span>
                        <label><input type="radio" id="ride_own" name="ride" value="own" <?php if ($pass["ride"] == "own") { echo "checked"; } ?>> Own vehicle</label>
                        <label><input type="radio" id="ride_shuttle" name="ride" value="shuttle" <?php if ($pass["ride"] == "shuttle") { echo "checked"; } ?>> Camp shuttle (SAR <?php echo $shuttle_fee; ?> per seat)</label>
                    </p>
                    <p class="choice-group">
                        <span class="group-label">Extras</span>
                        <label><input type="checkbox" id="scope_addon" name="scope_addon" value="1" <?php if ($pass["scope_addon"] == 1) { echo "checked"; } ?>> Private telescope time (SAR <?php echo $scope_fee; ?>)</label>
                    </p>
                    <p>
                        <label for="guest_note">Note for the guide (optional)</label>
                        <textarea id="guest_note" name="guest_note" rows="3" maxlength="120"><?php echo $pass["guest_note"]; ?></textarea>
                    </p>
                    <p class="choice-group">
                        <label><input type="checkbox" id="rules_ok" name="rules_ok" value="1" checked> The camp rules are accepted.</label>
                    </p>
                    <p>
                        <input type="submit" class="button" value="Save changes">
                        <a class="button button-soft" href="my_passes.php">Back</a>
                    </p>
                </fieldset>
            </form>

            <section class="panel card-yellow" id="fee_panel" data-shuttle="<?php echo $shuttle_fee; ?>" data-scope="<?php echo $scope_fee; ?>">
                <h2>Fee summary</h2>
                <ul id="fee_lines">
                    <li>Choose a night and enter the number of seats.</li>
                </ul>
                <p class="total-line">Total: SAR <span id="total_sar">0</span></p>
            </section>
        </div>
        <?php } ?>
    </main>
<?php include "footer.php"; ?>
