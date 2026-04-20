<?php
/*
Plugin Name: Lp Report
Description: Reporting LearnPress
Version: 1.0
*/
foreach (glob(plugin_dir_path(__FILE__) . 'includes/*.php') as $file) {
    require_once $file;
}