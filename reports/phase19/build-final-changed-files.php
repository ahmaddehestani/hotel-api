<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
chdir($root);

$baseline = '047edd0c26d063273dc60468193e4bbc790df2ac';

/** @return list<array{path:string,type:string,added:int,deleted:int}> */
function collectGitChanges(string $baseline): array
{
  $out = [];
  $numstat = shell_exec('git diff --numstat '.$baseline.' 2>NUL') ?: '';
  foreach (explode("\n", trim($numstat)) as $line) {
    if ($line === '' || ! preg_match('/^(\d+|-)\t(\d+|-)\t(.+)$/', $line, $m)) {
      continue;
    }
    $out[] = [
      'path' => $m[3],
      'type' => 'Modified',
      'added' => $m[1] === '-' ? 0 : (int) $m[1],
      'deleted' => $m[2] === '-' ? 0 : (int) $m[2],
    ];
  }

  $nameStatus = shell_exec('git diff --name-status '.$baseline.' 2>NUL') ?: '';
  foreach (explode("\n", trim($nameStatus)) as $line) {
    if ($line === '' || ! preg_match('/^([ADM])\t(.+)$/', $line, $m)) {
      continue;
    }
    $path = $m[2];
    $type = match ($m[1]) {
      'A' => 'Added',
      'D' => 'Deleted',
      'M' => 'Modified',
      default => 'Modified',
    };
    foreach ($out as &$row) {
      if ($row['path'] === $path) {
        $row['type'] = $type;
      }
    }
    unset($row);
    if ($type === 'Deleted' && ! array_filter($out, fn ($r) => $r['path'] === $path)) {
      $out[] = ['path' => $path, 'type' => 'Deleted', 'added' => 0, 'deleted' => 0];
    }
  }

  $untracked = shell_exec('git ls-files --others --exclude-standard 2>NUL') ?: '';
  foreach (explode("\n", trim($untracked)) as $path) {
    if ($path === '') {
      continue;
    }
    if (str_contains($path, 'vendor/') || str_contains($path, 'node_modules/')) {
      continue;
    }
    $out[] = ['path' => $path, 'type' => 'Added', 'added' => 0, 'deleted' => 0];
  }

  usort($out, fn ($a, $b) => strcmp($a['path'], $b['path']));

  return $out;
}

function guessModule(string $path): string
{
  if (str_starts_with($path, 'app/Http/Controllers/Sitemap')) {
    return 'Sitemap';
  }
  if (str_contains($path, 'OpenApi') || str_contains($path, 'api-docs')) {
    return 'Swagger';
  }
  if (str_contains($path, 'Pricing') || str_contains($path, 'daily_pric')) {
    return 'Pricing';
  }
  if (str_contains($path, 'Attraction')) {
    return 'Attractions';
  }
  if (str_contains($path, 'Article')) {
    return 'Articles';
  }
  if (str_contains($path, 'Landing')) {
    return 'Landings';
  }
  if (str_contains($path, 'Gallery') || str_contains($path, 'Media')) {
    return 'Gallery/Media';
  }
  if (str_contains($path, 'Hotel')) {
    return 'Hotels';
  }
  if (str_starts_with($path, 'database/migrations')) {
    return 'Database';
  }
  if (str_starts_with($path, 'tests/')) {
    return 'Tests';
  }
  if (str_starts_with($path, 'reports/')) {
    return 'Reports';
  }
  if (str_starts_with($path, 'docs/')) {
    return 'Documentation';
  }

  return 'Core/Other';
}

function includeInCommit(string $path): string
{
  if (str_contains($path, '.env') && ! str_ends_with($path, '.env.example')) {
    return 'NO';
  }
  if (str_contains($path, 'reports/phase19/task-c/') && str_ends_with($path, '.php') && str_contains($path, 'fix-')) {
    return 'OPTIONAL';
  }

  return 'YES';
}

$rows = collectGitChanges($baseline);

foreach ($rows as &$row) {
  if ($row['type'] === 'Added' && $row['added'] === 0 && is_file($row['path'])) {
    $lines = count(file($row['path']) ?: []);
    $row['added'] = $lines;
  }
  $row['module'] = guessModule($row['path']);
  $row['reason'] = 'Phase 19 audit remediation — see FINAL-FILE-CHANGE-REPORT.md';
  $row['task'] = 'Phase19';
  $row['api_impact'] = str_starts_with($path = $row['path'], 'routes/') || str_contains($path, 'Http/Controllers') ? 'Review' : 'None';
  $row['db_impact'] = str_starts_with($path, 'database/') ? 'Yes' : 'None';
  $row['security_impact'] = str_contains($path, 'Gallery') || str_contains($path, 'cors') || str_contains($path, 'Security') ? 'Review' : 'None';
  $row['breaking'] = 'Unknown';
  $row['test_evidence'] = str_starts_with($path, 'tests/') ? 'PHPUnit' : 'Suite';
  $row['risk'] = $row['type'] === 'Deleted' ? 'Medium' : 'Low';
  $row['include'] = includeInCommit($path);
}
unset($row);

$csvPath = __DIR__.'/final-changed-files.csv';
$jsonPath = __DIR__.'/final-changed-files.json';

$fp = fopen($csvPath, 'w');
fputcsv($fp, ['File Path', 'Change Type', 'Added Lines', 'Deleted Lines', 'Module', 'Change Reason', 'Related Task', 'API Impact', 'Database Impact', 'Security Impact', 'Breaking Change', 'Test Evidence', 'Risk', 'Include In Commit']);
foreach ($rows as $r) {
  fputcsv($fp, [$r['path'], $r['type'], $r['added'], $r['deleted'], $r['module'], $r['reason'], $r['task'], $r['api_impact'], $r['db_impact'], $r['security_impact'], $r['breaking'], $r['test_evidence'], $r['risk'], $r['include']]);
}
fclose($fp);

file_put_contents($jsonPath, json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

$stat = shell_exec('git diff --stat '.$baseline.' 2>NUL') ?: '';
file_put_contents(__DIR__.'/final-git-diff-stat.txt', $stat);

echo 'files: '.count($rows).PHP_EOL;
echo 'csv: '.$csvPath.PHP_EOL;