<?php

function calculateScore(array $answers): int {
    $score = 0;
    
    foreach ($answers as $answer) {
        // On utilise les noms exacts définis dans answers.php
        if ($answer['userSelectedAnswer'] === $answer['answer']) {
            $score++;
        }
    }
    
    return $score;
}

// N'oublie pas d'ajouter la fonction resetGame ici si elle n'y est pas !
function resetGame(): void {
    $files = ['game/questions.json', 'game/answers.json'];
    foreach ($files as $file) {
        if (file_exists($file)) {
            unlink($file);
        }
    }
}

?>