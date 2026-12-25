<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Serve Vue app script as external bundle to reduce inline HTML size
Route::get('/app.bundle.js', function () {
    $content = view('partials.vue-scripts')->render();
    $content = preg_replace('/^\s*<script>\s*/', '', $content);
    $content = preg_replace('/\s*<\/script>\s*$/', '', $content);
    return response($content, 200)->header('Content-Type', 'application/javascript');
});

// SEO Metadata based on routes
$seoData = [
    'home' => [
        'title' => 'LoveTennis | 全台最專業的網球約打媒合平台',
        'h1' => '全台網球約打媒合',
        'intro' => 'LoveTennis 提供全台網球約打媒合、球友卡與安全私訊功能，快速找到適合的球友，一起打球更有效率。',
        'description' => 'LoveTennis 提供全台網球約打媒合、球友卡與安全私訊功能，快速找到適合球友，一起打球更有效率。',
        'og_image' => '/img/og-default.jpg'
    ],
    'list' => [
        'title' => '找球友 | 發現您的最佳網球夥伴 | LoveTennis',
        'h1' => '找球友',
        'intro' => '瀏覽全台網球球友，依地區與 NTRP 等級篩選適合的網球夥伴，一鍵發送約打邀請。',
        'description' => '瀏覽全台網球球友，依據地區與 NTRP 等級篩選最適合您的網球戰友。網球約打、網球約球一鍵發送邀請！',
    ],
    'coaches' => [
        'title' => '找教練 | 專業網球教練媒合 | LoveTennis',
        'h1' => '找教練',
        'intro' => '搜尋全台網球教練，依地區與費用快速媒合，找到適合的教學課程。',
        'description' => '搜尋全台網球教練，依地區與費用快速媒合，找到最適合您的教學課程。',
    ],
    'create' => [
        'title' => '建立球友卡 | 展現您的網球風格 | LoveTennis',
        'h1' => '建立球友卡',
        'intro' => '30 秒建立專屬數位球友卡，設定程度與地區，讓網球約打媒合更順利。',
        'description' => '30秒快速建立您的專屬數位球友卡。上傳專業照、設定等級，讓網球約打、網球約球更順利。',
    ],
    'messages' => [
        'title' => '我的訊息 | 網球約打邀請管理 | LoveTennis',
        'h1' => '我的訊息',
        'intro' => '管理網球約打邀請與球友訊息，安全聯繫潛在夥伴。',
        'description' => '管理您的網球約打、網球約球邀請與球友訊息，安全聯繫潛在夥伴，一起打網球更有效率。',
    ],
    'events' => [
        'title' => '揪球開團 | 搜尋全台網球場次 | LoveTennis',
        'h1' => '揪球開團',
        'intro' => '搜尋全台網球團體與練習場次，找到合適的開團場次一起打球。',
        'description' => '即時搜尋附近的網球團體與練習場次，網球約打、網球約球、一起打網球都能快速找到合適場次。',
    ],
    'auth' => [
        'title' => '登入/註冊 | 加入 LoveTennis 社群',
        'h1' => '登入／註冊',
        'intro' => '使用 LINE 或電子郵件快速加入 LoveTennis，開啟網球社交體驗。',
        'description' => '使用 LINE 或電子郵件快速加入 LoveTennis，開啟專業網球社交體驗，網球約打更簡單。',
    ],
    'mycards' => [
        'title' => '我的球友卡 | 管理個人檔案 | LoveTennis',
        'h1' => '我的球友卡',
        'intro' => '編輯與管理您的網球特色與約打設定，讓媒合更精準。',
        'description' => '編輯與管理您的網球特色與約打設定，讓網球約球、一起打網球更精準。',
    ],
    'settings' => [
        'title' => '帳號設置 | 個性化您的網球體驗 | LoveTennis',
        'h1' => '帳號設置',
        'intro' => '調整預設地區與帳號偏好，享受最直覺的網球媒合服務。',
        'description' => '調整預設地區與帳號偏好，享受最直覺的網球媒合服務，網球約打更貼近需求。',
    ],
    'privacy' => [
        'title' => '隱私權政策 | LoveTennis',
        'h1' => '隱私權政策',
        'intro' => '了解 LoveTennis 如何保護您的個人資料與使用規範。',
        'description' => '了解 LoveTennis 如何保護您的個人資料與使用規範，安心網球約打。',
    ],
    'instant-play' => [
        'title' => '現在想打 | 即時揪球聊天室 | LoveTennis',
        'h1' => '現在想打',
        'intro' => '即時發布揪球訊息，找到現在就能上場的網球球友，分區聊天室媒合更快速。',
        'description' => '即時發布揪球訊息，找到現在就能上場的網球球友。分區聊天室，媒合更快速！',
    ],
    'guide' => [
        'title' => '網球約打教學：第一次約打、NTRP 分級、新手球拍怎麼挑 | LoveTennis',
        'description' => '第一次網球約打要準備什麼？NTRP 1.0 到 7.0 怎麼分？新手球拍重量、拍面、線怎麼挑？LoveTennis 網球約打完整教學。',
    ],
    'guide-racket' => [
        'title' => '新手網球拍怎麼選：重量、拍面、線床密度完整指南 | LoveTennis',
        'description' => '新手買第一支網球拍不知道怎麼挑？重量、拍面大小、線床密度一次講清楚，給你明確的建議範圍，買拍不再憑感覺。',
    ],
    'guide-tennis-shoes' => [
        'title' => '網球鞋怎麼選：依場地、腳型與支撐挑對鞋｜LoveTennis',
        'description' => '網球鞋怎麼選？依硬地、紅土、草地選鞋底，依腳型選楦頭，檢查鞋頭空間、腳跟鎖定與側向支撐，避免穿慢跑鞋打球扭傷。新手試穿檢查清單與換鞋時機一次看懂。',
    ],
    'guide-hitting-partner' => [
        'title' => '網球陪打怎麼找：陪打、教練、約打球友差在哪？｜LoveTennis',
        'description' => '網球陪打是什麼？陪打員、網球教練、約打球友三者差在哪？依 NTRP 程度、目標與預算選對人，第一次找陪打的流程與注意事項一次看懂。',
    ],
    'guide-tennis-coach' => [
        'title' => '網球教練怎麼找：一對一與團體課費用、挑選重點一次看懂｜LoveTennis',
        'description' => '網球教練怎麼找？一對一、團體課、陪打差在哪？費用大概多少、堂數怎麼買才不踩雷、新手第一堂課要準備什麼、怎麼判斷教練適不適合你，一次講清楚。',
    ],
    'guide-tennis-club' => [
        'title' => '網球社團怎麼找、怎麼加入：管道、費用、程度與禮儀一次看懂｜LoveTennis',
        'description' => '網球社團怎麼找？PTT、Facebook 社團、LINE 群組、球場現場與本站找球友六大管道，加入前要問清楚的程度、時段、費用分攤與請假規則，新手 NTRP 自評表與社團禮儀一次看懂。',
    ],
    'guide-beginner' => [
        'title' => '網球新手入門：學網球順序、裝備預算與第一個月計畫｜LoveTennis',
        'description' => '網球新手怎麼開始？先買拍還是先上課？裝備要花多少、第一個月每週練什麼、多久能跟人對打、什麼時候找教練與球友，這篇用一張順序表講清楚。',
    ],
    'guide-tennis-rules' => [
        'title' => '網球規則與計分：15、30、40、deuce、搶七一次看懂｜LoveTennis',
        'description' => '網球計分為什麼是 15、30、40？deuce、advantage、搶七（tiebreak）怎麼算？一局、一盤、一場怎麼贏？發球、壓線、觸網、雙打站位等新手最常搞混的規則，這篇一次講清楚。',
    ]
];

