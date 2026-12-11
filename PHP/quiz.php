<?php
// =====================================================
// QUIZ PAGE
// Every time this page is opened, 10 random questions are
// picked from the question bank in data.php, so each quiz
// is different. The questions are remembered in a "session"
// so we can check the answers after the user presses Submit.
// =====================================================
session_start();
include "data.php";

$questionsPerQuiz = 10;
$submitted = false;
$score = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["quiz"])) {

    // ----- CHECKING ANSWERS (the user pressed Submit) -----
    $submitted = true;
    $questions = $_SESSION["quiz"];

    foreach ($questions as $number => $question) {
        $answerName = "answer" . $number;
        if (isset($_POST[$answerName]) && $_POST[$answerName] == $question["answer"]) {
            $score++;
        }
    }

} else {

    // ----- MAKING A NEW QUIZ (the page was just opened) -----
    // array_rand picks random question numbers from the bank.
    $randomKeys = array_rand($quizBank, $questionsPerQuiz);
    shuffle($randomKeys);   // mix up the order of the questions

    $questions = array();
    foreach ($randomKeys as $key) {
        $question = $quizBank[$key];
        shuffle($question["choices"]);   // mix up the order of the choices
        $questions[] = $question;
    }

    // Remember this quiz so we can check it later.
    $_SESSION["quiz"] = $questions;
}

$pageTitle = "PokéWorld - Quiz";
include "header.php";
?>

<section class="section container quiz-page">
    <h1>Pokémon Quiz</h1>
    <p class="intro">Choose one answer for every question, then press Submit. Every new quiz has different questions!</p>

    <?php if ($submitted) { ?>
        <div class="score-box">
            <h2>Your Score: <?php echo $score; ?> / <?php echo count($questions); ?></h2>
            <p>
                <?php
                if ($score == count($questions)) {
                    echo "Perfect score! You are a Pokémon Master!";
                } elseif ($score >= count($questions) / 2) {
                    echo "Great job, Trainer! Keep learning.";
                } else {
                    echo "Good try! Keep exploring and try again.";
                }
                ?>
            </p>
            <a class="yellow-button" href="quiz.php">Take a New Quiz</a>
        </div>
    <?php } ?>

    <form method="POST" action="quiz.php">
        <?php foreach ($questions as $number => $question) { ?>
            <div class="question-box">
                <h3><?php echo ($number + 1) . ". " . htmlspecialchars($question["question"]); ?></h3>

                <?php foreach ($question["choices"] as $choice) { ?>
                    <?php
                    // After submitting, color the correct answer green
                    // and the user's wrong answer red.
                    $optionClass = "answer-option";
                    $checked = "";
                    if ($submitted) {
                        if ($choice == $question["answer"]) {
                            $optionClass .= " correct";
                        } elseif (isset($_POST["answer" . $number]) && $_POST["answer" . $number] == $choice) {
                            $optionClass .= " wrong";
                        }
                        if (isset($_POST["answer" . $number]) && $_POST["answer" . $number] == $choice) {
                            $checked = "checked";
                        }
                    }
                    ?>
                    <label class="<?php echo $optionClass; ?>">
                        <input type="radio" name="answer<?php echo $number; ?>" value="<?php echo htmlspecialchars($choice); ?>" required <?php echo $checked; ?> <?php echo $submitted ? "disabled" : ""; ?>>
                        <?php echo htmlspecialchars($choice); ?>
                    </label>
                <?php } ?>
            </div>
        <?php } ?>

        <?php if (!$submitted) { ?>
            <button type="submit" class="red-button">Submit Answers</button>
            <a href="quiz.php" class="plain-link">New Questions</a>
        <?php } else { ?>
            <a href="quiz.php" class="red-button">Take a New Quiz</a>
        <?php } ?>
        <a href="index.php" class="plain-link">Back to Home</a>
    </form>
</section>

<?php include "footer.php"; ?>
