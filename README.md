# gateshard-sdk

# Example: Hello banner Plugin

A reference plugin demonstrating how to extend Gateshard using `gateshard/sdk`.

## Folder Structure
- `plugin.json` - Plugin metadata, author/support links, and PSR-4 entrypoint.
- `src/` - Core plugin PHP classes implementing `Gateshard\SDK+PluginInterface`.
- `src/routes/` - Route files automatically loaded on boot (`$router`, `$hooks`).
- `templates/` - Latte templates automatically register by `@id`.

## Local Development Setup

```bash
composer require --dev gateshard-sdk
