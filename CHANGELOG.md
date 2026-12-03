# CHANGELOG

## [v1.7.x (Unreleased)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.7.0...main)

## [v1.7.0 (2026-12-03)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.6.1...v1.7.0)

- Feature | A request can set its own trim limit for its response body with a `X-Global-Logger-Trim-Limit` request header, e.g. `300`, which ignores the `Content-Type` whitelisting, like `X-Global-Logger-Trim-Always`. It replaces `HTTP_CLIENT_GLOBAL_LOGGER_TRIM_RESPONSE_BODY_LIMIT` for this request, and falls back to it if the value isn't a non-negative integer. Like `X-Global-Logger-Trim-Always`, it only applies with `HTTP_CLIENT_GLOBAL_LOGGER_TRIM_RESPONSE_BODY_ENABLED=true`.

## [v1.6.1 (2026-11-29)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.6.0...v1.6.1)

- [Security] Password hashes of more algorithms are obfuscated anywhere, except for their algorithm identifier: scrypt (`$scrypt$`), PBKDF2 (`$pbkdf2$`, e.g. `$pbkdf2-sha256$`) and Apache's MD5-crypt (`$apr1$`), like in [onlime/laravel-sql-reporter](https://github.com/onlime/laravel-sql-reporter) v1.7.0.

## [v1.6.0 (2026-11-17)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.5.0...v1.6.0)

