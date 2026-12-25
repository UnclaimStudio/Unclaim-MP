<?php

namespace pocketmine\command\defaults;

use pocketmine\command\CommandSender;
use pocketmine\command\defaults\VanillaCommand;
use pocketmine\lang\Translatable;
use pocketmine\permission\DefaultPermissionNames;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class ReloadPluginsCommand extends VanillaCommand{

	public function __construct(){
		parent::__construct(
			"reload",
			"Reloads plugins",
			/** @lang text */
			"/reload <plugin>",
			[]);
		$this->setPermission(DefaultPermissionNames::COMMAND_RELOAD_PLUGIN);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args){
		$pluginManager = Server::getInstance()->getPluginManager();
		if(isset($args[0])){
			$plugin = $pluginManager->getPlugin($args[0]);
			$pluginManager->reloadPlugin($plugin);
			$sender->sendMessage("1");
		}
		else {
			$sender->sendMessage(TextFormat::RED . "Usage: /reload <plugin>");
		}
	}
}