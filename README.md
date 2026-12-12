# Lucinda OAuth2 Client

Lucinda OAuth2 Client implements the authorization-code and refresh-token
exchanges for Facebook, GitHub, Google, LinkedIn and Microsoft. Provider
responses are normalized into shared access-token and user-information objects.

Its goals are to:

- keep provider endpoint details behind a common driver contract;
- configure client registrations separately from application login policy;
- return provider data for the host to map to a local account.

## Basic input and output

![Client registration and an authorization code enter the provider driver;
token and profile requests return normalized
values.](docs/diagrams/readme-flow.svg)

The application owns the browser flow, state validation, session and local
account policy. A `Driver` builds an authorization URL, exchanges codes,
refreshes tokens and fetches normalized profile data. The driver does not
authenticate a local application account or send a redirect.

## Installation

```sh
composer require lucinda/oauth2-client
```

Requires PHP 8.1 or newer, SimpleXML and `lucinda/requester`, which uses cURL.
Provider definitions are shipped in [endpoints.json](endpoints.json).

## Configuration

`Wrapper` takes a complete XML document with a direct `oauth2/driver` hierarchy.
Environment selection belongs to the caller.

```xml
<application>
    <oauth2>
        <driver
            name="GitHub"
            client_id="REPLACE_WITH_CLIENT_ID"
            client_secret="REPLACE_WITH_CLIENT_SECRET"
            application_name="My application"
            callback="login/github"
        />
    </oauth2>
</application>
```

Every driver requires `name`, `client_id`, `client_secret` and `callback`.
GitHub additionally requires `application_name`. Names are case-sensitive:
`Facebook`, `GitHub`, `Google`, `LinkedIn` and `Microsoft`.

Callbacks are lookup keys and must be unique. Keep secrets in private deployment
configuration; the parser does not expand environment placeholders. The client
registration at the provider must agree with the redirect URI produced for the
application.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Lucinda\OAuth2\Wrapper;

$xml = new SimpleXMLElement(file_get_contents(__DIR__ . '/oauth2.xml'));
$wrapper = new Wrapper($xml);
$driver = $wrapper->getDriver('login/github');
```

An unknown callback returns `null`. Calling `getDriver()` without a callback
returns the configured callback-to-driver map.

## Authorization flow

Before constructing the authorization URL, the host generates unpredictable
state and persists it with a short deadline and a binding to the initiating
browser. In this example, `$state` has already been generated and stored by that
host integration:

```php
$authorizationUrl = $driver->getAuthorizationCodeEndpoint($state);
```

The host sends the redirect. At the callback it handles provider errors, then
validates and consumes the returned state against the browser-bound record
before exchanging the code. Passing the provider's raw state back to the driver
does not perform that validation.

After successful callback validation, `$authorizationCode` is the accepted code
from that request:

```php
$token = $driver->getAccessToken($authorizationCode);
$user = $driver->getUserInfo($token->getAccessToken());

$providerId = $user->getId();
$name = $user->getName();
$email = $user->getEmail();
```

The application decides whether the provider identity matches an existing
account and whether registration or approval is allowed. A provider email alone
is not a local authorization policy.

The framework security integration supplies its own OAuth2 service and
single-use state-store contracts. See [lucinda/security](../security/README.md)
for the combined login workflow.

## Driver contract and results

| Method | Return value |
| --- | --- |
| `getAuthorizationCodeEndpoint($state = '')` | Provider authorization URL |
| `getAccessToken($authorizationCode)` | `AccessToken\Response` |
| `refreshAccessToken($refreshToken)` | `AccessToken\Response` |
| `getUserInfo($accessToken)` | `UserInfo` |

`UserInfo` exposes `getId(): string|int`, `getName(): string` and `getEmail():
string`. Profile normalization depends on the provider response.

`AccessToken\Response` exposes the access token, token type, expiration, refresh
token and scope. Despite its name, `getExpiresIn()` returns the absolute Unix
expiration timestamp calculated when `expires_in` is present. The expiration,
refresh-token and scope fields are initialized only when the provider supplies
them; do not assume every response has those fields. A refresh exchange returns
a new response object.

## Exceptions

| Exception namespace | Meaning |
| --- | --- |
| `Lucinda\OAuth2\Exceptions\Client\Exception` | Invalid client or driver configuration |
| `Lucinda\OAuth2\Exceptions\Server\Exception` | Provider rejected an exchange or returned invalid data |

Transport errors retain the requester's named exception types. Keep token
values, authorization codes and client secrets out of public diagnostics.

## Development

```sh
composer install
php test.php
```

Tests mirror `src/` in `tests/`. Documented endpoint mocks and utilities use
`Test\Lucinda\OAuth2\Support` in `tests_support/`. Static provider payloads and
XML configuration live in `tests_config/`.

## License

MIT.
