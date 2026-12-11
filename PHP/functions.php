<?php
// =====================================================
// FUNCTIONS FILE
// A function is a small block of code that we can reuse.
// Instead of writing the same HTML many times, we write
// it once here and call it wherever we need it.
// =====================================================


// Gives the web address of a Pokémon's picture.
// The picture is loaded from the PokeAPI sprites repository.
function getImageUrl($id) {
    return "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/" . $id . ".png";
}


// Shows ONE type badge (picture + name).
// Clicking it opens the Types page for that type.
function showTypeBadge($typeKey, $types) {
    $type = $types[$typeKey];
    echo '<a class="type-badge" style="background: ' . $type["color"] . ';" href="types.php?type=' . $typeKey . '">';
    echo '<img src="' . $type["icon"] . '" alt="">';
    echo htmlspecialchars($type["name"]);
    echo '</a>';
}


// Shows ONE Pokémon card (picture + name only).
// Clicking the card opens that Pokémon's page.
function showPokemonCard($id, $pokemonList) {
    $name = $pokemonList[$id]["name"];
    echo '<a class="pokemon-card" href="pokemon.php?id=' . $id . '">';
    echo '<img src="' . getImageUrl($id) . '" alt="' . htmlspecialchars($name) . '" loading="lazy">';
    echo '<h3>' . htmlspecialchars($name) . '</h3>';
    echo '</a>';
}


// Shows an evolution chain from LEFT to RIGHT.
// $chain is one item from the $evolutionChains list.
// $currentId highlights one Pokémon (use 0 for none).
function showEvolutionChain($chain, $pokemonList, $currentId) {
    echo '<div class="evolution-row">';

    $stageNumber = 0;
    foreach ($chain["stages"] as $stage) {

        // Put an arrow before every stage except the first one.
        if ($stageNumber > 0) {
            echo '<span class="evolution-arrow">&rarr;</span>';
        }

        // If a stage has more than 3 Pokémon, show them in a grid.
        $groupClass = "stage-group";
        if (count($stage) > 3) {
            $groupClass = "stage-group stage-many";
        }

        echo '<div class="' . $groupClass . '">';
        foreach ($stage as $id) {
            $extraClass = "";
            if ($id == $currentId) {
                $extraClass = " current";
            }
            echo '<a class="evolution-item' . $extraClass . '" href="pokemon.php?id=' . $id . '">';
            echo '<img src="' . getImageUrl($id) . '" alt="' . htmlspecialchars($pokemonList[$id]["name"]) . '" loading="lazy">';
            echo '<span class="evo-name">' . htmlspecialchars($pokemonList[$id]["name"]) . '</span>';
            echo '<span class="evo-number">#' . $id . '</span>';
            echo '</a>';
        }
        echo '</div>';

        $stageNumber++;
    }

    echo '</div>';
}


// Finds the evolution chain that contains a Pokémon.
// Returns the chain, or null if none was found.
function findChain($id, $evolutionChains) {
    foreach ($evolutionChains as $chain) {
        foreach ($chain["stages"] as $stage) {
            if (in_array($id, $stage)) {
                return $chain;
            }
        }
    }
    return null;
}
?>
