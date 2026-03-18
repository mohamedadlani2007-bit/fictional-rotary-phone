<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>توبه - المصحف الشريف</title>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://js.puter.com/v2/"></script>
    <style>
        /* Light & Dark Mode Variables */
        :root {
            --bg: #FDFBF7;
            --text-main: #2A2A2A;
            --text-muted: #888;
            --accent: #B89947;
            --accent-light: rgba(184, 153, 71, 0.1);
            --transition: cubic-bezier(0.4, 0, 0.2, 1);
            --mushaf-size: 2.2rem;
            --glass-bg: rgba(253, 251, 247, 0.95);
        }[data-theme="dark"] {
            --bg: #121212;
            --text-main: #E0E0E0;
            --text-muted: #777;
            --accent: #D4AF37;
            --accent-light: rgba(212, 175, 55, 0.15);
            --glass-bg: rgba(18, 18, 18, 0.95);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; border: none; outline: none; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
            transition: background 0.4s, color 0.4s;
        }

        ::-webkit-scrollbar { width: 3px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--accent); }

        #loader {
            position: fixed; inset: 0; background: var(--bg); z-index: 9999;
            display: flex; justify-content: center; align-items: center; transition: opacity 0.8s ease;
        }
        .logo-text {
            font-family: 'Amiri', serif; font-size: 4.5rem; color: var(--accent);
            animation: pulse 2s infinite alternate;
        }
        @keyframes pulse { from { opacity: 0.5; } to { opacity: 1; } }

        /* Navigation */
        nav {
            position: fixed; top: 0; left: 0; right: 0;
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 30px; background: var(--glass-bg); backdrop-filter: blur(15px); z-index: 100;
        }
        .nav-links { display: flex; gap: 20px; flex: 1; justify-content: center; }
        .nav-links button {
            background: transparent; color: var(--text-muted); font-family: 'Tajawal';
            font-size: 1.15rem; font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .nav-links button:hover, .nav-links button.active { color: var(--accent); transform: translateY(-2px); }
        .theme-toggle { background: transparent; color: var(--text-main); font-size: 1.3rem; cursor: pointer; transition: 0.3s; }
        .theme-toggle:hover { color: var(--accent); transform: rotate(30deg); }

        main { padding: 110px 20px 140px; max-width: 850px; margin: 0 auto; }
        .section { display: none; animation: fadeIn 0.4s var(--transition) forwards; opacity: 0; }
        .section.active { display: block; }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }

        /* Shared Flat Elements */
        .search-area { text-align: center; margin-bottom: 50px; }
        .search-area input {
            background: transparent; width: 100%; max-width: 400px; font-family: 'Tajawal';
            font-size: 2rem; color: var(--text-main); text-align: center; padding: 10px;
            border-bottom: 2px solid transparent; transition: 0.3s;
        }
        .search-area input:focus { border-bottom-color: var(--accent-light); }
        .search-area input::placeholder { color: var(--text-muted); opacity: 0.5; }

        /* Quran List */
        .surah-list-flat { display: flex; flex-direction: column; gap: 10px; }
        .surah-item-flat {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 0; cursor: pointer; transition: 0.3s; position: relative;
        }
        .surah-item-flat::after {
            content: ''; position: absolute; bottom: 0; left: 5%; right: 5%; height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-light), transparent);
        }
        .surah-item-flat:hover { color: var(--accent); transform: scale(1.02); padding: 20px 10px; }
        .surah-item-name { font-family: 'Amiri', serif; font-size: 1.8rem; }
        .surah-item-meta { font-size: 1.1rem; color: var(--text-muted); }

        /* Mushaf View */
        .mushaf-tools { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .mushaf-tools button { background: transparent; color: var(--text-muted); font-size: 1.3rem; cursor: pointer; transition: 0.3s; padding: 5px; }
        .mushaf-tools button:hover { color: var(--accent); transform: scale(1.1); }
        .mushaf-header { text-align: center; margin-bottom: 40px; }
        .mushaf-title { font-family: 'Amiri', serif; font-size: 4rem; color: var(--accent); margin-bottom: 5px; }
        .bismillah { font-family: 'Amiri', serif; font-size: 2.2rem; color: var(--text-main); margin-bottom: 30px; }
        
        .mushaf-text {
            font-family: 'Amiri', serif; font-size: var(--mushaf-size); line-height: 2.4;
            text-align: justify; text-justify: inter-word; direction: rtl; transition: font-size 0.3s;
        }
        .ayah-container { display: inline; position: relative; }
        .ayah-span { cursor: pointer; transition: color 0.3s, background 0.3s; padding: 0 2px; border-radius: 4px; }
        .ayah-span:hover { color: var(--accent); }
        .ayah-span.playing { color: var(--accent); background: var(--accent-light); font-weight: bold; }
        .ayah-end { display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; color: var(--accent); margin: 0 6px; }
        
        .inline-tafsir {
            display: none; background: var(--accent-light); color: var(--text-main);
            font-family: 'Tajawal'; font-size: 1.2rem; padding: 15px; border-radius: 10px;
            margin: 15px 0; text-align: right; line-height: 1.8; animation: fadeIn 0.4s;
        }

        /* Bottom Sheet */
        #ayah-sheet {
            position: fixed; bottom: 0; left: 0; right: 0; background: var(--glass-bg);
            backdrop-filter: blur(20px); border-radius: 30px 30px 0 0; padding: 30px 20px 40px;
            z-index: 400; transform: translateY(100%); transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex; flex-direction: column; gap: 20px; max-width: 600px; margin: 0 auto;
        }
        #ayah-sheet.active { transform: translateY(0); }
        .sheet-handle { width: 50px; height: 5px; background: var(--text-muted); opacity: 0.3; border-radius: 5px; margin: -10px auto 10px; }
        .sheet-actions { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .sheet-btn {
            display: flex; flex-direction: column; align-items: center; gap: 8px;
            background: transparent; color: var(--text-muted); font-family: 'Tajawal'; font-size: 1rem; cursor: pointer; transition: 0.3s;
        }
        .sheet-btn i { font-size: 1.5rem; color: var(--text-main); transition: 0.3s; }
        .sheet-btn:hover { color: var(--accent); }
        .sheet-btn:hover i { color: var(--accent); transform: translateY(-5px) scale(1.1); }
        #overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 350; display: none; opacity: 0; transition: 0.3s; }
        #overlay.active { display: block; opacity: 1; }

        /* Azkar */
        .adhkar-flat-list { display: flex; flex-direction: column; align-items: center; gap: 25px; }
        .adhkar-cat-title { font-family: 'Amiri', serif; font-size: 2.2rem; cursor: pointer; transition: 0.3s; color: var(--text-main); }
        .adhkar-cat-title:hover { color: var(--accent); transform: scale(1.1); }
        .dhikr-flat-item { text-align: center; margin-bottom: 60px; user-select: none; }
        .dhikr-content { font-family: 'Amiri', serif; font-size: 2rem; line-height: 2.2; margin-bottom: 25px; }
        .dhikr-counter { font-size: 2.5rem; color: var(--accent); cursor: pointer; transition: 0.1s; font-weight: 900; }
        .dhikr-counter:active { transform: scale(0.9); opacity: 0.7; }

        /* Borderless AI Chat */
        #ai-modal {
            position: fixed; inset: 0; background: var(--bg); z-index: 500; display: none; flex-direction: column;
        }
        #ai-modal.active { display: flex; animation: fadeIn 0.3s; }
        
        .ai-tools { position: absolute; top: 20px; left: 20px; right: 20px; display: flex; justify-content: space-between; z-index: 501; }
        .ai-title { font-family: 'Amiri', serif; font-size: 2rem; color: var(--accent); }
        .ai-close { background: transparent; color: var(--text-main); font-size: 1.8rem; cursor: pointer; transition: 0.3s; }
        .ai-close:hover { color: red; transform: scale(1.1); }
        
        .ai-chat {
            flex: 1; overflow-y: auto; padding: 80px 20px 100px; max-width: 800px; margin: 0 auto; width: 100%;
            display: flex; flex-direction: column; gap: 25px;
        }
        .msg-flat { font-family: 'Tajawal'; font-size: 1.4rem; line-height: 1.8; max-width: 95%; }
        .msg-flat.user { align-self: flex-start; color: var(--accent); font-weight: 700; }
        .msg-flat.ai { align-self: flex-end; color: var(--text-main); text-align: right; }
        
        .ai-input-wrapper {
            position: fixed; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, var(--bg) 70%, transparent);
            padding: 30px 20px; display: flex; justify-content: center;
        }
        .ai-input-inner {
            display: flex; align-items: center; width: 100%; max-width: 800px; gap: 15px;
        }
        .ai-input-inner input {
            flex: 1; font-size: 1.4rem; background: transparent; padding: 15px 0; font-family: 'Tajawal';
            color: var(--text-main); border-bottom: 2px solid var(--accent-light); transition: 0.3s;
        }
        .ai-input-inner input:focus { border-bottom-color: var(--accent); }
        .ai-input-inner input::placeholder { color: var(--text-muted); opacity: 0.5; }
        .ai-input-inner button { background: transparent; color: var(--accent); font-size: 1.8rem; cursor: pointer; transition: 0.3s; }
        .ai-input-inner button:hover { transform: translateX(-5px); }

        /* Advanced Dynamic Player */
        #compact-player {
            position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%);
            width: 70px; height: 70px; background: var(--text-main); border-radius: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2); display: none; align-items: center; justify-content: center;
            cursor: pointer; z-index: 250; transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); overflow: hidden;
            flex-direction: column; color: var(--bg);
        }
        #compact-player.visible { display: flex; }
        #compact-player.expanded { width: 90%; max-width: 400px; height: 120px; border-radius: 25px; padding: 15px 20px; justify-content: space-between; }
        
        .wave-icon { display: flex; align-items: center; gap: 4px; height: 25px; }
        .wave-bar { width: 4px; background: var(--bg); border-radius: 2px; height: 100%; animation: wave 1s infinite ease-in-out; transform-origin: bottom; }
        .wave-bar:nth-child(2) { animation-delay: 0.2s; }
        .wave-bar:nth-child(3) { animation-delay: 0.4s; }
        @keyframes wave { 0%, 100% { transform: scaleY(0.3); } 50% { transform: scaleY(1); } }
        .paused .wave-bar { animation: none; transform: scaleY(0.3); }
        
        .player-top-row { display: none; width: 100%; align-items: center; justify-content: space-between; }
        #compact-player.expanded .wave-icon { display: none; }
        #compact-player.expanded .player-top-row { display: flex; }
        
        .player-controls-btn { background: transparent; color: var(--bg); font-size: 1.4rem; cursor: pointer; transition: 0.2s; }
        .player-controls-btn:hover { color: var(--accent); }
        .player-controls-btn.active { color: var(--accent); }
        
        .player-text-scroll {
            width: 100%; overflow: hidden; white-space: nowrap; font-family: 'Amiri', serif; font-size: 1.4rem; 
            text-align: center; color: var(--accent); margin: 5px 0; display: none; position: relative;
        }
        #compact-player.expanded .player-text-scroll { display: block; }
        .scrolling-text { display: inline-block; padding-left: 100%; animation: scrollText 15s linear infinite; }
        @keyframes scrollText { 0% { transform: translate(0, 0); } 100% { transform: translate(100%, 0); } }
        
        .player-progress-container { width: 100%; height: 4px; background: rgba(255,255,255,0.2); border-radius: 2px; display: none; position: relative; overflow: hidden;}
        #compact-player.expanded .player-progress-container { display: block; }
        .player-progress-bar { height: 100%; background: var(--accent); width: 0%; border-radius: 2px; transition: width 0.1s linear; }

        @media (max-width: 768px) {
            .logo-text { font-size: 3.5rem; }
            .mushaf-title { font-size: 3rem; }
            .nav-links button { font-size: 1rem; }
            .sheet-actions { grid-template-columns: repeat(2, 1fr); gap: 20px; }
        }
    </style>
