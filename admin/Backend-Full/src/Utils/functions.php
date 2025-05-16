<?php

function setUnescapedAndPrettyJsonFlags(array $array): string | false
{
    // Set JSON_UNESCAPED_UNICODE and JSON_PRETTY_PRINT flags for all JSON responses
    return json_encode($array, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

// Login function
function hasOnlyEmailAndPassword(object $obj): bool
{
    $props = get_object_vars($obj);
    $expected = ['email', 'password', 'remember_me'];

    // So sánh số lượng và key names
    return count($props) === 3 && !array_diff_key(array_flip($expected), $props);
}
