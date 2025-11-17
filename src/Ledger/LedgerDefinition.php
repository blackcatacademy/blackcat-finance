<?php

declare(strict_types=1);

namespace BlackCat\Finance\Ledger;

use InvalidArgumentException;

final class LedgerDefinition
{
    private function __construct(
        private readonly string $id,
        private readonly string $currency,
        private readonly array $accounts
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'currency'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Ledger missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['currency'],
            array_map('strval', $payload['accounts'] ?? [])
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function currency(): string
    {
        return $this->currency;
    }

    /**
     * @return string[]
     */
    public function accounts(): array
    {
        return $this->accounts;
    }
}
