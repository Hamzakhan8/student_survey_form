<?php
$fields = [
    [
        'label_ar' => 'الإسم الكامل',
        'label_en' => 'Full Name',
        'placeholder_ar' => 'اكتب اسمك الكامل',
        'placeholder_en' => 'Enter your full name',
    ],
    [
        'label_ar' => 'الرقم الجامعي',
        'label_en' => 'University ID',
        'placeholder_ar' => 'أدخل رقمك الجامعي',
        'placeholder_en' => 'Enter your University ID',
    ],
    [
        'label_ar' => 'الكلية',
        'label_en' => 'College',
        'placeholder_ar' => 'اكتب اسم كليتك',
        'placeholder_en' => 'Enter your college name',
    ],
    [
        'label_ar' => 'التخصص',
        'label_en' => 'Program / Major',
        'placeholder_ar' => 'اذكر برنامجك أو تخصصك',
        'placeholder_en' => 'State your program or major',
    ],
    [
        'label_ar' => 'فصل التخرج',
        'label_en' => 'Graduation Semester',
        'placeholder_ar' => 'مثال: ربيع 2025',
        'placeholder_en' => 'e.g., Spring 2025',
    ],
    [
        'label_ar' => 'المعدل التراكمي',
        'label_en' => 'CGPA',
        'placeholder_ar' => 'المعدل حتى تاريخه',
        'placeholder_en' => 'Current CGPA',
    ],
];

