<?php
session_start();
include "db_link.php";

$email = isset($_POST["login_email"]) ? $_POST["login_email"] : "";
$secret = isset($_POST["login_secret"]) ? $_POST["login_secret"] : "";

$signed_in = false;
$email_pattern = "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/";

if (preg_match($email_pattern, $email)) {
    $sql = "SELECT stargazer_id, full_name, pass_hash FROM stargazers WHERE email='$email'";
    $result = mysqli_query($db_link, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($secret, $row["pass_hash"])) {
            $_SESSION["stargazer_id"] = $row["stargazer_id"];
            $_SESSION["stargazer_name"] = $row["full_name"];
            $signed_in = true;
        }
    }
}

mysqli_close($db_link);

$page_title = "Login";
$current_page = "gate";
include "masthead.php";
?>
    <main>
        <?php if ($signed_in) { ?>
        <section class="card card-blue">
            <h1>Welcome back</h1>
            <p><?php echo $_SESSION["stargazer_name"]; ?> is signed in.</p>
            <p class="button-row">
                <a class="button" href="my_passes.php">My passes</a>
                <a class="button button-soft" href="nights.php">Sky Nights calendar</a>
            </p>
        </section>
        <?php } else { ?>
        <section class="card card-yellow">
            <h1>Login failed</h1>
            <p>Email or password is incorrect.</p>
            <p class="button-row"><a class="button" href="gate.php">Try again</a></p>
        </section>
        <?php } ?>
    </main>
<?php include "footer.php"; ?>
