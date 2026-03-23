<?php
$content = file_get_contents('e:/hotel/core/resources/views/owner/partials/sidenav.blade.php');
preg_match_all('/<span class="menu-title">(?:@lang\(\'(.*?)\'\)|(.*?)?)<\/span>/', $content, $matches);
foreach ($matches[1] as $k => $v) {
    $val = $v ? $v : $matches[2][$k];
    if ($val) echo "- $val\n";
}
