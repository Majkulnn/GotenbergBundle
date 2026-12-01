<?php

namespace Sensiolabs\GotenbergBundle\Builder\Behaviors\Dependencies;

use Sensiolabs\GotenbergBundle\Webhook\WebhookConfigurationRegistryInterface;
use Symfony\Contracts\Service\Attribute\SubscribedService;

trait WebhookConfigurationRegistryAwareTrait
{
    use ServiceSubscriberCompatibilityTrait;

    #[SubscribedService('webhook_configuration_registry')]
    protected function getWebhookConfigurationRegistry(): WebhookConfigurationRegistryInterface
    {
        return $this->container->get('webhook_configuration_registry');
    }
}