$questions = [
    [
        'id' => 'q1',
        'type' => 'radio',
        'group_ar' => 'خطط ما بعد التخرج',
        'group_en' => 'Post-graduation plans',
        'group_desc_ar' => 'كيف تتصور خطوتك الأولى بعد التخرج؟',
        'group_desc_en' => 'How do you envision your first step after graduation?',
        'number_ar' => '١',
        'number_en' => '1',
        'title_ar' => 'ما خطتك الرئيسية فور التخرج؟',
        'title_en' => 'What is your primary plan immediately after graduation?',
        'response_hint_ar' => 'اختر المسار الأقرب لطموحك المهني.',
        'response_hint_en' => 'Select the path that aligns best with your goals.',
        'options' => [
            ['ar' => 'البحث عن وظيفة بدوام كامل', 'en' => 'Seek a full-time employment opportunity'],
            ['ar' => 'بدء مشروع أو عمل خاص', 'en' => 'Launch a personal project or business'],
            ['ar' => 'مواصلة الدراسات العليا مباشرة', 'en' => 'Enroll in postgraduate studies immediately'],
            ['ar' => 'فترة راحة / خطة أخرى', 'en' => 'Take a short break / Other plans'],
        ],
    ],
    [
        'id' => 'q2',
        'type' => 'radio',
        'group_ar' => 'خطط ما بعد التخرج',
        'group_en' => 'Post-graduation plans',
        'group_desc_ar' => 'كيف تتصور خطوتك الأولى بعد التخرج؟',
        'group_desc_en' => 'How do you envision your first step after graduation?',
        'number_ar' => '٢',
        'number_en' => '2',
        'title_ar' => 'إذا اخترت متابعة الدراسات العليا، فما الدافع الأبرز؟',
        'title_en' => 'If you choose postgraduate studies, what is the main driver?',
        'response_hint_ar' => 'حدد الدافع الأكثر تأثيراً في قرارك.',
        'response_hint_en' => 'Indicate the most influential reason.',
        'options' => [
            ['ar' => 'تطوير معرفي ومهني متقدم', 'en' => 'Advanced professional or knowledge development'],
            ['ar' => 'متطلبات سوق العمل المستقبلية', 'en' => 'Future labor market expectations'],
            ['ar' => 'شغف أكاديمي وبحثي', 'en' => 'Academic or research passion'],
            ['ar' => 'دعم وتقدير جهة العمل الحالية', 'en' => 'Employer sponsorship or recognition'],
            ['ar' => 'أسباب أخرى (يُرجى التحديد)', 'en' => 'Other reasons (please specify)'],
        ],
    ],
    [
        'id' => 'q3',
        'type' => 'checkbox',
        'group_ar' => 'الدوافع والمعرفة',
        'group_en' => 'Motivations & Awareness',
        'group_desc_ar' => 'ما الذي يشجعك أو يؤثر على قرارك التعليمي؟',
        'group_desc_en' => 'What fuels or shapes your educational decisions?',
        'number_ar' => '٣',
        'number_en' => '3',
        'title_ar' => 'ما الحافز الأهم لديك لمتابعة الدراسات العليا؟',
        'title_en' => 'What is your strongest motivator for postgraduate studies?',
        'response_hint_ar' => 'يمكنك اختيار أكثر من خيار إن لزم.',
        'response_hint_en' => 'You may select more than one motivator.',
        'options' => [
            ['ar' => 'تعزيز فرص الترقية والقيادة', 'en' => 'Stronger promotion and leadership prospects'],
            ['ar' => 'تلبية متطلبات مهنية أو ترخيص', 'en' => 'Meeting professional or licensing requirements'],
            ['ar' => 'الشغف بالبحث والابتكار', 'en' => 'Passion for research and innovation'],
            ['ar' => 'تحسين العائد المالي على المدى الطويل', 'en' => 'Improving long-term earning potential'],
        ],
    ],
    [
        'id' => 'q4',
        'type' => 'radio',
        'group_ar' => 'الدوافع والمعرفة',
        'group_en' => 'Motivations & Awareness',
        'group_desc_ar' => 'ما الذي يشجعك أو يؤثر على قرارك التعليمي؟',
        'group_desc_en' => 'What fuels or shapes your educational decisions?',
        'number_ar' => '٤',
        'number_en' => '4',
        'title_ar' => 'هل كنت على دراية بخصم جامعة العين (40%) لبرامج الماجستير؟',
        'title_en' => 'Were you aware of AAU’s 40% tuition grant for master’s programs?',
        'response_hint_ar' => 'ساعدنا على قياس مستويات الوعي الحالية.',
        'response_hint_en' => 'Help us understand current awareness levels.',
        'options' => [
            ['ar' => 'نعم، على دراية مسبقة', 'en' => 'Yes, I was already aware'],
            ['ar' => 'لا، هذه أول مرة أسمع بالخصم', 'en' => 'No, this is new information'],
        ],
    ],
    [
        'id' => 'q5',
        'type' => 'radio',
        'group_ar' => 'التفضيلات الأكاديمية',
        'group_en' => 'Academic preferences',
        'group_desc_ar' => 'ما مدى توافق برامجنا وخياراتنا مع توقعاتك؟',
        'group_desc_en' => 'How well do our offerings align with your expectations?',
        'number_ar' => '٥',
        'number_en' => '5',
        'title_ar' => 'في حال قررت الدراسة العليا، ما مدى تفضيلك لجامعة العين؟',
        'title_en' => 'If you pursue postgraduate studies, how likely are you to choose AAU?',
        'response_hint_ar' => 'قيّم مستوى تفضيلك لجامعتنا.',
        'response_hint_en' => 'Indicate how strongly you prefer AAU.',
        'options' => [
            ['ar' => 'تفضيل مرتفع جداً', 'en' => 'Very strong preference'],
            ['ar' => 'تفضيل متوسط', 'en' => 'Moderate preference'],
            ['ar' => 'غير متأكد بعد', 'en' => 'Unsure at this stage'],
            ['ar' => 'أفضل خيارات أخرى', 'en' => 'Prefer other institutions'],
        ],
    ],
    [
        'id' => 'q6',
        'type' => 'radio',
        'group_ar' => 'التفضيلات الأكاديمية',
        'group_en' => 'Academic preferences',
        'group_desc_ar' => 'ما مدى توافق برامجنا وخياراتنا مع توقعاتك؟',
        'group_desc_en' => 'How well do our offerings align with your expectations?',
        'number_ar' => '٦',
        'number_en' => '6',
        'title_ar' => 'ما مدى احتمالية متابعة الدراسات العليا خلال ثلاث سنوات؟',
        'title_en' => 'How likely are you to enroll in postgraduate studies within three years?',
        'response_hint_ar' => 'اختر التصنيف الذي يعكس خطتك الحالية.',
        'response_hint_en' => 'Choose the statement that mirrors your plan.',
        'options' => [
            ['ar' => 'مؤكد أو محتمل بقوة', 'en' => 'Certain or highly likely'],
            ['ar' => 'محتمل إلى حد ما', 'en' => 'Somewhat likely'],
            ['ar' => 'غير مرجح حالياً', 'en' => 'Not likely at the moment'],
        ],
    ],
    [
        'id' => 'q7',
        'type' => 'radio',
        'group_ar' => 'التفضيلات الأكاديمية',
        'group_en' => 'Academic preferences',
        'group_desc_ar' => 'ما مدى توافق برامجنا وخياراتنا مع توقعاتك؟',
        'group_desc_en' => 'How well do our offerings align with your expectations?',
        'number_ar' => '٧',
        'number_en' => '7',
        'title_ar' => 'ما حجم تأثير الرسوم الدراسية على قرارك؟',
        'title_en' => 'How much do tuition fees influence your decision?',
        'response_hint_ar' => 'ساعدنا على فهم العوائق المالية المحتملة.',
        'response_hint_en' => 'Help us gauge potential financial barriers.',
        'options' => [
            ['ar' => 'عائق رئيسي يحتاج لمعالجة', 'en' => 'Major barrier that needs addressing'],
            ['ar' => 'عامل مؤثر لكن يمكن تجاوزه', 'en' => 'Relevant factor but manageable'],
            ['ar' => 'لا يؤثر على قراري', 'en' => 'Not a deciding factor'],
        ],
    ],
    [
        'id' => 'q8',
        'type' => 'radio',
        'group_ar' => 'التفضيلات الأكاديمية',
        'group_en' => 'Academic preferences',
        'group_desc_ar' => 'ما مدى توافق برامجنا وخياراتنا مع توقعاتك؟',
        'group_desc_en' => 'How well do our offerings align with your expectations?',
        'number_ar' => '٨',
        'number_en' => '8',
        'title_ar' => 'ما أهمية توفر الدراسة المرنة أو الهجينة بالنسبة لك؟',
        'title_en' => 'How important is flexible or hybrid learning for you?',
        'response_hint_ar' => 'قيّم مدى احتياجك لمرونة في الجدول الدراسي.',
        'response_hint_en' => 'Rate your need for flexible scheduling.',
        'options' => [
            ['ar' => 'ضرورية جداً لالتزامي المهني', 'en' => 'Essential to balance commitments'],
            ['ar' => 'ميزة جيدة لكن غير أساسية', 'en' => 'Valuable but not critical'],
            ['ar' => 'لست بحاجة لمرونة إضافية', 'en' => 'I do not require additional flexibility'],
        ],
    ],
    [
        'id' => 'q9',
        'type' => 'textarea',
        'group_ar' => 'تجربة جامعة العين',
        'group_en' => 'AAU experience',
        'group_desc_ar' => 'نود سماع تقييمك لتجربتك الأكاديمية والاجتماعية.',
        'group_desc_en' => 'Share how you rate your academic and social journey.',
        'number_ar' => '٩',
        'number_en' => '9',
        'title_ar' => 'كيف تقيم تجربتك في جامعة العين (علمياً، اجتماعياً، حياة طلابية)؟',
        'title_en' => 'How would you rate your AAU experience (academic, social, student life)?',
        'response_hint_ar' => 'اكتب ملاحظات موجزة أو أبرز النقاط.',
        'response_hint_en' => 'Provide brief comments or highlights.',
        'placeholder_ar' => 'اكتب ملاحظاتك أو أبرز محطات تجربتك هنا...',
        'placeholder_en' => 'Share highlights or feedback about your AAU journey...',
    ],
];

