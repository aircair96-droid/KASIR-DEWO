<?php

include "../../config/auth.php";

unset($_SESSION['cart']);

header("Location:index.php");
exit;