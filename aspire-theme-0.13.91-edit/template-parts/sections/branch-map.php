<?php
/** Backwards-compatible section entrypoint for Aspire Network map. */
declare(strict_types=1);
if(!defined('ABSPATH')){exit;}
get_template_part('template-parts/map/branch-map',null,isset($args)&&is_array($args)?$args:array());
