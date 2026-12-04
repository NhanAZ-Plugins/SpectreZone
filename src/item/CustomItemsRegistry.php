<?php
declare(strict_types=1);

namespace jasonw4331\SpectreZone\item;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\inventory\CreativeCategory;
use function assert;

/**
 * This registry keeps the plugin's typed accessors separate from Customies'
 * server-facing registration API.
 */
final class CustomItemsRegistry{
	private const ECTOPLASM_ID = 'spectrezone:ectoplasm';
	private const SPECTRE_INGOT_ID = 'spectrezone:spectre_ingot';
	private const SPECTRE_KEY_ID = 'spectrezone:spectre_key';

	private static ?ItemRegistry $registry = null;

	public static function register(ItemRegistry $items) : void{
		if(self::$registry !== null){
			throw new \LogicException('SpectreZone items have already been registered');
		}

		$creativeInfo = new CreativeInventoryInfo(CreativeCategory::ITEMS);
		$items->register(ItemDefinition::simple(
			identifier: self::ECTOPLASM_ID,
			factory: static fn(int $typeId) : Ectoplasm => new Ectoplasm(new ItemIdentifier($typeId)),
			creativeInfo: $creativeInfo,
		));
		$items->register(ItemDefinition::simple(
			identifier: self::SPECTRE_INGOT_ID,
			factory: static fn(int $typeId) : SpectreIngot => new SpectreIngot(new ItemIdentifier($typeId)),
			creativeInfo: $creativeInfo,
		));
		$items->register(new ItemDefinition(
			identifier: self::SPECTRE_KEY_ID,
			factory: static fn(int $typeId) : SpectreKey => new SpectreKey(new ItemIdentifier($typeId)),
			components: ItemComponents::create()
				->icon(self::SPECTRE_KEY_ID)
				->maxStackSize(1)
				->throwable(doSwingAnimation: true),
			creativeInfo: $creativeInfo,
		));

		self::$registry = $items;
	}

	public static function ECTOPLASM() : Ectoplasm{
		$item = self::getRegistry()->get(self::ECTOPLASM_ID);
		assert($item instanceof Ectoplasm);
		return $item;
	}

	public static function SPECTRE_INGOT() : SpectreIngot{
		$item = self::getRegistry()->get(self::SPECTRE_INGOT_ID);
		assert($item instanceof SpectreIngot);
		return $item;
	}

	public static function SPECTRE_KEY() : SpectreKey{
		$item = self::getRegistry()->get(self::SPECTRE_KEY_ID);
		assert($item instanceof SpectreKey);
		return $item;
	}

	private static function getRegistry() : ItemRegistry{
		return self::$registry ?? throw new \LogicException('SpectreZone items are not registered');
	}
}
