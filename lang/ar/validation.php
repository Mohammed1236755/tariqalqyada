<?php

use Illuminate\Http\Request;

if (app(Request::class)->is('api/*')) {
    return  require_once 'validation-line.php';
} else {
    return  require_once 'validation-inline.php';
}