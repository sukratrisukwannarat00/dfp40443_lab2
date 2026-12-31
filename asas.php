<?php
const LULUS = 50;
$markah = [78, 45, 90];
$pelajar = ['nama' => 'Aisyah', 'aktif' => true];

var_dump('5' == 5);   // true: value only
var_dump('5' === 5);  // false: value and type

echo "<h1>Keputusan {$pelajar['nama']}</h1>";
foreach ($markah as $i => $m) {
    $gred = $m >= LULUS ? 'Lulus' : 'Gagal';
    echo "Ujian " . ($i + 1) . ": $m ($gred) <br>";
}

// Pass-by-value: original stays unchanged
function tambah(int $n, int $bonus = 5): int
{
    return $n + $bonus;
}

// Pass-by-reference (&): original changes
function naikkan(int &$n, int $bonus = 5): void
{
    $n += $bonus;
}

$a = 70;
echo "tambah(): " . tambah($a) . ", a = $a<br>"; // 75, a = 70
naikkan($a);
echo "naikkan(): a = $a<br>"; // a = 75