<?php
// =====================================================
// DATA FILE
// All the information of the website is stored here.
// To add a new Pokémon, copy one line in $pokemonList,
// change the numbers and names, and save. That's it!
// =====================================================


// -----------------------------------------------------
// 1. TYPES
// Each type has a name, a color, and an image (icon).
// The images are saved in the Images/types folder.
// -----------------------------------------------------
$types = array(
    "normal"   => array("name" => "Normal",   "color" => "#A8A77A", "icon" => "../Images/types/normal.svg"),
    "fire"     => array("name" => "Fire",     "color" => "#EE8130", "icon" => "../Images/types/fire.svg"),
    "water"    => array("name" => "Water",    "color" => "#6390F0", "icon" => "../Images/types/water.svg"),
    "electric" => array("name" => "Electric", "color" => "#F7D02C", "icon" => "../Images/types/electric.svg"),
    "grass"    => array("name" => "Grass",    "color" => "#7AC74C", "icon" => "../Images/types/grass.svg"),
    "ice"      => array("name" => "Ice",      "color" => "#96D9D6", "icon" => "../Images/types/ice.svg"),
    "fighting" => array("name" => "Fighting", "color" => "#C22E28", "icon" => "../Images/types/fighting.svg"),
    "poison"   => array("name" => "Poison",   "color" => "#A33EA1", "icon" => "../Images/types/poison.svg"),
    "ground"   => array("name" => "Ground",   "color" => "#E2BF65", "icon" => "../Images/types/ground.svg"),
    "flying"   => array("name" => "Flying",   "color" => "#A98FF3", "icon" => "../Images/types/flying.svg"),
    "psychic"  => array("name" => "Psychic",  "color" => "#F95587", "icon" => "../Images/types/psychic.svg"),
    "bug"      => array("name" => "Bug",      "color" => "#A6B91A", "icon" => "../Images/types/bug.svg"),
    "rock"     => array("name" => "Rock",     "color" => "#B6A136", "icon" => "../Images/types/rock.svg"),
    "ghost"    => array("name" => "Ghost",    "color" => "#735797", "icon" => "../Images/types/ghost.svg"),
    "dragon"   => array("name" => "Dragon",   "color" => "#6F35FC", "icon" => "../Images/types/dragon.svg"),
    "dark"     => array("name" => "Dark",     "color" => "#705746", "icon" => "../Images/types/dark.svg"),
    "steel"    => array("name" => "Steel",    "color" => "#B7B7CE", "icon" => "../Images/types/steel.svg"),
    "fairy"    => array("name" => "Fairy",    "color" => "#D685AD", "icon" => "../Images/types/fairy.svg")
);


// -----------------------------------------------------
// 2. STAT NAMES
// The "stats" of every Pokémon below follow THIS order:
// HP, Attack, Defense, Sp. Atk, Sp. Def, Speed
// -----------------------------------------------------
$statNames = array("HP", "Attack", "Defense", "Sp. Atk", "Sp. Def", "Speed");


