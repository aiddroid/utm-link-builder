<?php
declare(strict_types=1);

namespace Aiddroid\UtmLinkBuilder;

use InvalidArgumentException;

final class UtmLinkBuilder
  {
    public static function build(string $url, array $parameters): string
    {
      $parts = parse_url($url);
      if ($parts === false || !isset($parts['scheme'], $parts['host']) || !in_array(strtolower($parts['scheme']), ['http', 'https'], true) || filter_var($url, FILTER_VALIDATE_URL) === false) {
        throw new InvalidArgumentException('An absolute HTTP(S) URL is required.');
      }
      foreach ($parameters as $key => $value) {
        if (!is_string($key) || !preg_match('/^utm_[a-z0-9_]+$/', $key) || !is_string($value) || $value === '') {
          throw new InvalidArgumentException('UTM names and non-empty string values are required.');
        }
      }
      if (!$parameters) {
        return $url;
      }
      $fragmentParts = explode('#', $url, 2);
      $queryParts = explode('?', $fragmentParts[0], 2);
      $query = isset($queryParts[1]) && $queryParts[1] !== '' ? explode('&', $queryParts[1]) : [];
      $query = array_values(array_filter($query, static function ($part) use ($parameters) {
        return $part !== '' && !array_key_exists(urldecode(explode('=', $part, 2)[0]), $parameters);
      }));
      foreach ($parameters as $key => $value) {
        $query[] = rawurlencode($key) . '=' . rawurlencode($value);
      }
      return $queryParts[0] . '?' . implode('&', $query) . (isset($fragmentParts[1]) ? '#' . $fragmentParts[1] : '');
    }
  }
