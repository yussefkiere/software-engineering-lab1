<x-app-layout>

    <div class=" px-4">

        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">📋 قائمة المهام</h1>

        {{-- رسالة النجاح (تظهر بعد الإضافة/التعديل/الحذف) --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- نموذج إضافة مهمة جديدة --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">عنوان المهمة</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">الوصف (اختياري)</label>
                    <textarea name="description" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 outline-none">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                    ➕ إضافة المهمة
                </button>
            </form>
        </div>

        {{-- قائمة المهام --}}
        <div class="flex bg-red">
            @forelse ($tasks as $task)
                <div class="bg-white rounded-xl shadow-sm p-4 flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <h2 class="font-semibold text-gray-800">{{ $task->title }}</h2>
                        @if ($task->description)
                            <p class="text-gray-500 text-sm mt-1">{{ $task->description }}</p>
                        @endif

                        <div class="flex items-center gap-3 mt-2">
                            <a href="{{ route('tasks.edit', $task) }}"
                                class="text-blue-500 hover:text-blue-700 text-sm">✏️
                                تعديل</a>

                            {{-- نموذج الحذف: HTML لا يدعم DELETE، لذا نستخدم @method لتزييف الفعل --}}
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من حذف هذه المهمة؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">🗑️ حذف</button>
                            </form>
                        </div>
                    </div>

                    <span
                        class="text-xs whitespace-nowrap px-3 py-1 rounded-full {{ $task->is_completed ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $task->is_completed ? 'مكتملة' : 'قيد التنفيذ' }}
                    </span>
                </div>
            @empty
                {{-- حالة حافة: لا توجد مهام بعد --}}
                <div class="text-center text-gray-400 py-10">
                    لا توجد مهام حتى الآن. أضف أول مهمة لك! 🚀
                </div>
            @endforelse
        </div>

    </div>
</x-app-layout>