- [Security] Obfuscation of more credentials by default, see the new [Sensitive data](README.md#sensitive-data) section in the README:
  - Header and body key patterns are case-insensitive now, and support wildcards using `*`, e.g. `*token*`.
  - New `HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_HEADERS` default `*authorization,*cookie,*password*,*token*,*key,*secret*` (was `Authorization`), e.g. `Proxy-Authorization`, `Cookie`, `X-Api-Password`, `PRIVATE-TOKEN` or `X-Api-Key`.
  - New `HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_BODY_KEYS` default `pass,*password*,*token*,*secret*,*key,*signature*,sig` (was `pass,password,token,apikey,access_token,access_key,refresh_token,id_token,client_secret`), e.g. `accessToken`, `api_key`, `key`, `private_key`, `password_confirmation` or `X-Amz-Signature`.
  - Response headers are obfuscated too, e.g. `Set-Cookie`.
  - The password in the URL is obfuscated, e.g. `https://user:[redacted]@example.com`.
  - Password hashes of known algorithms are obfuscated anywhere, except for their algorithm identifier, e.g. `$2y$[redacted]` or `$argon2id$[redacted]`, like in [onlime/laravel-sql-reporter](https://github.com/onlime/laravel-sql-reporter).
  - JSON values with escaped quotes (`\"`) are obfuscated entirely, and so are values cut off by trimming the response body.
  - Whitespace around the comma-separated patterns is ignored, e.g. `Authorization, Cookie`, and so are empty patterns, e.g. from a trailing comma. In a published config file, the patterns may also be a comma-separated string instead of an array.
- [Security] The mixin variant (`Http::log()`) obfuscates credentials like the global logging variants.
- Fixed the mixin variant on Guzzle 8, where `Http::log()` threw an `InvalidArgumentException` (`The "handler" request option is not supported`) before sending the request. It also logs the request with the changes of global request middleware and of middleware added before `Http::log()` now, like the global logging variants, and each redirect separately. The response is still logged with the changes of all response middleware. Middleware added after `Http::log()` is no longer ignored.
- A failure while logging (e.g. an unwritable log file) is reported, and no longer breaks the HTTP request, in the global logging variants. The mixin variant (`Http::log()`) still throws a failure to write the log, like before.
- A body that can't be obfuscated, e.g. a JSON value exceeding PCRE's limits, is left out of the log entry (`[body not logged: …]`), instead of throwing a `RuntimeException`.
- New `HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_REPLACEMENT` default `[redacted]` (was `**********`), like [onlime/laravel-sql-reporter](https://github.com/onlime/laravel-sql-reporter). It is inserted literally now, a replacement like `$1` or `0000` no longer breaks the log line.
- Breaking, if you used or extended them: removed the `ObfuscatesBody` trait and the protected `LogRequestSending::obfuscateHeaders()`, replaced by the new `Support\ObfuscatingMessageFormatter`, used by all variants.
- README: new "Sensitive data" and "Upgrading" sections.

## [v1.5.0 (2026-11-14)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.4.0...v1.5.0)

- PHP 8.6 support
- Drop PHP 8.2 support (end of life on 2026-12-31). PHP 8.2 users stay on v1.4.x.
- Pest v5 support, dropped Pest v3. Removed unused `pestphp/pest-plugin-arch` and `pestphp/pest-plugin-laravel` dev dependencies.
- Bumped dev dependencies (`laravel/pint` `^1.32`, `saloonphp/laravel-plugin` `^4.3 || ^5.0`, `spatie/invade` `^2.2`). Verified compatibility with Guzzle 8 and `guzzlehttp/psr7` v3.
- Added static analysis with [Larastan](https://github.com/larastan/larastan) (PHPStan level 8), `declare(strict_types=1)` and return types everywhere.
- Fixed response body trimming to accept any PSR-7 `ResponseInterface`, not only Guzzle's `Response` implementation.
- Body obfuscation now throws a `RuntimeException` (instead of a `TypeError`) if a regex fails, never logging the unobfuscated message.
- `EventHelper` now throws an `InvalidArgumentException` for unsupported events.
- CI: Added PHP 8.6 to the matrix, code style and static analysis job, pull requests from forks, concurrency, Composer download cache, coverage on a single job. Bumped `actions/checkout` to v7 and `actions/cache` to v6, added Dependabot for GitHub Actions.
- Added `.gitattributes` to exclude development files from Composer dist archives.
- PHPUnit configuration: Coverage reports are no longer generated on every test run, use `composer test-coverage` instead.

## [v1.4.0 (2026-04-20)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.3.0...v1.4.0)

- Feature | URL exclusion patterns via `HTTP_CLIENT_GLOBAL_LOGGER_EXCEPT` env var. Comma-separated wildcard patterns (using `Str::is()`) to skip logging for specific URLs, e.g. `https://api.pirsch.io/*,https://sentry.io/*`.
- Bumped `saloonphp/laravel-plugin` to `^4.1`, removed `laravel-shift/laravel-plugin` fork workaround from CI.

## [v1.3.0 (2026-03-18)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.8...v1.3.0)

- Laravel 13 support
- Drop Laravel 11 support
- Removed `saloonphp/laravel-http-sender` dependency, as `HttpSender` is no longer supported by Saloon v3, replaced by `GuzzleSender`.
- Bumped GitHub actions (`actions/checkout`, `actions/cache`) to v5 (Node.js 24)

## [v1.2.8 (2025-11-24)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.7...v1.2.8)

- Fixed Composer version constraints

## [v1.2.7 (2025-11-24)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.6...v1.2.7)

- PHP 8.5 Support
- PEST v4

## [v1.2.6 (2025-06-30)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.5...v1.2.6)

- Fix message body obfuscation, improving the regexes in `obfuscateBody()` to prevent truncation on replacement.

## [v1.2.5 (2025-06-29)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.4...v1.2.5)

- Add `access_key` to the `HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_BODY_KEYS` defaults, with additional Uri obfuscation testing.
- Added `composer testbench:reset` script to reset the Orchestra Testbench environment, which caches the config.

## [v1.2.4 (2025-06-16)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.3...v1.2.4)

- Revert `obfuscateBody()` refactoring from v1.2.3, as it caused `preg_replace(): Compilation failed: lookbehind assertion is not fixed length at offset 0` issues.

## [v1.2.3 (2025-06-16)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.2...v1.2.3)

- [Security] Body key obfuscation (`obfuscate.body_keys` config) is now also applied to response body, both for JSON or form-styled content.
- Refactored `obfuscateBody()` for performance to run single regex replacements on message body.

## [v1.2.2 (2025-06-16)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.1...v1.2.2)

- [Security] Body key obfuscation (`obfuscate.body_keys` config) is now also applied to form-style request bodies, not only JSON bodies. This prevents accidental logging of e.g. OpenID Connect (OAuth 2.0) tokens on `POST /token` endpoint, which may contain the `refresh_token` and `client_secret`.
- [Security] Added `id_token` as additional body key for obfuscation to the `HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_BODY_KEYS` default.

## [v1.2.1 (2025-02-26)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.2.0...v1.2.1)

- Laravel 12 support
- Drop Laravel 10 support and fixed CI

## [v1.2.0 (2024-10-15)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.1.3...v1.2.0)

- Feature | You can now enforce trimming of response body by setting a `X-Global-Logger-Trim-Always` request header, which will ignore the Content-Type whitelisting.
- Drop PHP 8.1 support
- Upgrade pestphp/pest to v3

## [v1.1.3 (2024-03-14)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.1.2...v1.1.3)

- Added GitHub Actions workflow, Improve test suite by @pascalbaljet in #4
- Bumped `saloonphp/laravel-http-sender` dependency to support Laravel 11
- Bumped Laravel 10 requirement to `^10.32` as it requires `getGlobalMiddleware()`
- Removed unneeded `guzzlehttp/guzzle` dependency
- Streamlined `EventServiceProvider` into `ServiceProvider`
- Added tests for `EventHelper`, `PendingRequestMixin` and `ServiceProvider`
- The added Guzzle middleware now has a name for easier debugging and testing

## [v1.1.2 (2024-02-16)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.1.1...v1.1.2)

- Feature | Support for trimming the response body by @pascalbaljet in #3
- Laravel 11 support

## [v1.1.1 (2023-11-13)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.1.0...v1.1.1)

- Feature | Handle Saloon events by @pascalbaljet in #2 – Can now also log Requests/Responses when using Saloon's `MockClient` by handling `SendingSaloonRequest` and `SentSaloonRequest` Saloon events.
- Added common OAuth2 keys `access_token,refresh_token,client_secret` to default body obfuscation configuration.

## [v1.1.0 (2023-11-09)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.0.2...v1.1.0)

- Feature | HTTP Request Middleware to log Requests after Global Middleware by @pascalbaljet in #1

## [v1.0.2 (2023-07-17)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.0.1...v1.0.2)

- Drop Laravel 9 support
- PHP code style fixes by `laravel/pint` v1.10, now using more strict style rules (`laravel` preset).

## [v1.0.1 (2023-02-26)](https://github.com/onlime/laravel-http-client-global-logger/compare/v1.0.0...v1.0.1)

- Laravel 10 support, Require PHP 8.1
- Drop Laravel 8 / PHP 8.0 support
- Integrated `laravel/pint` as dev requirement for PHP style fixing

## [v1.0.0 (2022-02-10)](https://github.com/onlime/laravel-http-client-global-logger/compare/v0.9.1...v1.0.0)

- Laravel 9 support

## [v0.9.1 (2022-02-10)](https://github.com/onlime/laravel-http-client-global-logger/compare/v0.9...v0.9.1)

- Introducing `HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_HEADERS` and `HTTP_CLIENT_GLOBAL_LOGGER_OBFUSCATE_BODY_KEYS` env vars for easier configuration of request header/body obfuscation.
- Obfuscating request headers directly on PSR compliant request instance instead of applying regex replacements on formatted log message.

## [v0.9 (2021-07-12)](https://github.com/onlime/laravel-http-client-global-logger/releases/tag/v0.9)

- Initial release
