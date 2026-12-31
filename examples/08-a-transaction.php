<?php

DB::transaction(function () use ($from, $to, $sum) {
    DB::table('accounts')->where('id', $from)->decrement('balance', $sum);
    DB::table('accounts')->where('id', $to)->increment('balance', $sum);
}, attempts: 3);
