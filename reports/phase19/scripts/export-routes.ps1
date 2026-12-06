$v1 = Join-Path $PSScriptRoot '..\..\..\routes\api\v1.php'
$web = Join-Path $PSScriptRoot '..\..\..\routes\web.php'
$lines = Get-Content $v1, $web
$pattern = "Route::(get|post|put|patch|delete|head)\s*\(\s*['`"]([^'`"]+)['`"]"
$rows = @()
foreach ($line in $lines) {
    if ($line -match $pattern) {
        $method = $Matches[1].ToUpper()
        $uri = $Matches[2]
        $name = ''
        if ($line -match "->name\('([^']+)'\)") { $name = $Matches[1] }
        $access = if ($name -like '*.admin.*' -or $uri -like '/admin/*') { 'admin' } else { 'public' }
        $rows += [pscustomobject]@{ method=$method; uri=$uri; route_name=$name; access=$access }
    }
}
$out = Join-Path $PSScriptRoot '..\api-endpoints.csv'
$rows | Export-Csv -Path $out -NoTypeInformation -Encoding UTF8
Write-Output ("Exported {0} rows" -f $rows.Count)
Import-Csv $out | Group-Object access | Format-Table Name, Count