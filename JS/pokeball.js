// =====================================================
// POKÉ BALL GAME
// 1. The user clicks the Poké Ball.
// 2. A random Pokémon appears as a black shadow.
// 3. The user chooses from 4 names.
// 4. If the answer is right, the full Pokémon is shown.
//
// "pokemonData" is created by index.php. It is a list like:
// [ {id: 1, name: "Bulbasaur"}, {id: 2, name: "Ivysaur"}, ... ]
// =====================================================

// 1. FIND THE HTML ELEMENTS WE NEED
var pokeball = document.getElementById("pokeball");
var ballHint = document.getElementById("ball-hint");
var gamePanel = document.getElementById("game-panel");
var gameImage = document.getElementById("game-image");
var gameQuestion = document.getElementById("game-question");
var gameOptions = document.getElementById("game-options");
var gameMessage = document.getElementById("game-message");
var gameLink = document.getElementById("game-link");
var gameAgain = document.getElementById("game-again");

// 2. THE POKÉMON THE USER MUST GUESS
var correctPokemon = null;
var answered = false;

// Gives a random number from 0 up to (but not including) "max".
function randomNumber(max) {
    return Math.floor(Math.random() * max);
}

// Mixes up the order of a list.
function shuffleList(list) {
    for (var i = list.length - 1; i > 0; i--) {
        var j = randomNumber(i + 1);
        var temp = list[i];
        list[i] = list[j];
        list[j] = temp;
    }
    return list;
}

// 3. START A NEW ROUND
function startRound() {
    answered = false;

    // Pick the correct Pokémon.
    correctPokemon = pokemonData[randomNumber(pokemonData.length)];

    // Make a list of 4 choices: the correct one + 3 different wrong ones.
    var choices = [correctPokemon];
    while (choices.length < 4) {
        var other = pokemonData[randomNumber(pokemonData.length)];
        if (choices.indexOf(other) === -1) {
            choices.push(other);
        }
    }
    shuffleList(choices);

    // Show the Pokémon as a black shadow.
    gameImage.className = "silhouette";
    gameImage.src = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/" + correctPokemon.id + ".png";
    gameImage.alt = "A mystery Pokémon";

    gameQuestion.textContent = "Who's that Pokémon?";
    gameMessage.textContent = "";
    gameMessage.className = "game-message";
    gameLink.hidden = true;

    // Create one button for every choice.
    gameOptions.innerHTML = "";
    for (var i = 0; i < choices.length; i++) {
        var button = document.createElement("button");
        button.type = "button";
        button.className = "option-button";
        button.textContent = choices[i].name;
        button.setAttribute("data-id", choices[i].id);
        button.addEventListener("click", checkAnswer);
        gameOptions.appendChild(button);
    }
}

// 4. CHECK THE ANSWER WHEN A CHOICE IS CLICKED
function checkAnswer(event) {
    if (answered) {
        return;
    }

    var button = event.currentTarget;
    var chosenId = Number(button.getAttribute("data-id"));

    if (chosenId === correctPokemon.id) {
        // RIGHT ANSWER: show the whole Pokémon.
        answered = true;
        button.classList.add("right");
        gameImage.className = "revealed";
        gameImage.alt = correctPokemon.name;
        gameQuestion.textContent = "It's " + correctPokemon.name + "!";
        gameMessage.textContent = "Correct! Great job, Trainer!";
        gameMessage.className = "game-message good";
        gameLink.href = "pokemon.php?id=" + correctPokemon.id;
        gameLink.hidden = false;

        // Stop the other buttons from being clicked.
        var allButtons = gameOptions.querySelectorAll("button");
        for (var i = 0; i < allButtons.length; i++) {
            allButtons[i].disabled = true;
        }
    } else {
        // WRONG ANSWER: turn the button red and let the user try again.
        button.classList.add("wrong");
        button.disabled = true;
        gameMessage.textContent = "Not quite! Try again.";
        gameMessage.className = "game-message bad";
    }
}

// 5. WHEN THE POKÉ BALL IS CLICKED
pokeball.addEventListener("click", function () {
    // Make the ball shake, then open the game after a short moment.
    pokeball.classList.add("shake");
    ballHint.textContent = "A wild Pokémon appeared...";

    setTimeout(function () {
        pokeball.classList.remove("shake");
        ballHint.textContent = "Click the Poké Ball again for a new Pokémon!";
        gamePanel.hidden = false;
        startRound();
    }, 800);
});

// 6. THE "TRY ANOTHER POKÉMON" BUTTON
gameAgain.addEventListener("click", function () {
    startRound();
});
