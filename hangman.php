<?php
/*
 Author: Shivina
 Date: 07.11.2025
 Discription: Hangman a game where you get a word and have to guess it letter by letter.
 */

// Word list
$wordlist = ["Mango", "Dragonfruit", "Passion fruit", "Pineapple", "Strawberry", "Kiwi", "Banana"];


// Function: pick a random word
function zufallsWort($liste) {
    return strtolower($liste[array_rand($liste)]);
}


// Initialize game variables
$word = zufallsWort($wordlist);
$guess = str_repeat("_", strlen($word));
$veruche = 7;
$usedLetters = [];

echo "Wilkommen zum Hangmanspiel! 🪢🧍‍♂️\n";


// Main game loop
while($veruche > 0 && $guess !== $word) {

    // Show current state
    echo "\nWord: " . implode(" ", str_split($guess)) . "\n";
    echo "Used letters: " . implode(", ", $usedLetters) . "\n";
    echo "Remaining attempts: $veruche\n";

    // Read user input
    echo "Please enter your chosen letter: ";
    $eingabe = strtolower(trim(fgets(STDIN)));

    // Validate input (must be one letter a-z or äöüß)
    if (!preg_match("/^[a-zäöüß]$/", $eingabe)) {
        echo "Invalid! Please only enter letters (a-z).\n";
        continue;
    }

    // Check if letter was already used
    if (in_array($eingabe, $usedLetters)) {
        echo "You already used '$eingabe'. Try another letter.\n";
        continue;
    }

    // Add letter to used letters
    $usedLetters[] = $eingabe;

    // Check if letter is in the word
    $correctGuess = false;
    for ($i = 0; $i < strlen($word); $i++) {
        if ($word[$i] === $eingabe) {
            $guess[$i] = $eingabe;
            $correctGuess = true;
        }
    }

    if (!$correctGuess) {
        $veruche--;
        echo "Wrong guess! \n";
    } else {
        echo "Good guess! \n";
    }
}

// Game over
if ($guess === $word) {
    echo "\n Congratulations! You guessed the word: '$word'\n";
} else {
    echo "\n Sorry, the word was '$word'. Try again!\n";
}

echo "Thanks for playing!\n";
