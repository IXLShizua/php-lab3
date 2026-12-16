<?php

namespace App;

class MagicClass
{
    private array $data = [];

    public function __construct()
    {
        echo "__construct вызван\n";
    }

    public function __destruct()
    {
        echo "__destruct вызван\n";
    }

    public function __get(string $name)
    {
        echo "__get вызван для свойства '$name'\n";
        return $this->data[$name] ?? null;
    }

    public function __set(string $name, $value): void
    {
        echo "__set вызван для свойства '$name' = '$value'\n";
        $this->data[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        echo "__isset вызван для свойства '$name'\n";
        return isset($this->data[$name]);
    }

    public function __unset(string $name): void
    {
        echo "__unset вызван для свойства '$name'\n";
        unset($this->data[$name]);
    }

    public function __call(string $name, array $arguments)
    {
        $args = implode(', ', $arguments);
        echo "__call вызван: метод '$name' с аргументами [$args]\n";
    }

    public static function __callStatic(string $name, array $arguments)
    {
        echo "__callStatic вызван: статический метод '$name'\n";
    }

    public function __toString(): string
    {
        echo "__toString вызван\n";
        return "MagicClass";
    }

    public function __invoke($argument)
    {
        echo "__invoke вызван с аргументом '$argument'\n";
    }

    public static function __set_state(array $properties): MagicClass
    {
        echo "__set_state вызван\n";
        $object = new self();
        $object->data = $properties['data'] ?? [];
        return $object;
    }

    public function __clone()
    {
        echo "__clone вызван\n";
    }

    public function __serialize(): array
    {
        echo "__serialize вызван\n";
        return $this->data;
    }

    public function __unserialize(array $data): void
    {
        echo "__unserialize вызван\n";
        $this->data = $data;
    }

    public function __sleep()
    {
        echo "__sleep вызван\n";
        return ['data'];
    }

    public function __wakeup()
    {
        echo "__wakeup вызван\n";
    }

    public function __debugInfo(): array
    {
        echo "__debugInfo вызван\n";
        return $this->data;
    }
}
