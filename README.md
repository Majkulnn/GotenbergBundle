# GotenbergBundle — Symfony 5.4 / 6.4 compatibility fork

A Symfony bundle for generating PDFs and screenshots through [Gotenberg](https://gotenberg.dev/). This fork focuses on keeping the bundle usable in applications running **Symfony 5.4 LTS or Symfony 6.4 LTS**, while retaining the upstream builder API.

> This is a compatibility fork of [sensiolabs/GotenbergBundle](https://github.com/sensiolabs/GotenbergBundle). It is maintained independently. Compatibility changes are being validated; please report issues with your Symfony and PHP versions.

## Compatibility

| Component | Supported target |
|---|---|
| PHP | 8.1+ (including PHP 8.2) |
| Symfony | 5.4 and 6.4; newer versions may work but are not the focus of this fork |
| Gotenberg | 8.x |

The Composer constraints have been adjusted for Symfony 5.4 and 6.4. This alone does not guarantee every integration is compatible; see [Known limitations](#known-limitations).

## Installation

The fork is currently consumed from its Git repository branch. Add the repository to your application's `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/Majkulnn/GotenbergBundle"
    }
  ],
  "require": {
    "sensiolabs/gotenberg-bundle": "dev-support-symfony-5.4-and-6.4"
  }
}
```

Then run:

```bash
composer update sensiolabs/gotenberg-bundle
```

You also need a running Gotenberg 8 instance. For local development, the official Docker image is a convenient option:

```yaml
services:
  gotenberg:
    image: gotenberg/gotenberg:8
    ports:
      - "3000:3000"
```

Configure the bundle to use your Gotenberg endpoint:

```yaml
# config/packages/sensiolabs_gotenberg.yaml
framework:
  http_client:
    scoped_clients:
      gotenberg.client:
        base_uri: 'http://localhost:3000'

sensiolabs_gotenberg:
  http_client: 'gotenberg.client'
```

If your Symfony application runs in Docker alongside Gotenberg, use the service name (for example `http://gotenberg:3000`) instead of `localhost`.

## Register the bundle

If Symfony Flex does not register it automatically, add it to `config/bundles.php`:

```php
return [
    // ...
    Sensiolabs\GotenbergBundle\SensiolabsGotenbergBundle::class => ['all' => true],
];
```

## Generate a PDF from a Twig template

Inject `GotenbergPdfInterface`, render your Twig template, and stream the result:

```php
use Sensiolabs\GotenbergBundle\GotenbergPdfInterface;
use Symfony\Component\HttpFoundation\Response;

public function invoice(GotenbergPdfInterface $gotenberg): Response
{
    return $gotenberg->html()
        ->content('pdf/invoice.html.twig', ['invoice' => $invoice])
        ->generate()
        ->stream();
}
```

The rendered HTML should be a complete document, including `<!doctype html>`, `<html>`, `<head>` and `<body>`. This also applies to header and footer templates.

## Headers and footers

Use the HTML PDF builder's header/footer methods to provide dedicated HTML templates. Keep each template a complete HTML document and ensure any referenced assets are reachable by Gotenberg.

For the exact builder method names and available options, consult the bundle's [header/footer guide](docs/pdf/header-footer.md). Gotenberg's Chromium PDF conversion documentation also explains its rendering behavior: [HTML to PDF](https://gotenberg.dev/docs/8.x/convert-with-chromium/convert-html-to-pdf).

## Other capabilities

The underlying bundle also provides builders for URL-based conversion, Markdown, Office documents, screenshots, and PDF operations. Detailed guides remain in the repository:

- [Configuration](docs/configuration.md)
- [Assets](docs/assets.md)
- [Processing and saving output](docs/processing.md)
- [Header and footer](docs/pdf/header-footer.md)
- [Testing helpers](docs/testing.md)

## Known limitations

- The fork's primary compatibility targets are Symfony 5.4 and 6.4 on PHP 8.1+.
- Composer dependency constraints have been widened; full runtime and integration coverage across both Symfony versions is still being established.
- The upstream Symfony Flex recipe and Docker Compose integration may not be available when installing this fork from the VCS branch. Configure the bundle and Gotenberg endpoint manually as shown above.

Please include your PHP version, Symfony version, Gotenberg version, and a minimal reproduction when opening an issue.

## License

MIT. See [LICENSE](LICENSE).
