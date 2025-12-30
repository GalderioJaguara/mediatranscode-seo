<?php
require("functions.php");
$uri = $_SERVER['REQUEST_URI'];

$uriBase = explode('?', $uri)[0];


if ($uriBase == "/") {
  require("views/home.php");
} elseif ($uriBase == "/converter") {
  require("views/converter.php");
}
