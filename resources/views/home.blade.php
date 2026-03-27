<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جامع الدورات التعليمية من يوتيوب</title>

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts (Cairo) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-primary:    #0f1623;
            --bg-secondary:  #1a2236;
            --bg-card:       #1e2a3a;
            --bg-panel:      #162032;
            --accent-green:  #22c55e;
            --accent-green2: #16a34a;
            --accent-blue:   #3b82f6;
            --text-primary:  #e2e8f0;
            --text-muted:    #94a3b8;
            --border-color:  #2d3f55;
            --badge-purple:  #7c3aed;
            --badge-orange:  #ea580c;
            --badge-teal:    #0d9488;
            --badge-pink:    #db2777;
            --badge-blue:    #2563eb;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar-custom {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 1.5rem;
        }
        .navbar-brand-text {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--accent-green) !important;
            letter-spacing: -0.5px;
        }
        .navbar-subtitle {
            font-size: 0.72rem;
            color: var(--text-muted);
            display: block;
            line-height: 1;
        }

        /* ── Hero ── */
        .hero-section {
            background: linear-gradient(135deg, var(--bg-secondary) 0%, #112240 100%);
            border-bottom: 1px solid var(--border-color);
            padding: 2.5rem 0 2rem;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 0.4rem;
        }
        .hero-section h1 span { color: var(--accent-green); }
        .hero-section p {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* ── Main layout ── */
        .main-container { padding: 2rem 1rem; }

        /* ── Panel cards ── */
        .panel-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
        }
        .panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .panel-title i { color: var(--accent-green); font-size: 1.1rem; }

        /* ── Textarea ── */
        .categories-textarea {
            background: var(--bg-panel);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            font-family: 'Cairo', sans-serif;
            font-size: 0.92rem;
            resize: vertical;
            width: 100%;
            padding: 0.75rem 1rem;
            transition: border-color .2s;
        }
        .categories-textarea:focus {
            outline: none;
            border-color: var(--accent-green);
            background: var(--bg-panel);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(34,197,94,.15);
        }
        .categories-textarea::placeholder { color: var(--text-muted); }

        /* ── Buttons ── */
        .btn-fetch {
            background: var(--accent-green);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-family: 'Cairo', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            padding: 0.65rem 1.75rem;
            transition: background .2s, transform .1s;
        }
        .btn-fetch:hover  { background: var(--accent-green2); color: #fff; transform: translateY(-1px); }
        .btn-fetch:active { transform: translateY(0); }
        .btn-fetch:disabled { opacity: 0.65; cursor: not-allowed; }

        .btn-stop {
            background: transparent;
            border: 1px solid #ef4444;
            border-radius: 8px;
            color: #ef4444;
            font-family: 'Cairo', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 0.5rem 1.2rem;
            transition: all .2s;
        }
        .btn-stop:hover { background: #ef4444; color: #fff; }

        /* ── Category list in side panel ── */
        .category-pill {
            background: var(--bg-panel);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            color: var(--text-primary);
            font-size: 0.82rem;
            padding: 0.3rem 0.85rem;
            margin: 0.2rem;
            display: inline-block;
        }
        .category-pill i { color: var(--accent-green); margin-left: 4px; }

        /* ── Stat badges ── */
        .stat-box {
            background: var(--bg-panel);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.85rem 1rem;
            text-align: center;
        }
        .stat-box .stat-num {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--accent-green);
            line-height: 1.2;
        }
        .stat-box .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* ── Flash messages ── */
        .flash-success {
            background: rgba(34,197,94,.12);
            border: 1px solid rgba(34,197,94,.3);
            border-radius: 10px;
            color: #86efac;
            padding: 0.9rem 1.25rem;
            font-size: 0.92rem;
        }
        .flash-error {
            background: rgba(239,68,68,.12);
            border: 1px solid rgba(239,68,68,.3);
            border-radius: 10px;
            color: #fca5a5;
            padding: 0.9rem 1.25rem;
            font-size: 0.92rem;
        }

        /* ── Results section ── */
        .results-section { margin-top: 2.5rem; }
        .results-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        .results-header h2 {
            font-size: 1.3rem;
            font-weight: 800;
            color: #fff;
            margin: 0;
        }
        .results-count {
            background: var(--accent-green);
            border-radius: 20px;
            color: #fff;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.2rem 0.65rem;
        }

        /* ── Category tabs ── */
        .category-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.75rem;
        }
        .tab-btn {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-muted);
            cursor: pointer;
            font-family: 'Cairo', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.45rem 1.1rem;
            transition: all .2s;
        }
        .tab-btn:hover  { border-color: var(--accent-green); color: var(--accent-green); }
        .tab-btn.active {
            background: var(--accent-green);
            border-color: var(--accent-green);
            color: #fff;
        }
        .tab-btn .tab-count {
            background: rgba(255,255,255,.2);
            border-radius: 10px;
            font-size: 0.72rem;
            margin-right: 4px;
            padding: 0.05rem 0.45rem;
        }
        .tab-btn.active .tab-count { background: rgba(255,255,255,.3); }

        /* ── Playlist cards ── */
        .playlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.25rem;
        }

        .playlist-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
            display: flex;
            flex-direction: column;
        }
        .playlist-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,.35);
            border-color: rgba(34,197,94,.3);
        }

        /* Thumbnail area */
        .card-thumb {
            position: relative;
            width: 100%;
            aspect-ratio: 16/9;
            overflow: hidden;
            background: #111827;
        }
        .card-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .card-thumb-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,.7);
        }
        .card-thumb-placeholder i { font-size: 2.5rem; margin-bottom: 0.3rem; opacity: .7; }
        .card-thumb-placeholder span { font-size: 0.78rem; opacity: .6; }

        /* Overlay badges on thumb */
        .thumb-badge-lessons {
            position: absolute;
            top: 0.6rem;
            right: 0.6rem;
            background: rgba(0,0,0,.75);
            border-radius: 6px;
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            backdrop-filter: blur(4px);
        }
        .thumb-badge-lessons i { color: var(--accent-green); margin-left: 3px; }
        .thumb-play-btn {
            position: absolute;
            bottom: 0.6rem;
            left: 0.6rem;
            background: rgba(239,68,68,.85);
            border-radius: 6px;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.2rem 0.55rem;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        /* Card body */
        .card-body-custom {
            padding: 1rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }
        .card-title-text {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .card-channel {
            font-size: 0.78rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .card-channel i { color: var(--accent-blue); font-size: 0.85rem; }

        .card-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.4rem;
            margin-top: auto;
        }
        .badge-category {
            border-radius: 6px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
        }
        .badge-videos {
            background: rgba(59,130,246,.15);
            border: 1px solid rgba(59,130,246,.3);
            border-radius: 6px;
            color: #93c5fd;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
            margin-right: auto;
        }
        .badge-videos i { margin-left: 3px; }

        /* card description */
        .card-desc {
            font-size: 0.76rem;
            color: var(--text-muted);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ── YT link button ── */
        .btn-yt {
            display: block;
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.25);
            border-radius: 0 0 12px 12px;
            color: #f87171;
            font-family: 'Cairo', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.55rem;
            text-align: center;
            text-decoration: none;
            transition: background .2s, color .2s;
        }
        .btn-yt:hover { background: #ef4444; color: #fff; }
        .btn-yt i { margin-left: 5px; }

        /* ── Empty state ── */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 4rem; opacity: .3; display: block; margin-bottom: 1rem; }
        .empty-state h3 { font-size: 1.1rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.4rem; }
        .empty-state p  { font-size: 0.85rem; }

        /* ── Spinner ── */
        .spinner-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10,15,25,.8);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 1rem;
        }
        .spinner-overlay.active { display: flex; }
        .spinner-overlay p { color: var(--accent-green); font-weight: 700; font-size: 1rem; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .hero-section h1 { font-size: 1.45rem; }
            .playlist-grid { grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); }
        }

        /* scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 3px; }
    </style>
</head>
<body>

<!-- Spinner overlay -->
<div class="spinner-overlay" id="spinnerOverlay">
    <div class="spinner-border text-success" style="width:3rem;height:3rem;" role="status"></div>
    <p>جارٍ جلب الدورات... قد يستغرق هذا بضع دقائق</p>
</div>

<!-- Navbar -->
<nav class="navbar navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <i class="bi bi-play-circle-fill" style="color:var(--accent-green);font-size:1.6rem;"></i>
            <div>
                <span class="navbar-brand-text">M3arf Scraper</span>
                <span class="navbar-subtitle">جامع الدورات التعليمية</span>
            </div>
        </a>
        <div class="d-flex align-items-center gap-3">
            @php
                $totalCount = $groupedPlaylists->flatten()->count();
                $catCount   = $categories->count();
            @endphp
            <span style="font-size:.82rem;color:var(--text-muted);">
                <i class="bi bi-collection-play" style="color:var(--accent-green);"></i>
                {{ $totalCount }} دورة &nbsp;|&nbsp;
                <i class="bi bi-tag" style="color:var(--accent-blue);"></i>
                {{ $catCount }} تصنيف
            </span>
        </div>
    </div>
</nav>

<!-- Hero -->
<div class="hero-section">
    <div class="container">
        <h1><span>جمع</span> الدورات التعليمية من <span>يوتيوب</span></h1>
        <p>أدخل التصنيفات وسيقوم الذكاء الاصطناعي بإيجاد أفضل الدورات التعليمية تلقائيًا</p>
    </div>
</div>

<!-- Main -->
<div class="container-fluid main-container">

    <!-- Flash messages -->
    @if(session('success'))
    <div class="flash-success mb-3 d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flash-error mb-3 d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-circle-fill"></i>
        {{ session('error') }}
    </div>
    @endif
    @if($errors->any())
    <div class="flash-error mb-3">
        <i class="bi bi-exclamation-circle-fill"></i>
        @foreach($errors->all() as $err) {{ $err }} @endforeach
    </div>
    @endif

    <div class="row g-4">
        <!-- Left: Input panel -->
        <div class="col-lg-4 col-xl-3">
            <div class="panel-card">
                <div class="panel-title">
                    <i class="bi bi-funnel-fill"></i>
                    إعدادات الجمع
                </div>

                <form action="{{ route('playlists.fetch') }}" method="POST" id="fetchForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.85rem;color:var(--text-muted);font-weight:600;">
                            <i class="bi bi-list-ul" style="margin-left:4px;"></i>
                            التصنيفات (سطر لكل تصنيف)
                        </label>
                        <textarea
                            name="categories"
                            rows="8"
                            class="categories-textarea"
                            placeholder="مثال:&#10;Python Programming&#10;Web Development&#10;Machine Learning&#10;Digital Marketing"
                        >{{ old('categories') }}</textarea>
                        <div style="font-size:.75rem;color:var(--text-muted);margin-top:4px;">
                            <i class="bi bi-info-circle"></i>
                            أدخل كل تصنيف في سطر منفصل
                        </div>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button type="submit" class="btn-fetch flex-fill" id="fetchBtn">
                            <i class="bi bi-cloud-download-fill" style="margin-left:6px;"></i>
                            ابدأ الجمع
                        </button>
                    </div>

                    <div class="form-check form-switch" style="padding-right:2.5em;">
                        <input class="form-check-input" type="checkbox" id="skipExisting" style="background-color:var(--border-color);">
                        <label class="form-check-label" for="skipExisting" style="font-size:.82rem;color:var(--text-muted);">
                            تخطي الموجود مسبقًا
                        </label>
                    </div>
                </form>

                <!-- Stats -->
                <hr style="border-color:var(--border-color);margin:1.25rem 0;">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="stat-box">
                            <div class="stat-num">{{ $totalCount }}</div>
                            <div class="stat-label">إجمالي الدورات</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-box">
                            <div class="stat-num">{{ $catCount }}</div>
                            <div class="stat-label">التصنيفات</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Category overview -->
        <div class="col-lg-8 col-xl-9">
            <div class="panel-card">
                <div class="panel-title">
                    <i class="bi bi-tags-fill"></i>
                    التصنيفات المحفوظة
                </div>

                @if($categories->isEmpty())
                    <p style="color:var(--text-muted);font-size:.85rem;">
                        <i class="bi bi-info-circle" style="margin-left:5px;"></i>
                        لا توجد تصنيفات بعد. أضف تصنيفات من الجهة اليسرى وابدأ الجمع.
                    </p>
                @else
                    <div>
                        @foreach($categories as $cat)
                            @php $count = $groupedPlaylists->get($cat, collect())->count(); @endphp
                            <span class="category-pill">
                                <i class="bi bi-folder2-open"></i>
                                {{ $cat }}
                                <span style="background:var(--accent-green);border-radius:10px;color:#fff;font-size:.68rem;padding:.05rem .4rem;margin-right:4px;">{{ $count }}</span>
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ── Results section ── -->
    <div class="results-section">
        <div class="results-header">
            <h2>الدورات المكتشفة</h2>
            <span class="results-count">{{ $totalCount }} دورة</span>
        </div>

        @if($totalCount === 0)
            <div class="empty-state">
                <i class="bi bi-collection-play"></i>
                <h3>لا توجد دورات بعد</h3>
                <p>أدخل التصنيفات في اليسار واضغط "ابدأ الجمع" لبدء جمع الدورات</p>
            </div>
        @else
            <!-- Category Tabs -->
            <div class="category-tabs" id="categoryTabs">
                <button class="tab-btn active" data-category="all" onclick="filterCategory('all', this)">
                    <i class="bi bi-grid-3x3-gap-fill" style="margin-left:4px;"></i>
                    الكل
                    <span class="tab-count">{{ $totalCount }}</span>
                </button>
                @foreach($categories as $cat)
                    @php $count = $groupedPlaylists->get($cat, collect())->count(); @endphp
                    <button class="tab-btn" data-category="{{ $cat }}" onclick="filterCategory('{{ $cat }}', this)">
                        {{ $cat }}
                        <span class="tab-count">{{ $count }}</span>
                    </button>
                @endforeach
            </div>

            <!-- All cards in one grid, filtered by JS -->
            <div class="playlist-grid" id="playlistGrid">
                @foreach($groupedPlaylists as $category => $playlists)
                    @foreach($playlists as $playlist)
                        @php
                            $colors = ['#1e3a5f','#1e3a2f','#3a1e1e','#2a1e3a','#1e2a3a','#3a2a1e'];
                            $colorIndex = crc32($playlist->playlist_id) % count($colors);
                            $bgColor = $colors[abs($colorIndex)];

                            $badgeColors = [
                                'bg-success', 'bg-primary', 'bg-danger',
                                'bg-warning text-dark', 'bg-info text-dark', 'bg-secondary'
                            ];
                            $badgeClass = $badgeColors[abs(crc32($category)) % count($badgeColors)];

                            $hours   = $playlist->video_count > 0 ? intdiv($playlist->video_count * 8, 60) : 0;
                            $minutes = $playlist->video_count > 0 ? ($playlist->video_count * 8) % 60 : 0;
                        @endphp
                        <div class="playlist-card" data-category="{{ $category }}">
                            <!-- Thumbnail -->
                            <div class="card-thumb">
                                @if($playlist->thumbnail)
                                    <img
                                        src="{{ $playlist->thumbnail }}"
                                        alt="{{ $playlist->title }}"
                                        loading="lazy"
                                        onerror="this.parentElement.innerHTML='<div class=\'card-thumb-placeholder\' style=\'background:{{ $bgColor }}\'><i class=\'bi bi-play-circle\'></i><span>لا تتوفر صورة</span></div>'"
                                    >
                                @else
                                    <div class="card-thumb-placeholder" style="background: {{ $bgColor }}">
                                        <i class="bi bi-play-circle"></i>
                                        <span>دورة تعليمية</span>
                                    </div>
                                @endif

                                <!-- Lesson count badge -->
                                <div class="thumb-badge-lessons">
                                    <i class="bi bi-play-fill"></i>
                                    {{ $playlist->video_count }} درس
                                </div>

                                <!-- Duration estimate -->
                                @if($hours > 0 || $minutes > 0)
                                <div class="thumb-play-btn">
                                    <i class="bi bi-clock"></i>
                                    @if($hours > 0){{ $hours }}س @endif
                                    @if($minutes > 0){{ $minutes }}د @endif
                                </div>
                                @endif
                            </div>

                            <!-- Body -->
                            <div class="card-body-custom">
                                <div class="card-title-text">{{ $playlist->title }}</div>

                                @if($playlist->description)
                                <div class="card-desc">{{ $playlist->description }}</div>
                                @endif

                                <div class="card-channel">
                                    <i class="bi bi-person-circle"></i>
                                    {{ $playlist->channel_name ?: 'غير محدد' }}
                                </div>

                                <div class="card-meta">
                                    <span class="badge badge-category {{ $badgeClass }}">{{ $category }}</span>
                                    <span class="badge-videos">
                                        <i class="bi bi-collection-play"></i>
                                        {{ $playlist->video_count }} فيديو
                                    </span>
                                </div>
                            </div>

                            <!-- YouTube link -->
                            <a
                                href="https://www.youtube.com/playlist?list={{ $playlist->playlist_id }}"
                                target="_blank"
                                class="btn-yt"
                            >
                                <i class="bi bi-youtube"></i>
                                عرض على يوتيوب
                            </a>
                        </div>
                    @endforeach
                @endforeach
            </div>
        @endif
    </div>

</div><!-- /container -->

<!-- Footer -->
<footer style="margin-top:3rem;padding:1.5rem;text-align:center;border-top:1px solid var(--border-color);color:var(--text-muted);font-size:.8rem;">
    M3arf Scraper &mdash; جمع الدورات التعليمية تلقائيًا &copy; {{ date('Y') }}
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ── Category filter ──
    function filterCategory(category, btn) {
        // Update active tab
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // Show/hide cards
        document.querySelectorAll('#playlistGrid .playlist-card').forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // ── Spinner on form submit ──
    document.getElementById('fetchForm').addEventListener('submit', function () {
        const textarea = this.querySelector('textarea[name="categories"]');
        if (!textarea.value.trim()) return;
        document.getElementById('spinnerOverlay').classList.add('active');
        document.getElementById('fetchBtn').disabled = true;
    });

    // ── Auto-dismiss flash messages ──
    setTimeout(function () {
        document.querySelectorAll('.flash-success, .flash-error').forEach(el => {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 6000);
</script>
</body>
</html>
