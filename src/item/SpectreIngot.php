<?php

declare(strict_types=1);

namespace jasonw4331\SpectreZone\item;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class SpectreIngot extends Item{
	public function __construct(ItemIdentifier $identifier, string $name = 'Spectre Ingot'){
		parent::__construct($identifier, $name);
	}
}
