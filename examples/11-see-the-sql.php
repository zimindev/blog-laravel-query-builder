<?php

$query->toRawSql();
$query->dd();
DB::listen(fn ($query) => logger($query->toRawSql(), ['ms' => $query->time]));
