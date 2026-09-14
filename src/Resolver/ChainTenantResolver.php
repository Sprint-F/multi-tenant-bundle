<?php

namespace SprintF\Bundle\MultiTenant\Resolver;

use SprintF\Bundle\MultiTenant\Tenant\TenantInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\HttpFoundation\Request;

/**
 * Резолвер арендатора, представляющий собой цепочку резолверов.
 */
class ChainTenantResolver implements TenantResolverInterface
{
    public function __construct(
        #[AutowireIterator('sprintf.multitenant.resolver', indexAttribute: 'key')]
        private iterable $resolvers = [],
        private readonly array $order = [],
    ) {
    }

    public function resolveTenant(Request $request): ?TenantInterface
    {
        $resolvers = iterator_to_array($this->resolvers, preserve_keys: true);

        foreach ($this->order as $key) {
            if (isset($resolvers[$key])) {
                /** @var TenantResolverInterface $resolver */
                $resolver = $resolvers[$key];
                $tenant = $resolver->resolveTenant($request);
                if (null !== $tenant) {
                    return $tenant;
                }
            }
        }

        return null;
    }
}
