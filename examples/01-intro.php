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
