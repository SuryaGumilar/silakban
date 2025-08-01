<?php

use App\Http\Middleware\CheckRole;

$middleware = new CheckRole;
dd('Middleware ditemukan dan berhasil di-load.');