<?php

function getAnswerFilePathForGame(): string {
    return 'game/answers.json';
}

function resetAnswersFileForGame(): void {
    if (file_exists(getAnswerFilePathForGame())) {
        unlink(getAnswerFilePathForGame());
    }
}

function getAnswersFromFileGame(): array {
    $path = getAnswerFilePathForGame();
    if (!file_exists($path)) {
        return [];
    }
    $jsonContent = file_get_contents($path);
    return json_decode($jsonContent, true);
}

function updateAnswerFileForGame(string $answer, array $question): void {
    $answers = getAnswersFromFileGame();
    
    $answers[] = [
        'question' => $question['question'],
        'userSelectedAnswer' => $answer, // On utilise le nom exact attendu par le prof
        'answer' => $question['answer'], // On utilise 'answer' au lieu de 'correct_answer'
        'A' => $question['A'],
        'B' => $question['B'],
        'C' => $question['C'],
        'D' => $question['D']
    ];
    
    file_put_contents(getAnswerFilePathForGame(), json_encode($answers));
}
    
?>