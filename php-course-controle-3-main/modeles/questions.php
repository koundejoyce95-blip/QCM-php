<?php

function getQuestionFilePath(): string {
    return 'data/questions.json';
}

function getQuestionNumberLimit(): int {
    return 5;
}

function getAllQuestionsFromFile(): array {
    $json = file_get_contents(getQuestionFilePath());
    return json_decode($json, true);
}

function extractQuestionListForGame(array $questions): array {
    shuffle($questions);
    return array_slice($questions, 0, getQuestionNumberLimit());
}

function getQuestionListForGameFilePath(): string {
    return 'game/questions.json';
}

function saveQuestionListForGame(array $questionList): void {
    $json = json_encode($questionList);
    file_put_contents(getQuestionListForGameFilePath(), $json);
}

function getQuestionListForGame(): array {
    $json = file_get_contents(getQuestionListForGameFilePath());
    return json_decode($json, true);
}

function getCurrentQuestion(int $index, array $questionList): array {
    return $questionList[$index];
}

function getNextQuestionIndex(int $currentIndex): int {
    return $currentIndex + 1;
}

?>