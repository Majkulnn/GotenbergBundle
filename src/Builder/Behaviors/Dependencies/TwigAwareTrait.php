<?php

namespace Sensiolabs\GotenbergBundle\Builder\Behaviors\Dependencies;

use Symfony\Contracts\Service\Attribute\SubscribedService;
use Twig\Environment;

trait TwigAwareTrait
{
    use ServiceSubscriberCompatibilityTrait;

    #[SubscribedService('twig')]
    protected function getTwig(): Environment
    {
        if (
            !$this->container->has('twig')
            || !($environment = $this->container->get('twig')) instanceof Environment
        ) {
            throw new \LogicException(\sprintf('Twig is required to use "%s" method. Try to run "composer require symfony/twig-bundle".', __METHOD__));
        }

        return $environment;
    }
}
