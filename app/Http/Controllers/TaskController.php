<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;


class TaskController extends Controller
{
    // 📖 Read: عرض كل المهام
    public function index()
    {
        $tasks = Task::latest()->get(); // الأحدث أولًا

        return view('tasks.index', compact('tasks'));
    }

    // ➕ Create: حفظ مهمة جديدة
    public function store(StoreTaskRequest $request)
    {
        Task::create($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'تمت إضافة المهمة بنجاح! ✅');
    }

    // ✏️ عرض نموذج التعديل (بفضل Route Model Binding، $task جاهز مباشرة)
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    // 🔄 Update: تحديث مهمة موجودة
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update([
            'title'        => $request->validated('title'),
            'description'  => $request->validated('description'),
            'is_completed' => $request->boolean('is_completed'), // يتعامل بأمان مع صندوق اختيار غير مُفعّل
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'تم تحديث المهمة بنجاح! ✏️');
    }

    // 🗑️ Delete: حذف مهمة
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'تم حذف المهمة بنجاح! 🗑️');
    }
}