Route::get('/guide', function () use ($seoData) {
    return view('guide', ['seo' => $seoData['guide']]);
});

Route::get('/guide/racket', function () use ($seoData) {
    return view('guide-racket', ['seo' => $seoData['guide-racket']]);
});

Route::get('/guide/tennis-shoes', function () use ($seoData) {
    return view('guide-tennis-shoes', ['seo' => $seoData['guide-tennis-shoes']]);
});

Route::get('/guide/hitting-partner', function () use ($seoData) {
    return view('guide-hitting-partner', ['seo' => $seoData['guide-hitting-partner']]);
});

Route::get('/guide/tennis-coach', function () use ($seoData) {
    return view('guide-tennis-coach', ['seo' => $seoData['guide-tennis-coach']]);
});

Route::get('/guide/tennis-club', function () use ($seoData) {
    return view('guide-tennis-club', ['seo' => $seoData['guide-tennis-club']]);
});

Route::get('/guide/beginner', function () use ($seoData) {
    return view('guide-beginner', ['seo' => $seoData['guide-beginner']]);
});

Route::get('/guide/tennis-rules', function () use ($seoData) {
    return view('guide-tennis-rules', ['seo' => $seoData['guide-tennis-rules']]);
});

Route::get('/', function () use ($seoData) {
    $initialPlayers = \App\Models\Player::active()->latest()->take(8)->get();
    $initialEvents = \App\Models\Event::where('event_date', '>=', now()->format('Y-m-d H:i:s'))->latest()->take(5)->get();
    return view('index', [
        'seo' => $seoData['home'],
        'initialPlayers' => $initialPlayers,
        'initialEvents' => $initialEvents
    ]);
});

