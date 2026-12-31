<?php

->whereRaw('price * count > ?', [1000])       // right: a placeholder
->whereRaw("price * count > $limit")          // wrong: an injection
->orderBy($request->query('sort'))            // wrong: check it against a list
