# ResourcePackManager instructions

Follow the [AxolotlBucketLabs skill](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/SKILL.md) for Axolotl-PM and PHP library work. Read its [writing style](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/references/writing-style.md) before editing human-facing text.

- Keep the PHP API compatible with PHP 8.4 and Axolotl-PM.
- Keep PHPStan at maximum level with zero errors.
- Preserve pack source files under each consumer's `resources/<PluginName>/` directory.
- Keep UUID and content conflicts from replacing another plugin's pack.
- Validate the library and at least one consuming PHAR when changing compilation or registration behavior.
- Make focused Conventional Commits and preserve unrelated changes.