// -----------------------------------------------------
// 3. POKÉMON LIST
// The number in front (1, 2, 3...) is the Pokédex number.
// It is also used to load the picture of the Pokémon.
// -----------------------------------------------------
$pokemonList = array(
    1   => array("name" => "Bulbasaur",  "types" => array("grass", "poison"),    "stats" => array(45, 49, 49, 65, 65, 45)),
    2   => array("name" => "Ivysaur",    "types" => array("grass", "poison"),    "stats" => array(60, 62, 63, 80, 80, 60)),
    3   => array("name" => "Venusaur",   "types" => array("grass", "poison"),    "stats" => array(80, 82, 83, 100, 100, 80)),
    4   => array("name" => "Charmander", "types" => array("fire"),               "stats" => array(39, 52, 43, 60, 50, 65)),
    5   => array("name" => "Charmeleon", "types" => array("fire"),               "stats" => array(58, 64, 58, 80, 65, 80)),
    6   => array("name" => "Charizard",  "types" => array("fire", "flying"),     "stats" => array(78, 84, 78, 109, 85, 100)),
    7   => array("name" => "Squirtle",   "types" => array("water"),              "stats" => array(44, 48, 65, 50, 64, 43)),
    8   => array("name" => "Wartortle",  "types" => array("water"),              "stats" => array(59, 63, 80, 65, 80, 58)),
    9   => array("name" => "Blastoise",  "types" => array("water"),              "stats" => array(79, 83, 100, 85, 105, 78)),
    10  => array("name" => "Caterpie",   "types" => array("bug"),                "stats" => array(45, 30, 35, 20, 20, 45)),
    11  => array("name" => "Metapod",    "types" => array("bug"),                "stats" => array(50, 20, 55, 25, 25, 30)),
    12  => array("name" => "Butterfree", "types" => array("bug", "flying"),      "stats" => array(60, 45, 50, 90, 80, 70)),
    25  => array("name" => "Pikachu",    "types" => array("electric"),           "stats" => array(35, 55, 40, 50, 50, 90)),
    26  => array("name" => "Raichu",     "types" => array("electric"),           "stats" => array(60, 90, 55, 90, 80, 110)),
    37  => array("name" => "Vulpix",     "types" => array("fire"),               "stats" => array(38, 41, 40, 50, 65, 65)),
    38  => array("name" => "Ninetales",  "types" => array("fire"),               "stats" => array(73, 76, 75, 81, 100, 100)),
    39  => array("name" => "Jigglypuff", "types" => array("normal", "fairy"),    "stats" => array(115, 45, 20, 45, 25, 20)),
    40  => array("name" => "Wigglytuff", "types" => array("normal", "fairy"),    "stats" => array(140, 70, 45, 85, 50, 45)),
    52  => array("name" => "Meowth",     "types" => array("normal"),             "stats" => array(40, 45, 35, 40, 40, 90)),
    53  => array("name" => "Persian",    "types" => array("normal"),             "stats" => array(65, 70, 60, 65, 65, 115)),
    54  => array("name" => "Psyduck",    "types" => array("water"),              "stats" => array(50, 52, 48, 65, 50, 55)),
    55  => array("name" => "Golduck",    "types" => array("water"),              "stats" => array(80, 82, 78, 95, 80, 85)),
    58  => array("name" => "Growlithe",  "types" => array("fire"),               "stats" => array(55, 70, 45, 70, 50, 60)),
    59  => array("name" => "Arcanine",   "types" => array("fire"),               "stats" => array(90, 110, 80, 100, 80, 95)),
    63  => array("name" => "Abra",       "types" => array("psychic"),            "stats" => array(25, 20, 15, 105, 55, 90)),
    64  => array("name" => "Kadabra",    "types" => array("psychic"),            "stats" => array(40, 35, 30, 120, 70, 105)),
    65  => array("name" => "Alakazam",   "types" => array("psychic"),            "stats" => array(55, 50, 45, 135, 95, 120)),
    66  => array("name" => "Machop",     "types" => array("fighting"),           "stats" => array(70, 80, 50, 35, 35, 35)),
    67  => array("name" => "Machoke",    "types" => array("fighting"),           "stats" => array(80, 100, 70, 50, 60, 45)),
    68  => array("name" => "Machamp",    "types" => array("fighting"),           "stats" => array(90, 130, 80, 65, 85, 55)),
    74  => array("name" => "Geodude",    "types" => array("rock", "ground"),     "stats" => array(40, 80, 100, 30, 30, 20)),
    75  => array("name" => "Graveler",   "types" => array("rock", "ground"),     "stats" => array(55, 95, 115, 45, 45, 35)),
    76  => array("name" => "Golem",      "types" => array("rock", "ground"),     "stats" => array(80, 120, 130, 55, 65, 45)),
    92  => array("name" => "Gastly",     "types" => array("ghost", "poison"),    "stats" => array(30, 35, 30, 100, 35, 80)),
    93  => array("name" => "Haunter",    "types" => array("ghost", "poison"),    "stats" => array(45, 50, 45, 115, 55, 95)),
    94  => array("name" => "Gengar",     "types" => array("ghost", "poison"),    "stats" => array(60, 65, 60, 130, 75, 110)),
    129 => array("name" => "Magikarp",   "types" => array("water"),              "stats" => array(20, 10, 55, 15, 20, 80)),
    130 => array("name" => "Gyarados",   "types" => array("water", "flying"),    "stats" => array(95, 125, 79, 60, 100, 81)),
    133 => array("name" => "Eevee",      "types" => array("normal"),             "stats" => array(55, 55, 50, 45, 65, 55)),
    134 => array("name" => "Vaporeon",   "types" => array("water"),              "stats" => array(130, 65, 60, 110, 95, 65)),
    135 => array("name" => "Jolteon",    "types" => array("electric"),           "stats" => array(65, 65, 60, 110, 95, 130)),
    136 => array("name" => "Flareon",    "types" => array("fire"),               "stats" => array(65, 130, 60, 95, 110, 65)),
    143 => array("name" => "Snorlax",    "types" => array("normal"),             "stats" => array(160, 110, 65, 65, 110, 30)),
    147 => array("name" => "Dratini",    "types" => array("dragon"),             "stats" => array(41, 64, 45, 50, 50, 50)),
    148 => array("name" => "Dragonair",  "types" => array("dragon"),             "stats" => array(61, 84, 65, 70, 70, 70)),
    149 => array("name" => "Dragonite",  "types" => array("dragon", "flying"),   "stats" => array(91, 134, 95, 100, 100, 80)),
    150 => array("name" => "Mewtwo",     "types" => array("psychic"),            "stats" => array(106, 110, 90, 154, 90, 130)),
    151 => array("name" => "Mew",        "types" => array("psychic"),            "stats" => array(100, 100, 100, 100, 100, 100)),
    152 => array("name" => "Chikorita",  "types" => array("grass"),              "stats" => array(45, 49, 65, 49, 65, 45)),
    153 => array("name" => "Bayleef",    "types" => array("grass"),              "stats" => array(60, 62, 80, 63, 80, 60)),
    154 => array("name" => "Meganium",   "types" => array("grass"),              "stats" => array(80, 82, 100, 83, 100, 80)),
    155 => array("name" => "Cyndaquil",  "types" => array("fire"),               "stats" => array(39, 52, 43, 60, 50, 65)),
    156 => array("name" => "Quilava",    "types" => array("fire"),               "stats" => array(58, 64, 58, 80, 65, 80)),
    157 => array("name" => "Typhlosion", "types" => array("fire"),               "stats" => array(78, 84, 78, 109, 85, 100)),
    158 => array("name" => "Totodile",   "types" => array("water"),              "stats" => array(50, 65, 64, 44, 48, 43)),
    159 => array("name" => "Croconaw",   "types" => array("water"),              "stats" => array(65, 80, 80, 59, 63, 58)),
    160 => array("name" => "Feraligatr", "types" => array("water"),              "stats" => array(85, 105, 100, 79, 83, 78)),
    196 => array("name" => "Espeon",     "types" => array("psychic"),            "stats" => array(65, 65, 60, 130, 95, 110)),
    197 => array("name" => "Umbreon",    "types" => array("dark"),               "stats" => array(95, 65, 110, 60, 130, 65)),
    246 => array("name" => "Larvitar",   "types" => array("rock", "ground"),     "stats" => array(50, 64, 50, 45, 50, 41)),
    247 => array("name" => "Pupitar",    "types" => array("rock", "ground"),     "stats" => array(70, 84, 70, 65, 70, 51)),
    248 => array("name" => "Tyranitar",  "types" => array("rock", "dark"),       "stats" => array(100, 134, 110, 95, 100, 61)),
    384 => array("name" => "Rayquaza",   "types" => array("dragon", "flying"),   "stats" => array(105, 150, 90, 150, 90, 95)),
    446 => array("name" => "Munchlax",   "types" => array("normal"),             "stats" => array(135, 85, 40, 40, 85, 5)),
    447 => array("name" => "Riolu",      "types" => array("fighting"),           "stats" => array(40, 70, 40, 35, 40, 60)),
    448 => array("name" => "Lucario",    "types" => array("fighting", "steel"),  "stats" => array(70, 110, 70, 115, 70, 90)),
    470 => array("name" => "Leafeon",    "types" => array("grass"),              "stats" => array(65, 110, 130, 60, 65, 95)),
    471 => array("name" => "Glaceon",    "types" => array("ice"),                "stats" => array(65, 60, 110, 130, 95, 65)),
    700 => array("name" => "Sylveon",    "types" => array("fairy"),              "stats" => array(95, 65, 65, 110, 130, 60))
);

