<?php

declare(strict_types=1);

namespace BlackCat\Finance\Config;

use BlackCat\Finance\Ledger\LedgerDefinition;
use BlackCat\Finance\Invoicing\InvoiceTemplate;
use InvalidArgumentException;

final class FinanceConfig
{
    /**
     * @param LedgerDefinition[] $ledgers
     * @param InvoiceTemplate[] $invoices
     */
    private function __construct(
        private readonly array $ledgers,
        private readonly array $invoices,
        private readonly string $storagePath
    ) {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Finance config not found: {$path}");
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $payload = match ($ext) {
            'php' => require $path,
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            'yml', 'yaml' => self::parseYaml($path),
            default => throw new InvalidArgumentException("Unsupported config format: {$ext}"),
        };

        if (!is_array($payload)) {
            throw new InvalidArgumentException("Finance config must return array");
        }

        $payload = self::resolvePlaceholders($payload);

        $ledgers = [];
        foreach ($payload['ledgers'] ?? [] as $ledger) {
            $ledgers[] = LedgerDefinition::fromArray($ledger);
        }

        $invoices = [];
        foreach ($payload['invoice_templates'] ?? [] as $template) {
            $invoices[] = InvoiceTemplate::fromArray($template);
        }

        return new self(
            $ledgers,
            $invoices,
            (string) ($payload['storage_path'] ?? __DIR__ . '/../../var')
        );
    }

    /**
     * @return LedgerDefinition[]
     */
    public function ledgers(): array
    {
        return $this->ledgers;
    }

    /**
     * @return InvoiceTemplate[]
     */
    public function invoiceTemplates(): array
    {
        return $this->invoices;
    }

    public function storagePath(): string
    {
        return $this->storagePath;
    }

    private static function parseYaml(string $path): array
    {
        if (!function_exists('yaml_parse_file')) {
            throw new InvalidArgumentException('ext-yaml required to parse finance config');
        }

        $parsed = yaml_parse_file($path);
        if (!is_array($parsed)) {
            throw new InvalidArgumentException("Invalid YAML config {$path}");
        }

        return $parsed;
    }

    private static function resolvePlaceholders(mixed $value): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $m)) {
                return getenv($m[1]) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $m)) {
                return is_file($m[1]) ? trim((string) file_get_contents($m[1])) : '';
            }
            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolvePlaceholders($inner);
            }
            return $resolved;
        }

        return $value;
    }
}
