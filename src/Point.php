<?php

namespace App;

class Point
{
    public float $x;
    public float $y;

    public function __construct(float $x, float $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    public function moveX(float $dx): void
    {
        $this->x += $dx;
    }

    public function moveY(float $dy): void
    {
        $this->y += $dy;
    }

    public function moveByVector(Vector $vector): void
    {
        $this->x += $vector->x;
        $this->y += $vector->y;
    }

    public function __toString(): string
    {
        return sprintf("Point(%.2f, %.2f)", $this->x, $this->y);
    }
}
