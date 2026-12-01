[English](README.md) | [Português](README.pt.md)

![PHP](https://img.shields.io/badge/PHP-%20^8.3-777BB4)
![PHPStan-Level](https://img.shields.io/badge/PHPStan-Level%209-224488)
![License](https://img.shields.io/badge/License-MIT-777)

# Structure Contract

Contracts for structured data. This package defines only the boundaries shared
by immutable structures and schema validation; it carries no runtime behavior.

## ✨ Contracts

- **`ImmutableInterface`** — an immutable structure: creation from an array,
  safe nested access, presence checks (`has()`), array access, iteration and
  conversion back to a plain array.
- **`SchemaInterface`** — validates a payload against an expected structure,
  returning `true`/`false` and an optional error message.
- **`StructureExceptionInterface`** — the single exception marker every
  implementation uses, so failures are catchable through one type.

## 📦 Installation

```bash
composer require stougeiro/structure-contract
```

## 🔧 Implementations

- `stougeiro/structure-immutable` — immutable data structures.
- `stougeiro/structure-schema` — structural gate / schema validation.

## 🧠 Why?

Immutability and validation are complementary halves of structured data: one
freezes the structure, the other checks that the structure is the expected one.
Sharing a contract keeps both interoperable without coupling their releases.

## 🤝 Contributions

Contributions are welcome.
Feel free to open issues or submit pull requests.

<br>

[<img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" width="170"/>](https://www.buymeacoffee.com/stougeiro)
