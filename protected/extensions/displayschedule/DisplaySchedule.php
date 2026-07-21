<?php

class DisplaySchedule extends CWidget
{
	public function init()
	{
		parent::init();
	}
	
	public function run()
	{
		$this->renderFile($this->getViewPath() . '/displaySchedule');
	}
}
