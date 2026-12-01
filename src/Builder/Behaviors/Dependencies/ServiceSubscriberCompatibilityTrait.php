<?php

namespace Sensiolabs\GotenbergBundle\Builder\Behaviors\Dependencies;

use Psr\Container\ContainerInterface;
use Symfony\Contracts\Service\Attribute\Required;
use Symfony\Contracts\Service\Attribute\SubscribedService;

/**
 * Keeps attribute-based service subscribers compatible with Symfony 5.4 through 8.x.
 *
 * ServiceMethodsSubscriberTrait was introduced in Symfony 7.1, while the older
 * ServiceSubscriberTrait is deprecated in newer service-contracts releases.
 */
trait ServiceSubscriberCompatibilityTrait
{
    protected ContainerInterface $container;

    /**
     * @return array<string, string>
     */
    public static function getSubscribedServices(): array
    {
        $services = [];
        $parentClass = \get_parent_class(self::class);
        if (false !== $parentClass) {
            /** @var class-string $parentClass */
            $parentReflection = new \ReflectionClass($parentClass);
            if ($parentReflection->hasMethod(__FUNCTION__)) {
                $parentMethod = $parentReflection->getMethod(__FUNCTION__);
                if ($parentMethod->isStatic()) {
                    /** @var array<string, string> $services */
                    $services = $parentMethod->invoke(null);
                }
            }
        }

        foreach ((new \ReflectionClass(self::class))->getMethods() as $method) {
            if (self::class !== $method->getDeclaringClass()->getName()) {
                continue;
            }

            $attribute = $method->getAttributes(SubscribedService::class)[0] ?? null;
            if (null === $attribute) {
                continue;
            }

            if (
                $method->isStatic()
                || $method->isAbstract()
                || $method->isGenerator()
                || $method->isInternal()
                || $method->getNumberOfRequiredParameters() > 0
            ) {
                throw new \LogicException(\sprintf('Cannot use "%s" on method "%s::%s()" (only non-static methods without required parameters are supported).', SubscribedService::class, self::class, $method->name));
            }

            $returnType = $method->getReturnType();
            if (null === $returnType) {
                throw new \LogicException(\sprintf('Cannot use "%s" on methods without a return type in "%s::%s()".', SubscribedService::class, self::class, $method->name));
            }

            $serviceType = $returnType instanceof \ReflectionNamedType ? $returnType->getName() : (string) $returnType;
            $serviceId = $attribute->newInstance()->key ?? self::class.'::'.$method->name;

            $services[$serviceId] = ($returnType->allowsNull() ? '?' : '').$serviceType;
        }

        return $services;
    }

    #[Required]
    public function setContainer(ContainerInterface $container): ContainerInterface|null
    {
        $this->container = $container;

        return null;
    }
}
