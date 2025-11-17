<?php

declare(strict_types=1);

namespace BlackCat\Finance\Invoicing;

use InvalidArgumentException;

final class InvoiceTemplate
{
    private function __construct(
        private readonly string $id,
        private readonly string $description,
        private readonly string $currency,
        private readonly array $lineItems
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'currency'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Invoice template missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) ($payload['description'] ?? ''),
            (string) $payload['currency'],
            array_values($payload['line_items'] ?? [])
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
     * @return array<int,mixed>
     */
    public function lineItems(): array
    {
        return $this->lineItems;
    }
}
