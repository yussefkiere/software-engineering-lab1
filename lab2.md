<div dir="rtl">


# 🎓 الدليل العملي للمحاضرة الثانية (نسخة موسّعة)
## هندسة البرمجيات — المستوى الرابع (تقنية معلومات)
### 🧩 الموضوع: معمارية الويب، نمط MVC، وبناء ميزة CRUD كاملة باستخدام Laravel

> ⏱️ **مدة المحاضرة:** 90 دقيقة | 🎯 **الأسلوب:** شرح مركّز + تطبيق جماعي فوري
> 📌 **تذكير:** لن نتطرق اليوم إلى SOLID أو Dependency Injection — هذه لمحاضرات قادمة. تركيزنا اليوم هو **الفهم العميق + التطبيق العملي الكامل**.

---

## 🧠 أولاً: كيف يعمل الويب فعليًا؟ (Client ↔ Server)

تخيّلوا معي المشهد التالي:

أنتم جالسون في **مطعم** 🍽️. أنتم لا تدخلون المطبخ وتطبخون بأنفسكم، ولا الطاهي يخرج ليسألكم ماذا تريدون مباشرة من غرفة التحضير. بينكما **نظام واضح للتواصل**:

| في المطعم             | في الويب                                                 |
| --------------------- | -------------------------------------------------------- |
| أنتم (الزبون)         | **العميل (Client)** — المتصفح الذي يستخدمه المستخدم      |
| المطبخ                | **الخادم (Server)** — الجهاز الذي يشغّل تطبيق Laravel     |
| طلب الزبون للنادل     | **HTTP Request** — طلب يُرسله المتصفح                     |
| الطبق الذي يعود إليكم | **HTTP Response** — الصفحة أو البيانات التي تعود للمتصفح |

🔑 **الفكرة الجوهرية:** العميل **لا يعرف** كيف يُحضَّر الطلب، وهذا هو جمال الفصل بين الطرفين — كل طرف مسؤول عن جزئه فقط.

---

## 🧭 ثانيًا: نمط MVC — تشبيه المطعم الكامل

MVC ليس تعقيدًا، بل هو **تقسيم أدوار ذكي** حتى لا يقوم شخص واحد بكل شيء:

| الدور في المطعم    | المكوّن البرمجي   | المسؤولية                                                          |
| ------------------ | ---------------- | ------------------------------------------------------------------ |
| 👨‍💼 **مدير الصالة**  | **Controller**   | يستقبل الطلب (Request)، يقرر ماذا يحتاج، وينسّق بين البيانات والعرض |
| 📦 **أمين المخزن**  | **Model**        | يتحدث مباشرة مع قاعدة البيانات: يجلب، يحفظ، يحدّث، يحذف             |
| 🎨 **خبير التنسيق** | **View (Blade)** | يأخذ البيانات الجاهزة ويحوّلها إلى صفحة HTML أنيقة                  |

**تسلسل الأحداث الكامل:**

```
1️⃣ المستخدم يطلب صفحة أو يرسل نموذجًا
2️⃣ Route يوجّه الطلب إلى الدالة الصحيحة في Controller
3️⃣ Controller يطلب/يعدّل البيانات عبر Model
4️⃣ Model يتعامل مع قاعدة البيانات ويُرجع النتيجة
5️⃣ Controller يمرر النتيجة إلى View
6️⃣ View يبني HTML أنيقًا ويعيده للمستخدم
```

> 💡 **لماذا هذا الفصل مهم؟** لو أردنا تغيير الشكل، نعدّل الـ View فقط. ولو أردنا تغيير منطق الحفظ، نعدّل الـ Controller أو الـ Model. **كل طرف مستقل ومتخصص.**

---

## 🎨 ثالثًا: لماذا نستخدم Tailwind CSS بالتحديد؟

هذا سؤال يستحق وقفة، لأن الطلاب غالبًا اعتادوا كتابة CSS بالطريقة التقليدية. إليكم المقارنة:

