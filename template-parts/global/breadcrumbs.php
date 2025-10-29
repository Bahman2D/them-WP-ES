<?php
/**
 * Template Part: Breadcrumbs
 * 
 * نمایش Breadcrumb Navigation
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

if (is_front_page()) {
    return;
}

echo eghbal_breadcrumb();
?>
