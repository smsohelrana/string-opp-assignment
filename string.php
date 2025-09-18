<?php 


/*Write a PHP program that takes an array of strings as input. Your program should:

1. Count the number of consonants (non-vowel letters) in each string.
2. Convert each string to uppercase.
3. Print the original string, consonant count, and uppercase string.
You must use this array of strings:
$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];
Your Output must look like this:

Original String: Bangladesh, Consonant Count: 7, Uppercase String: BANGLADESH

Original String: Laravel, Consonant Count: 4, Uppercase String: LARAVEL

Original String: PHP, Consonant Count: 3, Uppercase String: PHP

Original String: Assignment, Consonant Count: 7, Uppercase String: ASSIGNMENT */

//Solutions

$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];

foreach ($strings as $string) {
    // consonants 
    $consonant = preg_match_all('/(?![aeiou])[a-z]/i', $string);

    // uppercase
    $upperStr = strtoupper($string);

    // Print result
    echo "Original String: $string, Consonant Count: $consonant, Uppercase String: $upperStr\n";
}
?>
