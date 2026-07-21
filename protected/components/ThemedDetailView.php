<?php

/**
 * Allows global theming of CDetailView
 */
Yii::import('zii.widgets.CDetailView');

class ThemedDetailView extends CDetailView
{

  public function init()
  {
	  if($this->cssFile===null)
	  {
		  $file=Yii::app()->theme->baseUrl . "/css/detailview.css";
		  //$this->cssFile=Yii::app()->getAssetManager()->publish($file);
		  $this->cssFile=$file;
	  }

 	  parent::init();
  }
}