<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>学生成绩</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }

        /* 搜索框和添加按钮样式 */
        .header-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .search-box {
            flex: 1;
            min-width: 200px;
        }
        .search-box input {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #667eea;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .add-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .add-btn:hover {
            background: #5a5fcf;
        }

        /* 表格样式 */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #667eea;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .score {
            font-weight: bold;
            color: #667eea;
        }

        /* 按钮样式 */
        .btn {
            padding: 5px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 5px;
            transition: all 0.3s;
        }
        .btn-edit {
            background: #28a745;
            color: white;
        }
        .btn-edit:hover {
            background: #218838;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
        }

        /* 分页样式 */
        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .pagination li {
            margin: 0 5px;
            list-style: none;
            display: inline-block;
        }
        .pagination a, .pagination span {
            padding: 8px 12px;
            text-decoration: none;
            color: #667eea;
            border: 1px solid #ddd;
            border-radius: 4px;
            transition: all 0.3s;
        }
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        .pagination .active span {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .pagination .disabled {
            color: #ccc;
            cursor: not-allowed;
        }
        .pagination .disabled:hover {
            background: transparent;
            color: #ccc;
        }

        /* Modal 样式 */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            max-width: 90%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .modal-header {
            margin-bottom: 20px;
        }
        .modal-header h2 {
            color: #333;
            margin: 0;
        }
        .modal-body {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-cancel:hover {
            background: #5a6268;
        }
        .btn-submit {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-submit:hover {
            background: #5a5fcf;
        }
        .btn-submit:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        /* 成功消息样式 */
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 学生成绩表</h1>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="header-controls">
            <div class="search-box">
                <form action="{{ route('scores.index') }}" method="GET">
                    <input type="text" name="keyword" placeholder="输入姓名搜索..."
                           value="{{ $keyword ?? '' }}">
                </form>
            </div>
            <button class="add-btn" onclick="openModal('add')">添加</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>姓名</th>
                    <th>成绩</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse($scores as $score)
                    <tr>
                        <td>{{ $score->name }}</td>
                        <td class="score">{{ $score->score }}</td>
                        <td>
                            <form action="{{ route('students.update', $score->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="_method" value="PUT">
                                <button type="submit" class="btn btn-edit" data-name="{{ $score->name }}" data-score="{{ $score->score }}">编辑</button>
                            </form>
                            <form action="{{ route('students.destroy', $score->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-delete" onclick="return confirm('确定要删除当前条目数据么？')">删除</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #999;">
                            暂无数据
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($scores->count() > 0)
            <div class="pagination">
                @if($keyword)
                    {{ $scores->appends(['keyword' => $keyword])->links() }}
                @else
                    {{ $scores->links() }}
                @endif
            </div>

            <p style="text-align: center; color: #666; margin-top: 20px;">
                共 {{ $scores->total() }} 条记录，第 {{ $scores->currentPage() }} / {{ $scores->lastPage() }} 页
            </p>
        @endif
    </div>

    <!-- 添加/编辑 Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">添加学生</h2>
            </div>
            <div class="modal-body">
                <form id="modalForm" method="POST">
                    @csrf
                    <input type="hidden" id="studentId" name="id" value="">

                    <div class="form-group">
                        <label for="modalName">姓名</label>
                        <input type="text" id="modalName" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="modalScore">成绩</label>
                        <input type="number" id="modalScore" name="score" min="0" max="100" required>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="closeModal()">取消</button>
                        <button type="submit" class="btn-submit" id="submitBtn" disabled>确定</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let modalMode = 'add';

        // 打开 Modal
        function openModal(mode, studentId = null, name = null, score = null) {
            modalMode = mode;
            const modal = document.getElementById('modal');
            const modalTitle = document.getElementById('modalTitle');
            const form = document.getElementById('modalForm');
            const nameInput = document.getElementById('modalName');
            const scoreInput = document.getElementById('modalScore');
            const submitBtn = document.getElementById('submitBtn');

            // 重置表单
            form.reset();
            submitBtn.disabled = true;

            // 移除之前可能存在的 _method input
            const existingMethod = form.querySelector('input[name="_method"]');
            if (existingMethod) {
                existingMethod.remove();
            }

            if (mode === 'add') {
                modalTitle.textContent = '添加学生';
                nameInput.removeAttribute('readonly');
                nameInput.focus();
                form.action = '{{ route('students.store') }}';
                form.method = 'POST';
            } else if (mode === 'edit') {
                modalTitle.textContent = '编辑学生';
                nameInput.setAttribute('readonly', true);
                nameInput.value = name;
                scoreInput.value = score;

                // 设置表单action和方法
                form.action = `{{ route('students.update') }}/${studentId}`;
                form.method = 'POST';

                // 添加 _method hidden input
                const hiddenMethod = document.createElement('input');
                hiddenMethod.type = 'hidden';
                hiddenMethod.name = '_method';
                hiddenMethod.value = 'PUT';
                form.appendChild(hiddenMethod);
            }

            modal.style.display = 'block';
        }

        // 关闭 Modal
        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }

        // 监听输入事件，动态启用/禁用提交按钮
        document.getElementById('modalScore').addEventListener('input', function() {
            const nameInput = document.getElementById('modalName').value.trim();
            const scoreInput = this.value.trim();
            const submitBtn = document.getElementById('submitBtn');

            submitBtn.disabled = !(nameInput && scoreInput);
        });

        // 确保表单提交时包含所有必要的字段
        document.getElementById('modalForm').addEventListener('submit', function(e) {
            // 检查是否存在 _method 字段
            const methodInput = this.querySelector('input[name="_method"]');
            if (!methodInput && this.method === 'POST') {
                // 如果是编辑模式且没有 _method 字段，添加它
                const hiddenMethod = document.createElement('input');
                hiddenMethod.type = 'hidden';
                hiddenMethod.name = '_method';

                // 根据表单action判断是PUT还是DELETE
                if (this.action.includes('/students/') && !this.action.includes('/students')) {
                    hiddenMethod.value = 'PUT';
                } else if (this.action.includes('/destroy')) {
                    hiddenMethod.value = 'DELETE';
                } else {
                    hiddenMethod.value = 'POST';
                }

                this.appendChild(hiddenMethod);
            }
        });

        // 点击 Modal 外部关闭
        window.onclick = function(event) {
            const modal = document.getElementById('modal');
            if (event.target == modal) {
                closeModal();
            }
        }

        // 编辑按钮点击事件
        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const name = this.getAttribute('data-name');
                const score = this.getAttribute('data-score');
                // 从按钮的form中获取ID，而不是从action中解析
                const form = this.closest('form');
                const actionParts = form.action.split('/');
                // 获取最后一个非空部分作为ID
                const studentId = actionParts[actionParts.length - 1] || actionParts[actionParts.length - 2];

                openModal('edit', studentId, name, score);
            });
        });

        // CSRF token 处理
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        if (!token) {
            console.error('CSRF token not found!');
        }
    </script>
</body>
</html>
