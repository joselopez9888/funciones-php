<?php
// fibonacci.php

// Function that generates the first n terms of the Fibonacci sequence
function generateFibonacci($n) {
    $fibonacci = [];

    if ($n <= 0) {
        return $fibonacci;
    }

    $fibonacci[] = 0;

    if ($n > 1) {
        $fibonacci[] = 1;

        for ($i = 2; $i < $n; $i++) {
            $fibonacci[] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
        }
    }

    return $fibonacci;
}
?>
