<x-app-layout>

    <div class="max-w-2xl mx-auto px-4">

        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">✏️ تعديل المهمة</h1>

        <div class="bg-white rounded-xl shadow-md p-6">
            <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">عنوان المهمة</label>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 outline-none">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">الوصف</label>
                    <textarea name="description" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 outline-none">{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_completed" value="1"
                        {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">تم الإنجاز؟</span>
                </label>

                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                        💾 حفظ التعديلات
                    </button>
                    <a href="{{ route('tasks.index') }}" class="text-gray-500 hover:text-gray-700 px-4 py-2">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
