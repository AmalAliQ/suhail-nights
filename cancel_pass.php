<?php
session_start();
include "db_link.php";

$pass_id = isset($_POST["pass_id"]) ? $_POST["pass_id"] : "";
$removed = false;

if (isset($_SESSION["stargazer_id"]) && preg_match("/^[0-9]+$/", $pass_id)) {
    $stargazer_id = $_SESSION["stargazer_id"];
    $sql = "SELECT pass_id FROM night_passes WHERE pass_id=$pass_id AND stargazer_id=$stargazer_id";
    $result = mysqli_query($db_link, $sql);

    if (mysqli_num_rows($result) > 0) {
        $sql = "DELETE FROM night_passes WHERE pass_id=$pass_id AND stargazer_id=$stargazer_id";
        if (mysqli_query($db_link, $sql)) {
            $removed = true;
        }
    }
}

mysqli_close($db_link);

$page_title = "Pass Cancellation";
$current_page = "passes";
include "masthead.php";
?>
    <main>
        <?php if ($removed) { ?>
        <section class="card card-blue">
            <h1>Pass number <?php echo $pass_id; ?> cancelled</h1>
            <p>The record has been deleted.</p>
            <p class="button-row"><a class="button" href="my_passes.php">View my passes</a></p>
        </section>
        <?php } else { ?>
        <section class="card card-yellow">
            <h1>Pass not cancelled</h1>
            <p>That pass does not belong to the signed-in account.</p>
            <p class="button-row"><a class="button" href="my_passes.php">Back to My Passes</a></p>
        </section>
        <?php } ?>
    </main>
<?php include "footer.php"; ?>
