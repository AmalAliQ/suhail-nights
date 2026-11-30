<?php
session_start();
include "sky_catalogue.php";
$page_title = "Sky Nights";
$current_page = "nights";
include "masthead.php";
?>
    <main>
        <h1>Sky Nights calendar</h1>
        <p class="lead">Six sessions are open for the winter season. Fees are per seat in Saudi riyals (SAR).</p>

        <table class="sky-table">
            <caption>Winter season 2026 to 2027</caption>
            <thead>
                <tr>
                    <th scope="col">Code</th>
                    <th scope="col">Night</th>
                    <th scope="col">Date</th>
                    <th scope="col">Start</th>
                    <th scope="col">Camp</th>
                    <th scope="col">Level</th>
                    <th scope="col">Fee (SAR)</th>
                    <th scope="col">Open</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sky_nights as $code => $night) { ?>
                <tr>
                    <td><?php echo $code; ?></td>
                    <td><?php echo $night["title"]; ?></td>
                    <td><?php echo $night["day"]; ?></td>
                    <td><?php echo $night["start"]; ?></td>
                    <td><?php echo $night["camp"]; ?></td>
                    <td><?php echo $night["level"]; ?></td>
                    <td class="amount"><?php echo $night["fee"]; ?></td>
                    <td><a href="night.php?code=<?php echo $code; ?>">Details</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <section class="card card-yellow">
            <h2>Optional extras</h2>
            <ul>
                <li>Camp shuttle from Hofuf: SAR <?php echo $shuttle_fee; ?> per seat</li>
                <li>Private telescope time: SAR <?php echo $scope_fee; ?> per booking</li>
            </ul>
        </section>
    </main>
<?php include "footer.php"; ?>
