<?php

function link_to_manufacturer($name, $key, $class) {
	return link_to($name, array('controller' => 'manufacturers', 'action' => $key, 'class' => $class));
}

function link_to_service($name, $key, $class) {
	return link_to($name, array('controller' => 'services', 'action' => $key, 'class' => $class));
}