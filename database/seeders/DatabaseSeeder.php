
<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Announcement;
use App\Models\AnnouncementComment;
use App\Models\Meeting;
use App\Models\Message;
use App\Models\Notification;
use App\Models\PrivateFile;
use App\Models\Submission;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Team;
use App\Models\TeamFile;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * بيانات تجريبية كاملة لمنصة "إنجاز":
 * - مشرف نظام واحد + دكتوران + 11 طالباً (3 فرق + طالب بدون فريق)
 * - مهام بكل الحالات (مصححة / بانتظار التصحيح / قادمة / متأخرة)
 * - إعلانات ولقاءات وقروب وملفات وتعليقات وإشعارات
 *
 * كلمة السر لجميع الحسابات التجريبية: password
 */
class DatabaseSeeder extends Seeder
{
    /** كلمة السر الموحدة لكل الحسابات التجريبية */
    private const PASSWORD = 'password';

    /** @var array<string, User> المستخدمون حسب المعرّف (الرقم الجامعي / الوظيفي / اسم المستخدم) */
    private array $users = [];

    /** @var array<string, Team> الفرق حسب المفتاح (team1 / team2 / team3) */
    private array $teams = [];

    public function run(): void
    {
        // حذف الملفات المرفوعة القديمة من التخزين المحلي قبل إعادة التعبئة
        Storage::disk('local')->deleteDirectory('uploads');

        $this->seedUsers();
        $this->seedTeams();
        $this->seedTasksAndSubmissions();
        $this->seedAnnouncements();
        $this->seedMeetings();
        $this->seedFiles();
        $this->seedMessages();
        $this->seedComments();
        $this->seedNotifications();
    }

    /* ============================================================
       المستخدمون: المشرف + الدكاترة + الطلاب
       ============================================================ */
    private function seedUsers(): void
    {
        // مشرف النظام
        $this->users['admin'] = User::create([
            'role' => Role::Admin,
            'identifier' => 'admin',
            'name' => 'م. عبد الرحمن ناصر',
            'email' => 'admin@ucas.edu.ps',
            'password' => self::PASSWORD,
            'department' => 'إدارة مشاريع التخرج',
            'phone' => '0599112233',
            'housing_location' => 'غزة — الرمال',
            'marital_status' => 'متزوج',
            'linkedin' => 'https://www.linkedin.com/in/injaz-admin',
        ]);

        // الدكتور الأول (يشرف على فريقين)
        $this->users['1001'] = User::create([
            'role' => Role::Doctor,
            'identifier' => '1001',
            'name' => 'د. محمد أحمد',
            'email' => 'mohammed.ahmed@ucas.edu.ps',
            'password' => self::PASSWORD,
            'department' => 'هندسة الحاسوب',
            'phone' => '0599223344',
            'housing_location' => 'غزة — الرمال',
            'marital_status' => 'متزوج',
            'linkedin' => 'https://www.linkedin.com/in/mohammed-ahmed',
            'github' => 'https://github.com/mohammed-ahmed',
        ]);

        // الدكتورة الثانية (تشرف على فريق واحد)
        $this->users['1002'] = User::create([
            'role' => Role::Doctor,
            'identifier' => '1002',
            'name' => 'د. سارة خليل',
            'email' => 'sara.khalil@ucas.edu.ps',
            'password' => self::PASSWORD,
            'department' => 'تكنولوجيا المعلومات',
            'phone' => '0599334455',
            'housing_location' => 'غزة — النصر',
            'marital_status' => 'أعزب',
            'linkedin' => 'https://www.linkedin.com/in/sara-khalil',
        ]);

        // الطلاب
        $students = [
            ['220251125', 'سندس محمود جميل محيسن', 'هندسة أمن المعلومات', '0599422047','غزة_التركمان', 'أعزب', [
                'instagram' => 'https://instagram.com/sundus.mahmoud',
                'github' => 'https://github.com/sundus-mahmoud',
                'linkedin' => 'https://www.linkedin.com/in/sundus-mahmoud',
            ]],
            ['120231902', 'محمد الشافعي', 'هندسة أمن المعلومات', '0591377534',  'رفح1', 'أعزب', [
               ]],
            ['220211003', 'ليان خلف', 'تكنولوجيا المعلومات', '0591000003', 'دير البلح', 'أعزب', [
                'instagram' => 'https://instagram.com/layan.yousef',
            ]],
            ['120261034', 'محمد سالم', 'هندسة الحاسوب', '0591000004', 'خانيونس', 'أعزب', [
                'facebook' => 'https://facebook.com/mohammed.salem',
            ]],
            ['220261005', 'نور الهدى عادل', 'تكنولوجيا المعلومات', '0591000005', 'غزة — الرمال', 'أعزب', [
                'instagram' => 'https://instagram.com/noor.adel',
                'linkedin' => 'https://www.linkedin.com/in/noor-adel',
            ]],
            ['120251006', 'عمر حسن', 'تكنولوجيا المعلومات', '0591000006', 'غزة — الزيتون', 'أعزب', [
                'github' => 'https://github.com/omar-hassan',
            ]],
            ['220261707', 'ريم زياد', 'تكنولوجيا المعلومات', '0591000007', 'جباليا', 'أعزب', [
                'instagram' => 'https://instagram.com/reem.ziad',
            ]],
            ['120241738', 'يوسف إبراهيم', 'هندسة أمن المعلومات', '0591000008', 'رفح', 'أعزب', [
                'github' => 'https://github.com/yousef-ibrahim',
                'twitter' => 'https://x.com/yousef_ibrahim',
            ]],
            ['220261009', 'هبة مصطفى', 'تكنولوجيا المعلومات', '0591000009', 'غزة — الشيخ رضوان', 'أعزب', [
                'instagram' => 'https://instagram.com/heba.mostafa',
                'linkedin' => 'https://www.linkedin.com/in/heba-mostafa',
            ]],
            ['120261010', 'كريم وليد', 'هندسة الحاسوب', '0591000010', 'النصيرات', 'أعزب', [
                'facebook' => 'https://facebook.com/karim.waleed',
            ]],
            // طالب بدون فريق (لإظهار إحصائية "طلاب بدون فريق" وإمكانية إضافته لفريق)
            ['220261011', 'رنا فواز', 'تكنولوجيا المعلومات', '0591000011', 'غزة — تل الهوى', 'أعزب', []],
        ];

        foreach ($students as [$identifier, $name, $department, $phone, $housing, $marital, $socials]) {
            $this->users[$identifier] = User::create(array_merge([
                'role' => Role::Student,
                'identifier' => $identifier,
                'name' => $name,
                'email' => $identifier.'@student.ucas.edu.ps',
                'password' => self::PASSWORD,
                'department' => $department,
                'phone' => $phone,
                'housing_location' => $housing,
                'marital_status' => $marital,
            ], $socials));
        }
    }

