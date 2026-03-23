<?php
require_once __DIR__ . '/modeles/answers.php';
require_once __DIR__ . '/modeles/score.php';

$answers = getAnswersFromFileGame();
$score = calculateScore($answers);
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>QCM - score</title>
        <style>
            label.correct {
                color: #008000;
                font-weight: bold;
            }
            .msg-success { color: green; font-weight: bold; }
            .msg-error { color: red; font-weight: bold; }
        </style>
    </head>
    <body>
        <h1>Votre score : <?= $score ?> / 5</h1>
        
        <?php foreach($answers as $answer): ?>
            <div style="margin-bottom: 20px; border-bottom: 1px solid #ccc;">
                <p><strong>Question :</strong> <?= $answer['question'] ?></p>
                <ul>
                    <?php foreach(['A', 'B', 'C', 'D'] as $letter): ?>
                        <li>
                            <input type="radio" disabled <?= $answer['userSelectedAnswer'] === $letter ? 'checked' : '' ?> />
                            <label class="<?= $answer['answer'] === $letter ? 'correct' : '' ?>">
                                <?= $letter ?> : <?= $answer[$letter] ?>
                            </label>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p>
                    <?php if($answer['userSelectedAnswer'] === $answer['answer']): ?>
                        <span class="msg-success">✔ Bonne réponse</span>
                    <?php else: ?>
                        <span class="msg-error">✘ Mauvaise réponse (Vous avez choisi <?= $answer['userSelectedAnswer'] ?>)</span>
                    <?php endif; ?>
                </p>
            </div>
        <?php endforeach; ?>

        <p><a href="index.php">Rejouer une partie</a></p>
    </body>
</html>