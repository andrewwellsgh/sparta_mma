<?php
function echo_links() {
    global $link_array;
        foreach ($link_array as $array_item) {
        echo '<a href="#'.strtolower($array_item).'"><li>'.$array_item.'</li></a>';
    }
}
?>