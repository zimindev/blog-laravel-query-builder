<?php

DB::table('orders')->orderBy('id')->chunkById(1000, function ($orders) {
    foreach ($orders as $order) { /* ... */ }
});
