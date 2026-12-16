<?php

namespace App;

class Vector
{
    public float $x;
    public float $y;

    public function __construct(float $x, float $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    public function length(): float
    {
        return sqrt($this->x * $this->x + $this->y * $this->y);
    }

    public function isZero(): bool
    {
        return $this->x == 0 && $this->y == 0;
    }

    public function isPerpendicularTo(Vector $other): bool
    {
        // У перпендикулярных векторов скалярное произведение равно нулю.
        $scalar = $this->x * $other->x + $this->y * $other->y;

        return abs($scalar) < 1e-9;
    }

    public function __toString(): string
    {
        return sprintf("Vector(%.2f, %.2f)", $this->x, $this->y);
    }
}