Route::get('/list', function () use ($seoData) {
    $initialPlayers = \App\Models\Player::active()->latest()->take(20)->get();
    // SSR 全量索引：sitemap 已放全部 active 球友頁，列表頁也要有真連結讓爬蟲與使用者走得到
    $ssrPlayerIndex = \App\Models\Player::active()
        ->with('user:id,uid')
        ->select('id', 'user_id', 'name', 'region', 'level', 'is_coach')
        ->orderBy('region')->orderBy('name')
        ->take(5000)->get();
    return view('index', [
        'seo' => $seoData['list'],
        'initialPlayers' => $initialPlayers,
        'ssrPlayerIndex' => $ssrPlayerIndex,
        'ssrPlayerIndexTitle' => '全台球友索引',
    ]);
});

Route::get('/create', function () use ($seoData) {
    return view('index', ['seo' => $seoData['create']]);
});

Route::get('/coaches', function () use ($seoData) {
    $initialPlayers = \App\Models\Player::active()->where('is_coach', true)->latest()->take(20)->get();
    // SSR 全量索引：sitemap 已放全部 active 球友頁，列表頁也要有真連結讓爬蟲與使用者走得到
    $ssrPlayerIndex = \App\Models\Player::active()->where('is_coach', true)
        ->with('user:id,uid')
        ->select('id', 'user_id', 'name', 'region', 'level', 'is_coach')
        ->orderBy('region')->orderBy('name')
        ->take(5000)->get();
    return view('index', [
        'seo' => $seoData['coaches'],
        'initialPlayers' => $initialPlayers,
        'ssrPlayerIndex' => $ssrPlayerIndex,
        'ssrPlayerIndexTitle' => '全台網球教練索引',
    ]);
});

Route::get('/messages/{uid?}', function ($uid = null) use ($seoData) {
    return view('index', ['seo' => $seoData['messages']]);
});

Route::get('/auth', function () use ($seoData) {
    return view('index', ['seo' => $seoData['auth']]);
});

Route::get('/mycards', function () use ($seoData) {
    return view('index', ['seo' => $seoData['mycards']]);
});

