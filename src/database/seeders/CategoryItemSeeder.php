<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;


class CategoryItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            //腕時計
            $item = Item::find(1);
            $item->categories()->attach([1,5,12]);
            //HDD
            $item = Item::find(2);
            $item->categories()->attach([2]);
            //玉ねぎ
            $item = Item::find(3);
            $item->categories()->attach([10]);
            //革靴
            $item = Item::find(4);
            $item->categories()->attach([1,5]);
            //ノートPC
            $item = Item::find(5);
            $item->categories()->attach([2]);
            //マイク
            $item = Item::find(6);
            $item->categories()->attach([2]);
            //ショルダーバッグ
            $item = Item::find(7);
            $item->categories()->attach([1,4]);
            //タンブラー
            $item = Item::find(8);
            $item->categories()->attach([10]);
            //コーヒーミル
            $item = Item::find(9);
            $item->categories()->attach([10]);
            //メイクセット
            $item = Item::find(10);
            $item->categories()->attach([4,6]);
    }
}