// Put the Pokémon in order of their Pokédex number.
ksort($pokemonList);


// -----------------------------------------------------
// 4. EVOLUTION CHAINS
// "stages" are read from LEFT to RIGHT.
// Each stage is a list of Pokémon numbers.
// Example: array(array(1), array(2), array(3)) means 1 → 2 → 3
// A stage with many numbers means the Pokémon can evolve
// into many different forms (like Eevee).
// -----------------------------------------------------
$evolutionChains = array(
    array("name" => "Bulbasaur Family",  "stages" => array(array(1), array(2), array(3)),     "note" => "Bulbasaur evolves at level 16, then Ivysaur evolves at level 32."),
    array("name" => "Charmander Family", "stages" => array(array(4), array(5), array(6)),     "note" => "Charmander evolves at level 16, then Charmeleon evolves at level 36."),
    array("name" => "Squirtle Family",   "stages" => array(array(7), array(8), array(9)),     "note" => "Squirtle evolves at level 16, then Wartortle evolves at level 36."),
    array("name" => "Caterpie Family",   "stages" => array(array(10), array(11), array(12)),  "note" => "Caterpie evolves at level 7, then Metapod evolves at level 10."),
    array("name" => "Pikachu Family",    "stages" => array(array(25), array(26)),             "note" => "Pikachu evolves into Raichu when exposed to a Thunder Stone."),
    array("name" => "Vulpix Family",     "stages" => array(array(37), array(38)),             "note" => "Vulpix evolves into Ninetales when exposed to a Fire Stone."),
    array("name" => "Jigglypuff Family", "stages" => array(array(39), array(40)),             "note" => "Jigglypuff evolves into Wigglytuff when exposed to a Moon Stone."),
    array("name" => "Meowth Family",     "stages" => array(array(52), array(53)),             "note" => "Meowth evolves into Persian at level 28."),
    array("name" => "Psyduck Family",    "stages" => array(array(54), array(55)),             "note" => "Psyduck evolves into Golduck at level 33."),
    array("name" => "Growlithe Family",  "stages" => array(array(58), array(59)),             "note" => "Growlithe evolves into Arcanine when exposed to a Fire Stone."),
    array("name" => "Abra Family",       "stages" => array(array(63), array(64), array(65)),  "note" => "Abra evolves at level 16. Kadabra evolves into Alakazam when traded."),
    array("name" => "Machop Family",     "stages" => array(array(66), array(67), array(68)),  "note" => "Machop evolves at level 28. Machoke evolves into Machamp when traded."),
    array("name" => "Geodude Family",    "stages" => array(array(74), array(75), array(76)),  "note" => "Geodude evolves at level 25. Graveler evolves into Golem when traded."),
    array("name" => "Gastly Family",     "stages" => array(array(92), array(93), array(94)),  "note" => "Gastly evolves at level 25. Haunter evolves into Gengar when traded."),
    array("name" => "Magikarp Family",   "stages" => array(array(129), array(130)),           "note" => "Magikarp evolves into Gyarados at level 20."),
    array("name" => "Eevee Family",      "stages" => array(array(133), array(134, 135, 136, 196, 197, 470, 471, 700)), "note" => "Eevee can become many different Pokémon. Stones, friendship, time of day, and special places decide which one."),
    array("name" => "Snorlax Family",    "stages" => array(array(446), array(143)),           "note" => "Munchlax evolves into Snorlax when it is very friendly with its trainer."),
    array("name" => "Dratini Family",    "stages" => array(array(147), array(148), array(149)), "note" => "Dratini evolves at level 30. Dragonair evolves at level 55."),
    array("name" => "Mewtwo",            "stages" => array(array(150)),                       "note" => "Mewtwo is a Legendary Pokémon. It does not evolve."),
    array("name" => "Mew",               "stages" => array(array(151)),                       "note" => "Mew is a Mythical Pokémon. It does not evolve."),
    array("name" => "Chikorita Family",  "stages" => array(array(152), array(153), array(154)), "note" => "Chikorita evolves at level 16. Bayleef evolves at level 32."),
    array("name" => "Cyndaquil Family",  "stages" => array(array(155), array(156), array(157)), "note" => "Cyndaquil evolves at level 14. Quilava evolves at level 36."),
    array("name" => "Totodile Family",   "stages" => array(array(158), array(159), array(160)), "note" => "Totodile evolves at level 18. Croconaw evolves at level 30."),
    array("name" => "Larvitar Family",   "stages" => array(array(246), array(247), array(248)), "note" => "Larvitar evolves at level 30. Pupitar evolves at level 55."),
    array("name" => "Rayquaza",          "stages" => array(array(384)),                       "note" => "Rayquaza is a Legendary Pokémon. It does not evolve."),
    array("name" => "Riolu Family",      "stages" => array(array(447), array(448)),           "note" => "Riolu evolves into Lucario when it is very friendly with its trainer during the day.")
);


