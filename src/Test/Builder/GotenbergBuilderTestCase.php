<?php

namespace Sensiolabs\GotenbergBundle\Test\Builder;

use PHPUnit\Framework\TestCase;
use Sensiolabs\GotenbergBundle\Builder\BuilderInterface;
use Sensiolabs\GotenbergBundle\Formatter\AssetBaseDirFormatter;
use Sensiolabs\GotenbergBundle\Version\StaticVersionFetcher;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\TextPart;

/**
 * @template T of BuilderInterface
 */
abstract class GotenbergBuilderTestCase extends TestCase
{
    protected const FIXTURE_DIR = __DIR__.'/../../../tests/Fixtures';

    protected GotenbergClientAsserter $client;
    protected string $gotenbergVersion = '8.21.0';

    protected Container $container;
    /** @var T */
    protected BuilderInterface $builder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = new GotenbergClientAsserter();
        $this->container = new Container();

        $this->container->set('asset_base_dir_formatter', new AssetBaseDirFormatter(static::FIXTURE_DIR, [static::FIXTURE_DIR]));
        $this->container->set('sensiolabs_gotenberg.client', $this->client);
        $this->container->set('sensiolabs_gotenberg.version_fetcher', new StaticVersionFetcher($this->gotenbergVersion));
    }

    protected function withGotenbergVersion(string $version): void
    {
        $this->gotenbergVersion = $version;
        $this->container->set('sensiolabs_gotenberg.version_fetcher', new StaticVersionFetcher($this->gotenbergVersion));
    }

    /**
     * @return T
     */
    abstract protected function createBuilder(): BuilderInterface;

    /**
     * @return T
     */
    protected function getBuilder(): BuilderInterface
    {
        $builder = $this->createBuilder();
        if (method_exists($builder, 'setContainer')) {
            $builder->setContainer($this->container);
        }

        return $this->builder ??= $builder;
    }

    protected function getContainer(): Container
    {
        return $this->container;
    }

    protected function assertGotenbergEndpoint(string $endpoint): void
    {
        $this->assertSame($endpoint, $this->client->getEndpoint());
    }

    protected function assertGotenbergFormData(string $name, string $value): void
    {
        $availableNames = [];
        $found = false;
        $matches = false;
        $expected = null;

        /** @var TextPart|DataPart $part */
        foreach ($this->client->getBody() as $part) {
            $partName = $this->getFormDataName($part);
            $availableNames[] = $partName;

            if ($partName !== $name) {
                continue;
            }
            $found = true;

            $expected = trim($part->getBody());
            if (trim($value) === $expected) {
                $this->addToAssertionCount(1);

                $matches = true;
            }
        }

        if (false === $found) {
            $this->fail(\sprintf('No matching form data with name "%s". Did you mean one of "%s" ?', $name, implode(', ', $availableNames)));
        }

        if (false === $matches) {
            $this->fail(\sprintf('No matching form data with name "%s" and value "%s". Expected "%s".', $name, $value, $expected));
        }
    }

    protected function assertGotenbergFormDataFile(string $name, string $contentType, string $path): void
    {
        foreach ($this->client->getBody() as $part) {
            if (!$part instanceof DataPart) {
                continue;
            }

            if (
                $this->getFormDataName($part) === $name
                && $this->getFormDataContentType($part) === $contentType
                && $part->getBody() === file_get_contents($path)
            ) {
                $this->addToAssertionCount(1);

                return;
            }
        }
        $this->fail(\sprintf('No matching form data file found with name "%s", content type "%s" and path "%s".', $name, $contentType, $path));
    }

    protected function getFormDataName(TextPart|DataPart $part): string|null
    {
        $name = (new \ReflectionProperty(TextPart::class, 'name'))->getValue($part);

        return \is_string($name) ? $name : null;
    }

    protected function getFormDataContentType(TextPart|DataPart $part): string
    {
        return $part->getMediaType().'/'.$part->getMediaSubtype();
    }

    protected function getFormDataFilename(DataPart $part): string|null
    {
        $filename = (new \ReflectionProperty(DataPart::class, 'filename'))->getValue($part);

        return \is_string($filename) ? $filename : null;
    }

    protected function assertGotenbergHeader(string $name, mixed $value): void
    {
        foreach ($this->client->getHeaders() as $header) {
            if ($header->getName() === $name && $header->getBodyAsString() === $value) {
                $this->addToAssertionCount(1);

                return;
            }
        }

        $this->fail(\sprintf('No matching header found with name "%s" and value "%s".', $name, $value));
    }

    protected function assertGotenbergException(string $message): void
    {
        $this->assertSame($message, $this->client->getThrowable()->getMessage());
    }

    protected function assertContentFile(string $filename, string $contentType = 'text/html', string|null $expectedContent = null): void
    {
        foreach ($this->client->getBody() as $part) {
            if (!$part instanceof DataPart || $this->getFormDataFilename($part) !== $filename) {
                continue;
            }

            self::assertSame($contentType, $this->getFormDataContentType($part));
            if (null !== $expectedContent) {
                self::assertSame($expectedContent, $part->getBody());
            }

            return;
        }

        $this->fail(\sprintf('No matching content file found with name "%s" and content type "%s".', $filename, $contentType));
    }
}