| الجانب                | ✍️ CSS تقليدي                              | ⚡ Tailwind CSS                                                               |
| --------------------- | ----------------------------------------- | ---------------------------------------------------------------------------- |
| **مكان الكتابة**      | ملف `.css` منفصل، تبديل مستمر بين ملفين   | مباشرة داخل وسم HTML كـ class                                                |
| **تسمية الأصناف**     | عليك اختراع اسم مثل `.task-card-title`    | أصناف جاهزة مثل `p-4 text-lg bg-blue-600`                                    |
| **الاتساق البصري**    | يعتمد على انضباط كل مطور بمفرده           | نظام تصميم موحّد (مقاييس تباعد وألوان ثابتة للمشروع كله)                      |
| **سرعة البناء**       | أبطأ، خصوصًا في مرحلة التعلّم               | أسرع بكثير لبناء واجهات أولية (Prototyping)                                  |
| **حجم الملف النهائي** | يكبر تدريجيًا وقد يمتلئ بقواعد غير مستخدمة | في الإنتاج الحقيقي (build خاص) يبقى صغيرًا جدًا لأنه يولّد فقط ما تستخدمه فعليًا |

🎯 **لماذا هو مثالي لكم في هذه المرحلة تحديدًا؟**
لأن هدفكم الأساسي الآن هو فهم منطق Laravel وMVC، وليس إتقان تصميم CSS من الصفر. تنسيق مباشر بجانب الكود يقلل "تبديل السياق" الذهني بين ملفات متعددة، ويجعلكم ترون النتيجة فورًا.

> ⚠️ **ملاحظة مهمة:** نستخدم اليوم نسخة **CDN** (`<script src="https://cdn.tailwindcss.com">`) لأنها الأسرع للتجربة والتعلّم. في مشاريع الإنتاج الحقيقية، يُفضَّل تثبيت Tailwind عبر `npm` مع خطوة بناء (Build Step) لتقليل حجم الملف النهائي — سنتطرق لهذا لاحقًا في مقرر آخر.

---

## ⚙️ رابعًا: خريطة أوامر Artisan التي سنستخدمها اليوم

قبل أن نغرق في التفاصيل، إليكم جدول مرجعي بكل الأوامر التي سنستخدمها، حتى تفهموا **متى ولماذا** نستدعي كل واحد منها:

| الأمر                                               | الغرض منه                                                                                     |
| --------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `php artisan make:model Task -m`                    | إنشاء Model باسم Task + ملف Migration مرافق دفعة واحدة                                        |
| `php artisan make:controller TaskController`        | إنشاء ملف Controller فارغ نكتب داخله المنطق                                                   |
| `php artisan make:request StoreTaskRequest`         | إنشاء فئة Form Request مخصصة للتحقق عند **الإضافة**                                           |
| `php artisan make:request UpdateTaskRequest`        | إنشاء فئة Form Request مخصصة للتحقق عند **التعديل**                                           |
| `php artisan make:factory TaskFactory --model=Task` | إنشاء مصنع لتوليد بيانات وهمية واقعية للاختبار                                                |
| `php artisan make:seeder TaskSeeder`                | إنشاء بذرة (Seeder) لتعبئة قاعدة البيانات تلقائيًا                                             |
| `php artisan migrate`                               | تنفيذ ملفات الـ Migration وإنشاء الجداول فعليًا في قاعدة البيانات                              |
| `php artisan migrate:fresh --seed`                  | حذف كل الجداول، إعادة إنشائها من الصفر، ثم تعبئتها ببيانات تجريبية تلقائيًا                    |
| `php artisan route:list`                            | عرض جميع المسارات المسجّلة في المشروع — أداة تصحيح ممتازة عند الحيرة                           |
| `php artisan tinker`                                | فتح واجهة سطر أوامر تفاعلية للتعامل المباشر مع الـ Models وقاعدة البيانات دون كتابة كود واجهة |

