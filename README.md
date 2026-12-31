# Laravel Query Builder: where, join, groupBy and More 🔎

![Laravel Query Builder: where, join, groupBy and More](cover.png)

> Write safe SQL with the Laravel query builder: conditions, joins, grouping, chunks for big tables, transactions and debugging.

📖 Read on the blog: [blog.zimin.dev/laravel-query-builder-joins-aggregates](https://blog.zimin.dev/laravel-query-builder-joins-aggregates/)

▶️ Live demo: [zimindev.github.io/blog-laravel-query-builder](https://zimindev.github.io/blog-laravel-query-builder/)

Hi, friends! The query builder is SQL written in PHP. It is faster than Eloquent for reports, protects from injections and can be put together piece by piece. In the demo you also see the SQL it creates.

```php
<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Schema::create('orders', function ($table) {
    $table->id();
    $table->string('city');
    $table->integer('sum');
});
DB::table('orders')->insert([
    ['city' => 'Lviv', 'sum' => 300],
    ['city' => 'Chortkiv', 'sum' => 120],
    ['city' => 'Lviv', 'sum' => 450],
    ['city' => 'Kyiv', 'sum' => 90],
]);

$query = DB::table('orders')
    ->select('city')
    ->selectRaw('COUNT(*) AS count, SUM(sum) AS total')
    ->where('sum', '>=', 100)
    ->groupBy('city')
    ->orderByDesc('total');

echo $query->toRawSql(), "\n\n";
foreach ($query->get() as $row) {
    echo str_pad($row->city, 10), "$row->count orders, $row->total UAH\n";
}
echo "\nAverage: ", round(DB::table('orders')->avg('sum')), "\n";
```

## Read

```php
DB::table('posts')->get();                     // a collection of objects
DB::table('posts')->where('id', 5)->first();   // one or null
DB::table('posts')->find(5);
DB::table('posts')->where('id', 5)->value('title'); // one value
DB::table('posts')->pluck('title', 'id');      // [id => title]
DB::table('posts')->where('user_id', 1)->exists();
DB::table('posts')->count();
```

## Conditions

```php
->where('price', '>', 100)
->where('status', 'new')               // equals
->whereIn('city', ['Lviv', 'Kyiv'])
->whereBetween('sum', [100, 500])
->whereNull('deleted_at')
->whereDate('created_at', today())
->whereLike('title', '%coffee%')
```

## Brackets

```php
DB::table('posts')
    ->where('is_published', true)
    ->where(fn ($query) => $query
        ->where('title', 'like', "%$word%")
        ->orWhere('text', 'like', "%$word%"))
    ->get();
```

Without the closure `orWhere` would cancel the check for `is_published`, and visitors would find drafts. This is a very common mistake.

## Conditions that may not exist

```php
$products = DB::table('products')
    ->when($request->query('city'), fn ($query, $city) => $query->where('city', $city))
    ->when($request->boolean('cheap'), fn ($query) => $query->where('price', '<', 200))
    ->paginate(20);
```

## Join tables

```php
DB::table('posts')
    ->join('users', 'users.id', '=', 'posts.user_id')
    ->leftJoin('comments', 'comments.post_id', '=', 'posts.id')
    ->select('posts.id', 'posts.title', 'users.name as author')
    ->selectRaw('COUNT(comments.id) AS comments_count')
    ->groupBy('posts.id', 'posts.title', 'users.name')
    ->get();
```

## Write

```php
$id = DB::table('posts')->insertGetId(['title' => 'New']);

DB::table('posts')->where('id', $id)->update(['title' => 'Newer']);
DB::table('posts')->where('id', $id)->increment('views');
DB::table('posts')->where('id', $id)->delete();

// insert, and if there is such an email, update
DB::table('clients')->upsert($rows, uniqueBy: ['email'], update: ['name', 'phone']);
```

The query builder does not fill in `created_at` and `updated_at`, only Eloquent does that.

## A transaction

```php
DB::transaction(function () use ($from, $to, $sum) {
    DB::table('accounts')->where('id', $from)->decrement('balance', $sum);
    DB::table('accounts')->where('id', $to)->increment('balance', $sum);
}, attempts: 3);
```

An exception inside cancels everything.

## A million rows

```php
DB::table('orders')->orderBy('id')->chunkById(1000, function ($orders) {
    foreach ($orders as $order) { /* ... */ }
});
```

`get()` would try to put everything into memory.

## Raw SQL, but carefully

```php
->whereRaw('price * count > ?', [1000])       // right: a placeholder
->whereRaw("price * count > $limit")          // wrong: an injection
->orderBy($request->query('sort'))            // wrong: check it against a list
```

Values are protected and the names of columns are not.

## See the SQL

```php
$query->toRawSql();
$query->dd();
DB::listen(fn ($query) => logger($query->toRawSql(), ['ms' => $query->time]));
```

Read more: [the query builder in the Laravel documentation](https://laravel.com/docs/13.x/queries).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Laravel application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-laravel-playground](https://github.com/zimindev/blog-laravel-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-read.php](examples/02-read.php)
- [03-conditions.php](examples/03-conditions.php)
- [04-brackets.php](examples/04-brackets.php)
- [05-conditions-that-may-not-exist.php](examples/05-conditions-that-may-not-exist.php)
- [06-join-tables.php](examples/06-join-tables.php)
- [07-write.php](examples/07-write.php)
- [08-a-transaction.php](examples/08-a-transaction.php)
- [09-a-million-rows.php](examples/09-a-million-rows.php)
- [10-raw-sql-but-carefully.php](examples/10-raw-sql-but-carefully.php)
- [11-see-the-sql.php](examples/11-see-the-sql.php)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
