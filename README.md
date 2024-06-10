# PostNord PHP SDK

[![Latest Version][ico-version]][link-packagist]
[![Software License][ico-license]](LICENSE)
[![Build Status][ico-github-actions]][link-github-actions]
[![Code Coverage][ico-code-coverage]][link-code-coverage]
[![Mutation testing][ico-infection]][link-infection]

A PHP SDK for the [PostNord API](https://developer.postnord.com/apis).

## Installation

Open a command console, enter your project directory and execute the following command to download the latest stable version of this library:

```bash
composer require setono/post-nord-php-sdk
```

## Usage
Here is an example showing you can get the nearest service points.

```php
use Setono\PostNord\Client\Client;
use Setono\PostNord\Request\Query\ServicePoints\NearestByAddressQuery;

require_once __DIR__ . '/../vendor/autoload.php';

$client = new Client('b09ff56c6a0344768d5afaaec595b2fb');

$servicePoints = $client->servicePoints()->getNearestByAddress(NearestByAddressQuery::create(
    'Street name',
    'Street number',
    'Postal code',
    'City',
    'Country code',
    numberOfServicePoints: 10,
));
```

## Framework integration
- There is a Symfony bundle integrating this library: [Symfony Post Nord Bundle](https://github.com/Setono/PostNordBundle)

[ico-version]: https://poser.pugx.org/setono/post-nord-php-sdk/v/stable
[ico-license]: https://poser.pugx.org/setono/post-nord-php-sdk/license
[ico-github-actions]: https://github.com/Setono/post-nord-php-sdk/actions/workflows/build.yaml/badge.svg
[ico-code-coverage]: https://codecov.io/gh/Setono/post-nord-php-sdk/graph/badge.svg
[ico-infection]: https://img.shields.io/endpoint?style=flat&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2FSetono%2Fpost-nord-php-sdk%2F2.x

[link-packagist]: https://packagist.org/packages/setono/post-nord-php-sdk
[link-github-actions]: https://github.com/Setono/post-nord-php-sdk/actions
[link-code-coverage]: https://codecov.io/gh/Setono/post-nord-php-sdk
[link-infection]: https://dashboard.stryker-mutator.io/reports/github.com/Setono/post-nord-php-sdk/2.x
