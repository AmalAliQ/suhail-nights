<?php
session_start();
include "sky_catalogue.php";

$chosen = isset($_GET["code"]) ? $_GET["code"] : "";

$page_title = "Reserve a Seat";
$current_page = "reserve";
include "masthead.php";
?>
    <main>
        <h1>Reserve a seat</h1>
        <?php if (!isset($_SESSION["stargazer_id"])) { ?>
        <section class="card card-yellow">
            <h2>Log in first</h2>
            <p>An account is required to reserve a seat. <a href="gate.php">Register or log in</a>.</p>
        </section>
        <?php } else { ?>
        <p class="lead">One booking covers up to <?php echo $seat_limit; ?> seats. The total updates as the form changes.</p>

        <div class="form-pair">
            <form id="pass_form" class="panel card-purple" action="issue_pass.php" method="post">
                <fieldset>
                    <legend>Booking details</legend>
                    <p>
                        <label for="night_code">Sky night</label>
                        <select id="night_code" name="night_code">
                            <option value="">Choose a night</option>
                            <?php foreach ($sky_nights as $code => $night) { ?>
                            <option id="night_<?php echo $code; ?>" value="<?php echo $code; ?>" data-fee="<?php echo $night["fee"]; ?>" <?php if ($code == $chosen) { echo "selected"; } ?>><?php echo $night["title"]; ?> (<?php echo $night["day"]; ?>)</option>
                            <?php } ?>
                        </select>
                    </p>
                    <p>
                        <label for="seats">Number of seats (1 to <?php echo $seat_limit; ?>)</label>
                        <input type="text" id="seats" name="seats" maxlength="2">
                    </p>
                    <p class="choice-group">
                        <span class="group-label">Travel to camp</span>
                        <label><input type="radio" id="ride_own" name="ride" value="own"> Own vehicle</label>
                        <label><input type="radio" id="ride_shuttle" name="ride" value="shuttle"> Camp shuttle (SAR <?php echo $shuttle_fee; ?> per seat)</label>
                    </p>
                    <p class="choice-group">
                        <span class="group-label">Extras</span>
                        <label><input type="checkbox" id="scope_addon" name="scope_addon" value="1"> Private telescope time (SAR <?php echo $scope_fee; ?>)</label>
                    </p>
                    <p>
                        <label for="guest_note">Note for the guide (optional)</label>
                        <textarea id="guest_note" name="guest_note" rows="3" maxlength="120"></textarea>
                    </p>
                    <p class="choice-group">
                        <label><input type="checkbox" id="rules_ok" name="rules_ok" value="1"> The camp rules are accepted.</label>
                    </p>
                    <p>
                        <input type="submit" class="button" value="Confirm booking">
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
