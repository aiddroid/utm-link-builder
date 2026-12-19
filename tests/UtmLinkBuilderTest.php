<?php
declare(strict_types=1);

// Run with: php tests/UtmLinkBuilderTest.php
require __DIR__ . '/../src/UtmLinkBuilder.php';

use Aiddroid\UtmLinkBuilder\UtmLinkBuilder;

$valid = [];
$valid[] = ['basic', 'https://example.com/', ['utm_source' => 'google', 'utm_medium' => 'cpc'], 'https://example.com/?utm_source=google&utm_medium=cpc'];
$valid[] = ['no parameters', 'https://example.com/path?a=1#top', [], 'https://example.com/path?a=1#top'];
$valid[] = ['replace duplicates', 'https://example.com/?a=1&utm_source=old&utm%5Fsource=older&utm_medium=email#part', ['utm_source' => 'new'], 'https://example.com/?a=1&utm_medium=email&utm_source=new#part'];
$valid[] = ['encoding and fragment', 'https://example.com/path#section', ['utm_campaign' => 'café &=+'], 'https://example.com/path?utm_campaign=caf%C3%A9%20%26%3D%2B#section'];
$valid[] = ['empty query', 'https://example.com/?#top', ['utm_id' => '0'], 'https://example.com/?utm_id=0#top'];
$valid[] = ['custom UTM key', 'http://example.com/', ['utm_source_platform' => 'social'], 'http://example.com/?utm_source_platform=social'];

$invalid = [];
$invalid[] = ['relative URL', '/path', ['utm_source' => 'x']];
$invalid[] = ['unsupported scheme', 'ftp://example.com/', ['utm_source' => 'x']];
$invalid[] = ['missing host', 'https:///path', []];
$invalid[] = ['invalid key', 'https://example.com/', ['source' => 'x']];
$invalid[] = ['uppercase key', 'https://example.com/', ['utm_Source' => 'x']];
$invalid[] = ['empty suffix', 'https://example.com/', ['utm_' => 'x']];
$invalid[] = ['numeric key', 'https://example.com/', [0 => 'x']];
$invalid[] = ['empty value', 'https://example.com/', ['utm_source' => '']];
$invalid[] = ['non-string value', 'https://example.com/', ['utm_source' => 42]];
$invalid[] = ['null value', 'https://example.com/', ['utm_source' => null]];

foreach ($valid as [$label, $url, $params, $expected]) {
  $actual = UtmLinkBuilder::build($url, $params);
  if ($actual !== $expected) {
    throw new RuntimeException($label . ': expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
  }
}

foreach ($invalid as [$label, $url, $params]) {
  try {
    UtmLinkBuilder::build($url, $params);
  } catch (InvalidArgumentException $e) {
    continue;
  }
  throw new RuntimeException($label . ': expected InvalidArgumentException');
}

echo 'OK: ' . (count($valid) + count($invalid)) . " cases\n";