function bilingual(string $text_ar, string $text_en): string
{
    $ar = htmlspecialchars($text_ar, ENT_QUOTES, 'UTF-8');
    $en = htmlspecialchars($text_en, ENT_QUOTES, 'UTF-8');

    return '<span class="lang lang-ar">' . $ar . '</span><span class="lang lang-en">' . $en . '</span>';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نموذج استبيان لطلبة البكالوريوس المتوقع تخرجهم</title>
    <style>
        :root {
            color-scheme: light;
            font-family: "Segoe UI", "Tajawal", "Cairo", Arial, sans-serif;
            --bg: #eef1f6;
            --panel: #ffffff;
            --panel-muted: #f5f6fa;
            --accent: #1d4ed8;
            --accent-light: #e0e7ff;
            --accent-dark: #0f172a;
            --highlight: #f4f0e6;
            --text: #0f172a;
            --muted: #5b6070;
            --border: rgba(15, 23, 42, 0.08);
            --shadow: 0 35px 80px rgba(15, 23, 42, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at 20% 20%, rgba(37, 99, 235, 0.14), transparent 60%),
                radial-gradient(circle at 80% 0%, rgba(14, 165, 233, 0.12), transparent 55%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.92), rgba(238, 241, 246, 0.95)),
                var(--bg);
            padding: clamp(32px, 5vw, 64px) clamp(16px, 4vw, 48px);
            color: var(--text);
        }

        .lang {
            display: inline;
        }

        body.lang-ar .lang-en {
            display: none;
        }

        body.lang-en .lang-ar {
            display: none;
        }

        .layout {
            width: min(1200px, 100%);
            margin: 0 auto;
        }

        .badge-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            background: var(--accent-light);
            color: var(--accent);
            font-weight: 600;
            font-size: 0.85rem;
        }

        .survey-panel {
            background: var(--panel);
            border-radius: 40px;
            padding: clamp(32px, 5vw, 56px);
            box-shadow: 0 40px 90px rgba(15, 23, 42, 0.18);
            border: 1px solid rgba(15, 23, 42, 0.05);
            position: relative;
            overflow: hidden;
        }

        .survey-panel::after {
            content: "";
            position: absolute;
            top: -60px;
            right: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.25), transparent 70%);
            pointer-events: none;
        }

        .hero {
            display: flex;
            flex-direction: column;
            gap: 22px;
            margin-bottom: 32px;
            position: relative;
            padding-bottom: 28px;
        }

        .hero::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 120px;
            height: 4px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--accent), transparent);
        }

        .hero-top {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .lang-toggle {
            border: 1px solid rgba(15, 23, 42, 0.12);
            background: var(--panel-muted);
            border-radius: 999px;
            padding: 10px 18px;
            font-weight: 700;
            cursor: pointer;
            color: var(--accent);
            transition: background 0.2s ease, transform 0.2s ease, color 0.2s ease;
        }

        .lang-toggle:hover {
            background: var(--accent-light);
            transform: translateY(-1px);
            color: var(--accent-dark);
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.7rem);
            color: var(--text);
        }

        .subtitle {
            font-size: 1.1rem;
            color: var(--muted);
            margin: 0;
        }

        .progress {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .progress span {
            font-size: 0.9rem;
            color: var(--muted);
        }

        .progress-track {
            width: 100%;
            height: 8px;
            background: var(--accent-light);
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-bar {
            display: block;
            height: 100%;
            width: 72%;
            background: linear-gradient(90deg, var(--accent), #4ade80);
        }

        .form-card {
            background: var(--panel-muted);
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 28px;
            padding: 28px;
            margin-bottom: 32px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }

        .form-card textarea {
            width: 100%;
            min-height: 120px;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            font-size: 0.95rem;
            resize: vertical;
            transition: border 0.2s ease, box-shadow 0.2s ease;
        }

        .form-card textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.15);
            outline: none;
        }

        .form-card h2 {
            margin: 0 0 8px;
            font-size: 1.4rem;
            color: var(--accent-dark);
        }

        .form-card p {
            margin: 0 0 18px;
            color: var(--muted);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 18px;
        }

        label {
            font-weight: 700;
            color: var(--text);
            font-size: 0.95rem;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        input {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid var(--border);
            border-radius: 14px;
            font-size: 0.95rem;
            background: #fff;
            transition: border 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            outline: none;
        }

        .question-sections {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .question-section {
            border: 1px solid rgba(15, 23, 42, 0.05);
            border-radius: 30px;
            padding: 26px 28px;
            background: linear-gradient(135deg, rgba(244, 240, 230, 0.45), rgba(255, 255, 255, 0.95));
            box-shadow: 0 28px 60px rgba(15, 23, 42, 0.12);
        }

        .question-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .section-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(29, 78, 216, 0.12);
            color: var(--accent);
            font-weight: 700;
            position: relative;
            padding-left: 42px;
        }

        .section-chip::before {
            content: "";
            position: absolute;
            left: 12px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
        }

        .question-section-desc {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .question-wrap {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-top: 20px;
        }

        .question {
            border: 1px solid rgba(15, 23, 42, 0.04);
            border-radius: 24px;
            padding: 24px 28px;
            background: #fff;
            box-shadow: 0 22px 48px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }

        .question::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            border: 2px solid transparent;
            transition: border 0.3s ease;
        }

        .question[data-answered="true"] {
            box-shadow: 0 28px 58px rgba(34, 197, 94, 0.2);
        }

        .question[data-answered="true"]::before {
            border-color: rgba(34, 197, 94, 0.5);
        }

        .question-header {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .question-token {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 16px;
            border-radius: 16px;
            background: var(--accent-light);
            color: var(--accent);
            font-weight: 800;
            position: relative;
            padding-left: 44px;
        }

        .question-token::before {
            content: "";
            position: absolute;
            left: 12px;
            width: 20px;
            height: 20px;
            border-radius: 8px;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
        }

        .question-token .token-label {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .question-token .token-number {
            font-size: 1.1rem;
        }

        .question-text {
            flex: 1;
            min-width: 220px;
        }

        .question-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text);
        }

        .question-hint {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .question-requirement {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--accent);
            background: rgba(29, 78, 216, 0.08);
            border-radius: 999px;
            padding: 6px 14px;
            letter-spacing: 0.05em;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .question-requirement::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
        }

        .options {
            margin-top: 16px;
            display: grid;
            gap: 8px;
        }

        .option-chip {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            border-radius: 16px;
            background: var(--panel-muted);
            border: 1px solid rgba(15, 23, 42, 0.05);
            font-weight: 600;
            color: var(--text);
            transition: border 0.2s ease, background 0.2s ease, transform 0.15s ease;
            position: relative;
            cursor: pointer;
        }

        .option-chip:hover {
            background: #fff;
            border-color: rgba(29, 78, 216, 0.35);
            transform: scale(1.01);
        }

        .option-chip input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .option-chip input:focus-visible + .option-bullet {
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.35);
        }

        .option-chip input:checked ~ .option-bullet {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.12);
        }

        .option-chip input:checked ~ .option-text {
            color: var(--accent-dark);
        }

        .option-bullet {
            width: 28px;
            height: 28px;
            border-radius: 12px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: rgba(15, 23, 42, 0.03);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: var(--accent);
            font-size: 0.9rem;
            position: relative;
            transition: border 0.2s ease, background 0.2s ease;
        }

        .option-bullet::after {
            content: "✓";
            font-size: 1rem;
            transform: translateY(-1px);
            opacity: 0;
            color: #1d4ed8;
            transition: opacity 0.2s ease;
        }

        .option-chip input:checked ~ .option-bullet::after {
            opacity: 1;
        }

        .option-text {
            flex: 1;
        }

        .form-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            align-items: center;
            margin-top: 32px;
        }

        .form-actions button {
            border: none;
            border-radius: 999px;
            padding: 12px 28px;
            font-weight: 700;
            cursor: pointer;
            font-size: 0.95rem;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .primary-btn {
            background: linear-gradient(135deg, var(--accent), #2563eb);
            color: #fff;
            box-shadow: 0 20px 45px rgba(29, 78, 216, 0.35);
        }

        .primary-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 24px 50px rgba(29, 78, 216, 0.45);
        }

        .secondary-btn {
            background: transparent;
            color: var(--accent-dark);
            border: 1px solid rgba(15, 23, 42, 0.15);
        }

        .secondary-btn:hover {
            transform: translateY(-1px);
            border-color: rgba(15, 23, 42, 0.35);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
        }

        footer {
            margin-top: 32px;
            text-align: center;
            color: var(--muted);
            font-size: 0.95rem;
        }

        @media (max-width: 640px) {
            body {
                padding: 24px;
            }

            .survey-panel {
                padding: 22px;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body class="lang-ar">
    <div class="layout">
        <main class="survey-panel">
            <form id="surveyForm" novalidate>
                <section class="hero">
                    <div class="hero-top">
                        <div>
                            <h1><?= bilingual('نموذج استبيان لطلبة البكالوريوس المتوقع تخرجهم', 'Survey for Prospective Bachelor Graduates'); ?></h1>
                            <p class="subtitle"><?= bilingual('استبيان الطلبة المتوقع تخرجهم', 'Student Survey for Prospective Graduates'); ?></p>
                        </div>
                        <button type="button" class="lang-toggle" id="langToggle">English</button>
                    </div>
                    <div class="progress">
                        <span id="progressStatus"><?= bilingual('٠٪ مكتمل • ٠/٩ أسئلة', '0% complete • 0/9 questions'); ?></span>
                        <div class="progress-track"><span class="progress-bar" id="progressBar"></span></div>
                    </div>
                </section>

                <section class="form-card">
                    <h2><?= bilingual('بياناتك الأساسية', 'Your details'); ?></h2>
                    <p><?= bilingual('املأ الحقول التالية بمعلوماتك الشخصية والأكاديمية.', 'Fill in the fields below with your personal and academic information.'); ?></p>
                    <div class="form-grid">
                        <?php foreach ($fields as $field): ?>
                            <label><?= bilingual($field['label_ar'], $field['label_en']); ?>
                                <input
                                    type="text"
                                    data-placeholder-ar="<?= htmlspecialchars($field['placeholder_ar'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-placeholder-en="<?= htmlspecialchars($field['placeholder_en'], ENT_QUOTES, 'UTF-8'); ?>"
                                    placeholder="<?= htmlspecialchars($field['placeholder_ar'], ENT_QUOTES, 'UTF-8'); ?>"
                                >
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="question-sections">
                    <?php $currentGroup = null; ?>
                    <?php foreach ($questions as $question): ?>
                        <?php $groupKey = $question['group_ar'] . $question['group_en']; ?>
                        <?php if ($currentGroup !== $groupKey): ?>
                            <?php if ($currentGroup !== null): ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="question-section">
                                <div class="question-section-header">
                                    <div>
                                        <div class="section-chip"><?= bilingual($question['group_ar'], $question['group_en']); ?></div>
                                        <p class="question-section-desc"><?= bilingual($question['group_desc_ar'], $question['group_desc_en']); ?></p>
                                    </div>
                                </div>
                                <div class="question-wrap">
                            <?php $currentGroup = $groupKey; ?>
                        <?php endif; ?>

                        <article class="question" data-question data-question-type="<?= $question['type']; ?>">
                            <div class="question-header">
                                <span class="question-token">
                                    <span class="token-label"><?= bilingual('س', 'Q'); ?></span>
                                    <span class="token-number"><?= bilingual($question['number_ar'], $question['number_en']); ?></span>
                                </span>
                                <div class="question-text">
                                    <p class="question-title"><?= bilingual($question['title_ar'], $question['title_en']); ?></p>
                                    <p class="question-hint"><?= bilingual($question['response_hint_ar'], $question['response_hint_en']); ?></p>
                                </div>
                                <span class="question-requirement"><?= bilingual('إجابة مطلوبة', 'Response required'); ?></span>
                            </div>
                            <div class="options">
                                <?php if ($question['type'] === 'textarea'): ?>
                                    <textarea
                                        data-progress-input
                                        data-placeholder-ar="<?= htmlspecialchars($question['placeholder_ar'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-placeholder-en="<?= htmlspecialchars($question['placeholder_en'], ENT_QUOTES, 'UTF-8'); ?>"
                                        placeholder="<?= htmlspecialchars($question['placeholder_ar'], ENT_QUOTES, 'UTF-8'); ?>"
                                        required
                                    ></textarea>
                                <?php else: ?>
                                    <?php foreach ($question['options'] as $index => $option): ?>
                                        <?php
                                            $inputId = $question['id'] . '_' . $index;
                                            $inputType = $question['type'] === 'checkbox' ? 'checkbox' : 'radio';
                                            $name = $question['type'] === 'checkbox' ? $question['id'] . '[]' : $question['id'];
                                            $required = ($question['type'] === 'radio' && $index === 0) ? 'required' : '';
                                        ?>
                                        <label class="option-chip" for="<?= $inputId; ?>">
                                            <input
                                                type="<?= $inputType; ?>"
                                                id="<?= $inputId; ?>"
                                                name="<?= $name; ?>"
                                                value="<?= htmlspecialchars($option['en'], ENT_QUOTES, 'UTF-8'); ?>"
                                                data-progress-input
                                                <?= $required; ?>
                                            >
                                            <span class="option-bullet"></span>
                                            <span class="option-text"><?= bilingual($option['ar'], $option['en']); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <?php if ($currentGroup !== null): ?>
                                </div>
                            </div>
                    <?php endif; ?>
                </section>

                <div class="form-actions">
                    <button type="submit" class="primary-btn"><?= bilingual('إرسال الاستبيان', 'Submit survey'); ?></button>
                    <button type="button" class="secondary-btn" id="resetAnswers"><?= bilingual('إعادة التعيين', 'Reset'); ?></button>
                </div>

                <footer><?= bilingual('شكراً لمشاركتك', 'Thank you for your participation'); ?></footer>
            </form>
        </main>
    </div>
    <script>
        (function () {
            const toggleBtn = document.getElementById('langToggle');
            const placeholderNodes = document.querySelectorAll('[data-placeholder-ar]');
            const progressInputs = document.querySelectorAll('[data-progress-input]');
            const questionBlocks = document.querySelectorAll('[data-question]');
            const progressBar = document.getElementById('progressBar');
            const progressStatus = document.getElementById('progressStatus');
            const resetBtn = document.getElementById('resetAnswers');
            const form = document.getElementById('surveyForm');
            const totalQuestions = questionBlocks.length;
            let currentLang = 'ar';

            const progressTemplates = {
                ar: (answered, total, percent) => `${percent}% مكتمل • ${answered}/${total} أسئلة`,
                en: (answered, total, percent) => `${percent}% complete • ${answered}/${total} questions`,
            };

            function updateProgress() {
                let answered = 0;
                questionBlocks.forEach((block) => {
                    const type = block.dataset.questionType;
                    let isAnswered = false;

                    if (type === 'textarea') {
                        const textarea = block.querySelector('textarea');
                        isAnswered = textarea && textarea.value.trim().length > 0;
                    } else {
                        const inputs = block.querySelectorAll('input');
                        if (inputs.length) {
                            if (inputs[0].type === 'radio') {
                                isAnswered = Array.from(inputs).some((input) => input.checked);
                            } else if (inputs[0].type === 'checkbox') {
                                isAnswered = Array.from(inputs).some((input) => input.checked);
                            }
                        }
                    }

                    block.dataset.answered = isAnswered ? 'true' : 'false';
                    if (isAnswered) {
                        answered += 1;
                    }
                });

                const percent = totalQuestions ? Math.round((answered / totalQuestions) * 100) : 0;
                if (progressBar) {
                    progressBar.style.width = `${percent}%`;
                }
                if (progressStatus) {
                    progressStatus.textContent = progressTemplates[currentLang](answered, totalQuestions, percent);
                }
            }

            function applyLanguage(lang) {
                document.body.classList.toggle('lang-ar', lang === 'ar');
                document.body.classList.toggle('lang-en', lang === 'en');
                document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
                document.documentElement.lang = lang === 'ar' ? 'ar' : 'en';
                placeholderNodes.forEach((node) => {
                    node.placeholder = lang === 'ar' ? node.dataset.placeholderAr : node.dataset.placeholderEn;
                });
                if (toggleBtn) {
                    toggleBtn.textContent = lang === 'ar' ? 'English' : 'العربية';
                }
                updateProgress();
            }

            progressInputs.forEach((input) => {
                const eventName = input.tagName === 'TEXTAREA' ? 'input' : 'change';
                input.addEventListener(eventName, updateProgress);
            });

            if (resetBtn && form) {
                resetBtn.addEventListener('click', () => {
                    form.reset();
                    updateProgress();
                });
            }

            if (form) {
                form.addEventListener('submit', (event) => {
                    event.preventDefault();
                    const message = currentLang === 'ar'
                        ? 'تم تسجيل إجاباتك مؤقتاً. الرجاء تسليم الاستمارة الرسمية عند توفرها.'
                        : 'Your responses were captured locally. Please submit the official form when ready.';
                    alert(message);
                });
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    currentLang = currentLang === 'ar' ? 'en' : 'ar';
                    applyLanguage(currentLang);
                });
            }

            applyLanguage(currentLang);
            updateProgress();
        }());
    </script>
</body>
</html>


