<?php
// =====================================================
// TYPES PAGE
// No type chosen  -> shows all 18 types with pictures.
// A type chosen   -> shows the Pokémon of that type.
// Example web address: types.php?type=fire
// =====================================================
include "data.php";
include "functions.php";

// 1. WHICH TYPE WAS CLICKED?
$selected = "";
if (isset($_GET["type"]) && isset($types[$_GET["type"]])) {
    $selected = $_GET["type"];
}

// 2. IF A TYPE WAS CLICKED, COLLECT ITS POKÉMON
$matchingIds = array();
if ($selected != "") {
    foreach ($pokemonList as $id => $pokemon) {
        if (in_array($selected, $pokemon["types"])) {
            $matchingIds[] = $id;
        }
    }
}

$pageTitle = ($selected != "") ? "PokéWorld - " . $types[$selected]["name"] . " Type" : "PokéWorld - Types";
include "header.php";
?>

<section class="section container">
    <h1>Pokémon Types</h1>
    <p class="intro">Click a type to see the Pokémon that belong to it.</p>

    <div class="type-strip">
        <?php foreach ($types as $typeKey => $type) { ?>
            <?php $activeClass = ($typeKey == $selected) ? " active" : ""; ?>
            <a class="type-tile<?php echo $activeClass; ?>" href="types.php?type=<?php echo $typeKey; ?>#results">
                <img src="<?php echo $type["icon"]; ?>" alt="<?php echo htmlspecialchars($type["name"]); ?> type">
                <span><?php echo htmlspecialchars($type["name"]); ?></span>
            </a>
        <?php } ?>
    </div>

    <?php if ($selected != "") { ?>
        <div class="type-results" id="results">
            <div class="type-heading" style="border-color: <?php echo $types[$selected]["color"]; ?>;">
                <img src="<?php echo $types[$selected]["icon"]; ?>" alt="">
                <div>
                    <h2><?php echo htmlspecialchars($types[$selected]["name"]); ?> Type</h2>
                    <p><?php echo count($matchingIds); ?> Pokémon found</p>
                </div>
            </div>

            <div class="pokemon-grid">
                <?php foreach ($matchingIds as $id) { ?>
                    <?php showPokemonCard($id, $pokemonList); ?>
                <?php } ?>
            </div>

            <p class="center"><a class="red-button" href="types.php">Show All Types</a></p>
        </div>
    <?php } ?>
</section>

<?php include "footer.php"; ?>
