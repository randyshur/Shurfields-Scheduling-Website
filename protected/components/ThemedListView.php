<?php

/**
 * Allows global theming of CListView
 */
Yii::import('zii.widgets.CListView');

class ThemedListView extends CListView
{

  public function init()
  {
	  if($this->cssFile===null)
	  {
		  $file=Yii::app()->theme->baseUrl . "/css/listview.css";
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