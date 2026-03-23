<?php

require_once __DIR__ . '/modeles/answers.php';
require_once __DIR__ . '/modeles/questions.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// On récupère l'index et la réponse envoyés par le formulaire
$currentQuestionIndex = (int)$_POST['index'];
$userSelectedAnswer = $_POST['answer'];

// On récupère la liste des questions pour retrouver la question actuelle
$questions = getQuestionListForGame();
$question = getCurrentQuestion($currentQuestionIndex, $questions);

// On enregistre la réponse dans le fichier game/answers.json
updateAnswerFileForGame($userSelectedAnswer, $question);

// On calcule l'index de la prochaine question
$nextQuestionIndex = (int)$currentQuestionIndex + 1;

// Si on n'a pas encore atteint la limite (5), on continue, sinon on va au score
if($nextQuestionIndex < 5) {
    header('Location: questions.php?index=' . $nextQuestionIndex);
} else {
    header('Location: score.php');
}
exit;
?>