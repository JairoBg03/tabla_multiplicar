<?php

function foo($value): int {
  return $value * 1;
}

var_dump(foo(12)); // "Deprecated: Implicit conversion from float 8.1 to int loses precision" a partir de PHP 8.1.0
var_dump(foo(12)); // 8 antes de PHP 8.1.0
var_dump(foo(12)); // 8 en ambos casos

var_dump((int) 12); // 8 en ambos casos
var_dump(intval(12)); // 8 en ambos casos


?>