<?php

namespace SprintF\Bundle\MultiTenant\Resolver;

use SprintF\Bundle\MultiTenant\Registry\TenantRegistryInterface;
use SprintF\Bundle\MultiTenant\Tenant\TenantInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\HttpFoundation\Request;

/**
 * Резолвер арендатора на основе хоста запроса и домена, заданного в данных арендатора в БД.
 */
#[AutoconfigureTag(attributes: ['key' => 'domain'])]
class DomainTenantResolver implements TenantResolverInterface
{
    public function __construct(
        private readonly TenantRegistryInterface $registry,
    ) {
    }

    public function resolveTenant(Request $request): ?TenantInterface
    {
        $host = $request->getHost();

        if (str_contains($host, ':')) {
            $host = explode(':', $host)[0];
        }
        $host = trim(strtolower($host));

        return $this->registry->findOneByDomain($host);
    }
}
