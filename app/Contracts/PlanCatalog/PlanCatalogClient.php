<?php

namespace App\Contracts\PlanCatalog;

interface PlanCatalogClient
{
    /**
     * @return list<array<string, mixed>>
     */
    public function fetchAirtimePlans(): array;

    /**
     * @param  non-empty-string  $networkPathSegment  Upstream path segment, e.g. MTN, AIRTEL, GLO, 9MOBILE
     * @return list<array<string, mixed>>
     */
    public function fetchDataPlans(string $networkPathSegment): array;
}
