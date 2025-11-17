<?php

declare(strict_types=1);

namespace BlackCat\Finance\Ledger;

use BlackCat\Finance\Contracts\LedgerAdapterInterface;

final class LedgerAdapter implements LedgerAdapterInterface
{
    /**
     * @var array<int,array<string,mixed>>
     */
    private array $entries = [];

    public function createEntry(string $account, float $amount, string $currency, array $meta = []): void
    {
        $this->entries[] = [
            'account' => $account,
            'amount' => $amount,
            'currency' => $currency,
            'meta' => $meta,
        ];
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function entries(): array
    {
        return $this->entries;
    }
}
