<?php
// =====================================================
// HOME PAGE
// Sections: Banner, Poké Ball game, About, Types,
// Pokémon Collection, Regions, Quiz link.
// =====================================================
include "data.php";
include "functions.php";

// 1. GET THE SEARCH WORD FROM THE SEARCH FORM
$search = "";
if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

// 2. KEEP ONLY THE POKÉMON THAT MATCH THE SEARCH
$filteredIds = array();
foreach ($pokemonList as $id => $pokemon) {
    // An empty search shows everything.
    if ($search == "" || stripos($pokemon["name"], $search) !== false) {
        $filteredIds[] = $id;
    }
}

// 3. LIST FOR THE POKÉ BALL GAME (only the number and name are needed)
$gameList = array();
foreach ($pokemonList as $id => $pokemon) {
    $gameList[] = array("id" => $id, "name" => $pokemon["name"]);
}

$pageTitle = "PokéWorld - Home";
include "header.php";
?>

<!-- HOME BANNER -->
<section class="hero" id="home">
    <div class="container">
        <p class="small-title">WELCOME, TRAINER!</p>
        <h1>Explore the World of Pokémon</h1>
        <p>Discover Pokémon, learn about their types, and explore different regions.</p>
        <a class="red-button" href="#catch">Open the Poké Ball</a>
        <a class="yellow-button" href="#pokemon">See Pokémon</a>
    </div>
</section>

<!-- POKÉ BALL GAME -->
<section class="section catch-section" id="catch">
    <div class="container">
        <h2>Who's That Pokémon?</h2>
        <p class="intro">Click the Poké Ball to meet a random Pokémon. Guess its name correctly to see it!</p>

        <div class="catch-area">
            <!-- The Poké Ball is drawn with CSS only. See style.css -->
            <button type="button" class="pokeball" id="pokeball" aria-label="Click the Poké Ball">
                <span class="pokeball-button"></span>
            </button>
            <p id="ball-hint" class="ball-hint">Click the Poké Ball!</p>

            <!-- This box is hidden until the ball is clicked -->
            <div class="quiz-panel" id="game-panel" hidden>
                <div class="mystery-picture">
                    <img id="game-image" class="silhouette" src="" alt="A mystery Pokémon">
                </div>
                <p class="game-question" id="game-question">Who's that Pokémon?</p>
                <div class="options-grid" id="game-options"></div>
                <p class="game-message" id="game-message" aria-live="polite"></p>
                <a class="detail-link" id="game-link" href="#" hidden>See this Pokémon's stats</a>
                <button type="button" class="red-button" id="game-again">Try another Pokémon</button>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="section container" id="about">
    <h2>About Pokémon</h2>
    <p class="intro">Pokémon is a popular world of creatures called Pokémon. Trainers can discover them, learn about their abilities, and explore different regions.</p>
</section>

<!-- TYPES (small preview) -->
<section class="section types-section">
    <div class="container">
        <h2>Pokémon Types</h2>
        <p class="intro">Every Pokémon has one or two types. Click a type to see the Pokémon that belong to it.</p>
        <div class="type-strip">
            <?php foreach ($types as $typeKey => $type) { ?>
                <a class="type-tile" href="types.php?type=<?php echo $typeKey; ?>">
                    <img src="<?php echo $type["icon"]; ?>" alt="<?php echo htmlspecialchars($type["name"]); ?> type">
                    <span><?php echo htmlspecialchars($type["name"]); ?></span>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<!-- POKÉMON COLLECTION -->
<section class="section collection-section" id="pokemon">
    <div class="container">
        <h2>Pokémon Collection</h2>
        <p class="intro">Click any Pokémon to see its stats, type, and evolution.</p>

        <form class="search-form" method="GET" action="index.php#pokemon">
            <input type="text" name="search" placeholder="Enter Pokémon name..." value="<?php echo htmlspecialchars($search); ?>">
            <button class="red-button" type="submit">Search</button>
            <a class="clear-link" href="index.php#pokemon">Show All</a>
        </form>

        <p class="result-count"><?php echo count($filteredIds); ?> Pokémon found</p>

        <div class="pokemon-grid">
            <?php foreach ($filteredIds as $id) { ?>
                <?php showPokemonCard($id, $pokemonList); ?>
            <?php } ?>

            <?php if (count($filteredIds) == 0) { ?>
                <p class="no-results">No Pokémon found. Try another name.</p>
            <?php } ?>
        </div>
    </div>
</section>

<!-- REGIONS -->
<section class="section regions-section" id="regions">
    <div class="container">
        <h2>Pokémon Regions</h2>
        <p class="intro">Click a region to read about it and its history.</p>
        <div class="region-grid">
            <?php foreach ($regions as $regionKey => $region) { ?>
                <a class="region-card" href="region.php?name=<?php echo $regionKey; ?>">
                    <img src="<?php echo htmlspecialchars($region["image"]); ?>" alt="<?php echo htmlspecialchars($region["name"]); ?> map">
                    <h3><?php echo htmlspecialchars($region["name"]); ?></h3>
                    <p><?php echo htmlspecialchars($region["short"]); ?></p>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<!-- EVOLUTION AND QUIZ LINKS -->
<section class="quiz-banner">
    <div class="container">
        <h2>Ready for More?</h2>
        <p>Search how your favorite Pokémon evolve, or test your knowledge in the quiz.</p>
        <a class="red-button" href="evolution.php">Evolution Search</a>
        <a class="yellow-button" href="quiz.php">Start Quiz</a>
    </div>
</section>

<!-- JAVASCRIPT FOR THE POKÉ BALL GAME -->
<script>
    // PHP gives the Pokémon list to JavaScript here.
    var pokemonData = <?php echo json_encode($gameList); ?>;
</script>
<script src="../JS/pokeball.js"></script>

<?php include "footer.php"; ?>
