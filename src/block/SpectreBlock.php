<?php

declare(strict_types=1);

namespace jasonw4331\SpectreZone\block;

use pocketmine\block\Block;

final class SpectreBlock extends Block{
	public function getLightLevel() : int{
		return 13;
	}
}
