<?php

namespace Sensiolabs\GotenbergBundle\Builder\Behaviors\Dependencies;

use Symfony\Component\Routing\RequestContext;

trait RequestContextAwareTrait
{
    use ServiceSubscriberCompatibilityTrait;

    protected function getRequestContext(): RequestContext|null
    {
        if (!$this->container->has('.sensiolabs_gotenberg.request_context')) {
            return null;
        }

        return $this->container->get('.sensiolabs_gotenberg.request_context');
    }
}
