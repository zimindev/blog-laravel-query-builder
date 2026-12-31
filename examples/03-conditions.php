<?php

->where('price', '>', 100)
->where('status', 'new')               // equals
->whereIn('city', ['Lviv', 'Kyiv'])
->whereBetween('sum', [100, 500])
->whereNull('deleted_at')
->whereDate('created_at', today())
->whereLike('title', '%coffee%')
