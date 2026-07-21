<?php

/**
 * Allows global theming of CGridView
 */
Yii::import('zii.widgets.grid.CGridView');

class ThemedGridView extends CGridView
{

  public function init()
  {
	  if($this->cssFile===null)
	  {
		  $file=Yii::app()->theme->baseUrl . "/css/gridview.css";
		  //$this->cssFile=Yii::app()->getAssetManager()->publish($file);
		  $this->cssFile=$file;
	  }
	  
	  //if($this->pager===null)
	  //{
		  $pager=array(
		//'header'         => 'linda',
		'cssFile'=>Yii::app()->theme->baseUrl . '/css/pager.css');
		  //$this->cssFile=Yii::app()->getAssetManager()->publish($file);
		  $this->pager=$pager;
		 
	  //}

 	  parent::init();
  }
}