> 💡 **نصيحة ذهبية:** إذا شعرتم يومًا أن مسارًا معينًا "لا يعمل"، أول شيء نفّذوه هو `php artisan route:list` لتتأكدوا أنه مسجّل فعلًا بالاسم والطريقة الصحيحة.

---

## 🛣️ خامسًا: المسارات (Routes) — شرح متعمّق

### الأفعال (HTTP Verbs) التي سنحتاجها لعملية CRUD كاملة

CRUD تعني: **C**reate (إنشاء) - **R**ead (قراءة) - **U**pdate (تحديث) - **D**elete (حذف). كل عملية منها ترتبط بفعل HTTP محدد:

| الفعل (Verb)    | يُستخدم لـ                                  |
| --------------- | ------------------------------------------ |
| `GET`           | طلب **عرض** بيانات فقط (بلا تعديل)         |
| `POST`          | إرسال بيانات **جديدة** ليتم إنشاؤها        |
| `PUT` / `PATCH` | إرسال بيانات لـ **تحديث** مورد موجود مسبقًا |
| `DELETE`        | طلب **حذف** مورد موجود                     |

⚠️ **حالة حافة مهمة جدًا:** نماذج HTML (`<form>`) تدعم فعليًا فعلين فقط هما `GET` و `POST`! فكيف نرسل طلب `PUT` أو `DELETE` إذن؟ الحل هو توجيه Blade يُسمى `@method(...)` سنشرحه بالتفصيل في قسم Blade أدناه — فهو "يتنكّر" بفعل POST ليجعل Laravel يفهمه كـ PUT أو DELETE.

### تعريف المسارات بالطريقة الصريحة (لفهم كل تفصيل)

في `routes/web.php`:

```php
use App\Http\Controllers\TaskController;

Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
```

📝 **شرح كل جزء:**
- **الاسم المستعار `->name('tasks.index')`**: بدل كتابة الرابط `/tasks` يدويًا في كل مكان بالمشروع، نستخدم `route('tasks.index')`. الفائدة: لو غيّرنا الرابط لاحقًا إلى `/my-tasks` مثلًا، لن نحتاج لتعديل عشرات الملفات — التعديل في مكان واحد فقط!
- **`{task}` بين قوسين**: هذا **معامل المسار (Route Parameter)**. يمثل رقم تعريف (id) مهمة محددة داخل الرابط، مثل `/tasks/5/edit`.

### 🔗 ربط النموذج التلقائي (Route Model Binding)

هذه نقطة سحرية في Laravel: عندما نكتب `{task}` في المسار، ونكتب `Task $task` كمعامل في دالة الـ Controller، فإن Laravel **تلقائيًا**:
1. يأخذ الرقم من الرابط (مثل `5`)
2. يبحث في قاعدة البيانات عن المهمة بهذا المعرف
3. يمرر لكم **الكائن (Object) الجاهز** مباشرة، بدل أن تكتبوا أنتم يدويًا `Task::find($id)` أو `Task::findOrFail($id)`

```php
public function edit(Task $task) // ← $task هنا جاهز فعليًا، لم نكتب أي استعلام!
{
    return view('tasks.edit', compact('task'));
}
```

⚠️ **حالة حافة تلقائية مجانية:** إذا كتب المستخدم رابطًا لمهمة غير موجودة (مثل `/tasks/9999/edit`)، فإن Laravel يُرجع تلقائيًا صفحة خطأ **404** دون أن تكتبوا سطرًا واحدًا من الكود للتحقق!

### ⚡ الاختصار الاحترافي: Route::resource

بدل كتابة كل الأسطر السابقة يدويًا، يوفر Laravel اختصارًا واحدًا يُنشئ كل مسارات CRUD السبعة دفعة واحدة:

```php
Route::resource('tasks', TaskController::class);
```

هذا السطر الوحيد يُكافئ الجدول التالي بالكامل:

