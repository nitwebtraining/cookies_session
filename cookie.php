<?php
// Cookie set
setcookie("username", "John Doe", time() + 3600); // expire 1 hour

// Cookie unset
if(isset($_COOKIE['username'])){
    echo "Cookie Value: " . $_COOKIE['username'];
} else {
    echo "No cookie found!";
}

// Cookie delete
setcookie("username", "", time()-3600);
echo "Cookie deleted!";