// -----------------------------------------------------
// 5. REGIONS
// The map images come from your original project.
// The key (kanto, johto...) is used in the web address.
// -----------------------------------------------------
$regions = array(
    "kanto" => array(
        "name" => "Kanto",
        "image" => "../Images/kanto region.jpg",
        "short" => "Where the adventure first began.",
        "games" => "Red, Green, Blue, Yellow, FireRed, LeafGreen, Let's Go Pikachu and Let's Go Eevee",
        "basedOn" => "The Kantō region of Japan",
        "starters" => "Bulbasaur, Charmander, Squirtle",
        "description" => "Kanto is a region with big cities, forests, caves, and the sea. Trainers start in Pallet Town, travel to eight Gyms, and then challenge the Elite Four at the Indigo Plateau.",
        "history" => "Kanto is the very first Pokémon region. It appeared in the original Japanese games, Pokémon Red and Green, in 1996. In the story, the villainous Team Rocket tries to use Pokémon for crime, and a young trainer stops them. Kanto has been visited again in many games, including Gold and Silver, the FireRed and LeafGreen remakes in 2004, and Let's Go Pikachu and Let's Go Eevee in 2018."
    ),
    "johto" => array(
        "name" => "Johto",
        "image" => "../Images/johto region.jpg",
        "short" => "A region of old traditions, right next to Kanto.",
        "games" => "Gold, Silver, Crystal, HeartGold and SoulSilver",
        "basedOn" => "The Kansai region of Japan",
        "starters" => "Chikorita, Cyndaquil, Totodile",
        "description" => "Johto is a region full of old towers, legends, and traditions. It is connected to Kanto, so trainers can travel between both regions in the same adventure.",
        "history" => "Johto first appeared in Pokémon Gold and Silver, released in Japan in 1999. These games introduced 100 new Pokémon, the Dark and Steel types, breeding, and a day and night system. Players could also travel back to Kanto after finishing Johto. The region was remade in 2009 as Pokémon HeartGold and SoulSilver."
    ),
    "hoenn" => array(
        "name" => "Hoenn",
        "image" => "../Images/Hoenn Map.jpg",
        "short" => "A tropical land of islands, seas, and weather.",
        "games" => "Ruby, Sapphire, Emerald, Omega Ruby and Alpha Sapphire",
        "basedOn" => "The island of Kyushu in Japan",
        "starters" => "Treecko, Torchic, Mudkip",
        "description" => "Hoenn has a warm climate, lots of water, and many islands. Weather changes such as rain and strong sunlight play a big part in the region and in its battles.",
        "history" => "Hoenn was introduced in Pokémon Ruby and Sapphire, released in Japan in 2002. In the story, Team Magma and Team Aqua fight over the legendary Pokémon Groudon and Kyogre, and Rayquaza must calm them down. These games introduced Abilities and Double Battles. The region was remade in 2014 as Omega Ruby and Alpha Sapphire."
    ),
    "unova" => array(
        "name" => "Unova",
        "image" => "../Images/unoya region.jpg",
        "short" => "A big modern region, far from the others.",
        "games" => "Black, White, Black 2 and White 2",
        "basedOn" => "The New York City area in the United States",
        "starters" => "Snivy, Tepig, Oshawott",
        "description" => "Unova is a large region with tall skyscrapers, long bridges, and busy cities. It is far away from the earlier regions, so most of the Pokémon found here are completely new to players.",
        "history" => "Unova first appeared in Pokémon Black and White, released in Japan in 2010. In those games, you could only catch new Pokémon until the story was finished, which made the region feel fresh. The story is about Team Plasma and the legendary dragons Reshiram and Zekrom. Black 2 and White 2 followed in 2012 as direct sequels, which was rare for the series."
    ),
    "kalos" => array(
        "name" => "Kalos",
        "image" => "../Images/Kalos Region Map.jpg",
        "short" => "A beautiful region of art, fashion, and Mega Evolution.",
        "games" => "X and Y",
        "basedOn" => "France",
        "starters" => "Chespin, Fennekin, Froakie",
        "description" => "Kalos is known for its beauty, with castles, gardens, and the famous Lumiose City in the middle. It is a place where Pokémon, art, and fashion come together.",
        "history" => "Kalos appeared in Pokémon X and Y, released worldwide in 2013. These were the first main games in full 3D. They introduced the Fairy type and Mega Evolution, a temporary power-up for some Pokémon during battle. The story is about Team Flare and an ancient weapon from the past."
    ),
    "alola" => array(
        "name" => "Alola",
        "image" => "../Images/ALOLA Map.jpg",
        "short" => "A sunny group of islands with its own special rules.",
        "games" => "Sun, Moon, Ultra Sun and Ultra Moon",
        "basedOn" => "Hawaii",
        "starters" => "Rowlet, Litten, Popplio",
        "description" => "Alola is a chain of tropical islands. Instead of Gym battles, young trainers take on Island Trials and fight powerful Totem Pokémon. Some Pokémon here also have special Alolan forms.",
        "history" => "Alola was introduced in Pokémon Sun and Moon, released worldwide in 2016. The games brought Z-Moves, Alolan forms of older Pokémon, and a new way of traveling across the islands called the Island Challenge. The story includes Team Skull and the mysterious Ultra Beasts. Ultra Sun and Ultra Moon followed in 2017."
    ),
    "galar" => array(
        "name" => "Galar",
        "image" => "../Images/Galar Map.jpg",
        "short" => "A region where Pokémon battles are a huge sport.",
        "games" => "Sword and Shield",
        "basedOn" => "Great Britain",
        "starters" => "Grookey, Scorbunny, Sobble",
        "description" => "Galar has green countryside, old towns, and big stadiums filled with cheering fans. Gym battles are treated like a national sport, and Dynamax makes Pokémon grow giant for a short time.",
        "history" => "Galar first appeared in Pokémon Sword and Shield, released worldwide in 2019 on the Nintendo Switch. These games introduced Dynamax and Gigantamax, as well as the open Wild Area where players can roam freely. Galarian forms of older Pokémon also appeared here. The story is about a trainer who wants to become Champion and who learns about an ancient danger in the region."
    ),
    "hisui" => array(
        "name" => "Hisui",
        "image" => "../Images/Hisui region.jpg",
        "short" => "The Sinnoh region as it was long ago.",
        "games" => "Pokémon Legends: Arceus",
        "basedOn" => "Hokkaido, Japan, in the past",
        "starters" => "Rowlet, Cyndaquil, Oshawott",
        "description" => "Hisui is the old name of the Sinnoh region, from a time long before modern cities existed. It is wild and untamed, and people are only beginning to learn how to live alongside Pokémon.",
        "history" => "Hisui appeared in Pokémon Legends: Arceus, released in 2022. It is set in the distant past of the Sinnoh region, when the Pokédex had not been completed yet. The player joins the Galaxy Expedition Team and builds the very first Pokédex while exploring open areas. Hisuian forms of some Pokémon appear here, and some of them later became the Pokémon we see in Sinnoh today."
    )
);