</head>
<body>

<div id="loader"><div class="logo-text">توبه</div></div>

<nav>
    <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-moon" id="theme-icon"></i></button>
    <div class="nav-links">
        <button onclick="switchTab('quran')" id="nav-quran" class="active">المصحف</button>
        <button onclick="switchTab('adhkar')" id="nav-adhkar">الأذكار</button>
        <button onclick="switchTab('ai')" id="nav-ai">المساعد</button>
    </div>
</nav>

<main>
    <div id="quran" class="section active">
        <div id="surah-list-container">
            <div class="search-area">
                <input type="text" id="surah-search" placeholder="ابحث في سور القرآن الكريم..." oninput="filterSurahs()">
            </div>
            <div id="surah-list" class="surah-list-flat"></div>
        </div>
        
        <div id="mushaf-container" style="display:none;">
            <div class="mushaf-tools">
                <button onclick="closeMushaf()" title="عودة للقائمة"><i class="fas fa-arrow-right"></i></button>
                <div>
                    <button onclick="changeFontSize(-0.2)" title="تصغير الخط"><i class="fas fa-minus"></i></button>
                    <button onclick="changeFontSize(0.2)" title="تكبير الخط" style="margin-right: 15px;"><i class="fas fa-plus"></i></button>
                </div>
            </div>
            <div class="mushaf-header">
                <h2 id="mushaf-title" class="mushaf-title"></h2>
                <div id="mushaf-bismillah" class="bismillah">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
            </div>
            <div id="mushaf-content" class="mushaf-text"></div>
        </div>
    </div>

    <div id="adhkar" class="section">
        <div id="adhkar-cats" class="adhkar-flat-list"></div>
        <div id="adhkar-view" style="display:none;">
            <button onclick="closeAdhkar()" style="background:transparent; font-size:2rem; cursor:pointer; margin-bottom:40px; text-align:center; display:block; width:100%; color:var(--text-muted);"><i class="fas fa-chevron-up"></i></button>
            <div id="adhkar-items"></div>
        </div>
    </div>
