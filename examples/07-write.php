<?php

$id = DB::table('posts')->insertGetId(['title' => 'New']);

DB::table('posts')->where('id', $id)->update(['title' => 'Newer']);
DB::table('posts')->where('id', $id)->increment('views');
DB::table('posts')->where('id', $id)->delete();

// insert, and if there is such an email, update
DB::table('clients')->upsert($rows, uniqueBy: ['email'], update: ['name', 'phone']);
