<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Scorename;

class ScorenameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 清空现有数据
        Scorename::truncate();

        // 创建测试数据
        $names = ['张三', '李四', '王五', '赵六', '钱七', '孙八', '周九', '吴十', '郑十一', '王十二', '李十三', '张十四', '刘十五', '陈十六', '杨十七', '黄十八', '赵十九', '吴二十'];

        foreach ($names as $name) {
            Scorename::create([
                'name' => $name,
                'score' => rand(60, 100)
            ]);
        }
    }
}
