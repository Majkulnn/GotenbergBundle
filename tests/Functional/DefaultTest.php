<?php

namespace Sensiolabs\GotenbergBundle\Tests\Functional;

use Sensiolabs\GotenbergBundle\GotenbergPdfInterface;
use Symfony\Component\Routing\RequestContext;

class DefaultTest extends AbstractGotenbergWebTestCase
{
    public function testBundleDefault(): void
    {
        $kernel = static::createKernel(['test_case' => 'Default']);
        $kernel->boot();

        $builder = $kernel->getContainer()->get(GotenbergPdfInterface::class)->url();
        $method = new \ReflectionMethod($builder, 'getRequestContext');

        self::assertInstanceOf(RequestContext::class, $method->invoke($builder));
    }
}
