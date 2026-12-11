<?php
// =====================================================
// POKÉMON DETAIL PAGE
// Shows the type, stats, and evolution of ONE Pokémon.
// The Pokémon is chosen using the web address:
// pokemon.php?id=25
// =====================================================
include "data.php";
include "functions.php";

// 1. GET THE NUMBER FROM THE WEB ADDRESS
$id = 0;
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

// 2. IF THE POKÉMON DOES NOT EXIST, SHOW A FRIENDLY MESSAGE
if (!isset($pokemonList[$id])) {
    $pageTitle = "PokéWorld - Not Found";
    include "header.php";
    echo '<section class="section container"><h1>Pokémon not found</h1>';
    echo '<p class="intro">We could not find that Pokémon.</p>';
    echo '<p class="center"><a class="red-button" href="index.php#pokemon">Back to Collection</a></p></section>';
    include "footer.php";
    exit;
}

$pokemon = $pokemonList[$id];
$chain = findChain($id, $evolutionChains);

// 3. FIND THE PREVIOUS AND NEXT POKÉMON IN THE LIST
$allIds = array_keys($pokemonList);
$position = array_search($id, $allIds);
$previousId = ($position > 0) ? $allIds[$position - 1] : null;
$nextId = ($position < count($allIds) - 1) ? $allIds[$position + 1] : null;

// 4. ADD UP THE TOTAL OF ALL STATS
$total = array_sum($pokemon["stats"]);

$pageTitle = "PokéWorld - " . $pokemon["name"];
include "header.php";
?>

<section class="section container detail-page">
    <p><a class="plain-link back-link" href="index.php#pokemon">&larr; Back to Collection</a></p>

    <div class="detail-top">
        <div class="detail-picture">
            <img src="<?php echo getImageUrl($id); ?>" alt="<?php echo htmlspecialchars($pokemon["name"]); ?>">
        </div>

        <div class="detail-info">
            <p class="number">#<?php echo $id; ?></p>
            <h1><?php echo htmlspecialchars($pokemon["name"]); ?></h1>

            <h3>Type</h3>
            <div class="badge-row">
                <?php foreach ($pokemon["types"] as $typeKey) { ?>
                    <?php showTypeBadge($typeKey, $types); ?>
                <?php } ?>
            </div>

            <h3>Base Stats</h3>
            <?php foreach ($statNames as $index => $statName) { ?>
                <?php
                    $value = $pokemon["stats"][$index];
                    // The bar is full at 200. min() stops it from going past 100%.
                    $percent = min(100, ($value / 200) * 100);
                ?>
                <div class="stat-row">
                    <span class="stat-name"><?php echo $statName; ?></span>
                    <span class="stat-value"><?php echo $value; ?></span>
                    <div class="stat-bar"><div class="stat-fill" style="width: <?php echo $percent; ?>%;"></div></div>
                </div>
            <?php } ?>
            <p class="stat-total">Total: <strong><?php echo $total; ?></strong></p>
        </div>
    </div>

    <div class="detail-evolution">
        <h2>Evolution</h2>
        <?php if ($chain != null) { ?>
            <?php showEvolutionChain($chain, $pokemonList, $id); ?>
            <p class="evolution-note"><?php echo htmlspecialchars($chain["note"]); ?></p>
        <?php } else { ?>
            <p class="intro">No evolution information for this Pokémon yet.</p>
        <?php } ?>
    </div>

    <div class="prev-next">
        <?php if ($previousId != null) { ?>
            <a class="red-button" href="pokemon.php?id=<?php echo $previousId; ?>">&larr; <?php echo htmlspecialchars($pokemonList[$previousId]["name"]); ?></a>
        <?php } else { ?>
            <span></span>
        <?php } ?>
        <?php if ($nextId != null) { ?>
            <a class="red-button" href="pokemon.php?id=<?php echo $nextId; ?>"><?php echo htmlspecialchars($pokemonList[$nextId]["name"]); ?> &rarr;</a>
        <?php } ?>
    </div>
</section>

<?php include "footer.php"; ?>
