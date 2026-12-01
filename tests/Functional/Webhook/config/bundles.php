<?php

use Sensiolabs\GotenbergBundle\SensiolabsGotenbergBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\TwigBundle\TwigBundle;

return [
    FrameworkBundle::class => ['test' => true],
    TwigBundle::class => ['test' => true],
    SensiolabsGotenbergBundle::class => ['test' => true],
];
