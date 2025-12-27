<?php

function side_nav($title, $items, $columns = 1) {
	$output = '<h2>' . $title . '</h2>';
	$output .= '<div id="nav">';
	
	$output .= '<div class="nav_list"><ul>';
	$itemCounter = 0;
	foreach ($items as $item) {
		$itemCounter++;
		if ((count($items) / $itemCounter) % $columns == 0) {
			//echo "<strong>New Column: " . $itemCounter . "</strong><br />";
//		if (count($items) % $columns == 0) {
			$output .= '</ul></div>';
			$output .= '<div class="nav_list"><ul>';
		}
		$output .= '<li>' . link_to($item->name, array('controller' => strtolower($title), 'action' => $item->key)) . '</li>';
	}
	$output .= '</ul></div>';
	
	$output .= '</div>';
	
	return $output;
	/*
	<h2><?= $title ?></h2>
	<div id="nav">

		<div class="nav_list">
	    	<ul>
	        	<? foreach($items as $item): ?>
				<li><?= link_to($item->name, array('controller' => strtolower($title), 'action' => $item->key))?>
	            <? endforeach ?>
			</ul>
		</div>
	</div>
	*/
}