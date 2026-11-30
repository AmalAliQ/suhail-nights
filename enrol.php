<?php
session_start();
include "db_link.php";

$full_name = isset($_POST["full_name"]) ? $_POST["full_name"] : "";
$email = isset($_POST["email"]) ? $_POST["email"] : "";
$mobile = isset($_POST["mobile"]) ? $_POST["mobile"] : "";
$secret = isset($_POST["secret"]) ? $_POST["secret"] : "";
$secret_again = isset($_POST["secret_again"]) ? $_POST["secret_again"] : "";

$errors = array();
$saved = false;
$email_pattern = "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/";

if (!preg_match("/^[a-zA-Z -]{3,60}$/", $full_name)) {
    $errors[] = "Full name must contain 3 to 60 letters, spaces, or hyphens.";
}
if (!preg_match($email_pattern, $email)) {
    $errors[] = "Email address is not valid. Use lowercase letters.";
}
if (!preg_match("/^05[0-9]{8}$/", $mobile)) {
    $errors[] = "Mobile number must contain 10 digits and start with 05.";
}
if (strlen($secret) < 8) {
    $errors[] = "Password must contain at least 8 characters.";
}
if ($secret != $secret_again) {
    $errors[] = "The two passwords do not match.";
}

if (count($errors) == 0) {
    $sql = "SELECT stargazer_id FROM stargazers WHERE email='$email'";
    $result = mysqli_query($db_link, $sql);
    if (mysqli_num_rows($result) > 0) {
        $errors[] = "An account with this email already exists.";
    }
}

if (count($errors) == 0) {
    $pass_hash = password_hash($secret, PASSWORD_DEFAULT);
    $sql = "INSERT INTO stargazers (full_name, email, mobile, pass_hash, joined_on)
        VALUES ('$full_name', '$email', '$mobile', '$pass_hash', CURDATE())";

    if (mysqli_query($db_link, $sql)) {
        $sql = "SELECT stargazer_id FROM stargazers WHERE email='$email'";
        $result = mysqli_query($db_link, $sql);
        $row = mysqli_fetch_assoc($result);
        $_SESSION["stargazer_id"] = $row["stargazer_id"];
        $_SESSION["stargazer_name"] = $full_name;
        $saved = true;
    } else {
        $errors[] = "Error: " . mysqli_error($db_link);
    }
}

mysqli_close($db_link);

$page_title = "Registration";
$current_page = "gate";
include "masthead.php";
?>
    <main>
        <?php if ($saved) { ?>
        <section class="card card-blue">
            <h1>Account created</h1>
            <p>Welcome, <?php echo $full_name; ?>. The account for <?php echo $email; ?> is ready.</p>
            <p class="button-row">
                <a class="button" href="nights.php">Choose a night</a>
                <a class="button button-soft" href="my_passes.php">My passes</a>
            </p>
        </section>
        <?php } else { ?>
        <section class="card card-yellow">
            <h1>Registration not saved</h1>
            <ul>
                <?php foreach ($errors as $error) { ?>
                <li><?php echo $error; ?></li>
                <?php } ?>
            </ul>
            <p class="button-row"><a class="button" href="gate.php">Back to the form</a></p>
        </section>
        <?php } ?>
    </main>
<?php include "footer.php"; ?>
