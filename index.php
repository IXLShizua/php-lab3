<?php

require 'vendor/autoload.php';

use App\MagicClass;
use App\Point;
use App\Vector;

// Без аргумента выполняются оба раздела, с аргументом - один:
// php index.php 1 - магические методы, php index.php 2 - геометрия.
$task = (int) ($argv[1] ?? 0);
$need = static function (int $n) use ($task): bool {
    return $task === 0 || $task === $n;
};

if ($need(1)) {
    echo "=== Магические методы ===\n";

    $magic = new MagicClass();

    $magic->name = 'Студент';
    echo $magic->name . "\n";

    var_dump(isset($magic->name));
    unset($magic->name);
    var_dump(isset($magic->name));

    $magic->someMethod(1, 2);

    MagicClass::someStaticMethod();

    echo "Это объект: $magic\n";

    $magic('аргумент');

    $copy = clone $magic;

    $serialized = serialize($magic);
    echo "Сериализованная строка: $serialized\n";
    unserialize($serialized);

    $magic->__sleep();
    $magic->__wakeup();

    var_dump($magic);

    $exported = var_export($magic, true);
    $restored = eval('return ' . $exported . ';');
}

if ($need(2)) {
    echo "\n=== Геометрия ===\n";

    $t1 = new Point(3, 4);
    echo "T1 = $t1\n";

    $v1 = new Vector(3, 4);
    echo "V1 = $v1\n";

    $v2 = new Vector(0, 0);
    echo "V2 = $v2, нулевой: " . ($v2->isZero() ? 'да' : 'нет') . "\n";

    $v3 = new Vector(-$v1->y, $v1->x);
    echo "V3 = $v3\n";

    echo "Длина V1 = " . $v1->length() . "\n";
    echo "Длина V2 = " . $v2->length() . "\n";
    echo "Длина V3 = " . $v3->length() . "\n";

    echo "V1 и V3 перпендикулярны: "
        . ($v1->isPerpendicularTo($v3) ? 'да' : 'нет') . "\n";

    echo "T1 до переноса: $t1\n";
    $t1->moveByVector($v1);
    echo "T1 после переноса на V1: $t1\n";
}
