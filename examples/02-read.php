<?php

DB::table('posts')->get();                     // a collection of objects
DB::table('posts')->where('id', 5)->first();   // one or null
DB::table('posts')->find(5);
DB::table('posts')->where('id', 5)->value('title'); // one value
DB::table('posts')->pluck('title', 'id');      // [id => title]
DB::table('posts')->where('user_id', 1)->exists();
DB::table('posts')->count();
