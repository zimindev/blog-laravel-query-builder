<?php

DB::table('posts')
    ->where('is_published', true)
    ->where(fn ($query) => $query
        ->where('title', 'like', "%$word%")
        ->orWhere('text', 'like', "%$word%"))
    ->get();
