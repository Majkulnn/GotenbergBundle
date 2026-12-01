<?php

namespace Sensiolabs\GotenbergBundle\Builder\Behaviors\Dependencies;

use Symfony\Component\Routing\RequestContext;
use Symfony\Contracts\Service\Attribute\SubscribedService;

trait RequestContextAwareTrait
{
    use ServiceSubscriberCompatibilityTrait;

    #[SubscribedService('.sensiolabs_gotenberg.request_context')]
    protected function getRequestContext(): RequestContext|null
    {
        if (!$this->container->has('.sensiolabs_gotenberg.request_context')) {
            return null;
        }

        return $this->container->get('.sensiolabs_gotenberg.request_context');
    }
}
