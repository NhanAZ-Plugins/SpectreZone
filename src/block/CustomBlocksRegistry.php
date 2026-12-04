<?php
declare(strict_types=1);

namespace jasonw4331\SpectreZone\block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\inventory\CreativeCategory;
use function assert;

/**
 * This registry keeps the plugin's typed accessors separate from Customies'
 * server-facing registration API.
 */
final class CustomBlocksRegistry{
	private const SPECTRE_BLOCK_ID = 'spectrezone:spectre_block';
	private const SPECTRE_CORE_ID = 'spectrezone:spectre_core';

	private static ?BlockRegistry $registry = null;

	public static function register(BlockRegistry $blocks) : void{
		if(self::$registry !== null){
			throw new \LogicException('SpectreZone blocks have already been registered');
		}

		$blocks->register(BlockDefinition::fullCube(
			identifier: self::SPECTRE_BLOCK_ID,
			factory: static fn(int $typeId) : SpectreBlock => new SpectreBlock(
				new BlockIdentifier($typeId),
				'Spectre Block',
				new BlockTypeInfo(BlockBreakInfo::indestructible())
			),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::CONSTRUCTION),
			textureKey: self::SPECTRE_BLOCK_ID,
		));
		$blocks->register(BlockDefinition::fullCube(
			identifier: self::SPECTRE_CORE_ID,
			factory: static fn(int $typeId) : SpectreCoreBlock => new SpectreCoreBlock(
				new BlockIdentifier($typeId),
				'Spectre Core',
				new BlockTypeInfo(BlockBreakInfo::indestructible())
			),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::CONSTRUCTION),
			textureKey: self::SPECTRE_CORE_ID,
		));

		self::$registry = $blocks;
	}

	public static function SPECTRE_BLOCK() : Block{
		$block = self::getRegistry()->get(self::SPECTRE_BLOCK_ID);
		assert($block instanceof SpectreBlock);
		return $block;
	}

	public static function SPECTRE_CORE() : Block{
		$block = self::getRegistry()->get(self::SPECTRE_CORE_ID);
		assert($block instanceof SpectreCoreBlock);
		return $block;
	}

	private static function getRegistry() : BlockRegistry{
		return self::$registry ?? throw new \LogicException('SpectreZone blocks are not registered');
	}
}
