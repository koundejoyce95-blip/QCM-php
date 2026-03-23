<?php
require_once 'modeles/questions.php';

if (!file_exists(getQuestionListForGameFilePath())) {
    $all = getAllQuestionsFromFile();
    $selection = extractQuestionListForGame($all);
    saveQuestionListForGame($selection);
}

$questions = getQuestionListForGame();
$index = isset($_GET['index']) ? (int)$_GET['index'] : 0;

if ($index >= getQuestionNumberLimit()) {
    header('Location: score.php');
    exit;
}

$current = getCurrentQuestion($index, $questions);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>QCM - Question <?php echo ($index + 1); ?></title>
</head>
<body>
    <h1>Question <?php echo ($index + 1); ?></h1>
    <p><?php echo $current['question']; ?></p>

    <form action="answers.php" method="POST">
        <input type="hidden" name="index" value="<?php echo $index; ?>">
        
        <label><input type="radio" name="answer" value="A" required> <?php echo $current['A']; ?></label><br>
        <label><input type="radio" name="answer" value="B"> <?php echo $current['B']; ?></label><br>
        <label><input type="radio" name="answer" value="C"> <?php echo $current['C']; ?></label><br>
        <label><input type="radio" name="answer" value="D"> <?php echo $current['D']; ?></label><br>

        <br>
        <button type="submit">Valider</button>
    </form>
</body>
</html>