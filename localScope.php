<?php
function text(){
    $y=19; //Local Scope
    echo "<p>variable in inside a function:$y</p>";
}
text();
  echo "<p>variable in outside a function:$y</p>";
?>
