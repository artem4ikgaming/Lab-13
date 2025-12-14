<?php

namespace LabComposer;

class MathApp
{
    public function sum($a, $b)
    {
        return $a + $b;
    }

    public function factorial($n)
    {
        if ($n < 0) {
            throw new \InvalidArgumentException("Factorial is not defined for negative numbers.");
        }

        if ($n <= 1) {
            return 1;
        }

        return $n * $this->factorial($n - 1);
    }
}
?>