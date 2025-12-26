<?php
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    echo "mod_rewrite enabled: " . (in_array('mod_rewrite', $modules) ? 'YES' : 'NO');
} else {
    echo "Cannot check modules. Check .htaccess manually.";
}