Route::get('/events', function () use ($seoData) {
    $initialEvents = \App\Models\Event::where('event_date', '>=', now()->format('Y-m-d H:i:s'))->latest()->take(20)->get();
    return view('index', [
        'seo' => $seoData['events'],
        'initialEvents' => $initialEvents
    ]);
});

Route::get('/events/{id}', function ($id) use ($seoData) {
    $event = \App\Models\Event::with('player')->find($id);
    $seo = $seoData['events'];

    if ($event) {
        // Meta description 帶日期/地點/程度，避免所有活動頁同一句（軟重複）
        $descParts = [];
        if ($event->event_date) {
            $descParts[] = $event->event_date->format('Y/m/d H:i') . ' 開打';
        }
        if ($event->location) {
            $descParts[] = '地點：' . $event->location;
        }
        if ($event->level_min) {
            $descParts[] = '程度 NTRP ' . $event->level_min . ($event->level_max ? '–' . $event->level_max : ' 起');
        }
        $notes = trim(preg_replace('/\s+/u', ' ', (string) $event->notes));
        if ($notes !== '') {
            $descParts[] = mb_substr($notes, 0, 80);
        }
        $description = $descParts
            ? mb_substr(implode('，', $descParts) . '。查看詳情與報名資訊。', 0, 160)
            : '查看此網球活動詳情與報名資訊';

        $seo = [
            'title' => $event->title . ' | LoveTennis',
            'h1' => $event->title,
            'intro' => $description,
            'description' => $description,
            'og_image' => $event->player && $event->player->photo ? $event->player->photo_url : ($seoData['events']['og_image'] ?? '/img/og-default.jpg'),
            'type' => 'event',
            'start_date' => optional($event->event_date)->toAtomString(),
            'end_date' => optional($event->end_date)->toAtomString(),
            'location' => $event->location,
            'address' => $event->address,
            'canonical' => url('/events/' . $event->id)
        ];

        // 已過期活動不進索引（頁面保留供分享連結使用）
        if ($event->event_date && $event->event_date->isPast()) {
            $seo['robots'] = 'noindex,follow';
        }
    } else {
        $seo['robots'] = 'noindex,follow';
    }

    return view('index', [
        'seo' => $seo,
        'initialEvents' => isset($event) && $event ? [$event] : []
    ]);
});

Route::get('/create-event', function () use ($seoData) {
    return view('index', ['seo' => array_merge($seoData['events'], [
        'h1' => '建立揪球活動',
        'intro' => '建立網球揪球活動，邀請球友一起上場。',
    ])]);
});


Route::get('/settings', function () use ($seoData) {
    return view('index', ['seo' => $seoData['settings']]);
});

Route::get('/privacy', function () use ($seoData) {
    return view('index', ['seo' => $seoData['privacy']]);
});

Route::get('/instant-play', function () use ($seoData) {
    return view('index', ['seo' => $seoData['instant-play']]);
});