</main>

<!-- Bottom Sheet -->
<div id="overlay" onclick="hideAyahSheet()"></div>
<div id="ayah-sheet">
    <div class="sheet-handle"></div>
    <div class="sheet-actions">
        <button class="sheet-btn" id="btn-play-ayah"><i class="fas fa-play"></i> استماع</button>
        <button class="sheet-btn" id="btn-inline-tafsir"><i class="fas fa-book-open"></i> تفسير سريع</button>
        <button class="sheet-btn" id="btn-ask-ai"><i class="fas fa-robot"></i> نقاش الذكاء</button>
        <button class="sheet-btn" id="btn-copy-ayah"><i class="fas fa-copy"></i> نسخ الآية</button>
    </div>
</div>

<!-- AI Chat Borderless -->
<div id="ai-modal">
    <div class="ai-tools">
        <div class="ai-title">توبه AI</div>
        <button class="ai-close" onclick="closeAI()"><i class="fas fa-times"></i></button>
    </div>
    <div class="ai-chat" id="ai-chatbox">
        <div class="msg-flat ai">السلام عليكم ورحمة الله وبركاته. أنا هنا لمساعدتك في التفسير والأسئلة الدينية. كيف يمكنني إفادتك؟</div>
    </div>
    <form class="ai-input-wrapper" onsubmit="sendAiMsg(event)">
        <div class="ai-input-inner">
            <input type="text" id="ai-input" placeholder="اكتب سؤالك هنا..." autocomplete="off">
            <button type="submit"><i class="fas fa-paper-plane"></i></button>
        </div>
    </form>
