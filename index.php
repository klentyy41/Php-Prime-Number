<?php
// Saraum, Klent & Alsado, Mark Anthony

declare(strict_types=1);
$a = 123;
$b = 456;
function add(int|float $a, int|float $b): int|float
{
    return $a + $b;
}
function subtract(int|float $a, int|float $b): int|float
{
    return $a - $b;
}
function multiply(int|float $a, int|float $b): int|float
{
    return $a * $b;
}
function divide(int|float $a, int|float $b): int|float|null
{
    if ($b == 0) {
        return null;
    }
    return $a / $b;
}
function oddEven(int|float $n): string
{
    if (!is_int($n) && floor($n) != $n) {
        return "Not a Whole Number";
    }
    $n = (int) $n;
    return $n == 0 ? "Zero" : ($n % 2 == 0 ? "Even" : "Odd");
}
function prime(int|float $n): bool
{
    if (!is_int($n) && floor($n) != $n) {
        return false;
    }
    $n = (int) $n;
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}
$results = [
    "Addition" => add($a, $b),
    "Subtraction" => subtract($a, $b),
    "Multiplication" => multiply($a, $b),
    "Division" => divide($a, $b)
];
foreach ($results as $name => $result) {
    if ($result === null) {
        echo "$name: Cannot divide by zero\n";
        continue;
    }
    echo "$name: $result - " . oddEven($result) . " - "
       . (prime($result) ? "Prime" : "Not Prime") . "\n";
}
?>