    /* ============================================================
       الفرق: 3 فرق مشاريع تخرج + توزيع الطلاب
       ============================================================ */
    private function seedTeams(): void
    {
        $this->teams['team1'] = Team::create([
            'name' => 'فريق نبض التقنية',
            'project_title' => 'نظام توصية ذكي للطلاب',
            'description' => 'منصة ذكية تساعد طلاب الجامعة على اختيار المقررات الاختيارية والأنشطة اللاصفية المناسبة لميولهم وقدراتهم، بالاعتماد على خوارزميات التوصية وتحليل الأداء الأكاديمي.',
            'supervisor_id' => $this->users['1001']->id,
            'leader_id' => $this->users['20261001']->id,
        ]);

        $this->teams['team2'] = Team::create([
            'name' => 'فريق الويب المتقدم',
            'project_title' => 'منصة حجز مواعيد العيادات الجامعية',
            'description' => 'نظام ويب متكامل يتيح لطلاب الجامعة وأعضاء الهيئة التدريسية حجز مواعيد العيادات الجامعية إلكترونياً، مع إدارة الجدول الزمني للأطباء وإرسال التذكيرات.',
            'supervisor_id' => $this->users['1002']->id,
            'leader_id' => $this->users['20261005']->id,
        ]);

        $this->teams['team3'] = Team::create([
            'name' => 'فريق تطبيقات الجوال',
            'project_title' => 'تطبيق إرشاد سياحي ذكي',
            'description' => 'تطبيق للهواتف الذكية يرشد الزوار إلى المعالم التاريخية والسياحية في قطاع غزة، مع خرائط تفاعلية ومحتوى صوتي ومقترحات مسارات مخصصة.',
            'supervisor_id' => $this->users['1001']->id,
            'leader_id' => $this->users['20261008']->id,
        ]);

        // ربط الطلاب بفرقهم
        $memberships = [
            'team1' => ['20261001', '20261002', '20261003', '20261004'],
            'team2' => ['20261005', '20261006', '20261007'],
            'team3' => ['20261008', '20261009', '20261010'],
        ];

        foreach ($memberships as $teamKey => $identifiers) {
            User::whereIn('id', array_map(fn ($id) => $this->users[$id]->id, $identifiers))
                ->update(['team_id' => $this->teams[$teamKey]->id]);
        }
    }

