<?php
require_once "db/incl/lib/connection.php";

/*
    FOR COLD. TO EDIT MANUALLY.
*/

$discordUsers = 239;

$pcDownload = "#";
$androidDownload = "#";
$discordInvite = "https://discord.gg/YMcJhpT4TB";
$gdpshubLink = "https://gdpshub.com/gdps/5056";

/*
    END OF VALUES TO EDIT MANUALLY.
*/

$serverStats = $db->prepare("SELECT
	(SELECT COUNT(*) FROM users) AS players,
	(SELECT COUNT(*) FROM levels WHERE isDeleted = 0) AS levels
");
$serverStats->execute();
$serverStats = $serverStats->fetch();
?>

<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ColdGDPS</title>
    <meta name="description" content="The official website of ColdGDPS!">
    <meta name="keywords" content="coldgdps, gdps, geometry, dash, gd, gdpshub, discord, pc, android, download, private, server">
    <link rel="icon" href="/favicon.ico">

    <link rel="stylesheet" href="/assets/css/main.css">

    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/bootstrap-icons.css">
</head>

<body>
    <div id="top-div" class="justify-content-center align-items-center text-center text-white">
        <img src="favicon.ico" width="200" height="200" alt="ColdGDPS Logo">
        <h1><strong>ColdGDPS</strong></h1>
        <h4>
            <i>
                With over <strong><?= number_format((int) $serverStats["players"]); ?></strong> players,
                <strong><?= number_format((int) $serverStats["levels"]); ?></strong> levels,
                and <strong><?= number_format($discordUsers); ?></strong> Discord users!
            </i>
        </h4>
    </div>

    <div id="links-div">
        <h2 class="text-center text-white"><strong>Join ColdGDPS Now!</strong></h2>
        <div class="d-flex flex-wrap justify-content-center mt-4">
            <a href="<?= $pcDownload; ?>" class="link-btn"><i class="bi bi-windows"></i>Download for Windows</a>
            <a href="<?= $androidDownload; ?>" class="link-btn"><i class="bi bi-android"></i>Download for Android</a>
        </div>
        <br>
        <h2 class="text-center text-white"><strong>More links</strong></h2>
        <div class="d-flex flex-wrap justify-content-center mt-4">
            <a href="<?= $discordInvite; ?>" class="link-btn"><i class="bi bi-discord"></i>Join our Discord server</a>
            <a href="<?= $gdpshubLink; ?>" class="link-btn"><img src="/assets/images/gdps_hub.png"
                    alt="GDPS Hub icon">Check out our
                GDPS Hub</a>
        </div>
    </div>

    <footer class="d-flex align-items-center justify-content-center text-center text-white">
        <p>GDPS made by <a href="https://www.youtube.com/channel/UCHT6T4Nq8VUVhuF6B6cH3KA">Cold</a> & website made by <a
                href="https://m336.dev/">M336</a><br>© Copyright ColdGDPS 2025</p>
    </footer>
</body>

</html>