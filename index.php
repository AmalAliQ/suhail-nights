<?php
session_start();
include "sky_catalogue.php";
$page_title = "Home";
$current_page = "home";
include "masthead.php";
?>
    <main>
        <section class="welcome">
            <div class="welcome-text">
                <h1>Spend a night under the desert sky</h1>
                <p>Suhail Nights runs small guided stargazing sessions at dark camps outside Al-Ahsa. Each session has one sky target, one guide, and a limited number of floor seats.</p>
                <p class="button-row">
                    <a class="button" href="nights.php">See the calendar</a>
                    <a class="button button-soft" href="gate.php">Create an account</a>
                </p>
            </div>
            <img src="images/dune-sky.svg" alt="Dunes under a starry sky" width="420" height="260">
        </section>

        <section class="card-row">
            <article class="card card-pink">
                <h2>How a booking works</h2>
                <ol>
                    <li>Register an account or log in.</li>
                    <li>Choose a night from the calendar.</li>
                    <li>Reserve seats and optional extras.</li>
                    <li>Show the pass number at the camp gate.</li>
                </ol>
            </article>
            <article class="card card-blue">
                <h2>What to bring</h2>
                <ul>
                    <li>A warm jacket and closed shoes</li>
                    <li>A red-light torch</li>
                    <li>Drinking water</li>
                    <li>Binoculars, if available</li>
                </ul>
            </article>
            <article class="card card-yellow">
                <h2>Camp rules</h2>
                <ul>
                    <li>White lights stay off after sunset.</li>
                    <li>Car headlights point away from the viewing area.</li>
                    <li>Children stay with an adult at all times.</li>
                </ul>
            </article>
        </section>

        <section>
            <h2>Next three nights</h2>
            <div class="card-row">
                <?php
                $shown = 0;
                foreach ($sky_nights as $code => $night) {
                    if ($shown < 3) {
                ?>
                <article class="card card-purple night-card">
                    <img src="images/<?php echo $night["image"]; ?>" alt="<?php echo $night["title"]; ?>" width="96" height="96">
                    <h3><?php echo $night["title"]; ?></h3>
                    <p><?php echo $night["day"]; ?> at <?php echo $night["start"]; ?></p>
                    <p><?php echo $night["camp"]; ?></p>
                    <p><a href="night.php?code=<?php echo $code; ?>">View details</a></p>
                </article>
                <?php
                        $shown = $shown + 1;
                    }
                }
                ?>
            </div>
        </section>
    </main>
<?php include "footer.php"; ?>
