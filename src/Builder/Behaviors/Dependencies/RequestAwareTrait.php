<?php

namespace Sensiolabs\GotenbergBundle\Builder\Behaviors\Dependencies;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Service\Attribute\SubscribedService;

trait RequestAwareTrait
{
    use ServiceSubscriberCompatibilityTrait;

    #[SubscribedService('request_stack')]
    protected function getRequestStack(): RequestStack
    {
        if (
            !$this->container->has('request_stack')
            || !($requestStack = $this->container->get('request_stack')) instanceof RequestStack
        ) {
            throw new \LogicException(\sprintf('RequestStack is required to use "%s" method. Try to run "composer require symfony/http-foundation".', __METHOD__));
        }

        return $requestStack;
    }

    protected function getCurrentRequest(): Request|null
    {
        try {
            return $this->getRequestStack()->getCurrentRequest();
        } catch (\\LogicException $exception) {
            throw new \\LogicException(\\sprintf('RequestStack is required to use "%s" method. Try to run "composer require symfony/http-foundation".', __METHOD__), previous: $exception);
        }
    }
}
