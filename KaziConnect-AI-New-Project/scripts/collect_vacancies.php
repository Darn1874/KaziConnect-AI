<?php
require dirname(__DIR__).'/app/bootstrap.php';if(PHP_SAPI!=='cli')exit("CLI only\n");Collector::run();echo "Collection complete ".date(DATE_ATOM)."\n";
