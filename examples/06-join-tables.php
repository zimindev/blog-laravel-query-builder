<?php

DB::table('posts')
    ->join('users', 'users.id', '=', 'posts.user_id')
    ->leftJoin('comments', 'comments.post_id', '=', 'posts.id')
    ->select('posts.id', 'posts.title', 'users.name as author')
    ->selectRaw('COUNT(comments.id) AS comments_count')
    ->groupBy('posts.id', 'posts.title', 'users.name')
    ->get();
