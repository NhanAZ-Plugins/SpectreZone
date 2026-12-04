<?php

declare(strict_types=1);

namespace jasonw4331\SpectreZone\item;

use jasonw4331\SpectreZone\SpectreZone;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\item\Releasable;
use pocketmine\player\Player;
use pocketmine\Server;

final class SpectreKey extends Item implements Releasable{
	public function __construct(ItemIdentifier $identifier, string $name = 'Spectre Key'){
		parent::__construct($identifier, $name);
	}

	public function getMaxStackSize() : int{
		return 1;
	}

	public function onReleaseUsing(Player $player, array &$returnedItems) : ItemUseResult{
		$plugin = Server::getInstance()->getPluginManager()->getPlugin('SpectreZone');
		if(!$plugin instanceof SpectreZone){
			return parent::onReleaseUsing($player, $returnedItems);
		}
		if($player->getWorld() === Server::getInstance()->getWorldManager()->getWorldByName('SpectreZone')){
			[$position, $viewDistance] = $plugin->getSavedInfo($player);
			$player->setViewDistance($viewDistance);
		}else{
			$plugin->savePlayerInfo($player);
			$position = $plugin->getSpectreSpawn($player);
			$player->setViewDistance(3);
		}
		$player->teleport($position);
		return parent::onReleaseUsing($player, $returnedItems);
	}

	/**
	 * Returns the number of ticks a player must wait before activating this item again.
	 */
	public function getCooldownTicks() : int{
		return 20 * 2; // 2 second hold for particles
	}

	public function canStartUsingItem(Player $player) : bool{
		return true;
	}
}
