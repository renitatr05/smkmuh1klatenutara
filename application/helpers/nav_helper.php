<?php
function nav_active($segment, $class = 'active')
{
    $CI =& get_instance();
    return $CI->uri->segment(1) === $segment ? $class : '';
}
