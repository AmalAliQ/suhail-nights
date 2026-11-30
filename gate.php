<?php
session_start();
$page_title = "Register / Login";
$current_page = "gate";
include "masthead.php";
?>
    <main>
        <h1>Register or log in</h1>
        <p class="lead">An account is required to reserve seats and to view passes.</p>

        <div class="form-pair">
            <form id="enrol_form" class="panel card-pink" action="enrol.php" method="post">
                <fieldset>
                    <legend>New stargazer</legend>
                    <p>
                        <label for="full_name">Full name</label>
                        <input type="text" id="full_name" name="full_name" maxlength="60">
                    </p>
                    <p>
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" maxlength="80">
                    </p>
                    <p>
                        <label for="mobile">Mobile (05XXXXXXXX)</label>
                        <input type="text" id="mobile" name="mobile" maxlength="10">
                    </p>
                    <p>
                        <label for="secret">Password (8 characters or more)</label>
                        <input type="password" id="secret" name="secret">
                    </p>
                    <p>
                        <label for="secret_again">Repeat password</label>
                        <input type="password" id="secret_again" name="secret_again">
                    </p>
                    <p>
                        <input type="submit" class="button" value="Register">
                        <input type="reset" class="button button-soft" value="Clear">
                    </p>
                </fieldset>
            </form>

            <form id="signin_form" class="panel card-blue" action="signin.php" method="post">
                <fieldset>
                    <legend>Returning stargazer</legend>
                    <p>
                        <label for="login_email">Email</label>
                        <input type="text" id="login_email" name="login_email" maxlength="80">
                    </p>
                    <p>
                        <label for="login_secret">Password</label>
                        <input type="password" id="login_secret" name="login_secret">
                    </p>
                    <p>
                        <input type="submit" class="button" value="Log in">
                    </p>
                </fieldset>
            </form>
        </div>
    </main>
<?php include "footer.php"; ?>
