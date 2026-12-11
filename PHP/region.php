<?php
// =====================================================
// REGION PAGE
// Shows the map, description, and history of ONE region.
// Example web address: region.php?name=kanto
// =====================================================
include "data.php";
include "functions.php";

$key = "";
if (isset($_GET["name"])) {
    $key = strtolower($_GET["name"]);
}

if (!isset($regions[$key])) {
    $pageTitle = "PokéWorld - Region Not Found";
    include "header.php";
    echo '<section class="section container"><h1>Region not found</h1>';
    echo '<p class="center"><a class="red-button" href="index.php#regions">Back to Regions</a></p></section>';
    include "footer.php";
    exit;
}

$region = $regions[$key];

// Find the previous and next region for the buttons at the bottom.
$keys = array_keys($regions);
$position = array_search($key, $keys);
$previousKey = ($position > 0) ? $keys[$position - 1] : null;
$nextKey = ($position < count($keys) - 1) ? $keys[$position + 1] : null;

$pageTitle = "PokéWorld - " . $region["name"] . " Region";
include "header.php";
?>

<section class="section container region-page">
    <p><a class="plain-link back-link" href="index.php#regions">&larr; Back to Regions</a></p>
    <h1><?php echo htmlspecialchars($region["name"]); ?> Region</h1>
    <p class="intro"><?php echo htmlspecialchars($region["short"]); ?></p>

    <div class="region-detail">
        <img src="<?php echo htmlspecialchars($region["image"]); ?>" alt="<?php echo htmlspecialchars($region["name"]); ?> map">

        <div class="region-text">
            <h2>About <?php echo htmlspecialchars($region["name"]); ?></h2>
            <p><?php echo htmlspecialchars($region["description"]); ?></p>

            <h2>History</h2>
            <p><?php echo htmlspecialchars($region["history"]); ?></p>

            <ul class="region-facts">
                <li><strong>Based on:</strong> <?php echo htmlspecialchars($region["basedOn"]); ?></li>
                <li><strong>Starter Pokémon:</strong> <?php echo htmlspecialchars($region["starters"]); ?></li>
                <li><strong>Games:</strong> <?php echo htmlspecialchars($region["games"]); ?></li>
            </ul>
        </div>
    </div>

    <div class="prev-next">
        <?php if ($previousKey != null) { ?>
            <a class="red-button" href="region.php?name=<?php echo $previousKey; ?>">&larr; <?php echo htmlspecialchars($regions[$previousKey]["name"]); ?></a>
        <?php } else { ?>
            <span></span>
        <?php } ?>
        <?php if ($nextKey != null) { ?>
            <a class="red-button" href="region.php?name=<?php echo $nextKey; ?>"><?php echo htmlspecialchars($regions[$nextKey]["name"]); ?> &rarr;</a>
        <?php } ?>
    </div>
</section>

<?php include "footer.php"; ?>
