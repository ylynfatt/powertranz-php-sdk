# Changelog

Notable changes, newest first. The format loosely follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

While this package is below 1.0.0, breaking changes go in minor bumps.
Composer reads `^0.1.0` as `>=0.1.0 <0.2.0`, so you pick up a new minor
deliberately rather than on a `composer update`.

## [0.2.3] - 2026-12-06

Fixes the `TransactionType` numbering for void and refund. No change to
install constraints and no change to any request the SDK sends.

Released as a patch because the old values were wrong and everyone on
`^0.2` should get the fix. Check the note below if your code compares
`transactionType` with `VOID` or `REFUND`, or stored its name.

### Fixed

- `TransactionType` had void and refund swapped. The gateway sends 4 for a
  void and 5 for a refund; the enum had `REFUND = 4` and `VOID = 5`, so
  `VoidResponse::$transactionType` read `REFUND` and
  `RefundResponse::$transactionType` read `VOID`. The requests themselves
  were never affected: voids and refunds went through as asked.

  If your code compares `$response->transactionType` with
  `TransactionType::VOID` or `TransactionType::REFUND`, those comparisons
  now give the right answer, which is the opposite of what they gave before.
  Stored numbers (`->value`) are unaffected, since they are what the
  gateway sent. Stored names or labels (`->name`, `label()`) for voids and
  refunds made with 0.2.2 or earlier are the wrong way round.

### Documentation

- The verification status now lists HPP `authorize()` as sandbox-verified,
  with 3DS on and off, and capture, void and refund as run against the
  sandbox.

## [0.2.2] - 2026-12-06

A bug fix for Hosted Payment Pages sent without 3-D Secure, plus one new
method. No breaking changes and no change to install constraints, so
upgrading from 0.2.1 needs nothing.

If you take hosted-page payments with 3DS off and check
`canCompletePayment()` before calling `payment()`, those payments were never
being completed. Upgrade, and check for orders left unpaid after the
cardholder submitted the hosted page.

### Fixed

- `ThreeDSecureResult::canCompletePayment()` now returns true for a Hosted
  Payment Page sent with 3DS off. That callback carries `HP0` and no
  authentication status, so the method used to return false, and code that
  checked it never completed the payment. Found by the first sandbox run of
  the HPP flow, where `spi/payment` approved the transaction once called.

### Added

- `ThreeDSecureResult::isHostedPageComplete()`, true for an `HP0` callback.

### Documentation

- The docs said a hosted-page request is answered with `HP0`. In the sandbox
  it is answered with `SP4`, like a card transaction, and `HP0` arrives
  later, in the callback, when 3DS is off. The README, the response-code
  table and the doc comments now say so.
- HPP sale is now listed as sandbox-verified, with 3DS on and off. HPP
  authorize is still unit-tested only.
- The README warns that with a hosted page, the callback page loads inside
  the gateway's frames and can't reliably navigate the checkout page.

## [0.2.1] - 2026-11-08

Documentation only. No code changed, so there's nothing to do when upgrading
from 0.2.0.

- The README now has a Verification status section saying which flows have
  been run against a live gateway and which have only unit tests. The 3-D
  Secure path is sandbox-verified. Tokenisation and Hosted Payment Pages are
  not, and the sections covering them say so.

## [0.2.0] - 2026-11-08

Two install constraints got narrower here. If `composer require` or
`composer update` can't resolve the package any more, check the breaking
changes below.

### Breaking

- Minimum PHP is now 8.2, up from 8.1.

  `brick/money ^0.11.2` needs PHP 8.2, so installing on 8.1 hasn't actually
  worked since that dependency was added. The constraint now matches what
  installs. No code changed.

- `symfony/validator` is now `^6.4.50|^7.4.23`, was `^6.4|^7.0`.

  This picks up the fix for
  [GHSA-4qpf-57w4-m3wc](https://github.com/symfony/symfony/security/advisories/GHSA-4qpf-57w4-m3wc),
  an SSRF filter bypass in the `Ip` constraint's public and private modes. The
  SDK doesn't use `Assert\Ip`, so nothing here was exposed, but the old
  constraint let consumers resolve unpatched versions.

  Symfony 7.0, 7.1, 7.2 and 7.3 are no longer supported. They're all EOL and
  none of them got a fix for this advisory, so you'll need 6.4.50+ or 7.4.23+.

  Symfony 8 isn't supported yet. 8.1.11 has the fix but needs PHP 8.4.1, which
  is above this package's floor.

- `PowerTranzClient::fromConfiguration()` now uses a supplied HTTP client as-is
  instead of wrapping it in `RetryMiddleware`.

  Passing `null` still gives you the built-in cURL client with retries. If you
  pass your own client and want retries, wrap it yourself:

  ```php
  use PowerTranz\Http\RetryMiddleware;

  PowerTranzClient::fromConfiguration($config, new RetryMiddleware($myClient, $config));
  ```

- Passing `environment`, `timeout`, `connect_timeout`, `max_retries` or
  `logger` alongside a `Configuration` now throws `InvalidArgumentException`.
  Set them on the `Configuration` instead. The transport options
  (`http_client`, `request_factory`, `stream_factory`) still work.

### Fixed

- `fromConfiguration()` ignored its `$httpClient` argument and built its own
  cURL client anyway. It also copied four fields off the `Configuration` into a
  new one, which dropped `logger` and reset `retryBaseDelay` to the default.
  Both constructors now share one code path and use the `Configuration`
  directly.

- `phpunit` exited 2 without running any tests. `phpunit.xml` declared a
  testsuite pointing at `tests/Integration`, which doesn't exist, and PHPUnit
  treats that as a fatal config error. Only `phpunit --testsuite Unit` worked.

- The `CollectingLogger` test fixture crashed under `psr/log` 1.x, whose
  `LoggerInterface::log()` is untyped and so incompatible with the fixture's
  typed override. Test-only, no effect on the shipped SDK.

### Added

- `PowerTranzClient` accepts a `Configuration` as its first argument:

  ```php
  $client = new PowerTranzClient($config);
  ```

  The parameter is now `string|Configuration` and the password keeps its
  position, so existing calls are unaffected.

- CI on PHP 8.2, 8.3 and 8.4, plus a leg resolving the lowest dependency
  versions the constraints allow. PHPStan runs at level 8, and again targeting
  8.2.

- Composer scripts: `test`, `stan`, `stan:php82`, `cs`, `cs:fix` and `ci`.

- Tests for `PowerTranzClient`, which had none.

### Changed

- The `dev-main` branch alias is now `0.2.x-dev`, was `0.1.x-dev`.

## [0.1.1] - 2026-08-16

- Zero-pad ISO 4217 numeric currency codes to three digits.
- Fix the `dev-main` branch alias, which claimed `1.x-dev` on a 0.1 API.
- Document installing from Packagist rather than a VCS repository.

## [0.1.0] - 2026-08-16

First release. SPI transactions, 3-D Secure 2.x, tokenisation, Hosted Payment
Pages and recurring billing.

Releases before 0.2.0 are summarised from git history.

[0.2.3]: https://github.com/ylynfatt/powertranz-php-sdk/compare/v0.2.2...v0.2.3
[0.2.2]: https://github.com/ylynfatt/powertranz-php-sdk/compare/v0.2.1...v0.2.2
[0.2.1]: https://github.com/ylynfatt/powertranz-php-sdk/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/ylynfatt/powertranz-php-sdk/compare/v0.1.1...v0.2.0
[0.1.1]: https://github.com/ylynfatt/powertranz-php-sdk/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/ylynfatt/powertranz-php-sdk/releases/tag/v0.1.0
