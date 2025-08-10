<?php

namespace Sessions;

use pocketmine\plugin\PluginBase;
use pocketmine\Server;
use pocketmine\Player;

class Sessions extends PluginBase{
	
	public static $sessions = [];
	private static $instance;
	
	public function onEnable() : void{
		self::$instance = $this;
	}

	public static function registerSession($player, $session) : void{
		
		//Test::reg($player, $session);
		self::$instance->startTask($player, $session);
	}
	
	public function startTask($player, $session){
		$this->getScheduler()->scheduleRepeatingTask(new Task($this, $player, $session), 1);
	}
	
	public static function register($player, $session){
		
		self::$sessions[strtolower($player->getName())] = $session;
	}
	
	public static function unregisterSession($player){
		
		if(isset(self::$sessions[strtolower($player->getName())])){
			
			unset(self::$sessions[strtolower($player->getName())]);
		}
	}
	
	public static function getSessions() : ?array{
		
		return self::$sessions;
	}
}

class Test{
	
	public static function reg($player, $session){
		
		Sessions::register($player, $session);
		return true;
	}
}

class Task extends \pocketmine\scheduler\Task{
	
	public function __construct($main, Player $player, $session){
		
		$this->main = $main;
		$this->player = $player;
		$this->session = $session;
	}
	
	public function onRun(int $tick) : void{
		//var_dump("a");
		if(isset(Sessions::getSessions()[strtolower($this->player->getName())])){
			//var_dump("registrou");
			//var_dump(Sessions::getSessions());
			$this->session->init();
			$this->main->getScheduler()->cancelTask($this->getTaskId());
			return;
		}
		
		Sessions::register($this->player, $this->session);	
	}
  }