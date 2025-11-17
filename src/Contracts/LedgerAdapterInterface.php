<?php

declare(strict_types=1);

namespace BlackCat\Finance\Contracts;

interface LedgerAdapterInterface
{
    public function createEntry(string $account, float $amount, string $currency, array $meta = []): void;
}
