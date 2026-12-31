<?php

$products = DB::table('products')
    ->when($request->query('city'), fn ($query, $city) => $query->where('city', $city))
    ->when($request->boolean('cheap'), fn ($query) => $query->where('price', '<', 200))
    ->paginate(20);
