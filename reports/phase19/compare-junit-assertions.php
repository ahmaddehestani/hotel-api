<?php

declare(strict_types=1);

function loadCases(string $path): array
{
    $xml = simplexml_load_file($path);
    $out = [];
    foreach ($xml->xpath('//testcase') as $tc) {
        $name = (string) $tc['classname'].'::'.(string) $tc['name'];
        $out[$name] = (int) ($tc['assertions'] ?? 0);
    }

    return $out;
}

$a = loadCases(__DIR__.'/task-c/phpunit-results.xml');
$b = loadCases(__DIR__.'/final-phpunit-sqlite.xml');
$diff = [];
foreach ($a as $name => $count) {
    $bCount = $b[$name] ?? 0;
    if ($bCount !== $count) {
        $diff[] = [$name, $count, $bCount, $bCount - $count];
    }
}
usort($diff, fn ($x, $y) => abs($y[3]) <=> abs($x[3]));
echo "cases with assertion diff: ".count($diff).PHP_EOL;
$totalA = array_sum($a);
$totalB = array_sum($b);
echo "sum task-c: $totalA, sum final: $totalB, delta: ".($totalB - $totalA).PHP_EOL;
foreach (array_slice($diff, 0, 15) as $row) {
    echo implode("\t", $row).PHP_EOL;
}