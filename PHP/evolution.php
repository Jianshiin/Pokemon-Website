<?php
// =====================================================
// EVOLUTION PAGE
// Shows every evolution chain from left to right.
// The search box finds a Pokémon by its name.
// =====================================================
include "data.php";
include "functions.php";

$search = "";
if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

// Keep only the chains that contain a Pokémon matching the search.
$filteredChains = array();
foreach ($evolutionChains as $chain) {
    $found = false;
    foreach ($chain["stages"] as $stage) {
        foreach ($stage as $id) {
            if ($search == "" || stripos($pokemonList[$id]["name"], $search) !== false) {
                $found = true;
            }
        }
    }
    if ($found) {
        $filteredChains[] = $chain;
    }
}

$pageTitle = "PokéWorld - Evolution";
include "header.php";
?>

<section class="section container">
    <h1>Pokémon Evolution</h1>
    <p class="intro">Search for a Pokémon to see how it evolves. Evolutions are shown from left to right.</p>

    <form class="search-form" method="GET" action="evolution.php">
        <input type="text" name="search" placeholder="Search Pokémon (example: Eevee)..." value="<?php echo htmlspecialchars($search); ?>">
        <button class="red-button" type="submit">Search</button>
        <a class="clear-link" href="evolution.php">Show All</a>
    </form>

    <p class="result-count dark-text"><?php echo count($filteredChains); ?> evolution line(s) found</p>

    <?php foreach ($filteredChains as $chain) { ?>
        <article class="evolution-card">
            <h3><?php echo htmlspecialchars($chain["name"]); ?></h3>
            <?php showEvolutionChain($chain, $pokemonList, 0); ?>
            <p class="evolution-note"><?php echo htmlspecialchars($chain["note"]); ?></p>
        </article>
    <?php } ?>

    <?php if (count($filteredChains) == 0) { ?>
        <p class="no-results">No Pokémon found. Try another name.</p>
    <?php } ?>
</section>

<?php include "footer.php"; ?>
