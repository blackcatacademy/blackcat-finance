# BlackCat Finance Ops

Repo pro finanční integrace (accounting, invoicing), bridging to billing/commerce/payout.

## Stage 1 – Deliverables ✅

- `config/example.finance.php` + `FinanceConfig` (ledgers, invoice templates).
- `LedgerDefinition` + `InvoiceTemplate` modely, `LedgerAdapter`, `FinanceMetrics`.
- CLI `bin/finance`: `ledger:list`, `invoice:list`, `ledger:entry`, `metrics`.
- Připravené storage hooks (`var/`) pro budoucí export do `blackcat-data`, `blackcat-analytics`, `blackcat-payout`.

### Quick start

```bash
export BLACKCAT_FINANCE_CONFIG=blackcat-finance/config/example.finance.php

blackcat-finance/bin/finance $BLACKCAT_FINANCE_CONFIG ledger:list
blackcat-finance/bin/finance $BLACKCAT_FINANCE_CONFIG invoice:list
blackcat-finance/bin/finance $BLACKCAT_FINANCE_CONFIG ledger:entry cash 100 USD
```
