<?php

namespace pocketmine\command\defaults;

use pocketmine\command\CommandSender;
use pocketmine\command\defaults\VanillaCommand;
use pocketmine\lang\Translatable;
use pocketmine\permission\DefaultPermissionNames;
use pocketmine\Server;

class ReloadPluginsCommand extends VanillaCommand{


	public function __construct()
	{ parent::__construct(
		"reload",
		"Reloads plugins",
		/** @lang text */
		"/reload <plugin>",
		[]);
		$this->setPermission(DefaultPermissionNames::COMMAND_RELOAD_PLUGIN);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args){
		$plugin = $args[0];
		Server::getInstance()->getLogger()->info("Reloading plugin: {$plugin->getName()}");
		Server::getInstance()->getPluginManager()->reloadPlugin($plugin);
		Server::getInstance()->getLogger()->info("Reloaded plugin: {$plugin->getName()} by {$sender->getName()}");
		$sender->sendMessage("1");
	}
}