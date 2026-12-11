<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ChatLog;
use App\Models\UserPreference;

class AIChatController extends Controller
{
    private $user;
    private $context = [];
    private $locale;

    public function __construct()
    {
        $this->user = auth()->user();
        $this->locale = app()->getLocale(); // ✅ جلب اللغة الحالية
        $this->loadContext();
    }

    // ============================================================
    // ===== 1. عرض صفحة الشات =====
    // ============================================================
    public function index()
    {
        $greeting = $this->getPersonalizedGreeting();
        return view('ai-chat.index', compact('greeting'));
    }

    // ============================================================
    // ===== 2. معالجة الأسئلة =====
    // ============================================================
    public function ask(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:500',
        ]);

        $question = trim($request->question);
        $userId = $this->user ? $this->user->id : null;

        // ===== تصحيح الأخطاء حسب اللغة =====
        $corrected = $this->spellCheck($question);

        // ===== تحليل المشاعر =====
        $sentiment = $this->analyzeSentiment($corrected);

        // ===== البحث في قاعدة المعرفة =====
        $answer = $this->getIntelligentAnswer($corrected, $userId);

        // ===== لو مفيش إجابة، استخدم API =====
        if (!$answer) {
            $answer = $this->getAIAnswer($corrected);
        }

        // ===== تخصيص الرد =====
        $answer = $this->personalizeResponse($answer, $sentiment);

        // ===== اقتراحات =====
        $suggestions = $this->getSuggestions($corrected);

        // ===== حفظ السجل =====
        $this->saveToHistory($userId, $corrected, $answer, $sentiment);

        // ===== تحديث التفضيلات =====
        $this->updateUserPreferences($userId, $corrected);

        return response()->json([
            'success' => true,
            'answer' => $answer,
            'corrected' => $corrected !== $question ? $corrected : null,
            'sentiment' => $sentiment,
            'suggestions' => $suggestions,
        ]);
    }

    // ============================================================
    // ===== 3. تحميل السياق =====
    // ============================================================
    private function loadContext()
    {
        if (!$this->user) return;

        $history = ChatLog::where('user_id', $this->user->id)
            ->latest()
            ->take(5)
            ->get();

        foreach ($history as $log) {
            $this->context[] = [
                'question' => $log->question,
                'answer' => $log->answer,
            ];
        }

        $prefs = UserPreference::where('user_id', $this->user->id)->first();
        if ($prefs && $prefs->interests) {
            $this->context['interests'] = json_decode($prefs->interests, true);
        }
    }

    // ============================================================
    // ===== 4. تحية مخصصة حسب اللغة =====
    // ============================================================
    private function getPersonalizedGreeting()
    {
        $locale = $this->locale;

        if (!$this->user) {
            $greetings = [
                'ar' => '👋 مرحباً! أنا مساعدك السياحي الذكي. اسألني أي حاجة عن السياحة في مصر!',
                'en' => '👋 Hello! I\'m your smart tourist assistant. Ask me anything about tourism in Egypt!',
                'fr' => '👋 Bonjour! Je suis votre assistant touristique intelligent. Demandez-moi tout ce que vous voulez sur le tourisme en Égypte!',
                'de' => '👋 Hallo! Ich bin Ihr intelligenter Touristenassistent. Fragen Sie mich alles über den Tourismus in Ägypten!',
            ];
            return $greetings[$locale] ?? $greetings['ar'];
        }

        $hour = now()->hour;
        $timeGreeting = $hour < 12 ? 'صباح الخير' : ($hour < 18 ? 'مساء الخير' : 'مساء الخير');
        $name = $this->user->name;

        $greetings = [
            'ar' => "👋 {$timeGreeting}، {$name}! أنا مساعدك السياحي الذكي. اسألني أي حاجة عن السياحة في مصر!",
            'en' => "👋 Good {$this->getTimeOfDay()}, {$name}! I'm your smart tourist assistant. Ask me anything about tourism in Egypt!",
            'fr' => "👋 Bonjour, {$name}! Je suis votre assistant touristique intelligent. Demandez-moi tout ce que vous voulez sur le tourisme en Égypte!",
            'de' => "👋 Guten {$this->getTimeOfDayDe()}, {$name}! Ich bin Ihr intelligenter Touristenassistent. Fragen Sie mich alles über den Tourismus in Ägypten!",
        ];

        return $greetings[$locale] ?? $greetings['ar'];
    }

    private function getTimeOfDay()
    {
        $hour = now()->hour;
        if ($hour < 12) return 'Morning';
        if ($hour < 18) return 'Afternoon';
        return 'Evening';
    }

    private function getTimeOfDayDe()
    {
        $hour = now()->hour;
        if ($hour < 12) return 'Morgen';
        if ($hour < 18) return 'Nachmittag';
        return 'Abend';
    }

    // ============================================================
    // ===== 5. تصحيح الأخطاء حسب اللغة =====
    // ============================================================
    private function spellCheck($text)
    {
        $locale = $this->locale;

        if ($locale === 'ar') {
            $corrections = [
                'الاهرامات' => 'الأهرامات',
                'اهرامات' => 'الأهرامات',
                'الاقصر' => 'الأقصر',
                'اقصر' => 'الأقصر',
                'اسوان' => 'أسوان',
                'الاسكندرية' => 'الإسكندرية',
                'اسكندرية' => 'الإسكندرية',
                'شرم' => 'شرم الشيخ',
                'الغردقة' => 'الغردقة',
                'المتحف' => 'المتحف المصري',
                'الكرنك' => 'معبد الكرنك',
                'الملوك' => 'وادي الملوك',
                'صلاح الدين' => 'قلعة صلاح الدين',
                'ابو سمبل' => 'معبد أبو سمبل',
                'عاوز' => 'عايز',
                'عاوزة' => 'عايز',
                'مش' => 'ليس',
                'اية' => 'إيه',
                'فين' => 'أين',
                'امتى' => 'متى',
                'ازاي' => 'كيف',
                'كام' => 'كم',
                'قولي' => 'أخبرني',
                'اديني' => 'أعطني',
                'روح' => 'اذهب',
            ];
        } elseif ($locale === 'en') {
            $corrections = [
                'pyramids' => 'Pyramids',
                'egypt' => 'Egypt',
                'cairo' => 'Cairo',
                'museum' => 'Museum',
                'karnak' => 'Karnak',
                'temple' => 'Temple',
                'luxor' => 'Luxor',
                'aswan' => 'Aswan',
                'alexandria' => 'Alexandria',
            ];
        } else {
            $corrections = [];
        }

        $result = $text;
        foreach ($corrections as $wrong => $correct) {
            if (stripos($result, $wrong) !== false) {
                $result = str_ireplace($wrong, $correct, $result);
            }
        }

        return $result;
    }

    // ============================================================
    // ===== 6. تحليل المشاعر =====
    // ============================================================
    private function analyzeSentiment($text)
    {
        $positive = ['شكرا', 'جميل', 'رائع', 'حلو', 'ممتاز', 'تحفة', 'عاش', 'سعيد', 'تمام', 'good', 'great', 'excellent', 'nice', 'amazing'];
        $negative = ['وحش', 'زفت', 'مش عجبني', 'تعبان', 'زعلان', 'غضبان', 'متضايق', 'حرام', 'مشكلة', 'صعب', 'bad', 'terrible', 'horrible', 'awful'];

        $score = 0;
        foreach ($positive as $word) {
            if (stripos($text, $word) !== false) $score++;
        }
        foreach ($negative as $word) {
            if (stripos($text, $word) !== false) $score--;
        }

        if ($score > 0) return 'positive';
        if ($score < 0) return 'negative';
        return 'neutral';
    }

    // ============================================================
    // ===== 7. الإجابة الذكية حسب اللغة =====
    // ============================================================
    private function getIntelligentAnswer($question, $userId)
    {
        $q = mb_strtolower(trim($question));
        $locale = $this->locale;

        $types = [
            'directions' => ['ازاي', 'كيف', 'طريق', 'وصل', 'أروح', 'اذهب', 'how', 'go', 'way', 'reach', 'get'],
            'price' => ['سعر', 'كام', 'كم', 'تكلفة', 'ثمن', 'غالي', 'رخيص', 'price', 'cost', 'how much'],
            'best' => ['أفضل', 'احسن', 'اجمل', 'best', 'good', 'nice'],
            'food' => ['أكل', 'مطعم', 'طعام', 'كشري', 'فول', 'food', 'restaurant', 'eat'],
            'hotel' => ['فندق', 'اوتيل', 'سكن', 'إقامة', 'hotel', 'stay', 'accommodation'],
            'transport' => ['مواصلات', 'تاكسي', 'اوبر', 'مترو', 'قطار', 'transport', 'taxi', 'metro', 'train'],
            'safety' => ['أمان', 'امن', 'سلامة', 'آمن', 'شرطة', 'طوارئ', 'safety', 'safe', 'emergency', 'police'],
            'weather' => ['جو', 'طقس', 'حرارة', 'برد', 'شمس', 'weather', 'temperature', 'hot', 'cold'],
            'family' => ['عائلة', 'اطفال', 'أطفال', 'ولاد', 'family', 'children', 'kids'],
            'accessible' => ['كورسي', 'كرسي', 'ذوي', 'احتياجات', 'wheelchair', 'accessible', 'disability'],
        ];

        $type = 'general';
        foreach ($types as $t => $keywords) {
            foreach ($keywords as $keyword) {
                if (stripos($q, $keyword) !== false) {
                    $type = $t;
                    break 2;
                }
            }
        }

        $answer = $this->answerByType($q, $type);

        if ($answer) {
            return $answer;
        }

        return null;
    }

    // ============================================================
    // ===== 8. إجابة حسب نوع السؤال واللغة =====
    // ============================================================
    private function answerByType($q, $type)
    {
        $locale = $this->locale;
        $lang = $locale;

        $answers = [
            'directions' => function($q) use ($lang) {
                $places = $this->getPlacesDirections($lang);
                foreach ($places as $key => $answer) {
                    if (stripos($q, $key) !== false) return $answer;
                }
                return $this->getFallbackDirections($lang);
            },

            'price' => function($q) use ($lang) {
                $prices = $this->getPlacesPrices($lang);
                foreach ($prices as $key => $answer) {
                    if (stripos($q, $key) !== false) return $answer;
                }
                return $this->getFallbackPrice($lang);
            },

            'best' => function($q) use ($lang) {
                return $this->getBestPlaces($q, $lang);
            },

            'food' => function($q) use ($lang) {
                return $this->getRestaurants($q, $lang);
            },

            'hotel' => function($q) use ($lang) {
                return $this->getHotels($lang);
            },

            'transport' => function($q) use ($lang) {
                return $this->getTransport($lang);
            },

            'safety' => function($q) use ($lang) {
                return $this->getSafety($lang);
            },

            'accessible' => function($q) use ($lang) {
                return $this->getAccessible($lang);
            },
        ];

        if (isset($answers[$type])) {
            return $answers[$type]($q);
        }

        return null;
    }

    // ============================================================
    // ===== 9. دوال المساعدة حسب اللغة =====
    // ============================================================

    private function getPlacesDirections($lang)
    {
        $all = [
            'ar' => [
                'الأهرامات' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>إزاي تروح للأهرامات؟</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>أوبر/كريم:</strong> اكتب "أهرامات الجيزة"</div>
        <div class="ai-item">📍 <strong>مترو:</strong> انزل محطة "الجيزة" وخد تاكسي</div>
        <div class="ai-item">📍 <strong>أتوبيس:</strong> رقم 355 و 357 من التحرير</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-item">🎫 <strong>التذكرة:</strong> 120 ج (مصريين) - 240 ج (أجانب)</div>
    <div class="ai-footer">💡 نصيحة: روح بدري عشان تتجنب الزحام!</div>
</div>',
            ],
            'en' => [
                'pyramids' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>How to go to the Pyramids?</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Uber/Careem:</strong> Write "Giza Pyramids"</div>
        <div class="ai-item">📍 <strong>Metro:</strong> Get off at "Giza" station and take a taxi</div>
        <div class="ai-item">📍 <strong>Bus:</strong> Number 355 and 357 from Tahrir</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-item">🎫 <strong>Ticket:</strong> 120 EGP (Egyptians) - 240 EGP (Foreigners)</div>
    <div class="ai-footer">💡 Tip: Go early to avoid crowds!</div>
</div>',
            ],
            'fr' => [
                'pyramides' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>Comment aller aux Pyramides?</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Uber/Careem:</strong> Écrivez "Pyramides de Gizeh"</div>
        <div class="ai-item">📍 <strong>Métro:</strong> Descendez à la station "Giza" et prenez un taxi</div>
        <div class="ai-item">📍 <strong>Bus:</strong> Numéro 355 et 357 de Tahrir</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-item">🎫 <strong>Billet:</strong> 120 EGP (Égyptiens) - 240 EGP (Étrangers)</div>
    <div class="ai-footer">💡 Astuce: Allez tôt pour éviter la foule!</div>
</div>',
            ],
            'de' => [
                'pyramiden' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>Wie kommt man zu den Pyramiden?</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Uber/Careem:</strong> Geben Sie "Pyramiden von Gizeh" ein</div>
        <div class="ai-item">📍 <strong>U-Bahn:</strong> Steigen Sie an der Station "Giza" aus und nehmen Sie ein Taxi</div>
        <div class="ai-item">📍 <strong>Bus:</strong> Nummer 355 und 357 vom Tahrir-Platz</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-item">🎫 <strong>Ticket:</strong> 120 EGP (Ägypter) - 240 EGP (Ausländer)</div>
    <div class="ai-footer">💡 Tipp: Gehen Sie früh, um Menschenmassen zu vermeiden!</div>
</div>',
            ],
        ];

        return $all[$lang] ?? $all['ar'];
    }

    private function getPlacesPrices($lang)
    {
        $all = [
            'ar' => [
                'الأهرامات' => '
<div class="ai-answer">
    <div class="ai-header">💰 <strong>سعر تذكرة الأهرامات</strong></div>
    <div class="ai-section">
        <div class="ai-item">🇪🇬 المصريين: <strong>120 جنيه</strong></div>
        <div class="ai-item">🌍 الأجانب: <strong>240 جنيه</strong></div>
        <div class="ai-item">🎓 الطلاب: <strong>خصم 50%</strong></div>
    </div>
</div>',
            ],
            'en' => [
                'pyramids' => '
<div class="ai-answer">
    <div class="ai-header">💰 <strong>Pyramids Ticket Price</strong></div>
    <div class="ai-section">
        <div class="ai-item">🇪🇬 Egyptians: <strong>120 EGP</strong></div>
        <div class="ai-item">🌍 Foreigners: <strong>240 EGP</strong></div>
        <div class="ai-item">🎓 Students: <strong>50% Discount</strong></div>
    </div>
</div>',
            ],
            'fr' => [
                'pyramides' => '
<div class="ai-answer">
    <div class="ai-header">💰 <strong>Prix du billet des Pyramides</strong></div>
    <div class="ai-section">
        <div class="ai-item">🇪🇬 Égyptiens: <strong>120 EGP</strong></div>
        <div class="ai-item">🌍 Étrangers: <strong>240 EGP</strong></div>
        <div class="ai-item">🎓 Étudiants: <strong>50% de réduction</strong></div>
    </div>
</div>',
            ],
            'de' => [
                'pyramiden' => '
<div class="ai-answer">
    <div class="ai-header">💰 <strong>Pyramiden Ticket Preis</strong></div>
    <div class="ai-section">
        <div class="ai-item">🇪🇬 Ägypter: <strong>120 EGP</strong></div>
        <div class="ai-item">🌍 Ausländer: <strong>240 EGP</strong></div>
        <div class="ai-item">🎓 Studenten: <strong>50% Rabatt</strong></div>
    </div>
</div>',
            ],
        ];

        return $all[$lang] ?? $all['ar'];
    }

    private function getFallbackDirections($lang)
    {
        $fallbacks = [
            'ar' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>عايز تعرف الطريق؟</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 قول لي اسم المكان وهقولك إزاي توصل!</div>
        <div class="ai-item">📌 مثلاً: "إزاي أروح الأهرامات؟"</div>
    </div>
</div>',
            'en' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>Want to know the way?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Tell me the place name and I\'ll tell you how to get there!</div>
        <div class="ai-item">📌 Example: "How to go to the Pyramids?"</div>
    </div>
</div>',
            'fr' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>Vous voulez connaître le chemin?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Dites-moi le nom du lieu et je vous dirai comment y arriver!</div>
        <div class="ai-item">📌 Exemple: "Comment aller aux Pyramides?"</div>
    </div>
</div>',
            'de' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>Möchten Sie den Weg wissen?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Sagen Sie mir den Ort und ich sage Ihnen, wie Sie dorthin kommen!</div>
        <div class="ai-item">📌 Beispiel: "Wie kommt man zu den Pyramiden?"</div>
    </div>
</div>',
        ];

        return $fallbacks[$lang] ?? $fallbacks['ar'];
    }

    private function getFallbackPrice($lang)
    {
        $fallbacks = [
            'ar' => '
<div class="ai-answer">
    <div class="ai-header">💰 <strong>عايز تعرف الأسعار؟</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 قول لي اسم المكان وهقولك سعر التذكرة!</div>
        <div class="ai-item">📌 مثلاً: "سعر تذكرة الأهرامات"</div>
    </div>
</div>',
            'en' => '
<div class="ai-answer">
    <div class="ai-header">💰 <strong>Want to know the prices?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Tell me the place name and I\'ll tell you the ticket price!</div>
        <div class="ai-item">📌 Example: "Pyramids ticket price"</div>
    </div>
</div>',
            'fr' => '
<div class="ai-answer">
    <div class="ai-header">💰 <strong>Vous voulez connaître les prix?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Dites-moi le nom du lieu et je vous dirai le prix du billet!</div>
        <div class="ai-item">📌 Exemple: "Prix du billet des Pyramides"</div>
    </div>
</div>',
            'de' => '
<div class="ai-answer">
    <div class="ai-header">💰 <strong>Möchten Sie die Preise wissen?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Sagen Sie mir den Ort und ich sage Ihnen den Ticketpreis!</div>
        <div class="ai-item">📌 Beispiel: "Pyramiden Ticket Preis"</div>
    </div>
</div>',
        ];

        return $fallbacks[$lang] ?? $fallbacks['ar'];
    }

    private function getBestPlaces($q, $lang)
    {
        $city = $this->detectCity($q);

        $best = [
            'ar' => [
                'cairo' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>أفضل الأماكن في القاهرة</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>أهرامات الجيزة</strong> ⭐ 4.9</div>
        <div class="ai-item">🥈 <strong>المتحف المصري</strong> ⭐ 4.8</div>
        <div class="ai-item">🥉 <strong>قلعة صلاح الدين</strong> ⭐ 4.5</div>
        <div class="ai-item">🏅 <strong>الجامع الأزهر</strong> ⭐ 4.7</div>
    </div>
    <div class="ai-footer">💡 القاهرة فيها كتير أماكن حلوة، دي أشهرها!</div>
</div>',
                'luxor' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>أفضل الأماكن في الأقصر</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>معبد الكرنك</strong> ⭐ 4.7</div>
        <div class="ai-item">🥈 <strong>وادي الملوك</strong> ⭐ 4.6</div>
        <div class="ai-item">🥉 <strong>معبد الأقصر</strong> ⭐ 4.5</div>
        <div class="ai-item">🏅 <strong>معبد حتشبسوت</strong> ⭐ 4.8</div>
    </div>
    <div class="ai-footer">💡 الأقصر مدينة متحف مفتوح، تستحق الزيارة!</div>
</div>',
                'default' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>أفضل الوجهات السياحية في مصر</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>أهرامات الجيزة</strong> ⭐ 4.9</div>
        <div class="ai-item">🥈 <strong>المتحف المصري</strong> ⭐ 4.8</div>
        <div class="ai-item">🥉 <strong>معبد الكرنك</strong> ⭐ 4.7</div>
        <div class="ai-item">🏅 <strong>وادي الملوك</strong> ⭐ 4.6</div>
    </div>
    <div class="ai-footer">💡 مصر بلد الآثار والجمال، استمتع برحلتك!</div>
</div>',
            ],
            'en' => [
                'cairo' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>Best Places in Cairo</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>Giza Pyramids</strong> ⭐ 4.9</div>
        <div class="ai-item">🥈 <strong>Egyptian Museum</strong> ⭐ 4.8</div>
        <div class="ai-item">🥉 <strong>Salah El-Din Citadel</strong> ⭐ 4.5</div>
        <div class="ai-item">🏅 <strong>Al-Azhar Mosque</strong> ⭐ 4.7</div>
    </div>
    <div class="ai-footer">💡 Cairo has many great places, these are the most famous!</div>
</div>',
                'luxor' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>Best Places in Luxor</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>Karnak Temple</strong> ⭐ 4.7</div>
        <div class="ai-item">🥈 <strong>Valley of the Kings</strong> ⭐ 4.6</div>
        <div class="ai-item">🥉 <strong>Luxor Temple</strong> ⭐ 4.5</div>
        <div class="ai-item">🏅 <strong>Hatshepsut Temple</strong> ⭐ 4.8</div>
    </div>
    <div class="ai-footer">💡 Luxor is an open-air museum, worth visiting!</div>
</div>',
                'default' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>Best Tourist Destinations in Egypt</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>Giza Pyramids</strong> ⭐ 4.9</div>
        <div class="ai-item">🥈 <strong>Egyptian Museum</strong> ⭐ 4.8</div>
        <div class="ai-item">🥉 <strong>Karnak Temple</strong> ⭐ 4.7</div>
        <div class="ai-item">🏅 <strong>Valley of the Kings</strong> ⭐ 4.6</div>
    </div>
    <div class="ai-footer">💡 Egypt is a land of monuments and beauty, enjoy your trip!</div>
</div>',
            ],
            'fr' => [
                'cairo' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>Meilleurs endroits au Caire</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>Pyramides de Gizeh</strong> ⭐ 4.9</div>
        <div class="ai-item">🥈 <strong>Musée Égyptien</strong> ⭐ 4.8</div>
        <div class="ai-item">🥉 <strong>Citadelle de Saladin</strong> ⭐ 4.5</div>
        <div class="ai-item">🏅 <strong>Mosquée Al-Azhar</strong> ⭐ 4.7</div>
    </div>
    <div class="ai-footer">💡 Le Caire a beaucoup de beaux endroits, ce sont les plus célèbres!</div>
</div>',
                'default' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>Meilleures destinations touristiques en Égypte</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>Pyramides de Gizeh</strong> ⭐ 4.9</div>
        <div class="ai-item">🥈 <strong>Musée Égyptien</strong> ⭐ 4.8</div>
        <div class="ai-item">🥉 <strong>Temple de Karnak</strong> ⭐ 4.7</div>
        <div class="ai-item">🏅 <strong>Vallée des Rois</strong> ⭐ 4.6</div>
    </div>
    <div class="ai-footer">💡 L\'Égypte est une terre de monuments et de beauté, profitez de votre voyage!</div>
</div>',
            ],
            'de' => [
                'cairo' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>Beste Orte in Kairo</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>Pyramiden von Gizeh</strong> ⭐ 4.9</div>
        <div class="ai-item">🥈 <strong>Ägyptisches Museum</strong> ⭐ 4.8</div>
        <div class="ai-item">🥉 <strong>Saladin-Zitadelle</strong> ⭐ 4.5</div>
        <div class="ai-item">🏅 <strong>Al-Azhar Moschee</strong> ⭐ 4.7</div>
    </div>
    <div class="ai-footer">💡 Kairo hat viele schöne Orte, das sind die berühmtesten!</div>
</div>',
                'default' => '
<div class="ai-answer">
    <div class="ai-header">🌟 <strong>Beste Touristenziele in Ägypten</strong></div>
    <div class="ai-section">
        <div class="ai-item">🥇 <strong>Pyramiden von Gizeh</strong> ⭐ 4.9</div>
        <div class="ai-item">🥈 <strong>Ägyptisches Museum</strong> ⭐ 4.8</div>
        <div class="ai-item">🥉 <strong>Karnak-Tempel</strong> ⭐ 4.7</div>
        <div class="ai-item">🏅 <strong>Tal der Könige</strong> ⭐ 4.6</div>
    </div>
    <div class="ai-footer">💡 Ägypten ist ein Land voller Denkmäler und Schönheit, genießen Sie Ihre Reise!</div>
</div>',
            ],
        ];

        $langData = $best[$lang] ?? $best['ar'];

        if ($city === 'cairo' && isset($langData['cairo'])) return $langData['cairo'];
        if ($city === 'luxor' && isset($langData['luxor'])) return $langData['luxor'];

        return $langData['default'];
    }

    private function getRestaurants($q, $lang)
    {
        $city = $this->detectCity($q);

        $restaurants = [
            'ar' => [
                'cairo' => '
<div class="ai-answer">
    <div class="ai-header">🍽️ <strong>أفضل المطاعم في القاهرة</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>أبو شقرة</strong> — كشري، فول، طعمية (وسط البلد)</div>
        <div class="ai-item">📍 <strong>الفيشاوي</strong> — مشروبات وأكلات شعبية (الحسين)</div>
        <div class="ai-item">📍 <strong>كشري التحرير</strong> — كشري مصري أصيل (وسط البلد)</div>
    </div>
    <div class="ai-footer">💡 نصيحة: جرب الكشري المصري، هيعجبك جداً!</div>
</div>',
                'default' => '
<div class="ai-answer">
    <div class="ai-header">🍽️ <strong>عايز تاكل في مكان حلو؟</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 قول لي المدينة وهقولك أحسن المطاعم!</div>
        <div class="ai-item">📌 مثلاً: "مطاعم في القاهرة"</div>
    </div>
</div>',
            ],
            'en' => [
                'cairo' => '
<div class="ai-answer">
    <div class="ai-header">🍽️ <strong>Best Restaurants in Cairo</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Abou Shakra</strong> — Koshari, Ful, Falafel (Downtown)</div>
        <div class="ai-item">📍 <strong>El Fishawy</strong> — Drinks and traditional food (Al-Hussein)</div>
        <div class="ai-item">📍 <strong>Koshari El Tahrir</strong> — Authentic Egyptian Koshari (Downtown)</div>
    </div>
    <div class="ai-footer">💡 Tip: Try the Egyptian Koshari, you\'ll love it!</div>
</div>',
                'default' => '
<div class="ai-answer">
    <div class="ai-header">🍽️ <strong>Want to eat somewhere nice?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Tell me the city and I\'ll tell you the best restaurants!</div>
        <div class="ai-item">📌 Example: "Restaurants in Cairo"</div>
    </div>
</div>',
            ],
            'fr' => [
                'cairo' => '
<div class="ai-answer">
    <div class="ai-header">🍽️ <strong>Meilleurs restaurants au Caire</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Abou Shakra</strong> — Koshari, Ful, Falafel (Centre-ville)</div>
        <div class="ai-item">📍 <strong>El Fishawy</strong> — Boissons et nourriture traditionnelle (Al-Hussein)</div>
        <div class="ai-item">📍 <strong>Koshari El Tahrir</strong> — Koshari égyptien authentique (Centre-ville)</div>
    </div>
    <div class="ai-footer">💡 Astuce: Essayez le Koshari égyptien, vous allez adorer!</div>
</div>',
                'default' => '
<div class="ai-answer">
    <div class="ai-header">🍽️ <strong>Vous voulez manger quelque part de bien?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Dites-moi la ville et je vous dirai les meilleurs restaurants!</div>
        <div class="ai-item">📌 Exemple: "Restaurants au Caire"</div>
    </div>
</div>',
            ],
            'de' => [
                'cairo' => '
<div class="ai-answer">
    <div class="ai-header">🍽️ <strong>Beste Restaurants in Kairo</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Abou Shakra</strong> — Koshari, Ful, Falafel (Innenstadt)</div>
        <div class="ai-item">📍 <strong>El Fishawy</strong> — Getränke und traditionelles Essen (Al-Hussein)</div>
        <div class="ai-item">📍 <strong>Koshari El Tahrir</strong> — Authentisches ägyptisches Koshari (Innenstadt)</div>
    </div>
    <div class="ai-footer">💡 Tipp: Probieren Sie das ägyptische Koshari, es wird Ihnen gefallen!</div>
</div>',
                'default' => '
<div class="ai-answer">
    <div class="ai-header">🍽️ <strong>Möchten Sie etwas essen gehen?</strong></div>
    <div class="ai-section">
        <div class="ai-item">💬 Sagen Sie mir die Stadt und ich sage Ihnen die besten Restaurants!</div>
        <div class="ai-item">📌 Beispiel: "Restaurants in Kairo"</div>
    </div>
</div>',
            ],
        ];

        $langData = $restaurants[$lang] ?? $restaurants['ar'];

        if ($city === 'cairo' && isset($langData['cairo'])) return $langData['cairo'];

        return $langData['default'];
    }

    private function getHotels($lang)
    {
        $hotels = [
            'ar' => '
<div class="ai-answer">
    <div class="ai-header">🏨 <strong>فنادق موصى بها في مصر</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>القاهرة:</strong> فندق مينا هاوس ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>الأقصر:</strong> ماريتيم الأقصر ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>أسوان:</strong> فندق كتراكت ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>شرم الشيخ:</strong> فندق ستيلا ⭐⭐⭐⭐⭐</div>
    </div>
    <div class="ai-footer">💡 قول لي المدينة عشان أعطيك تفاصيل أوفر!</div>
</div>',
            'en' => '
<div class="ai-answer">
    <div class="ai-header">🏨 <strong>Recommended Hotels in Egypt</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Cairo:</strong> Mena House Hotel ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Luxor:</strong> Maritim Luxor ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Aswan:</strong> Old Cataract Hotel ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Sharm El-Sheikh:</strong> Stella Hotel ⭐⭐⭐⭐⭐</div>
    </div>
    <div class="ai-footer">💡 Tell me the city and I\'ll give you more details!</div>
</div>',
            'fr' => '
<div class="ai-answer">
    <div class="ai-header">🏨 <strong>Hôtels recommandés en Égypte</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Le Caire:</strong> Mena House Hotel ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Louxor:</strong> Maritim Louxor ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Assouan:</strong> Old Cataract Hotel ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Charm El-Cheikh:</strong> Stella Hotel ⭐⭐⭐⭐⭐</div>
    </div>
    <div class="ai-footer">💡 Dites-moi la ville et je vous donnerai plus de détails!</div>
</div>',
            'de' => '
<div class="ai-answer">
    <div class="ai-header">🏨 <strong>Empfohlene Hotels in Ägypten</strong></div>
    <div class="ai-section">
        <div class="ai-item">📍 <strong>Kairo:</strong> Mena House Hotel ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Luxor:</strong> Maritim Luxor ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Assuan:</strong> Old Cataract Hotel ⭐⭐⭐⭐⭐</div>
        <div class="ai-item">📍 <strong>Scharm El-Scheich:</strong> Stella Hotel ⭐⭐⭐⭐⭐</div>
    </div>
    <div class="ai-footer">💡 Sagen Sie mir die Stadt und ich gebe Ihnen mehr Details!</div>
</div>',
        ];

        return $hotels[$lang] ?? $hotels['ar'];
    }

    private function getTransport($lang)
    {
        $transport = [
            'ar' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>وسائل المواصلات في مصر</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">🚀 الأفضل</div>
        <div class="ai-item">📱 <strong>أوبر / كريم</strong> — تطبيقات توصيل آمنة</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 داخل القاهرة</div>
        <div class="ai-item">🚇 <strong>مترو القاهرة</strong> — أسرع وسيلة</div>
        <div class="ai-item">🚖 <strong>تاكسي</strong> — متوفر في كل مكان</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 بين المحافظات</div>
        <div class="ai-item">🚂 <strong>القطار</strong> — مريح ورخيص</div>
        <div class="ai-item">🚌 <strong>الأتوبيس</strong> — مواصلات عامة</div>
    </div>
    <div class="ai-footer">💡 نصيحة: المترو هو أسرع وسيلة في القاهرة!</div>
</div>',
            'en' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>Transportation in Egypt</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">🚀 Best</div>
        <div class="ai-item">📱 <strong>Uber / Careem</strong> — Safe ride-hailing apps</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Inside Cairo</div>
        <div class="ai-item">🚇 <strong>Cairo Metro</strong> — Fastest way</div>
        <div class="ai-item">🚖 <strong>Taxi</strong> — Available everywhere</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Between cities</div>
        <div class="ai-item">🚂 <strong>Train</strong> — Comfortable and cheap</div>
        <div class="ai-item">🚌 <strong>Bus</strong> — Public transportation</div>
    </div>
    <div class="ai-footer">💡 Tip: The Metro is the fastest way in Cairo!</div>
</div>',
            'fr' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>Transports en Égypte</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">🚀 Meilleur</div>
        <div class="ai-item">📱 <strong>Uber / Careem</strong> — Applications de VTC sécurisées</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Au Caire</div>
        <div class="ai-item">🚇 <strong>Métro du Caire</strong> — Le plus rapide</div>
        <div class="ai-item">🚖 <strong>Taxi</strong> — Disponible partout</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Entre les villes</div>
        <div class="ai-item">🚂 <strong>Train</strong> — Confortable et bon marché</div>
        <div class="ai-item">🚌 <strong>Bus</strong> — Transports publics</div>
    </div>
    <div class="ai-footer">💡 Astuce: Le métro est le plus rapide au Caire!</div>
</div>',
            'de' => '
<div class="ai-answer">
    <div class="ai-header">🚕 <strong>Transport in Ägypten</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">🚀 Beste</div>
        <div class="ai-item">📱 <strong>Uber / Careem</strong> — Sichere Fahrdienste</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 In Kairo</div>
        <div class="ai-item">🚇 <strong>Kairoer U-Bahn</strong> — Schnellste Möglichkeit</div>
        <div class="ai-item">🚖 <strong>Taxi</strong> — Überall verfügbar</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Zwischen Städten</div>
        <div class="ai-item">🚂 <strong>Zug</strong> — Bequem und günstig</div>
        <div class="ai-item">🚌 <strong>Bus</strong> — Öffentlicher Verkehr</div>
    </div>
    <div class="ai-footer">💡 Tipp: Die U-Bahn ist die schnellste Möglichkeit in Kairo!</div>
</div>',
        ];

        return $transport[$lang] ?? $transport['ar'];
    }

    private function getSafety($lang)
    {
        $safety = [
            'ar' => '
<div class="ai-answer">
    <div class="ai-header">🛡️ <strong>نصائح الأمان للسائحين</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">📞 أرقام الطوارئ</div>
        <div class="ai-item">🚑 <strong>الإسعاف:</strong> 123</div>
        <div class="ai-item">👮 <strong>الشرطة:</strong> 122</div>
        <div class="ai-item">🏛️ <strong>شرطة السياحة:</strong> 126</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📌 نصائح مهمة</div>
        <div class="ai-item">✅ احفظ جواز سفرك في خزينة الفندق</div>
        <div class="ai-item">✅ لا تخرج لوحدك في الأماكن النائية ليلاً</div>
        <div class="ai-item">✅ استخدم تطبيقات التوصيل المعروفة (أوبر/كريم)</div>
    </div>
</div>',
            'en' => '
<div class="ai-answer">
    <div class="ai-header">🛡️ <strong>Safety Tips for Tourists</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">📞 Emergency Numbers</div>
        <div class="ai-item">🚑 <strong>Ambulance:</strong> 123</div>
        <div class="ai-item">👮 <strong>Police:</strong> 122</div>
        <div class="ai-item">🏛️ <strong>Tourism Police:</strong> 126</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📌 Important Tips</div>
        <div class="ai-item">✅ Keep your passport in the hotel safe</div>
        <div class="ai-item">✅ Don\'t go out alone in remote areas at night</div>
        <div class="ai-item">✅ Use well-known ride-hailing apps (Uber/Careem)</div>
    </div>
</div>',
            'fr' => '
<div class="ai-answer">
    <div class="ai-header">🛡️ <strong>Conseils de sécurité pour les touristes</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">📞 Numéros d\'urgence</div>
        <div class="ai-item">🚑 <strong>Ambulance:</strong> 123</div>
        <div class="ai-item">👮 <strong>Police:</strong> 122</div>
        <div class="ai-item">🏛️ <strong>Police touristique:</strong> 126</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📌 Conseils importants</div>
        <div class="ai-item">✅ Gardez votre passeport dans le coffre-fort de l\'hôtel</div>
        <div class="ai-item">✅ Ne sortez pas seul dans les zones isolées la nuit</div>
        <div class="ai-item">✅ Utilisez des applications de VTC reconnues (Uber/Careem)</div>
    </div>
</div>',
            'de' => '
<div class="ai-answer">
    <div class="ai-header">🛡️ <strong>Sicherheitstipps für Touristen</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">📞 Notrufnummern</div>
        <div class="ai-item">🚑 <strong>Krankenwagen:</strong> 123</div>
        <div class="ai-item">👮 <strong>Polizei:</strong> 122</div>
        <div class="ai-item">🏛️ <strong>Tourismuspolizei:</strong> 126</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📌 Wichtige Tipps</div>
        <div class="ai-item">✅ Bewahren Sie Ihren Pass im Hotelsafe auf</div>
        <div class="ai-item">✅ Gehen Sie nachts nicht allein in abgelegene Gebiete</div>
        <div class="ai-item">✅ Nutzen Sie bekannte Fahrdienste (Uber/Careem)</div>
    </div>
</div>',
        ];

        return $safety[$lang] ?? $safety['ar'];
    }

    private function getAccessible($lang)
    {
        $accessible = [
            'ar' => '
<div class="ai-answer">
    <div class="ai-header">♿ <strong>أماكن مناسبة لذوي الاحتياجات الخاصة</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 القاهرة</div>
        <div class="ai-item">♿ <strong>المتحف المصري</strong> — منحدرات، حمامات خاصة</div>
        <div class="ai-item">♿ <strong>أهرامات الجيزة</strong> — مسارات مخصصة</div>
        <div class="ai-item">♿ <strong>قلعة صلاح الدين</strong> — منحدرات</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 الأقصر</div>
        <div class="ai-item">♿ <strong>معبد الكرنك</strong> — منحدرات</div>
        <div class="ai-item">♿ <strong>معبد الأقصر</strong> — منحدرات</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-item">💡 فلتر Accessibility موجود في صفحة الوجهات!</div>
    </div>
</div>',
            'en' => '
<div class="ai-answer">
    <div class="ai-header">♿ <strong>Accessible Places for People with Disabilities</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Cairo</div>
        <div class="ai-item">♿ <strong>Egyptian Museum</strong> — Ramps, Special bathrooms</div>
        <div class="ai-item">♿ <strong>Giza Pyramids</strong> — Dedicated paths</div>
        <div class="ai-item">♿ <strong>Salah El-Din Citadel</strong> — Ramps</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Luxor</div>
        <div class="ai-item">♿ <strong>Karnak Temple</strong> — Ramps</div>
        <div class="ai-item">♿ <strong>Luxor Temple</strong> — Ramps</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-item">💡 Accessibility filter is available in the Attractions page!</div>
    </div>
</div>',
            'fr' => '
<div class="ai-answer">
    <div class="ai-header">♿ <strong>Lieux accessibles pour les personnes handicapées</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Le Caire</div>
        <div class="ai-item">♿ <strong>Musée Égyptien</strong> — Rampe, Toilettes spéciales</div>
        <div class="ai-item">♿ <strong>Pyramides de Gizeh</strong> — Chemins dédiés</div>
        <div class="ai-item">♿ <strong>Citadelle de Saladin</strong> — Rampe</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Louxor</div>
        <div class="ai-item">♿ <strong>Temple de Karnak</strong> — Rampe</div>
        <div class="ai-item">♿ <strong>Temple de Louxor</strong> — Rampe</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-item">💡 Le filtre Accessibilité est disponible sur la page des Attractions!</div>
    </div>
</div>',
            'de' => '
<div class="ai-answer">
    <div class="ai-header">♿ <strong>Barrierefreie Orte für Menschen mit Behinderungen</strong></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Kairo</div>
        <div class="ai-item">♿ <strong>Ägyptisches Museum</strong> — Rampen, Spezielle Toiletten</div>
        <div class="ai-item">♿ <strong>Pyramiden von Gizeh</strong> — Spezielle Wege</div>
        <div class="ai-item">♿ <strong>Saladin-Zitadelle</strong> — Rampen</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📍 Luxor</div>
        <div class="ai-item">♿ <strong>Karnak-Tempel</strong> — Rampen</div>
        <div class="ai-item">♿ <strong>Luxor-Tempel</strong> — Rampen</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-item">💡 Der Accessibility-Filter ist auf der Attraktionen-Seite verfügbar!</div>
    </div>
</div>',
        ];

        return $accessible[$lang] ?? $accessible['ar'];
    }

    // ============================================================
    // ===== 10. كشف المدينة من السؤال =====
    // ============================================================
    private function detectCity($question)
    {
        $cities = [
            'cairo' => ['القاهرة', 'cairo', 'قاهرة'],
            'luxor' => ['الأقصر', 'luxor', 'اقصر'],
            'aswan' => ['أسوان', 'aswan', 'اسوان'],
            'alexandria' => ['الإسكندرية', 'alexandria', 'اسكندرية'],
            'sharm' => ['شرم الشيخ', 'sharm', 'شرم'],
        ];

        $q = mb_strtolower($question);

        foreach ($cities as $city => $keywords) {
            foreach ($keywords as $keyword) {
                if (stripos($q, $keyword) !== false) {
                    return $city;
                }
            }
        }

        return null;
    }

    // ============================================================
    // ===== 11. اقتراحات ذكية حسب اللغة =====
    // ============================================================
    private function getSuggestions($question)
    {
        $q = mb_strtolower($question);
        $suggestions = [];
        $locale = $this->locale;

        $suggestionTexts = [
            'ar' => [
                'nearby' => '📍 أماكن قريبة',
                'planner' => '🗺️ خطط رحلتي',
                'emergency' => '🚨 الطوارئ',
                'attractions' => '🏛️ استكشف الوجهات',
            ],
            'en' => [
                'nearby' => '📍 Nearby Places',
                'planner' => '🗺️ Trip Planner',
                'emergency' => '🚨 Emergency',
                'attractions' => '🏛️ Explore Attractions',
            ],
            'fr' => [
                'nearby' => '📍 Lieux à proximité',
                'planner' => '🗺️ Planificateur',
                'emergency' => '🚨 Urgence',
                'attractions' => '🏛️ Explorer les attractions',
            ],
            'de' => [
                'nearby' => '📍 Orte in der Nähe',
                'planner' => '🗺️ Reiseplaner',
                'emergency' => '🚨 Notfall',
                'attractions' => '🏛️ Sehenswürdigkeiten',
            ],
        ];

        $texts = $suggestionTexts[$locale] ?? $suggestionTexts['ar'];

        if (stripos($q, 'قريب') !== false || stripos($q, 'جنب') !== false || stripos($q, 'nearby') !== false) {
            $suggestions[] = ['text' => $texts['nearby'], 'link' => route('nearby.index')];
        }

        if (stripos($q, 'خطط') !== false || stripos($q, 'رحلة') !== false || stripos($q, 'plan') !== false || stripos($q, 'trip') !== false) {
            $suggestions[] = ['text' => $texts['planner'], 'link' => route('trip-planner.index')];
        }

        if (stripos($q, 'طوارئ') !== false || stripos($q, 'مساعدة') !== false || stripos($q, 'emergency') !== false) {
            $suggestions[] = ['text' => $texts['emergency'], 'link' => route('emergency.index')];
        }

        if (empty($suggestions)) {
            $suggestions[] = ['text' => $texts['attractions'], 'link' => route('attractions')];
            $suggestions[] = ['text' => $texts['planner'], 'link' => route('trip-planner.index')];
        }

        return $suggestions;
    }

    // ============================================================
    // ===== 12. تخصيص الرد حسب اللغة والمشاعر =====
    // ============================================================
    private function personalizeResponse($answer, $sentiment)
    {
        $locale = $this->locale;

        if ($this->user) {
            $name = $this->user->name;
            $greetings = [
                'ar' => 'مرحباً',
                'en' => 'Hello',
                'fr' => 'Bonjour',
                'de' => 'Hallo',
            ];
            $answer = str_replace($greetings[$locale] ?? 'مرحباً', ($greetings[$locale] ?? 'مرحباً') . ' ' . $name, $answer);
        }

        $footers = [
            'ar' => [
                'positive' => '😊 سعيد إنك مبسوط! استمتع برحلتك!',
                'negative' => '🤗 متضايق؟ قول لي المشكلة وهحاول أساعدك!',
            ],
            'en' => [
                'positive' => '😊 Glad you\'re happy! Enjoy your trip!',
                'negative' => '🤗 Feeling down? Tell me the problem and I\'ll try to help!',
            ],
            'fr' => [
                'positive' => '😊 Heureux que vous soyez content! Profitez de votre voyage!',
                'negative' => '🤗 Vous vous sentez mal? Dites-moi le problème et j\'essaierai de vous aider!',
            ],
            'de' => [
                'positive' => '😊 Schön, dass Sie glücklich sind! Genießen Sie Ihre Reise!',
                'negative' => '🤗 Fühlen Sie sich schlecht? Sagen Sie mir das Problem und ich werde versuchen zu helfen!',
            ],
        ];

        $footer = $footers[$locale] ?? $footers['ar'];

        if ($sentiment === 'positive') {
            $answer .= "\n\n<div class=\"ai-footer\">" . $footer['positive'] . '</div>';
        } elseif ($sentiment === 'negative') {
            $answer .= "\n\n<div class=\"ai-footer\">" . $footer['negative'] . '</div>';
        }

        return $answer;
    }

    // ============================================================
    // ===== 13. AI API مع دعم اللغة =====
    // ============================================================
    private function getAIAnswer($question)
    {
        $apiKey = env('OPENAI_API_KEY');
        $locale = $this->locale;

        $systemPrompts = [
            'ar' => 'أنت مرشد سياحي ذكي لمصر. أجب بطريقة ودية ومفيدة. استخدم إيموجي. أجب باللغة العربية.',
            'en' => 'You are a smart tourist guide for Egypt. Answer in a friendly and helpful way. Use emojis. Answer in English.',
            'fr' => 'Vous êtes un guide touristique intelligent pour l\'Égypte. Répondez de manière conviviale et utile. Utilisez des emojis. Répondez en français.',
            'de' => 'Sie sind ein intelligenter Reiseführer für Ägypten. Antworten Sie auf freundliche und hilfreiche Weise. Verwenden Sie Emojis. Antworten Sie auf Deutsch.',
        ];

        if ($apiKey) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompts[$locale] ?? $systemPrompts['ar']],
                        ['role' => 'user', 'content' => $question],
                    ],
                    'max_tokens' => 500,
                    'temperature' => 0.8,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $content = $data['choices'][0]['message']['content'] ?? null;
                    if ($content) {
                        return '<div class="ai-answer">' . nl2br($content) . '</div>';
                    }
                }
            } catch (\Exception $e) {
                return $this->getSmartFallback();
            }
        }

        return $this->getSmartFallback();
    }

    // ============================================================
    // ===== 14. رد ذكي افتراضي حسب اللغة =====
    // ============================================================
    private function getSmartFallback()
    {
        $locale = $this->locale;
        $fallbacks = [
            'ar' => '
<div class="ai-answer">
    <div class="ai-header">🤖 <strong>أهلاً بك!</strong> 😊</div>
    <div class="ai-section">
        <div class="ai-item">أنا هنا عشان أساعدك تستمتع برحلتك في مصر!</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📌 أقدر أساعدك في:</div>
        <div class="ai-item">🏛️ اكتشاف أفضل الوجهات السياحية</div>
        <div class="ai-item">💰 معرفة الأسعار والتكاليف</div>
        <div class="ai-item">🗺️ التخطيط لرحلتك</div>
        <div class="ai-item">🛡️ نصائح السفر والأمان</div>
        <div class="ai-item">🍽️ أماكن المطاعم والتسوق</div>
        <div class="ai-item">🚕 المواصلات والطرق</div>
        <div class="ai-item">♿ أماكن مناسبة لذوي الاحتياجات</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-item">💬 <strong>اسألني أي حاجة!</strong></div>
    </div>
</div>',
            'en' => '
<div class="ai-answer">
    <div class="ai-header">🤖 <strong>Welcome!</strong> 😊</div>
    <div class="ai-section">
        <div class="ai-item">I\'m here to help you enjoy your trip to Egypt!</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📌 I can help you with:</div>
        <div class="ai-item">🏛️ Discovering the best tourist destinations</div>
        <div class="ai-item">💰 Prices and costs</div>
        <div class="ai-item">🗺️ Planning your trip</div>
        <div class="ai-item">🛡️ Travel safety tips</div>
        <div class="ai-item">🍽️ Restaurants and shopping places</div>
        <div class="ai-item">🚕 Transportation and routes</div>
        <div class="ai-item">♿ Accessible places for people with disabilities</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-item">💬 <strong>Ask me anything!</strong></div>
    </div>
</div>',
            'fr' => '
<div class="ai-answer">
    <div class="ai-header">🤖 <strong>Bienvenue!</strong> 😊</div>
    <div class="ai-section">
        <div class="ai-item">Je suis là pour vous aider à profiter de votre voyage en Égypte!</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📌 Je peux vous aider avec:</div>
        <div class="ai-item">🏛️ Découvrir les meilleures destinations touristiques</div>
        <div class="ai-item">💰 Les prix et les coûts</div>
        <div class="ai-item">🗺️ Planifier votre voyage</div>
        <div class="ai-item">🛡️ Conseils de sécurité</div>
        <div class="ai-item">🍽️ Restaurants et lieux de shopping</div>
        <div class="ai-item">🚕 Transports et itinéraires</div>
        <div class="ai-item">♿ Lieux accessibles pour les personnes handicapées</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-item">💬 <strong>Demandez-moi n\'importe quoi!</strong></div>
    </div>
</div>',
            'de' => '
<div class="ai-answer">
    <div class="ai-header">🤖 <strong>Willkommen!</strong> 😊</div>
    <div class="ai-section">
        <div class="ai-item">Ich bin hier, um Ihnen zu helfen, Ihre Reise nach Ägypten zu genießen!</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-subheader">📌 Ich kann Ihnen helfen mit:</div>
        <div class="ai-item">🏛️ Entdecken Sie die besten Reiseziele</div>
        <div class="ai-item">💰 Preise und Kosten</div>
        <div class="ai-item">🗺️ Planung Ihrer Reise</div>
        <div class="ai-item">🛡️ Sicherheitstipps</div>
        <div class="ai-item">🍽️ Restaurants und Einkaufsmöglichkeiten</div>
        <div class="ai-item">🚕 Transport und Routen</div>
        <div class="ai-item">♿ Barrierefreie Orte für Menschen mit Behinderungen</div>
    </div>
    <div class="ai-divider"></div>
    <div class="ai-section">
        <div class="ai-item">💬 <strong>Fragen Sie mich alles!</strong></div>
    </div>
</div>',
        ];

        return $fallbacks[$locale] ?? $fallbacks['ar'];
    }

    // ============================================================
    // ===== 15. حفظ السجل =====
    // ============================================================
    private function saveToHistory($userId, $question, $answer, $sentiment)
    {
        if ($userId) {
            ChatLog::create([
                'user_id' => $userId,
                'question' => $question,
                'answer' => $answer,
                'sentiment' => $sentiment,
                'session_id' => session()->getId(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }

    // ============================================================
    // ===== 16. تحديث تفضيلات المستخدم =====
    // ============================================================
    private function updateUserPreferences($userId, $question)
    {
        if (!$userId) return;

        $keywords = ['الأهرامات', 'المتحف', 'الكرنك', 'الأقصر', 'أسوان', 'شرم', 'الغردقة', 'الإسكندرية'];
        $interests = [];

        foreach ($keywords as $keyword) {
            if (stripos($question, $keyword) !== false) {
                $interests[] = $keyword;
            }
        }

        if (!empty($interests)) {
            $pref = UserPreference::firstOrCreate(
                ['user_id' => $userId],
                ['interests' => json_encode([])]
            );

            $current = json_decode($pref->interests, true) ?? [];
            $current = array_merge($current, $interests);
            $current = array_unique($current);
            $current = array_slice($current, 0, 10);

            $pref->interests = json_encode($current);
            $pref->save();
        }
    }
}
