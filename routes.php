<?php

require_once __DIR__.'/router.php';


get('/', 'view/index.php');

post('/create', '/include/create.php');
get('/create', '/include/create.php');

get('/edit', '/include/edit.php');
post('/edit', '/include/edit.php'); 
get('/delete', '/include/delete.php'); 
post('/delete', '/include/delete.php'); 


any('/404','view/404.php');