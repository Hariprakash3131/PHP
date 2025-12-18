<?php
$x=10; //Global scope

function text(){
    echo "<p>Variable in inside a function:$x</p>";

}
text();
   echo "<p> variable in outside a function:$x</p>";

?>