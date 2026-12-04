# SpectreZone

SpectreZone gives each player a private room in a custom-generated Spectre Zone dimension. It is a maintained Axolotl-PM port of the original plugin by jasonw4331 and keeps the `spectrezone:*` item and block identifiers stable.

## Features

- A custom Spectre Zone dimension with separated player rooms.
- The Ectoplasm, Spectre Ingot, and Spectre Key items.
- Spectre Block and Spectre Core custom blocks.
- Three crafting recipes for the custom items.
- A generated resource pack registered through ResourcePackManager.

## Requirements

- Axolotl-PM `5.51.3` or a later API 5 build that supports the current Customies API.
- PHP `8.4` or newer.
- Customies from [AxolotlBucketLabs/Customies](https://github.com/AxolotlBucketLabs/Customies), loaded at `STARTUP`.
- DevTools `4.x` for folder loading and PHAR builds.
- ResourcePackManager `2.1.0` source from [revision `f26958a`](https://github.com/AxolotlBucketLabs/ResourcePackManager/commit/f26958a56e81b08f317187e85f175f278f1fdbd2).

## Installation

1. Install the current Customies PHAR in the server's `plugins/` directory.
2. Install [DevTools](https://github.com/AxolotlBucketLabs/DevTools/releases/latest) as `plugins/DevTools.phar`.
3. Put the `ResourcePackManager` virion in the server's `virions/` directory. This repository includes the pinned development source under `virions/ResourcePackManager` for local builds and folder loading.
4. Put the SpectreZone folder in `plugins/` and restart Axolotl-PM.
5. Run `/devtools doctor SpectreZone` and `/devtools build SpectreZone` when a standalone PHAR is needed.

SpectreZone builds `plugin_data/SpectreZone/SpectreZone.mcpack` and registers it with Axolotl-PM. The pack is not forced because the testing server keeps `force_resources` disabled.

## Configuration

The default configuration is stored in `resources/config.yml`.

| Key | Meaning |
| --- | --- |
| `Chunk Offset` | Number of empty chunks between usable rooms. The value must be zero or greater. |
| `Default Height` | Height of the room floor opening. The value must be between `2` and `255`. |

## Development checks

Install the locked development dependencies and run PHPStan at maximum level:

```sh
composer install
composer analyse
```

The GitHub Actions workflow also builds the plugin with DevTools, analyzes it against Axolotl-PM `5.51.3`, and scans the current Customies source.

## Compatibility

This fork targets Axolotl-PM and the current AxolotlBucketLabs Customies API. It does not claim compatibility with upstream PocketMine-MP. The Customies integration is intentionally a breaking migration from the historical `customiesdevs\customies` API.