Route::get('/profile/{uid}', function ($uid) {
    // 伺服器端帶入球友卡公開欄位（暱稱/地區/NTRP/自我介紹，皆為個人頁 UI 已公開欄位），
    // 避免 100 個 profile 頁 title/meta 完全相同被視為軟重複。不輸出任何聯絡方式。
    $user = is_numeric($uid)
        ? \App\Models\User::with('player')->find($uid)
        : \App\Models\User::with('player')->where('uid', $uid)->first();
    $player = $user ? $user->player : null;

    if (!$player) {
        return view('index', [
            'seo' => [
                'title' => '個人主頁 | LoveTennis',
                'h1' => '個人主頁',
                'intro' => '查看球友的個人資料與球友卡。',
                'description' => '查看球友的個人資料與球友卡',
                'robots' => 'noindex,follow',
            ]
        ]);
    }

    $role = $player->is_coach ? '網球教練' : '網球球友';
    $region = trim((string) $player->region);
    $level = trim((string) $player->level);
    $intro = trim(preg_replace('/\s+/u', ' ', (string) ($player->intro ?: ($user->bio ?? ''))));

    $titleParts = [$player->name];
    $metaBits = [];
    if ($region !== '') {
        $metaBits[] = $region;
    }
    if ($level !== '') {
        $metaBits[] = 'NTRP ' . $level;
    }
    $title = $player->name
        . ($metaBits ? '（' . implode('・', $metaBits) . '）' : '')
        . ' | LoveTennis ' . $role;

    $description = $player->name . ' 是 LoveTennis 上的' . ($region !== '' ? $region : '') . $role
        . ($level !== '' ? '，NTRP ' . $level : '') . '。'
        . ($intro !== '' ? mb_substr($intro, 0, 90) . ' ' : '')
        . '查看球友卡，透過站內信約打。';
    $description = mb_substr($description, 0, 160);

    $seo = [
        'title' => $title,
        'h1' => $player->name . ($metaBits ? '（' . implode('・', $metaBits) . '）' : '') . ' ' . $role,
        'intro' => $description,
        'description' => $description,
        'canonical' => url('/profile/' . $user->uid),
    ];
    if ($player->photo) {
        $seo['og_image'] = $player->photo_url;
    }
    if (!$player->is_active) {
        $seo['robots'] = 'noindex,follow';
    }

    return view('index', [
        'seo' => $seo,
        'ssrProfile' => [
            'name' => $player->name,
            'role' => $role,
            'region' => $region,
            'level' => $level,
            'intro' => $intro,
        ],
    ]);
});

// Internal card render route (for Browsershot capture)
Route::get('/internal/card-render/{id}', function ($id) {
    $player = \App\Models\Player::with('user')->findOrFail($id);
    return view('pages.card-capture', ['player' => $player]);
})->name('card.render');

// SEO helpers

Route::get('/robots.txt', function () {
    $content = "User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml');
    return response($content, 200)->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    $staticUrls = [
        url('/'),
        url('/list'),
        url('/coaches'),
        url('/events'),
        url('/privacy'),
        url('/instant-play'),
        url('/guide'),
        url('/guide/racket'),
        url('/guide/tennis-shoes'),
        url('/guide/hitting-partner'),
        url('/guide/tennis-club'),
        url('/guide/tennis-coach'),
        url('/guide/beginner'),
        url('/guide/tennis-rules'),
    ];

    // sitemap 只放未過期活動；過期活動頁本身另加 noindex,follow
    $eventUrls = \App\Models\Event::select('id', 'updated_at')
        ->where('event_date', '>=', now())
        ->orderBy('event_date', 'asc')
        ->take(100)
        ->get()
        ->map(function ($event) {
            return [
                'loc' => url('/events/' . $event->id),
                'lastmod' => optional($event->updated_at)->toAtomString(),
            ];
        });

    $playerUrls = \App\Models\Player::active()
        ->with('user:id,uid')
        ->select('id', 'user_id', 'updated_at')
        ->orderBy('updated_at', 'desc')
        ->take(5000)
        ->get()
        ->map(function ($player) {
            return [
                'loc' => url('/profile/' . $player->user->uid),
                'lastmod' => optional($player->updated_at)->toAtomString(),
            ];
        });

    $xml = view('sitemap', [
        'staticUrls' => $staticUrls,
        'eventUrls' => $eventUrls,
        'playerUrls' => $playerUrls,
    ])->render();

    return response($xml, 200)->header('Content-Type', 'application/xml');
});

// LINE Login Routes
Route::get('/auth/line', [AuthController::class, 'lineLogin'])->name('line.login');
Route::get('/auth/line/callback', [AuthController::class, 'lineCallback'])->name('line.callback');

// Dev Login Routes (local environment only)
if (app()->environment('local')) {
    Route::get('/dev-login', [\App\Http\Controllers\Api\DevAuthController::class, 'showLoginForm'])->name('dev.login');
    Route::post('/dev-login', [\App\Http\Controllers\Api\DevAuthController::class, 'devLogin'])->name('dev.login.submit');
}
