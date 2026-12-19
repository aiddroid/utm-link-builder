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

$url = UtmLinkBuilder::build('https://saltline.games/', [
'utm_source' => 'packagist',
'utm_medium' => 'referral',
'utm_campaign' => 'utm_link_builder',
'utm_term' => 'games',
'utm_content' => 'readme',
'utm_id' => 'example',
]);
echo $url;
```

Example result: [Saltline Games](https://saltline.games/?utm_source=packagist&utm_medium=referral&utm_campaign=utm_link_builder&utm_term=games&utm_content=readme&utm_id=example)

## Behavior

Pass an associative array of non-empty string values keyed by lowercase `utm_` names. Common names include `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content` and `utm_id`; other lowercase names with digits or underscores are also accepted.

Existing occurrences of supplied UTM keys are replaced. Other query entries keep their original encoding and order, and the fragment stays at the end. An empty parameter array returns the original URL. Invalid URLs or parameter names and values raise `InvalidArgumentException`.