</div>

<!-- Advanced Dynamic Player -->
<div id="compact-player" onclick="togglePlayerExpand(event)">
    <div class="wave-icon paused" id="wave-anim">
        <div class="wave-bar"></div><div class="wave-bar"></div><div class="wave-bar"></div>
    </div>
    <div class="player-top-row">
        <button class="player-controls-btn" id="btn-speed" onclick="toggleSpeed(event)">1x</button>
        <button class="player-controls-btn" onclick="playNext(event)"><i class="fas fa-backward-step"></i></button>
        <button class="player-controls-btn" onclick="toggleAudio(event)" id="expand-play-btn" style="font-size: 2rem; color: var(--accent);"><i class="fas fa-play"></i></button>
        <button class="player-controls-btn" onclick="playPrev(event)"><i class="fas fa-forward-step"></i></button>
        <button class="player-controls-btn" id="btn-loop" onclick="toggleLoop(event)"><i class="fas fa-repeat"></i></button>
    </div>
    <div class="player-text-scroll">
        <span class="scrolling-text" id="player-scroll-text"></span>
    </div>
    <div class="player-progress-container">
        <div class="player-progress-bar" id="player-progress"></div>
    </div>
</div>

<audio id="main-audio"></audio>

<script>
    /* --- State Management --- */
    // Viewing State (What the user sees on screen)
    let viewState = { surahs: [], currentId: -1, ayahs:[] };
    // Playing State (What is playing in background)
    let playState = { surahId: -1, ayahs:[], currentIndex: -1, isLooping: false, speed: 1 };
    
    let adhkarData = {};
    let selectedAyahIndex = -1;
    let selectedAyahText = '';
    const arabicNumbers =['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];

    window.onload = () => {
        setTimeout(() => { document.getElementById('loader').style.opacity = '0'; setTimeout(() => document.getElementById('loader').style.display = 'none', 800); }, 1000);
        loadSurahs(); loadAdhkar(); initTheme();
    };

    function toArabicNum(num) { return String(num).split('').map(c => arabicNumbers[c] || c).join(''); }

    /* --- Theme & UI --- */
    function initTheme() {
        const isDark = localStorage.getItem('toba_theme') === 'dark';
        if(isDark) { document.documentElement.setAttribute('data-theme', 'dark'); document.getElementById('theme-icon').className = 'fas fa-sun'; }
    }
    function toggleTheme() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if(isDark) { document.documentElement.removeAttribute('data-theme'); localStorage.setItem('toba_theme', 'light'); document.getElementById('theme-icon').className = 'fas fa-moon'; }
        else { document.documentElement.setAttribute('data-theme', 'dark'); localStorage.setItem('toba_theme', 'dark'); document.getElementById('theme-icon').className = 'fas fa-sun'; }
    }

    function switchTab(tab) {
        if(tab === 'ai') { openAI(); return; }
        document.querySelectorAll('.section').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.nav-links button').forEach(el => el.classList.remove('active'));
        document.getElementById(tab).classList.add('active');
        document.getElementById('nav-' + tab).classList.add('active');
        window.scrollTo(0, 0);
    }

    let currentFontSize = 2.2;
    function changeFontSize(change) {
        currentFontSize += change;
        if(currentFontSize < 1.5) currentFontSize = 1.5;
        if(currentFontSize > 4.0) currentFontSize = 4.0;
        document.documentElement.style.setProperty('--mushaf-size', currentFontSize + 'rem');
    }

    /* --- Quran Logic --- */
    async function loadSurahs() {
        try {
            const res = await fetch('https://api.alquran.cloud/v1/surah');
            const data = await res.json();
            viewState.surahs = data.data;
            renderSurahs(viewState.surahs);
        } catch(e) {}
    }

    function renderSurahs(list) {
        const cont = document.getElementById('surah-list');
        cont.innerHTML = '';
        list.forEach(s => {
            const d = document.createElement('div');
            d.className = 'surah-item-flat';
            d.onclick = () => openSurah(s.number, s.name);
            d.innerHTML = `<div class="surah-item-name">${s.name}</div><div class="surah-item-meta">${s.numberOfAyahs} آية</div>`;
            cont.appendChild(d);
        });
    }

    function filterSurahs() {
        const v = document.getElementById('surah-search').value.trim();
        renderSurahs(viewState.surahs.filter(s => s.name.includes(v)));
    }

    async function openSurah(id, name) {
        document.getElementById('surah-list-container').style.display = 'none';
        document.getElementById('mushaf-container').style.display = 'block';
        document.getElementById('mushaf-title').innerText = name;
        document.getElementById('mushaf-bismillah').style.display = (id === 1 || id === 9) ? 'none' : 'block';
        viewState.currentId = id;
        
        const content = document.getElementById('mushaf-content');
        content.innerHTML = '<div style="color:var(--accent); font-size:2rem; padding:40px; text-align:center;">جاري التنزيل...</div>';
        try {
            const res = await fetch(`https://api.alquran.cloud/v1/surah/${id}/ar.alafasy`);
            const data = await res.json();
            viewState.ayahs = data.data.ayahs;
            content.innerHTML = '';
            
            viewState.ayahs.forEach((a, idx) => {
                let txt = a.text;
                if(id !== 1 && idx === 0) txt = txt.replace('بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ ', '');
                
                const container = document.createElement('div');
                container.className = 'ayah-container';
                
                const span = document.createElement('span');
                span.className = 'ayah-span';
                span.id = 'view-ayah-' + idx;
                span.innerText = txt;
                span.onclick = () => showAyahSheet(idx, txt);
                
                const end = document.createElement('span');
                end.className = 'ayah-end';
                end.innerText = ` ۝${toArabicNum(a.numberInSurah)} `;
                
                const tafsirDiv = document.createElement('div');
                tafsirDiv.className = 'inline-tafsir';
                tafsirDiv.id = 'tafsir-box-' + idx;

                container.appendChild(span);
                container.appendChild(end);
                container.appendChild(tafsirDiv);
                content.appendChild(container);
            });
            window.scrollTo(0, 0);
            syncHighlight(); // If this surah is currently playing, highlight it
        } catch(e) { content.innerHTML = '<div style="text-align:center;">حدث خطأ.</div>'; }
    }

    function closeMushaf() {
        document.getElementById('mushaf-container').style.display = 'none';
        document.getElementById('surah-list-container').style.display = 'block';
        viewState.currentId = -1;
        hideAyahSheet();
    }

    /* --- Bottom Sheet & Actions --- */
    const sheet = document.getElementById('ayah-sheet');
    const overlay = document.getElementById('overlay');
    
    function showAyahSheet(idx, text) {
        selectedAyahIndex = idx; selectedAyahText = text;
        document.querySelectorAll('.ayah-span').forEach(el => el.classList.remove('playing'));
        document.getElementById('view-ayah-' + idx).classList.add('playing');
        overlay.classList.add('active'); sheet.classList.add('active');

        document.getElementById('btn-play-ayah').onclick = () => { triggerPlayFromView(idx); hideAyahSheet(); };
        document.getElementById('btn-inline-tafsir').onclick = () => { fetchInlineTafsir(idx, text); hideAyahSheet(); };
        document.getElementById('btn-ask-ai').onclick = () => { openAI(); askAiDirectly(text); hideAyahSheet(); };
        document.getElementById('btn-copy-ayah').onclick = () => { navigator.clipboard.writeText(text); hideAyahSheet(); };
    }

    function hideAyahSheet() {
        sheet.classList.remove('active'); overlay.classList.remove('active');
        syncHighlight();
    }

    /* --- Inline Tafsir via AI --- */
    async function fetchInlineTafsir(idx, text) {
        const box = document.getElementById('tafsir-box-' + idx);
        box.style.display = 'block';
        box.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري جلب التفسير...';
        try {
            const resp = await puter.ai.chat([{role: 'system', content: 'أعطني تفسيراً مختصراً جداً ومبسطاً لهذه الآية.'}, {role: 'user', content: text}]);
            box.innerText = resp.message.content;
        } catch(e) { box.innerText = 'عذراً، فشل جلب التفسير.'; }
    }

    /* --- Advanced Audio Player (Decoupled from View) --- */
    const audio = document.getElementById('main-audio');
    const player = document.getElementById('compact-player');
    const wave = document.getElementById('wave-anim');
    const expandBtn = document.getElementById('expand-play-btn');
    const scrollText = document.getElementById('player-scroll-text');
    const progressBar = document.getElementById('player-progress');

    // Triggered when user clicks play on an Ayah in the UI
    function triggerPlayFromView(idx) {
        playState.surahId = viewState.currentId;
        playState.ayahs = [...viewState.ayahs]; // Copy array
        playState.currentIndex = idx;
        executePlay();
    }

    function executePlay() {
        if(playState.currentIndex < 0 || playState.currentIndex >= playState.ayahs.length) return;
        const ayah = playState.ayahs[playState.currentIndex];
        
        audio.src = ayah.audio;
        audio.playbackRate = playState.speed;
        audio.play();
        
        player.classList.add('visible');
        wave.classList.remove('paused');
        expandBtn.innerHTML = '<i class="fas fa-pause"></i>';
        
        // Setup Scrolling Text
        scrollText.innerText = `۝ ${ayah.text} ۝`;
        scrollText.style.animation = 'none'; // reset animation
        setTimeout(() => scrollText.style.animation = '', 10);
        
        syncHighlight();
    }

    function syncHighlight() {
        document.querySelectorAll('.ayah-span').forEach(el => el.classList.remove('playing'));
        // Only highlight if the viewing surah is the same as the playing surah
        if(viewState.currentId === playState.surahId && playState.currentIndex !== -1) {
            const el = document.getElementById('view-ayah-' + playState.currentIndex);
            if(el) { el.classList.add('playing'); el.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
        }
    }

    audio.ontimeupdate = () => { if(audio.duration) progressBar.style.width = ((audio.currentTime / audio.duration) * 100) + '%'; };

    audio.onended = () => {
        if(playState.isLooping) { audio.currentTime = 0; audio.play(); }
        else {
            if(playState.currentIndex < playState.ayahs.length - 1) {
                playState.currentIndex++;
                executePlay();
            } else {
                // Background Auto-Fetch Next Surah
                if(playState.surahId < 114) {
                    fetchNextSurahAndPlay(playState.surahId + 1);
                } else {
                    wave.classList.add('paused'); expandBtn.innerHTML = '<i class="fas fa-play"></i>';
                }
            }
        }
    };

    async function fetchNextSurahAndPlay(nextId) {
        scrollText.innerText = 'جاري الانتقال للسورة التالية...';
        try {
            const res = await fetch(`https://api.alquran.cloud/v1/surah/${nextId}/ar.alafasy`);
            const data = await res.json();
            playState.surahId = nextId;
            playState.ayahs = data.data.ayahs;
            playState.currentIndex = 0;
            executePlay();
        } catch(e) { wave.classList.add('paused'); expandBtn.innerHTML = '<i class="fas fa-play"></i>'; }
    }

    function togglePlayerExpand(e) { if(!e.target.closest('.player-controls-btn')) player.classList.toggle('expanded'); }

    function toggleAudio(e) {
        e.stopPropagation();
        if(audio.paused) { audio.play(); wave.classList.remove('paused'); expandBtn.innerHTML = '<i class="fas fa-pause"></i>'; }
        else { audio.pause(); wave.classList.add('paused'); expandBtn.innerHTML = '<i class="fas fa-play"></i>'; }
    }

    function playNext(e) { e.stopPropagation(); if(playState.currentIndex < playState.ayahs.length - 1) { playState.currentIndex++; executePlay(); } }
    function playPrev(e) { e.stopPropagation(); if(playState.currentIndex > 0) { playState.currentIndex--; executePlay(); } }

    function toggleLoop(e) {
        e.stopPropagation(); playState.isLooping = !playState.isLooping;
        e.currentTarget.classList.toggle('active', playState.isLooping);
    }
    
    function toggleSpeed(e) {
        e.stopPropagation();
        if(playState.speed === 1) playState.speed = 1.25;
        else if(playState.speed === 1.25) playState.speed = 1.5;
        else playState.speed = 1;
        audio.playbackRate = playState.speed;
        e.currentTarget.innerText = playState.speed + 'x';
        e.currentTarget.classList.toggle('active', playState.speed !== 1);
    }

    /* --- Azkar & Haptic --- */
    async function loadAdhkar() {
        try {
            const res = await fetch('https://raw.githubusercontent.com/nawafalqari/azkar-api/56df51279ab6eb86dc2f6202c7de26c8948331c1/azkar.json');
            adhkarData = await res.json();
            const cont = document.getElementById('adhkar-cats');
            Object.keys(adhkarData).forEach(cat => {
                const d = document.createElement('div'); d.className = 'adhkar-cat-title'; d.innerText = cat;
                d.onclick = () => openAdhkarCat(cat); cont.appendChild(d);
            });
        } catch(e) {}
    }

    function openAdhkarCat(cat) {
        document.getElementById('adhkar-cats').style.display = 'none'; document.getElementById('adhkar-view').style.display = 'block';
        const cont = document.getElementById('adhkar-items');
        cont.innerHTML = `<h2 style="text-align:center; font-family:'Amiri'; font-size:3rem; margin-bottom:40px; color:var(--accent);">${cat}</h2>`;
        adhkarData[cat].forEach(item => {
            let max = item.count ? parseInt(String(item.count).replace(/[^0-9]/g, '')) || 1 : 1;
            const d = document.createElement('div'); d.className = 'dhikr-flat-item';
            d.innerHTML = `<div class="dhikr-content">${item.content}</div><div class="dhikr-counter" onclick="incDhikr(this, ${max})">${toArabicNum(max)}</div>`;
            cont.appendChild(d);
        });
        window.scrollTo(0,0);
    }

    function closeAdhkar() { document.getElementById('adhkar-view').style.display = 'none'; document.getElementById('adhkar-cats').style.display = 'flex'; }

    function incDhikr(el, max) {
        if (navigator.vibrate) navigator.vibrate(50); // Haptic Feedback
        let curr = parseInt(el.getAttribute('data-c') || '0') + 1;
        if(curr > max) return;
        el.setAttribute('data-c', curr); el.innerText = toArabicNum(max - curr);
        if(curr === max) el.style.color = 'var(--text-muted)';
    }

    /* --- AI Borderless --- */
    let aiHistory =[{ role: 'system', content: 'أنت مفسر ومساعد إسلامي. أجب باختصار وأدب، بدون تنسيقات معقدة.' }];
    function openAI() { document.getElementById('ai-modal').classList.add('active'); }
    function closeAI() { document.getElementById('ai-modal').classList.remove('active'); }

    function askAiDirectly(text) {
        const inp = document.getElementById('ai-input');
        inp.value = `فسر لي: "${text}"`;
        sendAiMsg(new Event('submit'));
    }

    async function sendAiMsg(e) {
        if(e) e.preventDefault();
        const inp = document.getElementById('ai-input'); const txt = inp.value.trim();
        if(!txt) return;
        
        appendAiMsg(txt, 'user'); inp.value = ''; aiHistory.push({role: 'user', content: txt});
        
        const box = document.getElementById('ai-chatbox');
        const aiDiv = document.createElement('div'); aiDiv.className = 'msg-flat ai';
        aiDiv.innerHTML = '<i class="fas fa-circle-notch fa-spin" style="color:var(--accent);"></i> يفكر...';
        box.appendChild(aiDiv); box.scrollTop = box.scrollHeight;

        try {
            const resp = await puter.ai.chat(aiHistory, { model: 'deepseek-chat', stream: true });
            aiDiv.innerHTML = ''; let full = '';
            for await (const part of resp) { full += part?.text || ''; aiDiv.innerText = full; box.scrollTop = box.scrollHeight; }
            aiHistory.push({role: 'assistant', content: full});
        } catch(err) { aiDiv.innerText = 'عذراً، حدث خطأ في الاتصال.'; }
    }

    function appendAiMsg(txt, cls) {
        const box = document.getElementById('ai-chatbox');
        const d = document.createElement('div'); d.className = 'msg-flat ' + cls; d.innerText = txt;
        box.appendChild(d); box.scrollTop = box.scrollHeight;
    }
</script>
</body>
</html>