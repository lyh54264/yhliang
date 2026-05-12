<?php

namespace App\Http\Controllers;

use App\Models\Scorename;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    /**
     * 显示学生成绩列表，支持搜索和分页
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');

        // 查询数据，支持搜索和分页
        $query = Scorename::query();

        if ($keyword) {
            $query->where('name', 'like', "%{$keyword}%");
        }

        $scores = $query->paginate(8);

        // 将搜索关键词回传给视图
        return view('scores.index', compact('scores', 'keyword'));
    }

    /**
     * 添加新的学生成绩
     */
    public function store(Request $request)
    {
        // 表单验证
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100'
        ]);

        // 创建新记录
        Scorename::create($validated);

        return redirect('/scores')->with('success', '添加成功！');
    }

    /**
     * 更新学生姓名和成绩
     */
    public function update(Request $request, $id)
    {
        // 表单验证
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100'
        ]);

        // 更新记录
        $score = Scorename::findOrFail($id);
        $score->update($validated);

        return redirect('/scores')->with('success', '更新成功！');
    }

    /**
     * 删除学生成绩
     */
    public function destroy($id)
    {
        $score = Scorename::findOrFail($id);
        $score->delete();

        return redirect('/scores')->with('success', '删除成功！');
    }
}
