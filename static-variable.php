<?php
function myStatic(){
    static $y=0;
   echo $y;
    $y++;
}


myStatic();
myStatic();
myStatic();
myStatic();

//output:0123
?>