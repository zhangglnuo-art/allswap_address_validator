# AllSwap Address Validator

Zero-telemetry Nextcloud app (`AGPL-3.0-or-later`) providing local verification of cryptocurrency wallet address syntax, deterministic checksums, mandatory custodial destination tags/memos, and lookalike address-poisoning attempts across **12 core blockchain families** (`EVM`, `BTC`, `SOL`, `XRP`, `XLM`, `ATOM`, `TON`, `TRX`, `SUI`, `APT`, `HBAR`, `EOS`).

Documentation and interactive checker: [AllSwap Address Validator](https://allswap.io/tools/address-validator) | [AllSwap Docs](https://allswap.io/docs).

## Features

- Deterministic checksum verification (`Base58Check`, `Bech32` / `Bech32m`, `CRC16-XModem`)
- Mandatory custodial tag enforcement (`XRP`, `XLM`, `ATOM`, `TON`, `HBAR`, `EOS`)
- Address-poisoning prefix/suffix lookalike alerts against trusted baseline addresses
- Authenticated Nextcloud AppFramework REST endpoints (`GET /api/v1/rules`, `POST /api/v1/validate`)
