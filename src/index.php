<?php

require_once("utils/bootstrap.php");

$templateParams["title"] = "Centro studio - Home";
$templateParams["in_user_page"] = false;
$templateParams["main"] = "template/index.php";
//$templateParams["js"] = [ "js/some_script.js" ];
$templateParams["css"] = [ "css/index.css" ];

require 'template/skeleton.php';

?>
<!-- http://localhost/progetto_tec_web/src/index.php -->
<!-- da portatile usa http://localhost/progetto_tec_web/elaborato_Tecweb/src/login.php -->
<!-- admin.test@local -->
<!-- AdminPass123! -->
<!-- creare marcoZ@daje con mail zignani0@gmail.com pasw: 1111 -->
<!-- per cancellare un commento se sei admin: -->
<!-- http://localhost/progetto_tec_web/src/posts.php?idpost=ID_COMMENTO -->
<!-- l'ID_COMMENTO im base alla segnalazione si fa una query sul bd e poi si sostituisce il ID_COMMENTO con l'id del commento preso dalla tabella "commenti" -->