[English](README.md) | [Português](README.pt.md)

![PHP](https://img.shields.io/badge/PHP-%20^8.3-777BB4)
![PHPStan-Level](https://img.shields.io/badge/PHPStan-Level%209-224488)
![License](https://img.shields.io/badge/License-MIT-777)

# Structure Contract

Contratos para dados estruturados. Este pacote define apenas as fronteiras
compartilhadas por estruturas imutáveis e validação de schema; não carrega
comportamento de runtime.

## ✨ Contratos

- **`ImmutableInterface`** — uma estrutura imutável: criação a partir de array,
  acesso aninhado seguro, verificação de presença (`has()`), acesso por array,
  iteração e conversão de volta para array plano.
- **`SchemaInterface`** — valida um payload contra uma estrutura esperada,
  retornando `true`/`false` e uma mensagem de erro opcional.
- **`StructureExceptionInterface`** — o marcador único de exceção usado por
  todas as implementações, permitindo capturar falhas por um único tipo.

## 📦 Instalação

```bash
composer require stougeiro/structure-contract
```

## 🔧 Implementações

- `stougeiro/structure-immutable` — estruturas de dados imutáveis.
- `stougeiro/structure-schema` — gate estrutural / validação de schema.

## 🧠 Por quê?

Imutabilidade e validação são metades complementares de dados estruturados: uma
congela a estrutura, a outra verifica se a estrutura é a esperada. Compartilhar
um contrato mantém as duas interoperáveis sem acoplar seus releases.

## 🤝 Contribuições

Contribuições são bem-vindas.
Sinta-se à vontade para abrir issues ou enviar pull requests.

<br>

[<img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" width="170"/>](https://www.buymeacoffee.com/stougeiro)
