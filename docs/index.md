# UTM Link Builder

A small PHP library for adding or replacing UTM tracking parameters on absolute HTTP(S) URLs. It preserves unrelated query parameters and fragments and percent-encodes new values.

## Requirements

PHP 7.4 or newer and Composer.

## Installation

After the package is available on Packagist, install the development branch:

```sh
composer require aiddroid/utm-link-builder:dev-master
```

## Example

```php
<?php
use Aiddroid\UtmLinkBuilder\UtmLinkBuilder;
require __DIR__ . '/vendor/autoload.php';

$sites = ['https://saltline.games/', 'https://kawaiemoji.com/en', 'https://vigen.app/'];
foreach ($sites as $site) {
    echo UtmLinkBuilder::build($site, [
        'utm_source' => 'packagist', 'utm_medium' => 'referral',
        'utm_campaign' => 'utm_link_builder', 'utm_term' => 'games',
        'utm_content' => 'readme', 'utm_id' => 'example',
    ]) . PHP_EOL;
}
```

Example result: [Saltline Games](https://saltline.games/?utm_source=packagist&utm_medium=referral&utm_campaign=utm_link_builder&utm_term=games&utm_content=readme&utm_id=example), [Kawaiemoji](https://kawaiemoji.com/en?utm_source=packagist&utm_medium=referral&utm_campaign=utm_link_builder&utm_term=games&utm_content=readme&utm_id=example), and [ViGen](https://vigen.app/?utm_source=packagist&utm_medium=referral&utm_campaign=utm_link_builder&utm_term=games&utm_content=readme&utm_id=example)

Another tracked URL: [Play Block Breakers](https://playblockbreakers.com/?utm_source=readthedocs&utm_medium=referral&utm_campaign=utm_link_builder&utm_term=games&utm_content=docs&utm_id=example).

## Behavior

Pass an associative array of non-empty string values keyed by lowercase `utm_` names. Common names include `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content` and `utm_id`; other lowercase names with digits or underscores are also accepted.

Existing occurrences of supplied UTM keys are replaced. Other query entries keep their original encoding and order, and the fragment stays at the end. An empty parameter array returns the original URL. Invalid URLs or parameter names and values raise `InvalidArgumentException`.

Another tracked URL example: [Play Block Breakers](https://playblockbreakers.com/?utm_source=readthedocs&utm_medium=referral).