| الفعل     | الرابط               | الدالة في Controller | اسم المسار      | الغرض                   |
| --------- | -------------------- | -------------------- | --------------- | ----------------------- |
| GET       | `/tasks`             | `index`              | `tasks.index`   | عرض كل المهام           |
| GET       | `/tasks/create`      | `create`             | `tasks.create`  | عرض نموذج إضافة مهمة    |
| POST      | `/tasks`             | `store`              | `tasks.store`   | حفظ مهمة جديدة          |
| GET       | `/tasks/{task}`      | `show`               | `tasks.show`    | عرض مهمة واحدة بالتفصيل |
| GET       | `/tasks/{task}/edit` | `edit`               | `tasks.edit`    | عرض نموذج تعديل مهمة    |
| PUT/PATCH | `/tasks/{task}`      | `update`             | `tasks.update`  | تحديث مهمة موجودة       |
| DELETE    | `/tasks/{task}`      | `destroy`            | `tasks.destroy` | حذف مهمة                |

> 📌 في مثالنا اليوم سنكتب المسارات صراحة (بدون `create` و `show` لأننا وضعنا نموذج الإضافة داخل صفحة `index` مباشرة لتبسيط الأمر)، لكن من المهم جدًا أن تعرفوا أن `Route::resource` موجود ومتاح لمشاريعكم القادمة.

---

## 🗄️ سادسًا: قاعدة البيانات والنموذج (Migration & Model)

```bash
php artisan make:model Task -m
```

**📄 ملف الـ Migration:**

```php
public function up(): void
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();                                   // المعرّف الفريد لكل مهمة
        $table->string('title');                         // عنوان المهمة (نص قصير - إلزامي)
        $table->text('description')->nullable();         // وصف تفصيلي (نص طويل - اختياري)
        $table->boolean('is_completed')->default(false); // هل أُنجزت المهمة؟ (افتراضيًا: لا)
        $table->timestamps();                            // created_at و updated_at تلقائيًا
    });
}
```

