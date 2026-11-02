<?php

declare(strict_types=1);

namespace cosmicpe\floatingtext\handler;

use cosmicpe\floatingtext\FloatingText;
use cosmicpe\floatingtext\FloatingTextEntity;

/**
 * Use this handler for event-driven updates.
 *
 * $handler = new FloatingTextFindAndReplaceEventHandler("{LAST_JOINED_PLAYER}", "Waiting for a player...");
 * public function onJoin(PlayerJoinEvent $event){
 *     $handler->setValue($event->getPlayer()->getName()); // replaces all {LAST_JOINED_PLAYER} strings in floating texts
 * }
 */
final class FloatingTextFindAndReplaceEventHandler implements FloatingTextHandler{

	/** @var array<int, FloatingTextEntity> */
	private array $entities = [];

	public function __construct(
		private string $find,
		private string $value = ""
	){}

	public function getValue() : string{
		return $this->value;
	}

	public function setValue(string $value) : void{
		if($this->value === $value){
			return;
		}
		$this->value = $value;
		foreach($this->entities as $entity){
			$this->updateEntity($entity);
		}
	}

	public function canHandle(FloatingText $text) : bool{
		return str_contains($text->line, $this->find);
	}

	public function updateEntity(FloatingTextEntity $entity) : void{
		$entity->setNameTag(str_replace($this->find, $this->value, $entity->getFloatingText()->line));
	}

	public function onSpawn(FloatingText $text, FloatingTextEntity $entity) : void{
		$this->entities[$entity->getId()] = $entity;
		$this->updateEntity($entity);
	}

	public function onDespawn(FloatingText $text, FloatingTextEntity $entity) : void{
		unset($this->entities[$entity->getId()]);
	}
}