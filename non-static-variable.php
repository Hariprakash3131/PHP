<?php
function non_static(){
    $x=0;
echo $x;
$x++;
}

non_static();
non_static();
non_static();

//OutPut: 000
?>
