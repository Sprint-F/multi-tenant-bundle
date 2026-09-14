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
        #[AutowireIterator(TenantResolverInterface::class, indexAttribute: 'key')]
        private iterable $resolvers = [],
        private readonly array $order = [],
    ) {
    }

    public function resolveTenant(Request $request): ?TenantInterface
    {
        return null;
    }
}
