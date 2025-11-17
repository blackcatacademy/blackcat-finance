<?php

declare(strict_types=1);

namespace BlackCat\Finance;

/**
 * Auto-generated descriptor stub to anchor blackcat-finance source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-finance';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Finance operations.',
            'integrations' => 'Accounting/invoicing connectors, integrates with billing/commerce/payout.',
            'status' => 'bootstrap',
        ];
    }
}
