<?php

declare(strict_types=1);

namespace jasonw4331\SpectreZone\item;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class Ectoplasm extends Item{
	public function __construct(ItemIdentifier $identifier, string $name = 'Ectoplasm'){
		parent::__construct($identifier, $name);
	}
}