**📄 ملف النموذج** (`app/Models/Task.php`):

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory; // ← يفعّل ربط النموذج بمصنع البيانات الوهمية (سنشرحه لاحقًا)

    protected $fillable = ['title', 'description', 'is_completed'];
}
```

⚠️ **ملاحظة أمنية:** `$fillable` تحدد الحقول المسموح تعبئتها تلقائيًا عبر `create()` أو `update()`، لمنع مستخدم خبيث من التلاعب بحقول لم نقصد كشفها.

```bash
php artisan migrate
```

---

## ✅ سابعًا: التحقق من البيانات (Validation) — من الطريقة اليدوية إلى Form Requests

### 🔹 المرحلة الأولى: التحقق مباشرة داخل الـ Controller (الطريقة الأساسية)

نبدأ بالطريقة الأبسط لفهم المبدأ أولًا، قبل أن ننتقل لطريقة أكثر احترافية:

```php
public function store(Request $request)
{
    // ✅ التحقق يتم مباشرة هنا داخل الدالة
    $validated = $request->validate([
        'title'       => 'required|string|min:3|max:255',
        'description' => 'nullable|string|max:1000',
    ]);

    Task::create($validated);

    return redirect()->route('tasks.index')->with('success', 'تمت إضافة المهمة بنجاح! ✅');
}
```

🛡️ **لماذا هذه القواعد بالتحديد؟ (حالات الحافة التي عالجناها):**

| القاعدة              | حالة الحافة التي تمنعها                      |
| -------------------- | -------------------------------------------- |
| `required`           | مستخدم يضغط "إضافة" بحقل عنوان فارغ تمامًا    |
| `min:3`              | عنوان بحرف واحد لا معنى له مثل "أ"           |
| `max:255`            | مستخدم يلصق نصًا ضخمًا جدًا في حقل العنوان      |
| `nullable` على الوصف | السماح بترك الوصف فارغًا دون رفض الطلب        |
| `max:1000` على الوصف | منع نص وصف مبالغ في طوله يثقل قاعدة البيانات |

### 🤔 المشكلة: ماذا لو احتجنا نفس التحقق في أكثر من دالة؟

لاحظوا أننا سنحتاج قواعد شبيهة جدًا في دالة `update` أيضًا. لو كررنا نفس الأسطر في كل دالة، سيصبح الـ Controller مزدحمًا وصعب الصيانة (لو أردنا تعديل قاعدة واحدة، سنحتاج تذكّر كل الأماكن التي كررناها فيها). هنا يأتي الحل الاحترافي 👇

### 🔹 المرحلة الثانية: نقل التحقق إلى Form Request مخصص

```bash
php artisan make:request StoreTaskRequest
php artisan make:request UpdateTaskRequest
```

**📄 ملف `app/Http/Requests/StoreTaskRequest.php`:**

```php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // هل يُسمح لهذا المستخدم بتنفيذ هذا الطلب؟ (نتركها true الآن)
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:1000',
        ];
    }
}
```

**📄 ملف `app/Http/Requests/UpdateTaskRequest.php`:**

```php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => 'required|string|min:3|max:255',
            'description'  => 'nullable|string|max:1000',
            'is_completed' => 'sometimes|boolean',
        ];
    }
}
```

✨ **الفرق الجوهري بعد الانتقال إلى Form Request:**

| قبل (Request عادي)                                  | بعد (Form Request مخصص)                                     |
| --------------------------------------------------- | ----------------------------------------------------------- |
| `public function store(Request $request)`           | `public function store(StoreTaskRequest $request)`          |
| نكتب `$request->validate([...])` يدويًا داخل كل دالة | التحقق يحدث **تلقائيًا** قبل حتى دخول الكود إلى داخل الدالة! |
| القواعد مبعثرة ومكررة في أماكن متعددة               | القواعد في **مكان واحد منظم** قابل لإعادة الاستخدام         |
| Controller مزدحم بالتفاصيل                          | Controller نظيف يركّز فقط على منطق الحفظ/التحديث             |

> 🎯 **الخلاصة:** Form Request ليس ميزة إضافية للتباهي، بل هو تطبيق عملي لمبدأ هندسي أساسي: **فصل الاهتمامات (Separation of Concerns)** — التحقق شيء، ومنطق الحفظ شيء آخر.

---

## 🎮 ثامنًا: المتحكم الكامل (Controller) — عملية CRUD كاملة

```bash
php artisan make:controller TaskController
```

**📄 الكود الكامل والنهائي** (`app/Http/Controllers/TaskController.php`) باستخدام الـ Form Requests:

```php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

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
```

📝 **شرح تفصيلي لنقطة دقيقة:** لاحظوا استخدام `$request->boolean('is_completed')` بدل الاعتماد المباشر على القيمة المُرسَلة. هذه **حالة حافة كلاسيكية**: صناديق الاختيار (Checkbox) في HTML **لا تُرسل شيئًا إطلاقًا** إذا كانت غير مُفعّلة! لذلك لو اعتمدنا على `$request->input('is_completed')` مباشرة، قد نحصل على خطأ أو قيمة فارغة بدل `false`. دالة `boolean()` تتعامل مع هذه الحالة بأمان وتُرجع `false` تلقائيًا في حال غياب الحقل.

---

## 🌱 تاسعًا: بيانات تجريبية — Factories و Seeders

عند تطوير ميزة جديدة، من غير العملي أن تُضيفوا 15 مهمة يدويًا من الواجهة فقط لتختبروا شكل القائمة. هنا تأتي فائدة **Factories** و **Seeders**.

### 🏭 Factory: مصنع بيانات وهمية واقعية

```bash
php artisan make:factory TaskFactory --model=Task
```

**📄 ملف `database/factories/TaskFactory.php`:**

```php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'        => $this->faker->sentence(4),      // جملة عشوائية من 4 كلمات
            'description'  => $this->faker->paragraph(),       // فقرة عشوائية واقعية
            'is_completed' => $this->faker->boolean(30),        // احتمال 30% أن تكون "مكتملة"
        ];
    }
}
```

📝 **ما هو `faker`؟** مكتبة مدمجة في Laravel تولّد بيانات وهمية لكنها **تبدو حقيقية** (جمل، أسماء، تواريخ، أرقام...) دون أن تكتبوها يدويًا حرفًا بحرف.

### 🌱 Seeder: بذرة لتعبئة قاعدة البيانات تلقائيًا

```bash
php artisan make:seeder TaskSeeder
```

**📄 ملف `database/seeders/TaskSeeder.php`:**

```php
namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::factory()->count(15)->create(); // يولّد 15 مهمة وهمية دفعة واحدة
    }
}
```

ثم نُسجّله في `database/seeders/DatabaseSeeder.php` حتى يُنفَّذ تلقائيًا:

```php
public function run(): void
{
    $this->call([
        TaskSeeder::class,
    ]);
}
```

وأخيرًا، لتنفيذ كل شيء دفعة واحدة (حذف الجداول القديمة + إعادة إنشائها + تعبئتها ببيانات جاهزة):

```bash
php artisan migrate:fresh --seed
```

> 🎯 **لماذا هذا مهم هندسيًا؟** لأنه يفصل "بيانات الاختبار" عن "منطق التطبيق"، ويجعل أي زميل جديد في الفريق قادرًا على تشغيل أمر واحد فقط والحصول على بيئة عمل مليئة ببيانات واقعية جاهزة للتجربة، دون انتظار أو إدخال يدوي.

---

## 🎨 عاشرًا: واجهات Blade — شرح شامل لكل توجيه سنستخدمه

قبل الكود الكامل، إليكم شرح كل توجيه (Directive) بمفرده حتى لا يبقى أي رمز غامضًا:

| التوجيه                                | الشرح                                                                                                                                   |
| -------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| `{{ $variable }}`                      | يطبع القيمة، **ويُشفّرها تلقائيًا (Escaping)** لمنع هجمات XSS (لو كتب مستخدم كود HTML/JS داخل حقل، لن يُنفَّذ كنص برمجي بل يظهر كنص عادي فقط) |
| `{!! $variable !!}`                    | يطبع القيمة **كما هي بدون تشفير** — ⚠️ خطير، استخدموه فقط لو كنتم واثقين 100% أن المحتوى آمن                                             |
| `@csrf`                                | يضيف حقلًا مخفيًا يحمل "رمز حماية" فريدًا. Laravel يرفض تلقائيًا أي طلب POST/PUT/DELETE بلا هذا الرمز، لمنع هجمات تزوير الطلبات (CSRF)      |
| `@method('PUT')` / `@method('DELETE')` | بما أن نماذج HTML تدعم GET و POST فقط، هذا التوجيه "يتنكّر" بفعل POST ليخبر Laravel أن يعامله فعليًا كـ PUT أو DELETE                     |
| `@if ... @elseif ... @else ... @endif` | شرط عرض عادي                                                                                                                            |
| `@foreach ... @endforeach`             | تكرار عادي على قائمة عناصر                                                                                                              |
| `@forelse ... @empty ... @endforelse`  | مثل foreach، لكنه يتيح لكم كتابة ما يظهر تلقائيًا **لو كانت القائمة فارغة تمامًا** (حالة حافة شائعة جدًا)                                  |
| `@error('field') ... @enderror`        | يعرض رسالة الخطأ الخاصة بحقل معيّن تلقائيًا لو فشل التحقق منه                                                                             |
| `old('field')`                         | يعيد تعبئة الحقل بآخر قيمة كتبها المستخدم، بعد فشل التحقق (بدل إفراغ النموذج وإجباره على إعادة الكتابة من الصفر)                        |
| `route('name', $model)`                | يولّد الرابط الصحيح تلقائيًا من اسم المسار، بدل كتابة الرابط يدويًا كنص ثابت                                                               |
| `session('key')`                       | يقرأ رسالة مؤقتة محفوظة في الجلسة (مثل رسائل النجاح بعد إعادة التوجيه)                                                                  |

### 📄 صفحة القائمة الكاملة (`resources/views/tasks/index.blade.php`)

```html
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام إدارة المهام</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-2xl mx-auto px-4">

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
        <div class="space-y-3">
            @forelse ($tasks as $task)
                <div class="bg-white rounded-xl shadow-sm p-4 flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <h2 class="font-semibold text-gray-800">{{ $task->title }}</h2>
                        @if ($task->description)
                            <p class="text-gray-500 text-sm mt-1">{{ $task->description }}</p>
                        @endif

                        <div class="flex items-center gap-3 mt-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="text-blue-500 hover:text-blue-700 text-sm">✏️ تعديل</a>

                            {{-- نموذج الحذف: HTML لا يدعم DELETE، لذا نستخدم @method لتزييف الفعل --}}
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من حذف هذه المهمة؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">🗑️ حذف</button>
                            </form>
                        </div>
                    </div>

                    <span class="text-xs whitespace-nowrap px-3 py-1 rounded-full {{ $task->is_completed ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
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
</body>
</html>
```

### 📄 صفحة التعديل الكاملة (`resources/views/tasks/edit.blade.php`)

```html
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل مهمة</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">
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
                    <input type="checkbox" name="is_completed" value="1" {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">تم الإنجاز؟</span>
                </label>

                <div class="flex gap-3">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                        💾 حفظ التعديلات
                    </button>
                    <a href="{{ route('tasks.index') }}" class="text-gray-500 hover:text-gray-700 px-4 py-2">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
```

> 💡 **لاحظوا الفرق:** في صفحة الإضافة كتبنا `old('title')` فقط، بينما في صفحة التعديل كتبنا `old('title', $task->title)`. السبب: في صفحة التعديل نريد تعبئة الحقل بقيمة المهمة الحالية **افتراضيًا**، لكن لو فشل التحقق بعد التعديل، نُفضّل القيمة التي كتبها المستخدم للتو (`old`) على القيمة القديمة من قاعدة البيانات.

---

## 👥 حادي عشر: النشاط العملي الجماعي (للفرق)

الآن دور فريقكم! نفّذوا الخطوات التالية **بالترتيب** على مشروعكم الفعلي، وطبّقوا عملية CRUD **كاملة** (إضافة + عرض + تعديل + حذف) على الميزة الخاصة بمشروعكم:

| #   | الخطوة                        | التفصيل                                                                                                 |
| --- | ----------------------------- | ------------------------------------------------------------------------------------------------------- |
| 1️⃣   | **افتحوا Kanban Board**       | اذهبوا إلى تبويب Projects في مستودع GitHub الخاص بفريقكم                                                |
| 2️⃣   | **اسحبوا Issue**              | اختاروا Issue من عمود "To Do" يخص ميزة مشابهة (مثال: تصنيفات، تعليقات، ملاحظات...)                      |
| 3️⃣   | **انقلوه إلى "In Progress"**  | وعيّنوا (Assign) الـ Issue لأنفسكم كفريق                                                                 |
| 4️⃣   | **أنشئوا فرعًا جديدًا**         | `git checkout -b feature/اسم-الميزة`                                                                    |
| 5️⃣   | **طبّقوا CRUD كاملة عبر MVC**  | Migration ← Model ← Routes ← Form Requests ← Controller (index/store/edit/update/destroy) ← Blade Views |
| 6️⃣   | **استخدموا Factory و Seeder** | لتوليد بيانات تجريبية بدل الإدخال اليدوي المتكرر                                                        |
| 7️⃣   | **احفظوا عملكم**              | `git add .` ثم `git commit -m "رسالة واضحة"` ثم `git push origin feature/اسم-الميزة`                    |
| 8️⃣   | **افتحوا Pull Request**       | اربطوه بالـ Issue، واطلبوا من زميل مراجعة الكود (Code Review) قبل الدمج                                 |
| 9️⃣   | **أغلقوا الدورة**             | بعد الموافقة والدمج (Merge)، انقلوا الـ Issue إلى عمود "Done"                                           |

---

## 🤖 ثاني عشر: توثيق الذكاء الاصطناعي والمراجعة النهائية

### 📝 نموذج `AI_Log.md`

```markdown
# سجل استخدام الذكاء الاصطناعي - AI Log

## الأداة المستخدمة: [مثال: ChatGPT / Claude / Copilot]
## التاريخ: [التاريخ]

### الطلب (Prompt) الذي استُخدم:
"..."

### الغرض من الاستخدام:
[مثال: طلبت اقتراح تنسيق Tailwind لبطاقة عرض المهمة]

### التعديلات التي أجريتها على المخرجات:
[صف أي تغييرات أجريتها على الكود المُقترح ولماذا]

### الدرس المستفاد:
[ما الذي فهمتَه بشكل أعمق بعد هذا الاستخدام؟]
```

### ✅ قائمة التحقق النهائية الموسّعة للفريق

قبل تسليم الـ Pull Request، تأكدوا من:

**قاعدة البيانات والنموذج**
- [ ] تم إنشاء وتنفيذ الـ Migration بنجاح (`php artisan migrate`)
- [ ] الـ Model يحتوي على `$fillable` صحيحة وآمنة، ويستخدم `HasFactory`

**المسارات**
- [ ] المسارات الخمسة معرّفة (index, store, edit, update, destroy) بأسماء واضحة
- [ ] تم التحقق من المسارات عبر `php artisan route:list`

**التحقق والمتحكم**
- [ ] تم إنشاء `StoreRequest` و `UpdateRequest` مخصصين بدل التحقق اليدوي المتكرر
- [ ] قواعد التحقق تغطي حالات الحافة (فارغ، طويل جدًا، صندوق اختيار غير مُفعّل)
- [ ] الـ Controller نظيف ولا يحتوي على تكرار في قواعد التحقق

**البيانات التجريبية**
- [ ] تم إنشاء Factory وSeeder، وتجربة `php artisan migrate:fresh --seed`

**الواجهة (Blade)**
- [ ] عمليات الإضافة، التعديل، والحذف كلها تعمل فعليًا من الواجهة
- [ ] تم اختبار إرسال نموذج فارغ والتأكد من ظهور رسائل الخطأ بجانب الحقول
- [ ] رسالة تأكيد تظهر قبل الحذف (`confirm()`)
- [ ] رسائل النجاح تظهر بعد كل عملية (إضافة/تعديل/حذف)

**دورة العمل الهندسية**
- [ ] تم إنشاء Branch منفصل خاص بالميزة
- [ ] الـ Commits ذات رسائل واضحة ومفهومة
- [ ] تم فتح Pull Request وربطه بالـ Issue المعني
- [ ] تم تحديث `AI_Log.md` إن استُخدم الذكاء الاصطناعي
- [ ] تم نقل الـ Issue إلى العمود الصحيح على Kanban Board

---

### 🎉 خلاصة المحاضرة

اليوم لم نكتفِ بـ "الإضافة والعرض"، بل أكملنا الصورة الهندسية الكاملة: **CRUD كامل**، فهم عميق لكل توجيه Blade نكتبه، تطور طبيعي من التحقق اليدوي إلى Form Requests الاحترافية، وتوليد بيانات تجريبية واقعية عبر Factories وSeeders بدل الإدخال اليدوي المتكرر. هذا هو الأساس الذي سيرافقكم في كل ميزة تبنونها لاحقًا، مهما كبر تعقيدها.

**بالتوفيق للفرق جميعًا! 💪**

</div>