// -----------------------------------------------------
// 6. QUIZ QUESTION BANK
// Every time the quiz page is opened, 10 DIFFERENT random
// questions are chosen from this list.
// Each question has: the question, 4 choices, and the answer.
// The answer must be exactly the same as one of the choices.
// You can add more questions by copying one line!
// -----------------------------------------------------
$quizBank = array(
    array("question" => "What type is Pikachu?", "choices" => array("Electric", "Fire", "Water", "Grass"), "answer" => "Electric"),
    array("question" => "Which region was the very first one in the games?", "choices" => array("Kanto", "Johto", "Hoenn", "Kalos"), "answer" => "Kanto"),
    array("question" => "What does Charmander evolve into first?", "choices" => array("Charmeleon", "Charizard", "Blastoise", "Flareon"), "answer" => "Charmeleon"),
    array("question" => "Which Pokémon can evolve into many different forms?", "choices" => array("Eevee", "Snorlax", "Psyduck", "Machop"), "answer" => "Eevee"),
    array("question" => "What type is Bulbasaur?", "choices" => array("Grass / Poison", "Water", "Fire", "Bug / Flying"), "answer" => "Grass / Poison"),
    array("question" => "Which Pokémon is number 150 in the Pokédex?", "choices" => array("Mewtwo", "Mew", "Rayquaza", "Lucario"), "answer" => "Mewtwo"),
    array("question" => "What does Magikarp evolve into?", "choices" => array("Gyarados", "Dragonite", "Vaporeon", "Golduck"), "answer" => "Gyarados"),
    array("question" => "Which item evolves Pikachu into Raichu?", "choices" => array("Thunder Stone", "Fire Stone", "Moon Stone", "Water Stone"), "answer" => "Thunder Stone"),
    array("question" => "What type is Gengar?", "choices" => array("Ghost / Poison", "Dark", "Psychic", "Ghost / Fairy"), "answer" => "Ghost / Poison"),
    array("question" => "Which Pokémon is the Mythical Pokémon with Pokédex number 151?", "choices" => array("Mew", "Mewtwo", "Snorlax", "Eevee"), "answer" => "Mew"),
    array("question" => "What type is Rayquaza?", "choices" => array("Dragon / Flying", "Dragon", "Flying", "Dragon / Fire"), "answer" => "Dragon / Flying"),
    array("question" => "Which Pokémon evolves into Lucario?", "choices" => array("Riolu", "Machop", "Abra", "Larvitar"), "answer" => "Riolu"),
    array("question" => "Which type is super effective against Water-type Pokémon?", "choices" => array("Electric", "Fire", "Normal", "Ground"), "answer" => "Electric"),
    array("question" => "Fire-type Pokémon take extra damage from which type?", "choices" => array("Water", "Grass", "Bug", "Steel"), "answer" => "Water"),
    array("question" => "Which Pokémon is famous for sleeping a lot and blocking roads?", "choices" => array("Snorlax", "Pikachu", "Meowth", "Golduck"), "answer" => "Snorlax"),
    array("question" => "Which Kanto starter Pokémon is a Water type?", "choices" => array("Squirtle", "Bulbasaur", "Charmander", "Pikachu"), "answer" => "Squirtle"),
    array("question" => "Which region do Chikorita, Cyndaquil, and Totodile come from?", "choices" => array("Johto", "Kanto", "Hoenn", "Kalos"), "answer" => "Johto"),
    array("question" => "Which Pokémon evolves into Dragonite?", "choices" => array("Dragonair", "Dratini", "Gyarados", "Charizard"), "answer" => "Dragonair"),
    array("question" => "What type is Lucario?", "choices" => array("Fighting / Steel", "Fighting", "Steel", "Dark / Steel"), "answer" => "Fighting / Steel"),
    array("question" => "Which Psychic-type Pokémon was created from Mew's DNA?", "choices" => array("Mewtwo", "Alakazam", "Espeon", "Abra"), "answer" => "Mewtwo"),
    array("question" => "Which of these Pokémon has the highest Speed stat on this website?", "choices" => array("Alakazam", "Pikachu", "Snorlax", "Machamp"), "answer" => "Alakazam"),
    array("question" => "Which of these Pokémon is a pure Fairy type?", "choices" => array("Sylveon", "Umbreon", "Espeon", "Leafeon"), "answer" => "Sylveon"),
    array("question" => "Which Eevee evolution is a Dark type?", "choices" => array("Umbreon", "Espeon", "Flareon", "Vaporeon"), "answer" => "Umbreon"),
    array("question" => "Which Pokémon does Tyranitar evolve from?", "choices" => array("Pupitar", "Larvitar", "Golem", "Graveler"), "answer" => "Pupitar"),
    array("question" => "Which region is based on Hawaii?", "choices" => array("Alola", "Kalos", "Galar", "Unova"), "answer" => "Alola"),
    array("question" => "Which region is based on Great Britain?", "choices" => array("Galar", "Kalos", "Hoenn", "Alola"), "answer" => "Galar"),
    array("question" => "Which region is based on France?", "choices" => array("Kalos", "Galar", "Unova", "Johto"), "answer" => "Kalos"),
    array("question" => "Which region is based on the New York City area?", "choices" => array("Unova", "Kanto", "Alola", "Hoenn"), "answer" => "Unova"),
    array("question" => "Hisui is the ancient name of which region?", "choices" => array("Sinnoh", "Kanto", "Johto", "Hoenn"), "answer" => "Sinnoh"),
    array("question" => "How many Pokémon types are there?", "choices" => array("18", "12", "15", "20"), "answer" => "18"),
    array("question" => "What type is Charizard?", "choices" => array("Fire / Flying", "Fire / Dragon", "Fire", "Dragon / Flying"), "answer" => "Fire / Flying"),
    array("question" => "Which Pokémon does Vulpix evolve into?", "choices" => array("Ninetales", "Arcanine", "Flareon", "Persian"), "answer" => "Ninetales"),
    array("question" => "Which Pokémon is number 1 in the Pokédex?", "choices" => array("Bulbasaur", "Pikachu", "Mew", "Charmander"), "answer" => "Bulbasaur"),
    array("question" => "Which Pokémon evolves into Butterfree?", "choices" => array("Metapod", "Caterpie", "Pikachu", "Gastly"), "answer" => "Metapod"),
    array("question" => "What is the final evolution of Totodile?", "choices" => array("Feraligatr", "Croconaw", "Blastoise", "Golduck"), "answer" => "Feraligatr"),
    array("question" => "Which Johto starter is a Fire type?", "choices" => array("Cyndaquil", "Chikorita", "Totodile", "Larvitar"), "answer" => "Cyndaquil"),
    array("question" => "Which type has no effect from Normal and Fighting moves?", "choices" => array("Ghost", "Dark", "Psychic", "Steel"), "answer" => "Ghost"),
    array("question" => "What do trainers throw to catch wild Pokémon?", "choices" => array("Poké Ball", "Potion", "Pokédex", "Bicycle"), "answer" => "Poké Ball"),
    array("question" => "Which Eevee evolution is an Electric type?", "choices" => array("Jolteon", "Vaporeon", "Flareon", "Glaceon"), "answer" => "Jolteon"),
    array("question" => "Which Pokémon evolves into Alakazam?", "choices" => array("Kadabra", "Abra", "Haunter", "Machoke"), "answer" => "Kadabra"),
    array("question" => "Which Pokémon evolves into Graveler?", "choices" => array("Geodude", "Golem", "Machop", "Larvitar"), "answer" => "Geodude"),
    array("question" => "Which of these Pokémon is a Ghost type?", "choices" => array("Gastly", "Abra", "Meowth", "Machop"), "answer" => "Gastly"),
    array("question" => "Which new type was introduced together with Mega Evolution in Kalos?", "choices" => array("Fairy", "Dark", "Steel", "Ice"), "answer" => "Fairy"),
    array("question" => "Which Pokémon is the partner of Ash Ketchum in the anime?", "choices" => array("Pikachu", "Eevee", "Squirtle", "Meowth"), "answer" => "Pikachu"),
    array("question" => "Which Eevee evolution is an Ice type?", "choices" => array("Glaceon", "Leafeon", "Vaporeon", "Umbreon"), "answer" => "Glaceon"),
    array("question" => "Which region has Gyms held inside big stadiums with cheering fans?", "choices" => array("Galar", "Hisui", "Kanto", "Hoenn"), "answer" => "Galar")
);
?>