    /* ============================================================
       المهام والتسليمات
       ============================================================ */
    private function seedTasksAndSubmissions(): void
    {
        $doctor1 = $this->users['1001'];
        $doctor2 = $this->users['1002'];
        $team1 = $this->teams['team1'];
        $team2 = $this->teams['team2'];
        $team3 = $this->teams['team3'];

        /* ---------- الفريق الأول: فريق نبض التقنية ---------- */

        // 1) مهمة سابقة مصححة لجميع الأعضاء
        $t1 = Task::create([
            'team_id' => $team1->id,
            'user_id' => $doctor1->id,
            'title' => 'تسليم الفصل الأول من التقرير',
            'description' => "المطلوب تسليم الفصل الأول والثاني من تقرير المشروع (مقدمة، مشكلة البحث، الأهداف، الدراسات السابقة، منهجية العمل).\n\nمعايير التقييم:\n- وضوح مشكلة البحث وأهدافه (20 درجة)\n- مراجعة الأدبيات والدراسات السابقة (25 درجة)\n- منهجية العمل وخطة التنفيذ (25 درجة)\n- التنسيق والمراجع والالتزام بالقالب (30 درجة)",
            'due_date' => now()->subDays(12)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t1, now()->subDays(30));
        $this->attachTaskFile($t1, 'نموذج_تقرير_الفصل_الأول.docx', 'uploads/tasks/team-1/report-template.docx');

        $this->createSubmission($t1, $this->users['20261001'], 'تقرير_الفصل_الأول_سندس_محمود.pdf', [
            'notes' => 'تم إرفاق الفصل الأول كاملاً مع قائمة المراجع.',
            'grade' => 92,
            'feedback' => 'عمل ممتاز ومراجعة دقيقة للمراجع. استمري على هذا المستوى.',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(9)->setTime(10, 0),
            'created_at' => now()->subDays(13)->setTime(18, 30),
        ]);
        $this->createSubmission($t1, $this->users['20261002'], 'تقرير_الفصل_الأول_أحمد_خالد.pdf', [
            'notes' => 'أرفقت التقرير مع خطة العمل.',
            'grade' => 85,
            'feedback' => 'التقرير جيد، يرجى توسيع قسم تحليل المتطلبات في التسليم القادم.',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(9)->setTime(10, 15),
            'created_at' => now()->subDays(12)->setTime(15, 0),
        ]);
        $this->createSubmission($t1, $this->users['20261003'], 'تقرير_الفصل_الأول_ليان_يوسف.pdf', [
            'notes' => 'أرفقت نسخة منسقة حسب القالب المرفق.',
            'grade' => 88,
            'feedback' => 'تنسيق ممتاز ومنهجية واضحة، مع ملاحظة بسيطة على توثيق المراجع.',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(9)->setTime(10, 30),
            'created_at' => now()->subDays(11)->setTime(21, 0),
        ]);
        $this->createSubmission($t1, $this->users['20261004'], 'تقرير_الفصل_الأول_محمد_سالم.pdf', [
            'notes' => 'آسف على التأخير في الرفع.',
            'grade' => 76,
            'feedback' => 'المحتوى جيد لكن يحتاج تحسيناً في التنسيق ومراجعة لغوية. راجع الملاحظات قبل التسليم القادم.',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(8)->setTime(9, 0),
            'created_at' => now()->subDays(12)->setTime(20, 0),
        ]);

        // 2) مهمة سابقة: جزئياً مصححة + تسليم متأخر بانتظار التصحيح + عضو لم يسلّم
        $t2 = Task::create([
            'team_id' => $team1->id,
            'user_id' => $doctor1->id,
            'title' => 'عرض النموذج الأولي (Prototype)',
            'description' => "المطلوب تسليم عرض تقديمي (PowerPoint أو PDF) يوضح النموذج الأولي لواجهات النظام وآلية عمله، مع تسجيل قصير أو صور للشاشات.\n\nمدة العرض المقترحة: 10 دقائق.\nالدرجة العظمى: 50 درجة.",
            'due_date' => now()->subDays(3)->setTime(23, 59),
            'max_score' => 50,
        ]);
        $this->withDates($t2, now()->subDays(18));
        $this->attachTaskFile($t2, 'قالب_العرض_التقديمي.pptx', 'uploads/tasks/team-1/presentation-template.pptx');

        $this->createSubmission($t2, $this->users['20261001'], 'عرض_النموذج_الأولي_سندس.pptx', [
            'notes' => 'العرض يشمل شرحاً لجميع الشاشات الرئيسية وسيناريو استخدام كامل.',
            'grade' => 47,
            'feedback' => 'عرض متكامل ونموذج أولي يعمل بشكل جيد. أحسنتِ!',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(1)->setTime(12, 0),
            'created_at' => now()->subDays(4)->setTime(20, 0),
        ]);
        $this->createSubmission($t2, $this->users['20261002'], 'عرض_النموذج_الأولي_أحمد.pdf', [
            'notes' => 'أرفقت العرض مع صور للشاشات.',
            'grade' => 43,
            'feedback' => 'العرض جيد، ينقصه توضيح خطة الاختبار وآلية قياس الأداء.',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(1)->setTime(12, 20),
            'created_at' => now()->subDays(2)->setTime(16, 0),
        ]);
        $this->createSubmission($t2, $this->users['20261003'], 'عرض_النموذج_الأولي_ليان.pdf', [
            'notes' => 'أرفقت النسخة الأولى من العرض، وأعتذر عن التأخير بسبب ظروف صحية.',
            'created_at' => now()->subDays(1)->setTime(9, 30),
        ]);

        // 3) مهمة حالية: تسليم واحد بانتظار التصحيح
        $t3 = Task::create([
            'team_id' => $team1->id,
            'user_id' => $doctor1->id,
            'title' => 'تقرير اختبار النظام',
            'description' => "المطلوب تقرير يوثّق خطة الاختبار وحالات الاختبار (Test Cases) والنتائج التي تم التوصل إليها، مع رصد الأخطاء ومعالجتها.\n\nيشمل التقرير:\n- بيئة الاختبار والأدوات المستخدمة\n- جدول حالات الاختبار ونتائجها\n- الأخطاء المكتشفة وكيفية إصلاحها",
            'due_date' => now()->addDays(2)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t3, now()->subDays(6));

        $this->createSubmission($t3, $this->users['20261001'], 'تقرير_اختبار_النظام_سندس.pdf', [
            'notes' => 'أرفقت نتائج الاختبارات وجدول حالات الاستخدام.',
            'created_at' => now()->subDay()->setTime(19, 0),
        ]);

        // 4) مهمة قادمة: لم يبدأ التسليم عليها بعد
        $t4 = Task::create([
            'team_id' => $team1->id,
            'user_id' => $doctor1->id,
            'title' => 'العرض التقديمي النهائي والمناقشة',
            'description' => "تسليم العرض التقديمي النهائي للمشروع (PDF + PowerPoint) مع النسخة النهائية من التقرير، استعداداً لجلسة المناقشة أمام لجنة التقييم.\n\nملاحظات:\n- مدة العرض 15 دقيقة + 10 دقائق أسئلة.\n- يجب أن يشارك جميع أعضاء الفريق في العرض.",
            'due_date' => now()->addDays(9)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t4, now()->subDays(2));

        /* ---------- الفريق الثاني: فريق الويب المتقدم ---------- */

        // 5) مهمة سابقة مصححة
        $t5 = Task::create([
            'team_id' => $team2->id,
            'user_id' => $doctor2->id,
            'title' => 'دراسة الجدوى وتحليل المتطلبات',
            'description' => 'المطلوب تسليم وثيقة دراسة الجدوى الفنية والاقتصادية للمشروع، بالإضافة إلى وثيقة تحليل المتطلبات الوظيفية وغير الوظيفية ومخططات حالات الاستخدام.',
            'due_date' => now()->subDays(20)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t5, now()->subDays(35));
        $this->attachTaskFile($t5, 'نموذج_دراسة_الجدوى.docx', 'uploads/tasks/team-2/feasibility-template.docx');

        $this->createSubmission($t5, $this->users['20261005'], 'دراسة_الجدوى_نور_عادل.pdf', [
            'notes' => 'الوثيقة تشمل دراسة الجدوى ومخططات حالات الاستخدام.',
            'grade' => 95,
            'feedback' => 'عمل متميز ومنظم جداً، بارك الله فيكم.',
            'grader' => $doctor2,
            'graded_at' => now()->subDays(17)->setTime(11, 0),
            'created_at' => now()->subDays(21)->setTime(17, 0),
        ]);
        $this->createSubmission($t5, $this->users['20261006'], 'دراسة_الجدوى_عمر_حسن.pdf', [
            'notes' => 'أرفقت النسخة النهائية بعد مراجعة الفريق.',
            'grade' => 82,
            'feedback' => 'جيد، ينقص التحليل المالي بعض التفاصيل عن التكاليف التشغيلية.',
            'grader' => $doctor2,
            'graded_at' => now()->subDays(17)->setTime(11, 20),
            'created_at' => now()->subDays(20)->setTime(14, 0),
        ]);
        $this->createSubmission($t5, $this->users['20261007'], 'دراسة_الجدوى_ريم_زياد.pdf', [
            'notes' => 'تم إرفاق الوثيقتين.',
            'grade' => 90,
            'feedback' => 'عمل جيد جداً، واجهات حالات الاستخدام واضحة.',
            'grader' => $doctor2,
            'graded_at' => now()->subDays(17)->setTime(11, 40),
            'created_at' => now()->subDays(20)->setTime(20, 30),
        ]);

        // 6) مهمة سابقة: مصححة لطالبة + بانتظار التصحيح لطالب + عضو لم يسلّم
        $t6 = Task::create([
            'team_id' => $team2->id,
            'user_id' => $doctor2->id,
            'title' => 'تصميم واجهات المستخدم (UI/UX)',
            'description' => "المطلوب تسليم تصاميم واجهات المنصة (Wireframes + Mockups عالية الدقة) لجميع الشاشات الرئيسية: تسجيل الدخول، لوحة الطالب، صفحة الطبيب، إدارة المواعيد، والإشعارات.\n\nمع مراعاة سهولة الاستخدام وتوافق التصميم مع الهوية البصرية للجامعة.\nالدرجة العظمى: 50 درجة.",
            'due_date' => now()->subDays(5)->setTime(23, 59),
            'max_score' => 50,
        ]);
        $this->withDates($t6, now()->subDays(20));
        $this->attachTaskFile($t6, 'دليل_الهوية_البصرية.pdf', 'uploads/tasks/team-2/brand-guide.pdf');

        $this->createSubmission($t6, $this->users['20261005'], 'تصاميم_الواجهات_نور.pdf', [
            'notes' => 'التصاميم مرفقة مع نسخة تفاعلية على Figma.',
            'grade' => 46,
            'feedback' => 'تصاميم احترافية ومتناسقة، ملاحظة بسيطة على تباين الألوان في بعض الشاشات.',
            'grader' => $doctor2,
            'graded_at' => now()->subDays(2)->setTime(10, 0),
            'created_at' => now()->subDays(6)->setTime(18, 0),
        ]);
        $this->createSubmission($t6, $this->users['20261006'], 'تصاميم_الواجهات_عمر.pdf', [
            'notes' => 'أرفقت التصاميم وأعتذر عن التأخير.',
            'created_at' => now()->subDays(4)->setTime(21, 0),
        ]);

        // 7) مهمة قادمة
        $t7 = Task::create([
            'team_id' => $team2->id,
            'user_id' => $doctor2->id,
            'title' => 'برمجة الوحدات الأساسية للمنصة',
            'description' => 'المطلوب تسليم الكود المصدري للوحدات الأساسية (إدارة المستخدمين، إدارة المواعيد، الإشعارات) مع توثيق مختصر لواجهات البرمجة (API) وقاعدة البيانات.',
            'due_date' => now()->addDays(4)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t7, now()->subDays(8));

        // 8) مهمة قادمة
        $t8 = Task::create([
            'team_id' => $team2->id,
            'user_id' => $doctor2->id,
            'title' => 'اختبار النظام وتسليم النسخة التجريبية',
            'description' => 'تسليم نسخة تجريبية عاملة من المنصة مع تقرير اختبار شامل، تمهيداً لعرضها في معرض مشاريع التخرج.',
            'due_date' => now()->addDays(12)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t8, now()->subDays(3));

        /* ---------- الفريق الثالث: فريق تطبيقات الجوال ---------- */

        // 9) مهمة سابقة مصححة
        $t9 = Task::create([
            'team_id' => $team3->id,
            'user_id' => $doctor1->id,
            'title' => 'مقترح المشروع وهيكلة التطبيق',
            'description' => 'المطلوب تسليم وثيقة مقترح المشروع (الفكرة، الأهداف، الفئة المستهدفة، المخرجات المتوقعة) مع مخطط هيكلة التطبيق واختيار التقنيات المستخدمة.',
            'due_date' => now()->subDays(9)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t9, now()->subDays(25));
        $this->attachTaskFile($t9, 'نموذج_مقترح_المشروع.docx', 'uploads/tasks/team-3/proposal-template.docx');

        $this->createSubmission($t9, $this->users['20261008'], 'مقترح_المشروع_يوسف_إبراهيم.pdf', [
            'notes' => 'أرفقت المقترح مع مخطط الهيكلة.',
            'grade' => 90,
            'feedback' => 'فكرة متميزة وهيكلة واضحة، استمروا.',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(7)->setTime(9, 30),
            'created_at' => now()->subDays(10)->setTime(19, 0),
        ]);
        $this->createSubmission($t9, $this->users['20261009'], 'مقترح_المشروع_هبة_مصطفى.pdf', [
            'notes' => 'أرفقت نسخة المقترح بعد التعديل.',
            'grade' => 86,
            'feedback' => 'عمل جيد جداً، يمكن تعميق قسم تحليل المنافسين.',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(7)->setTime(9, 45),
            'created_at' => now()->subDays(9)->setTime(16, 0),
        ]);
        $this->createSubmission($t9, $this->users['20261010'], 'مقترح_المشروع_كريم_وليد.pdf', [
            'notes' => 'أرفقت المقترح.',
            'grade' => 80,
            'feedback' => 'جيد، راجع توثيق المراجع في الصفحة الأخيرة.',
            'grader' => $doctor1,
            'graded_at' => now()->subDays(7)->setTime(10, 0),
            'created_at' => now()->subDays(9)->setTime(22, 0),
        ]);

        // 10) مهمة حالية: تسليم بانتظار التصحيح
        $t10 = Task::create([
            'team_id' => $team3->id,
            'user_id' => $doctor1->id,
            'title' => 'تصميم الشاشات التفاعلية للتطبيق',
            'description' => 'المطلوب تسليم تصاميم شاشات التطبيق الرئيسية (شاشة البداية، الخريطة، صفحة المعلم، المسارات المقترحة، الملف الشخصي) بصيغة PDF أو صور، مع وصف تفاعلي لانتقالات الشاشات.',
            'due_date' => now()->addDays(6)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t10, now()->subDays(5));

        $this->createSubmission($t10, $this->users['20261009'], 'شاشات_التطبيق_هبة.pdf', [
            'notes' => 'أرفقت التصاميم الأولية مع مخطط الانتقالات.',
            'created_at' => now()->subDay()->setTime(14, 0),
        ]);

        // 11) مهمة قادمة
        $t11 = Task::create([
            'team_id' => $team3->id,
            'user_id' => $doctor1->id,
            'title' => 'ربط التطبيق بواجهة الخدمات (API)',
            'description' => 'المطلوب الانتهاء من ربط شاشات التطبيق بواجهات الخدمات (API) وتوثيق نقاط النهاية المستخدمة، مع عرض نسخة تجريبية تعمل على محاكي الأندرويد.',
            'due_date' => now()->addDays(14)->setTime(23, 59),
            'max_score' => 100,
        ]);
        $this->withDates($t11, now()->subDay());
    }

    /* ============================================================
       الإعلانات وتعليقاتها
       ============================================================ */
    private function seedAnnouncements(): void
    {
        $doctor1 = $this->users['1001'];
        $doctor2 = $this->users['1002'];
        $admin = $this->users['admin'];
        $team1 = $this->teams['team1'];
        $team2 = $this->teams['team2'];
        $team3 = $this->teams['team3'];

        // إعلان للفريق الأول من الدكتور محمد
        $a1 = Announcement::create([
            'user_id' => $doctor1->id,
            'team_id' => $team1->id,
            'title' => 'موعد لقاء مراجعة النصف الأول',
            'body' => "أعزائي طلاب فريق نبض التقنية،\n\nسيعقد لقاء مراجعة النصف الأول للمشروع يوم الأحد القادم في قاعة 204 بمبنى الحاسوب.\n\nالمطلوب قبل اللقاء:\n1. تجهيز عرض تقديمي قصير (10 دقائق) يوضح ما تم إنجازه.\n2. إحضار النموذج الأولي للتطبيق جاهزاً للعرض.\n3. رفع تقرير الاختبار على صفحة المهمة قبل موعد اللقاء.\n\nبالتوفيق للجميع.",
        ]);
        $this->withDates($a1, now()->subDays(4)->setTime(10, 0));

        // إعلان لجميع فرق الدكتور محمد (team_id = null)
        $a2 = Announcement::create([
            'user_id' => $doctor1->id,
            'team_id' => null,
            'title' => 'تعليمات كتابة التقرير النهائي للمشروع',
            'body' => "طلابي الأعزاء في فرقي المشروع،\n\nيرجى الالتزام بالتعليمات التالية عند كتابة التقرير النهائي:\n- استخدام قالب التقرير الرسمي المرفق في ملفات كل فريق.\n- توثيق جميع المراجع وفق نظام APA.\n- ألا يقل التقرير عن 40 صفحة ولا يزيد عن 70 صفحة.\n- مراجعة لغوية دقيقة قبل التسليم.\n- تسليم النسخة النهائية بصيغة PDF على صفحة المهمة المخصصة.\n\nأي استفسار يمكنكم طرحه في التعليقات أو في قروب الفريق.",
        ]);
        $this->withDates($a2, now()->subDays(7)->setTime(9, 30));

        // إعلان للفريق الثاني من الدكتورة سارة
        $a3 = Announcement::create([
            'user_id' => $doctor2->id,
            'team_id' => $team2->id,
            'title' => 'تحديث موعد تسليم تصميم الواجهات',
            'body' => "طالبات وطلاب فريق الويب المتقدم،\n\nبعد الاطلاع على التقدم المحرز، تم تمديد موعد تسليم تصاميم واجهات المستخدم حتى يوم الخميس القادم الساعة 11:59 مساءً.\n\nيرجى استغلال الوقت الإضافي في تحسين تجربة المستخدم على شاشات الهاتف المحمول.\n\nمع تمنياتي بالتوفيق.",
        ]);
        $this->withDates($a3, now()->subDays(6)->setTime(12, 0));

        // إعلان لجميع فرق الدكتورة سارة
        $a4 = Announcement::create([
            'user_id' => $doctor2->id,
            'team_id' => null,
            'title' => 'ورشة عمل: أساسيات اختبار الأنظمة',
            'body' => "يسرني دعوتكم لحضور ورشة عمل بعنوان «أساسيات اختبار الأنظمة» ضمن فعاليات الكلية، وذلك يوم الأربعاء القادم في مختبر الحاسوب 3.\n\nستتناول الورشة:\n- أنواع الاختبارات (Unit, Integration, System).\n- كتابة حالات الاختبار الفعّالة.\n- أدوات الاختبار مفتوحة المصدر.\n\nالحضور مطلوب لجميع فرقي.",
        ]);
        $this->withDates($a4, now()->subDays(10)->setTime(11, 0));

        // إعلان عام من مشرف النظام (يظهر للجميع)
        $a5 = Announcement::create([
            'user_id' => $admin->id,
            'team_id' => null,
            'title' => 'بدء التحضير لمعرض مشاريع التخرج السنوي',
            'body' => "طلابنا الأعزاء، أعضاء الهيئة التدريسية الكرام،\n\nتعلن الكلية الجامعية للعلوم التطبيقية عن بدء التحضيرات لمعرض مشاريع التخرج السنوي، والذي سيقام في نهاية الفصل الدراسي الحالي.\n\nالمطلوب من جميع الفرق:\n1. تجهيز ملصق تعريفي (Poster) للمشروع.\n2. تجهيز عرض تقديمي ونسخة تجريبية عاملة من المشروع.\n3. رفع ملفات العرض النهائية في ملفات الفريق.\n\nسيتم الإعلان عن موعد المعرض النهائي قريباً.\n\nإدارة مشاريع التخرج",
        ]);
        $this->withDates($a5, now()->subDays(2)->setTime(8, 30));

        // إعلان لفريق محدد من مشرف النظام
        $a6 = Announcement::create([
            'user_id' => $admin->id,
            'team_id' => $team3->id,
            'title' => 'ترشيح فريقكم لمعرض الابتكار الطلابي',
            'body' => "أعزاءنا فريق تطبيقات الجوال،\n\nيسرنا إبلاغكم بترشيح مشروعكم «تطبيق إرشاد سياحي ذكي» للمشاركة في معرض الابتكار الطلابي على مستوى الجامعات الفلسطينية.\n\nيرجى تجهيز عرض تقديمي باللغة الإنجليزية ونسخة تجريبية من التطبيق، ورفعها في ملفات الفريق قبل نهاية الأسبوع القادم.\n\nبالتوفيق والنجاح.",
        ]);
        $this->withDates($a6, now()->subDay()->setTime(13, 0));

        // تعليقات على الإعلانات
        $this->createAnnouncementComment($a1, $this->users['20261001'], 'شكراً دكتور، هل اللقاء حضوري أم عبر الإنترنت؟', now()->subDays(3)->setTime(14, 0));
        $this->createAnnouncementComment($a1, $this->users['1001'], 'اللقاء حضوري في قاعة 204 بمبنى الحاسوب، وسأرسل رابط الاجتماع الاحتياطي في حال تعذر الحضور.', now()->subDays(3)->setTime(15, 30));
        $this->createAnnouncementComment($a1, $this->users['20261003'], 'هل نجهز عرضاً تقديمياً للتقدم المحرز فقط أم يشمل خطة المرحلة القادمة أيضاً؟', now()->subDays(3)->setTime(17, 0));
        $this->createAnnouncementComment($a1, $this->users['1001'], 'يشمل الاثنين: ما تم إنجازه وخطة العمل حتى نهاية الفصل.', now()->subDays(3)->setTime(18, 15));
        $this->createAnnouncementComment($a1, $this->users['20261002'], 'تمام دكتور، سنكون جاهزين إن شاء الله. هل يمكن إحضار أجهزة اللابتوب للعرض؟', now()->subDays(2)->setTime(10, 0));

        $this->createAnnouncementComment($a2, $this->users['20261002'], 'دكتور، هل هناك حد أدنى لعدد الصفحات لفصلي التقرير الأول والثاني؟', now()->subDays(6)->setTime(13, 0));
        $this->createAnnouncementComment($a2, $this->users['1001'], 'لا يوجد حد أدنى لفصل محدد، المهم تغطية جميع العناصر المطلوبة في القالب المرفق.', now()->subDays(6)->setTime(14, 30));
        $this->createAnnouncementComment($a2, $this->users['20261008'], 'شكراً على التوضيح دكتور، هل ينطبق نظام APA على المراجع العربية أيضاً؟', now()->subDays(5)->setTime(11, 0));
        $this->createAnnouncementComment($a2, $this->users['1001'], 'نعم، يُطبَّق النظام نفسه على المراجع العربية مع كتابة المرجع بالعربية كما ورد في المصدر.', now()->subDays(5)->setTime(12, 0));

        $this->createAnnouncementComment($a3, $this->users['20261005'], 'تمام دكتور، سنلتزم بالموعد الجديد ونرفع التصاميم النهائية.', now()->subDays(5)->setTime(10, 0));
        $this->createAnnouncementComment($a3, $this->users['20261007'], 'شكراً دكتور على التمديد، سأركز على تحسين شاشات الهاتف.', now()->subDays(5)->setTime(12, 30));

        $this->createAnnouncementComment($a5, $this->users['20261001'], 'هل المشاركة في المعرض إلزامية لجميع الفرق؟', now()->subDay()->setTime(10, 0));
        $this->createAnnouncementComment($a5, $this->users['admin'], 'المشاركة متاحة لجميع الفرق، والتقييم النهائي يعتمد على جودة المشروع والعرض التقديمي.', now()->subDay()->setTime(11, 0));
        $this->createAnnouncementComment($a5, $this->users['20261008'], 'رائع! سنبدأ بتجهيز الملصق التعريفي والعرض التقديمي فوراً.', now()->subDay()->setTime(12, 30));

        $this->createAnnouncementComment($a6, $this->users['20261009'], 'شكراً جزيلاً، هل يمكن تقديم العرض باللغة العربية مع ترجمة إنجليزية للشرائح؟', now()->subHours(20)->setTime(10, 0));
        $this->createAnnouncementComment($a6, $this->users['admin'], 'نعم، يُفضَّل أن تكون الشرائح بالإنجليزية والشرح بالعربية.', now()->subHours(18)->setTime(12, 0));
    }

    /* ============================================================
       اللقاءات
       ============================================================ */
    private function seedMeetings(): void
    {
        $doctor1 = $this->users['1001'];
        $doctor2 = $this->users['1002'];
        $admin = $this->users['admin'];
        $team1 = $this->teams['team1'];
        $team2 = $this->teams['team2'];

        // لقاء قادم للفريق الأول
        $m1 = Meeting::create([
            'user_id' => $doctor1->id,
            'team_id' => $team1->id,
            'title' => 'مراجعة النموذج الأولي للمشروع',
            'description' => 'مراجعة النموذج الأولي لنظام التوصية الذكي، ومناقشة ملاحظات الاختبار والخطوات القادمة قبل التسليم النهائي.',
            'location' => 'مبنى الحاسوب — قاعة 204',
            'scheduled_at' => now()->addDays(3)->setTime(11, 0),
        ]);
        $this->withDates($m1, now()->subDays(2));

        // لقاء قادم لجميع فرق الدكتور محمد
        $m2 = Meeting::create([
            'user_id' => $doctor1->id,
            'team_id' => null,
            'title' => 'لقاء متابعة فرق الدكتور محمد أحمد',
            'description' => 'لقاء دوري لمتابعة تقدم جميع الفرق تحت الإشراف: عرض سريع لتقدم كل فريق (5 دقائق) ومناقشة العقبات.',
            'location' => 'قاعة مشاريع التخرج — الطابق الثالث',
            'scheduled_at' => now()->addDays(7)->setTime(10, 30),
        ]);
        $this->withDates($m2, now()->subDay());

        // لقاء قادم للفريق الثاني
        $m3 = Meeting::create([
            'user_id' => $doctor2->id,
            'team_id' => $team2->id,
            'title' => 'مناقشة تصميم واجهات المنصة',
            'description' => 'مراجعة تصاميم واجهات المستخدم النهائية والتأكد من توافقها مع متطلبات النظام قبل بدء البرمجة.',
            'location' => 'اجتماع مرئي عبر Google Meet: https://meet.google.com/abc-defg-hij',
            'scheduled_at' => now()->addDays(2)->setTime(12, 0),
        ]);
        $this->withDates($m3, now()->subDays(3));

        // لقاء عام قادم من مشرف النظام
        $m4 = Meeting::create([
            'user_id' => $admin->id,
            'team_id' => null,
            'title' => 'لقاء تعريفي بمعايير تقييم مشاريع التخرج',
            'description' => 'لقاء يشرح فيه مشرف النظام معايير تقييم مشاريع التخرج وآلية التحكيم في معرض المشاريع، ويجيب على استفسارات الطلاب والدكاترة.',
            'location' => 'القاعة الكبرى — الكلية الجامعية للعلوم التطبيقية',
            'scheduled_at' => now()->addDays(5)->setTime(9, 30),
        ]);
        $this->withDates($m4, now()->subDays(4));

        // لقاء سابق للفريق الأول
        $m5 = Meeting::create([
            'user_id' => $doctor1->id,
            'team_id' => $team1->id,
            'title' => 'لقاء بداية المشروع وتوزيع الأدوار',
            'description' => 'مناقشة فكرة المشروع وتوزيع المهام بين أعضاء الفريق وتحديد خطة العمل الفصلية.',
            'location' => 'مكتب المشرف — مبنى الحاسوب',
            'scheduled_at' => now()->subDays(21)->setTime(11, 0),
        ]);
        $this->withDates($m5, now()->subDays(23));

        // لقاء سابق للفريق الثاني
        $m6 = Meeting::create([
            'user_id' => $doctor2->id,
            'team_id' => $team2->id,
            'title' => 'جلسة عصف ذهني لأفكار المشروع',
            'description' => 'جلسة نقاش لاختيار فكرة المشروع النهائية وتحديد نطاق العمل.',
            'location' => 'مكتب المشرفة — مبنى تكنولوجيا المعلومات',
            'scheduled_at' => now()->subDays(28)->setTime(10, 0),
        ]);
        $this->withDates($m6, now()->subDays(30));
    }

    /* ============================================================
       ملفات الفريق + الملفات الخاصة
       ============================================================ */
    private function seedFiles(): void
    {
        $team1 = $this->teams['team1'];
        $team2 = $this->teams['team2'];
        $team3 = $this->teams['team3'];

        // ملفات الفريق الأول
        $this->createTeamFile($team1, $this->users['20261001'], 'خطة_المشروع_الأولية.pdf', 'uploads/team-files/team-1/project-plan.pdf', now()->subDays(24));
        $this->createTeamFile($team1, $this->users['1001'], 'دليل_كتابة_تقرير_التخرج.pdf', 'uploads/team-files/team-1/report-guide.pdf', now()->subDays(22));
        $this->createTeamFile($team1, $this->users['20261002'], 'نموذج_عرض_التقدم.pptx', 'uploads/team-files/team-1/progress-template.pptx', now()->subDays(10));

        // ملفات الفريق الثاني
        $this->createTeamFile($team2, $this->users['20261005'], 'دراسة_الجدوى_المبدئية.pdf', 'uploads/team-files/team-2/feasibility.pdf', now()->subDays(22));
        $this->createTeamFile($team2, $this->users['1002'], 'دليل_الهوية_البصرية.pdf', 'uploads/team-files/team-2/brand-guide.pdf', now()->subDays(15));

        // ملفات الفريق الثالث
        $this->createTeamFile($team3, $this->users['20261008'], 'مقترح_تطبيق_الإرشاد_السياحي.pdf', 'uploads/team-files/team-3/proposal.pdf', now()->subDays(18));
        $this->createTeamFile($team3, $this->users['20261009'], 'مخططات_شاشات_التطبيق.png', 'uploads/team-files/team-3/screens.png', now()->subDays(6));

        // الملفات الخاصة (يراها صاحبها فقط)
        $this->createPrivateFile($this->users['20261001'], 'السيرة_الذاتية.pdf', 'uploads/private-files/user-20261001/cv.pdf', now()->subDays(15));
        $this->createPrivateFile($this->users['20261001'], 'ملاحظات_شخصية.txt', 'uploads/private-files/user-20261001/notes.txt', now()->subDays(5));
        $this->createPrivateFile($this->users['20261002'], 'شهادة_دورة_تطوير_الويب.pdf', 'uploads/private-files/user-20261002/certificate.pdf', now()->subDays(12));
        $this->createPrivateFile($this->users['20261009'], 'أفكار_تحسين_التطبيق.txt', 'uploads/private-files/user-20261009/ideas.txt', now()->subDays(3));
    }

    /* ============================================================
       رسائل قروب الفريق
       ============================================================ */
    private function seedMessages(): void
    {
        $team1 = $this->teams['team1'];
        $team2 = $this->teams['team2'];
        $team3 = $this->teams['team3'];

        // قروب الفريق الأول
        $this->createMessage($team1, $this->users['1001'], 'أهلاً بكم في قروب الفريق 👋 استخدموا هذا القروب للتنسيق السريع بينكم، ولا تنسوا رفع الملفات في صفحة ملفات الفريق.', now()->subDay()->setTime(9, 0));
        $this->createMessage($team1, $this->users['20261001'], 'أهلاً دكتور، تم رفع خطة المشروع في ملفات الفريق ✅', now()->subDay()->setTime(9, 15));
        $this->createMessage($team1, $this->users['20261002'], 'سأبدأ اليوم بتجهيز مخطط قاعدة البيانات وأشاركه معكم 💪', now()->subDay()->setTime(9, 22));
        $this->createMessage($team1, $this->users['20261003'], 'أنا سأراجع واجهات المستخدم وأشارك الملاحظات 📝', now()->subDay()->setTime(9, 30));
        $this->createMessage($team1, $this->users['1001'], 'ممتاز، شاركوا التقدم أولاً بأول، ولا تنسوا موعد اللقاء القادم يوم الأحد.', now()->subDay()->setTime(9, 40), now()->subDay()->setTime(9, 45));
        $this->createMessage($team1, $this->users['20261001'], 'إن شاء الله دكتور 🙏 سنجهز العرض قبل اللقاء.', now()->subDay()->setTime(9, 47));
        $this->createMessage($team1, $this->users['20261004'], 'أعتذر عن الغياب أمس، سأعوض المهام المطلوبة اليوم وأرفعها.', now()->subDay()->setTime(11, 20));

        // قروب الفريق الثاني
        $this->createMessage($team2, $this->users['1002'], 'مرحباً بكم في قروب فريق الويب المتقدم 👋', now()->subDays(2)->setTime(10, 0));
        $this->createMessage($team2, $this->users['20261005'], 'أهلاً دكتور، بدأنا بتصميم واجهات المنصة ورفعنا المسودة الأولى 🎨', now()->subDays(2)->setTime(10, 20));
        $this->createMessage($team2, $this->users['20261006'], 'سأعمل على ربط الواجهات بواجهة الخدمات (API) 💻', now()->subDays(2)->setTime(10, 35));
        $this->createMessage($team2, $this->users['1002'], 'رائع، لا تنسوا مراجعة ملاحظاتي على تصاميم الواجهات قبل اللقاء القادم.', now()->subDay()->setTime(8, 50));

        // قروب الفريق الثالث
        $this->createMessage($team3, $this->users['1001'], 'أهلاً بفريق تطبيقات الجوال، شاركونا تقدمكم هنا أولاً بأول.', now()->subDay()->setTime(12, 0));
        $this->createMessage($team3, $this->users['20261008'], 'تم بحمد الله الانتهاء من هيكلة التطبيق ✅', now()->subDay()->setTime(12, 30));
        $this->createMessage($team3, $this->users['20261009'], 'سأرفع مخططات الشاشات في ملفات الفريق اليوم 🎨', now()->subDay()->setTime(12, 45), now()->subDay()->setTime(13, 5));
    }

    /* ============================================================
       تعليقات المهام
       ============================================================ */
    private function seedComments(): void
    {
        $tasks = Task::query()->orderBy('id')->get();
        // ترتيب المهام: 1..4 للفريق الأول، 5..8 للفريق الثاني، 9..11 للفريق الثالث
        $t2 = $tasks->firstWhere('title', 'عرض النموذج الأولي (Prototype)');
        $t3 = $tasks->firstWhere('title', 'تقرير اختبار النظام');
        $t6 = $tasks->firstWhere('title', 'تصميم واجهات المستخدم (UI/UX)');
        $t10 = $tasks->firstWhere('title', 'تصميم الشاشات التفاعلية للتطبيق');

        if ($t2) {
            $this->createTaskComment($t2, $this->users['20261004'], 'دكتور، واجهتني مشكلة في الجهاز ولم أتمكن من تجهيز العرض. هل يمكنني تسليمه متأخراً؟', now()->subDays(2)->setTime(10, 0));
            $this->createTaskComment($t2, $this->users['1001'], 'نعم يمكنك التسليم مع تسجيله كتسليم متأخر، حاول إنجازه خلال يومين حتى لا تتأخر أكثر.', now()->subDays(2)->setTime(11, 30));
            $this->createTaskComment($t2, $this->users['20261001'], 'محمد إذا احتجت مساعدة في إعداد العرض أنا جاهزة 👍', now()->subDays(2)->setTime(13, 0));
            $this->createTaskComment($t2, $this->users['20261003'], 'دكتور، أرفقت نسختي الأولى وأعتذر عن التأخير، سأرسل النسخة النهائية بعد ملاحظاتك.', now()->subDay()->setTime(9, 45));
        }

        if ($t3) {
            $this->createTaskComment($t3, $this->users['20261001'], 'دكتور أرفقت تقرير الاختبار، يرجى مراجعته وإفادتي بأي ملاحظات.', now()->subDay()->setTime(19, 30));
            $this->createTaskComment($t3, $this->users['1001'], 'شكراً سندس، سأراجعه قريباً وأرفع الدرجة مع الملاحظات.', now()->subDay()->setTime(21, 0));
        }

        if ($t6) {
            $this->createTaskComment($t6, $this->users['20261006'], 'دكتور، هل يمكن إضافة صفحة تسجيل الدخول إلى قائمة التصاميم المطلوبة؟', now()->subDays(3)->setTime(14, 0));
            $this->createTaskComment($t6, $this->users['1002'], 'نعم أضفها ضمن النماذج المطلوبة، مع مراعاة دعم اللغة العربية واتجاه RTL.', now()->subDays(3)->setTime(17, 0));
        }

        if ($t10) {
            $this->createTaskComment($t10, $this->users['20261008'], 'دكتور، أرفقت هبة التصاميم الأولية، وسأرفع أنا وكريم ربط الشاشات بالـ API قريباً.', now()->subDay()->setTime(16, 0));
            $this->createTaskComment($t10, $this->users['1001'], 'ممتاز، بانتظار بقية التسليمات وملاحظاتي على التصاميم بعد المراجعة.', now()->subDay()->setTime(18, 30));
        }
    }

    /* ============================================================
       إشعارات تجريبية
       ============================================================ */
    private function seedNotifications(): void
    {
        $tasks = Task::query()->orderBy('id')->get();
        $t2 = $tasks->firstWhere('title', 'عرض النموذج الأولي (Prototype)');
        $t3 = $tasks->firstWhere('title', 'تقرير اختبار النظام');
        $t6 = $tasks->firstWhere('title', 'تصميم واجهات المستخدم (UI/UX)');
        $t10 = $tasks->firstWhere('title', 'تصميم الشاشات التفاعلية للتطبيق');
        $m1 = Meeting::where('title', 'مراجعة النموذج الأولي للمشروع')->first();
        $a1 = Announcement::where('title', 'موعد لقاء مراجعة النصف الأول')->first();

        // إشعارات الطالبة سندس (اثنان غير مقروءين + واحد مقروء)
        if ($t2) {
            $n = Notification::create([
                'user_id' => $this->users['20261001']->id,
                'title' => 'تم تصحيح تسليمك',
                'body' => 'حصلت على 47 من 50 في مهمة «عرض النموذج الأولي (Prototype)». راجع ملاحظات الدكتور.',
                'url' => route('student.tasks.show', $t2),
                'read_at' => null,
            ]);
            $this->withDates($n, now()->subDay()->setTime(12, 5));
        }
        if ($a1) {
            $n = Notification::create([
                'user_id' => $this->users['20261001']->id,
                'title' => 'إعلان جديد',
                'body' => 'نشر د. محمد أحمد إعلاناً جديداً: «موعد لقاء مراجعة النصف الأول».',
                'url' => route('student.announcements.show', $a1),
                'read_at' => now()->subDays(3),
            ]);
            $this->withDates($n, now()->subDays(4)->setTime(10, 1));
        }
        if ($m1) {
            $n = Notification::create([
                'user_id' => $this->users['20261001']->id,
                'title' => 'لقاء جديد',
                'body' => 'تم تحديد لقاء «مراجعة النموذج الأولي للمشروع».',
                'url' => route('student.meetings.index'),
                'read_at' => null,
            ]);
            $this->withDates($n, now()->subDays(2)->setTime(13, 0));
        }

        // إشعارات الدكتور محمد: تسليمات جديدة بانتظار التصحيح
        if ($t3) {
            $n = Notification::create([
                'user_id' => $this->users['1001']->id,
                'title' => 'تسليم جديد بانتظار التصحيح',
                'body' => 'سلّمت سندس محمود ملفها في مهمة «تقرير اختبار النظام».',
                'url' => route('tasks.show', $t3),
                'read_at' => null,
            ]);
            $this->withDates($n, now()->subDay()->setTime(19, 1));
        }
        if ($t10) {
            $n = Notification::create([
                'user_id' => $this->users['1001']->id,
                'title' => 'تسليم جديد بانتظار التصحيح',
                'body' => 'سلّمت هبة مصطفى ملفها في مهمة «تصميم الشاشات التفاعلية للتطبيق».',
                'url' => route('tasks.show', $t10),
                'read_at' => null,
            ]);
            $this->withDates($n, now()->subDay()->setTime(14, 1));
        }

        // إشعارات الدكتورة سارة
        if ($t6) {
            $n = Notification::create([
                'user_id' => $this->users['1002']->id,
                'title' => 'تسليم جديد بانتظار التصحيح',
                'body' => 'سلّم عمر حسن ملفه في مهمة «تصميم واجهات المستخدم (UI/UX)».',
                'url' => route('tasks.show', $t6),
                'read_at' => null,
            ]);
            $this->withDates($n, now()->subDays(4)->setTime(21, 1));
        }

        // إشعارات مشرف النظام
        $n = Notification::create([
            'user_id' => $this->users['admin']->id,
            'title' => 'تسليمات بانتظار التصحيح',
            'body' => 'يوجد حالياً 4 تسليمات بانتظار تصحيحها من قِبل الدكاترة المشرفين على مستوى المنصة.',
            'url' => route('tasks.index'),
            'read_at' => null,
        ]);
        $this->withDates($n, now()->subHours(5));

        // إشعار الطالبة نور (مقروء)
        if ($t6) {
            $n = Notification::create([
                'user_id' => $this->users['20261005']->id,
                'title' => 'تم تصحيح تسليمك',
                'body' => 'حصلت على 46 من 50 في مهمة «تصميم واجهات المستخدم (UI/UX)».',
                'url' => route('student.tasks.show', $t6),
                'read_at' => now()->subDays(2)->setTime(12, 0),
            ]);
            $this->withDates($n, now()->subDays(2)->setTime(10, 5));
        }
    }

    /* ============================================================
       دوال مساعدة لإنشاء السجلات والملفات
       ============================================================ */

    /** ضبط تاريخ الإنشاء والتحديث لسجل معيّن (لأن التواريخ ليست ضمن الحقول القابلة للتعبئة) */
    private function withDates(Model $model, Carbon $createdAt, ?Carbon $updatedAt = null): void
    {
        $model->timestamps = false;
        $model->forceFill([
            'created_at' => $createdAt,
            'updated_at' => $updatedAt ?? $createdAt,
        ])->save();
        $model->timestamps = true;
    }

    /** حفظ ملف نصي تجريبي على القرص المحلي وإرجاع حجمه بالبايت */
    private function storePlaceholderFile(string $path, string $title): int
    {
        $content = "ملف تجريبي — منصة إنجاز\n{$title}\n\nهذا الملف أُنشئ تلقائياً ضمن البيانات التجريبية لتجربة التنزيل والرفع.";
        Storage::disk('local')->put($path, $content);

        return strlen($content);
    }

    /** إرفاق ملف بقالب مهمة */
    private function attachTaskFile(Task $task, string $originalName, string $path): void
    {
        $this->storePlaceholderFile($path, $originalName);
        $task->forceFill([
            'attachment_path' => $path,
            'attachment_name' => $originalName,
        ])->save();
    }

    /**
     * إنشاء تسليم طالب مع ملفه.
     *
     * @param  array<string, mixed>  $options  notes, grade, feedback, grader, graded_at, created_at
     */
    private function createSubmission(Task $task, User $student, string $originalName, array $options = []): Submission
    {
        $path = 'uploads/submissions/task-'.$task->id.'/user-'.$student->id.'.pdf';
        $size = $this->storePlaceholderFile($path, $originalName);

        $submission = Submission::create([
            'task_id' => $task->id,
            'user_id' => $student->id,
            'file_path' => $path,
            'original_name' => $originalName,
            'notes' => $options['notes'] ?? null,
            'grade' => $options['grade'] ?? null,
            'feedback' => $options['feedback'] ?? null,
            'graded_by' => isset($options['grade']) ? ($options['grader']->id ?? null) : null,
            'graded_at' => $options['graded_at'] ?? null,
        ]);

        $createdAt = $options['created_at'] ?? now();
        $this->withDates($submission, $createdAt, $options['graded_at'] ?? $createdAt);

        return $submission;
    }

    private function createAnnouncementComment(Announcement $announcement, User $author, string $body, Carbon $createdAt): AnnouncementComment
    {
        $comment = AnnouncementComment::create([
            'announcement_id' => $announcement->id,
            'user_id' => $author->id,
            'body' => $body,
        ]);
        $this->withDates($comment, $createdAt);

        return $comment;
    }

    private function createTaskComment(Task $task, User $author, string $body, Carbon $createdAt): TaskComment
    {
        $comment = TaskComment::create([
            'task_id' => $task->id,
            'user_id' => $author->id,
            'body' => $body,
        ]);
        $this->withDates($comment, $createdAt);

        return $comment;
    }

    private function createTeamFile(Team $team, User $uploader, string $originalName, string $path, Carbon $createdAt): TeamFile
    {
        $size = $this->storePlaceholderFile($path, $originalName);

        $file = TeamFile::create([
            'team_id' => $team->id,
            'user_id' => $uploader->id,
            'original_name' => $originalName,
            'path' => $path,
            'size' => $size,
        ]);
        $this->withDates($file, $createdAt);

        return $file;
    }

    private function createPrivateFile(User $owner, string $originalName, string $path, Carbon $createdAt): PrivateFile
    {
        $size = $this->storePlaceholderFile($path, $originalName);

        $file = PrivateFile::create([
            'user_id' => $owner->id,
            'original_name' => $originalName,
            'path' => $path,
            'size' => $size,
        ]);
        $this->withDates($file, $createdAt);

        return $file;
    }

    private function createMessage(Team $team, User $author, string $body, Carbon $createdAt, ?Carbon $editedAt = null): Message
    {
        $message = Message::create([
            'team_id' => $team->id,
            'user_id' => $author->id,
            'body' => $body,
            'edited_at' => $editedAt,
        ]);
        $this->withDates($message, $createdAt, $editedAt ?? $createdAt);

        return $message;
    }
}
