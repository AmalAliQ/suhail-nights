<?php
session_start();
include "db_link.php";

$page_title = "My Passes";
$current_page = "passes";
include "masthead.php";
?>
    <main>
        <h1>My passes</h1>
        <?php if (!isset($_SESSION["stargazer_id"])) { ?>
        <section class="card card-yellow">
            <h2>Log in first</h2>
            <p>Passes belong to an account. <a href="gate.php">Register or log in</a>.</p>
        </section>
        <?php
        } else {
            $stargazer_id = $_SESSION["stargazer_id"];
            $sql = "SELECT pass_id, night_code, night_title, night_date, seats, ride, scope_addon, total_sar, guest_note FROM night_passes WHERE stargazer_id=$stargazer_id ORDER BY night_date";
            $result = mysqli_query($db_link, $sql);

            if (mysqli_num_rows($result) > 0) {
        ?>
        <p class="lead">Every booking made with this account appears below, ordered by night date.</p>
        <table class="sky-table">
            <caption><?php echo mysqli_num_rows($result); ?> pass(es) on record</caption>
            <thead>
                <tr>
                    <th scope="col">Pass no.</th>
                    <th scope="col">Night</th>
                    <th scope="col">Date</th>
                    <th scope="col">Seats</th>
                    <th scope="col">Travel</th>
                    <th scope="col">Telescope</th>
                    <th scope="col">Note</th>
                    <th scope="col">Total (SAR)</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $amount_due = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $amount_due = $amount_due + $row["total_sar"];
                ?>
                <tr>
                    <td><?php echo $row["pass_id"]; ?></td>
                    <td><a href="night.php?code=<?php echo $row["night_code"]; ?>"><?php echo $row["night_title"]; ?></a></td>
                    <td><?php echo $row["night_date"]; ?></td>
                    <td class="amount"><?php echo $row["seats"]; ?></td>
                    <td><?php if ($row["ride"] == "shuttle") { echo "Camp shuttle"; } else { echo "Own vehicle"; } ?></td>
                    <td><?php if ($row["scope_addon"] == 1) { echo "Yes"; } else { echo "No"; } ?></td>
                    <td><?php echo $row["guest_note"]; ?></td>
                    <td class="amount"><?php echo $row["total_sar"]; ?></td>
                    <td class="actions">
                        <a class="button button-small" href="edit_pass.php?pass_id=<?php echo $row["pass_id"]; ?>">Edit</a>
                        <form action="cancel_pass.php" method="post">
                            <input type="hidden" name="pass_id" value="<?php echo $row["pass_id"]; ?>">
                            <input type="submit" class="button button-small button-soft" value="Cancel">
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th scope="row" colspan="7">Amount due at the camp gate</th>
                    <td class="amount"><?php echo $amount_due; ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        <?php } else { ?>
        <section class="card card-yellow">
            <h2>No passes yet</h2>
            <p>This account has no bookings. <a href="nights.php">Open the calendar</a> to choose a night.</p>
        </section>
        <?php
            }
        }
        mysqli_close($db_link);
        ?>
    </main>
<?php include "footer.php"; ?>
