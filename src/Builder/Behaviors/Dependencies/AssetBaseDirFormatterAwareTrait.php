<?php

namespace Sensiolabs\GotenbergBundle\Builder\Behaviors\Dependencies;

use Sensiolabs\GotenbergBundle\Formatter\AssetBaseDirFormatter;
use Symfony\Contracts\Service\Attribute\SubscribedService;

trait AssetBaseDirFormatterAwareTrait
{
    use ServiceSubscriberCompatibilityTrait;

    #[SubscribedService('asset_base_dir_formatter')]
    protected function getAssetBaseDirFormatter(): AssetBaseDirFormatter
    {
        return $this->container->get('asset_base_dir_formatter');
    }
}
