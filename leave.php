<?php
session_start();
session_unset();
session_destroy();

$page_title = "Signed Out";
$current_page = "gate";
include "masthead.php";
?>
    <main>
        <section class="card card-blue">
            <h1>Signed out</h1>
            <p>The session has ended.</p>
            <p class="button-row">
                <a class="button" href="index.php">Home</a>
                <a class="button button-soft" href="gate.php">Log in again</a>
            </p>
        </section>
    </main>
<?php include "footer.php"; ?>
