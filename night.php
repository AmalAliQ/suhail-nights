<?php
session_start();
include "sky_catalogue.php";

$code = isset($_GET["code"]) ? $_GET["code"] : "";
$known = isset($sky_nights[$code]);

if ($known) {
    $night = $sky_nights[$code];
    $page_title = $night["title"];
} else {
    $page_title = "Night not found";
}
$current_page = "nights";
include "masthead.php";
?>
    <main>
        <?php if (!$known) { ?>
        <section class="card card-yellow">
            <h1>Night not found</h1>
            <p>That night is not on the calendar. <a href="nights.php">Choose one from the list</a>.</p>
        </section>
        <?php } else { ?>
        <p class="trail"><a href="nights.php">Sky Nights</a> / <?php echo $night["title"]; ?></p>
        <section class="detail">
            <img src="images/<?php echo $night["image"]; ?>" alt="<?php echo $night["title"]; ?>" width="220" height="220">
            <div class="detail-text">
                <h1><?php echo $night["title"]; ?></h1>
                <p><?php echo $night["story"]; ?></p>
                <table class="fact-table">
                    <tr>
                        <th scope="row">Night code</th>
                        <td><?php echo $code; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Sky target</th>
                        <td><?php echo $night["target"]; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Date</th>
                        <td><?php echo $night["day"]; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Start time</th>
                        <td><?php echo $night["start"]; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Camp</th>
                        <td><?php echo $night["camp"]; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Level</th>
                        <td><?php echo $night["level"]; ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Fee per seat</th>
                        <td>SAR <?php echo $night["fee"]; ?></td>
                    </tr>
                </table>
                <p class="button-row">
                    <a class="button" href="reserve.php?code=<?php echo $code; ?>">Reserve this night</a>
                    <a class="button button-soft" href="nights.php">Back to calendar</a>
                </p>
            </div>
        </section>
        <?php } ?>
    </main>
<?php include "footer.php"; ?>
