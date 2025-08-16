<?php
// palindrome.php

// Function that checks if a string is a palindrome
function isPalindrome($text) {
    // Clean the string: remove spaces and convert to lowercase
    $text = strtolower(str_replace(' ', '', $text));

    // Compare the string with its reverse
    return $text === strrev($text);
}
?>
