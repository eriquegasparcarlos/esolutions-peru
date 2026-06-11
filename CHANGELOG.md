# Changelog

## [v1.0.0] - 2026-06-11
### Fixed
- Removed hardcoded `"version"` field from `composer.json` (caused Packagist to skip tags)
- Published to Packagist — `repositories` block no longer needed in consumer projects

### Added
- Initial release
- `RucValidator::validate($ruc)` — SUNAT modulo-11 digit verification
- `DniValidator::validate($dni)` — DNI format validation (8 digits, with optional 4-digit suffix)
- `NumberToLetterHelper::convertToLetter($number, $currency, $format)` — number to Spanish words for electronic invoices
- Supports range 0–999,999,999.99
- Multiple input formats: `1234.56`, `"1,234.56"`, `"1.234,56"`, `"1234,56"`
