<?php

namespace Sensiolabs\GotenbergBundle\Tests\Functional;

use Sensiolabs\GotenbergBundle\GotenbergPdfInterface;
use Symfony\Component\Routing\RequestContext;

class DefaultTest extends AbstractGotenbergWebTestCase
{
    public function testBundleDefault(): void
    {
        static::bootKernel(['test_case' => 'Default']);

        /** @var GotenbergPdfInterface $gotenberg */
        $gotenberg = static::getContainer()->get(GotenbergPdfInterface::class);
        $builder = $gotenberg->url();
        $method = new \ReflectionMethod($builder, 'getRequestContext');

        self::assertInstanceOf(RequestContext::class, $method->invoke($builder));
    }
}
