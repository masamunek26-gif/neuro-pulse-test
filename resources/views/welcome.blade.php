<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>NEURO.PULSE — Тест по искусственному интеллекту</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

  <!-- html2canvas & jsPDF для генерации PDF с кириллицей -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            display: ['"Space Grotesk"', 'sans-serif'],
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace'],
          },
          colors: {
            obsidian: '#090A0F',
            limeNeon: '#A3E635',
            indigoGlow: '#6366F1',
            goldVip: '#FBBF24',
          }
        }
      }
    }
  </script>

  <style>
    body {
      background-color: #090A0F;
      color: #F8FAFC;
      font-family: 'Plus Jakarta Sans', sans-serif;
      overflow-x: hidden;
    }

    .cyber-grid {
      background-size: 42px 42px;
      background-image: 
        linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
    }

    .glass-card {
      background: rgba(17, 20, 30, 0.72);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
    }

    .glass-card-hover {
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .glass-card-hover:hover {
      border-color: rgba(163, 230, 53, 0.35);
      transform: translateY(-2px);
    }

    .neon-glow {
      box-shadow: 0 0 30px rgba(163, 230, 53, 0.25);
    }

    #certificate-capture {
      width: 900px;
      height: 620px;
      position: relative;
      overflow: hidden;
      flex-shrink: 0;
    }

    @media (max-width: 940px) {
      .cert-scale-wrapper {
        overflow-x: auto;
        padding-bottom: 12px;
      }
    }
  </style>
</head>
<body class="cyber-grid min-h-screen flex flex-col justify-between relative">

  <div class="fixed top-[-120px] left-[-100px] w-[420px] h-[420px] rounded-full bg-indigo-600/20 blur-[130px] pointer-events-none"></div>
  <div class="fixed bottom-[-120px] right-[-100px] w-[420px] h-[420px] rounded-full bg-lime-400/15 blur-[130px] pointer-events-none"></div>

  <!-- Навигация -->
  <header class="sticky top-0 z-40 border-b border-white/10 bg-[#090A0F]/80 backdrop-blur-xl">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <button onclick="showSection('home')" class="flex items-center gap-3 group focus:outline-none">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-lime-400 to-indigo-500 flex items-center justify-center text-obsidian font-display font-bold text-lg shadow-lg group-hover:scale-105 transition">
          N
        </div>
        <span class="font-display font-bold text-xl tracking-tight text-white">
          NEURO<span class="text-lime-400">.PULSE</span>
        </span>
      </button>

      <nav class="flex items-center gap-2 sm:gap-4">
        <button onclick="showSection('home')" class="text-sm text-slate-300 hover:text-white px-3 py-1.5 rounded-lg hover:bg-white/5 transition">
          Главная
        </button>
        <button onclick="scrollToLeaderboard()" class="text-sm text-slate-300 hover:text-white px-3 py-1.5 rounded-lg hover:bg-white/5 transition">
          Участники
        </button>
        <button onclick="openAuthModal()" class="text-sm font-semibold bg-lime-400 text-obsidian px-4 py-2 rounded-xl hover:bg-lime-300 transition shadow-md">
          Начать тест
        </button>
      </nav>
    </div>
  </header>

  <!-- ОСНОВНОЙ КОНТЕНТ -->
  <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 py-10 sm:py-14 relative z-10">

    <!-- 1. ГЛАВНЫЙ ЭКРАН + ТАБЛИЦА УЧАСТНИКОВ -->
    <section id="section-home" class="space-y-12">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <div class="lg:col-span-8 glass-card rounded-3xl p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
          <div class="absolute top-0 right-0 w-64 h-64 bg-lime-400/10 rounded-full blur-3xl pointer-events-none"></div>

          <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-mono text-lime-400 mb-6">
              <span class="w-2 h-2 rounded-full bg-lime-400 animate-pulse"></span>
              AI &amp; NEURAL NETWORKS QUIZ
            </div>

            <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-tight leading-tight text-white mb-4">
              Насколько хорошо ты разбираешься в <span class="text-transparent bg-clip-text bg-gradient-to-r from-lime-400 via-emerald-300 to-indigo-400">искусственном интеллекте</span>?
            </h1>

            <p class="text-slate-400 text-base sm:text-lg max-w-2xl leading-relaxed mb-8">
              Пройди интерактивный онлайн-тест из 10 вопросов о нейросетях, промптах и технологиях будущего. Получи персональный именной сертификат в PDF сразу после завершения.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-4">
            <button onclick="openAuthModal()" class="px-7 py-4 rounded-2xl bg-lime-400 hover:bg-lime-300 text-obsidian font-display font-bold text-base sm:text-lg transition neon-glow flex items-center gap-2">
              <span>Пройти тестирование</span>
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </button>
            <span class="text-xs font-mono text-slate-400">
              • 10 вопросов &nbsp;• Бесплатно &nbsp;• Мгновенный PDF
            </span>
          </div>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-6">
          <div class="glass-card glass-card-hover rounded-3xl p-6 flex-1 flex flex-col justify-between">
            <div class="flex items-center justify-between">
              <span class="text-xs font-mono uppercase tracking-wider text-indigo-400">Формат</span>
              <span class="px-2.5 py-1 rounded-lg bg-indigo-500/15 text-indigo-300 text-xs font-mono">10 / 10</span>
            </div>
            <div class="my-4">
              <div class="font-display text-2xl font-bold text-white">Лёгкий старт</div>
              <p class="text-sm text-slate-400 mt-1">Понятные вопросы без сложной математики — справится каждый.</p>
            </div>
            <div class="w-full bg-white/5 h-1.5 rounded-full overflow-hidden">
              <div class="bg-gradient-to-r from-indigo-500 to-lime-400 h-full w-3/4"></div>
            </div>
          </div>

          <div class="glass-card glass-card-hover rounded-3xl p-6 flex-1 flex flex-col justify-between">
            <div class="flex items-center justify-between">
              <span class="text-xs font-mono uppercase tracking-wider text-lime-400">Награда</span>
              <svg class="w-5 h-5 text-lime-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="my-4">
              <div class="font-display text-2xl font-bold text-white">Именной PDF</div>
              <p class="text-sm text-slate-400 mt-1">Автоматическая генерация сертификата с твоим ФИО и результатом.</p>
            </div>
            <div class="text-xs font-mono text-slate-500">Формат A4 • Высокое качество</div>
          </div>
        </div>
      </div>

      <!-- ТАБЛИЦА УЧАСТНИКОВ ИЗ БД LARAVEL -->
      <div id="leaderboard-block" class="glass-card rounded-3xl p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
          <div>
            <h2 class="font-display text-2xl font-bold text-white flex items-center gap-2.5">
              <span>Результаты участников</span>
              <span id="participants-count" class="text-xs font-mono px-2.5 py-0.5 rounded-full bg-white/10 text-lime-400">0</span>
            </h2>
            <p class="text-sm text-slate-400 mt-1">Список реальных людей, прошедших тестирование (сохраняется в базе данных)</p>
          </div>

          <button id="clear-history-btn" onclick="clearParticipants()" class="hidden text-xs font-mono text-slate-400 hover:text-rose-400 border border-white/10 hover:border-rose-400/40 px-3 py-2 rounded-xl transition self-start sm:self-auto">
            Очистить список
          </button>
        </div>

        <div id="empty-leaderboard" class="border border-dashed border-white/10 rounded-2xl py-12 px-4 text-center">
          <div class="w-12 h-12 rounded-2xl bg-white/5 mx-auto flex items-center justify-center text-slate-400 mb-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <p class="font-display text-lg font-semibold text-slate-200">Пока никто не прошёл тест. Станьте первым!</p>
          <p class="text-sm text-slate-500 mt-1">После завершения теста ваше имя и баллы появятся здесь.</p>
        </div>

        <div id="leaderboard-table-wrap" class="hidden overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-white/10 text-xs font-mono uppercase text-slate-400">
                <th class="py-3.5 px-4">#</th>
                <th class="py-3.5 px-4">ФИО участника</th>
                <th class="py-3.5 px-4">Статус</th>
                <th class="py-3.5 px-4">Правильных ответов</th>
                <th class="py-3.5 px-4">Время</th>
              </tr>
            </thead>
            <tbody id="leaderboard-tbody" class="divide-y divide-white/5 text-sm"></tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- 2. ЭКРАН ПРОХОЖДЕНИЯ ТЕСТА -->
    <section id="section-quiz" class="hidden max-w-3xl mx-auto">
      <div class="glass-card rounded-3xl p-6 sm:p-10">
        <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-white/10">
          <div>
            <div class="flex items-center gap-2">
              <span class="text-xs font-mono text-slate-400">Участник:</span>
              <span id="quiz-user-name" class="text-sm font-semibold text-white"></span>
              <span id="quiz-vip-badge" class="hidden px-2 py-0.5 rounded-md bg-amber-400/20 border border-amber-400/40 text-amber-300 text-xs font-mono">
                VIP УЧИТЕЛЬ
              </span>
            </div>
            <div class="text-xs font-mono text-lime-400 mt-1" id="quiz-progress-text">Вопрос 1 из 10</div>
          </div>

          <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 font-mono text-sm text-slate-200">
            <svg class="w-4 h-4 text-lime-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span id="quiz-timer">00:00</span>
          </div>
        </div>

        <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden my-6">
          <div id="quiz-progress-bar" class="h-full bg-gradient-to-r from-indigo-500 to-lime-400 transition-all duration-300" style="width: 10%"></div>
        </div>

        <div class="mb-8">
          <h2 id="question-title" class="font-display text-xl sm:text-2xl font-bold text-white leading-snug"></h2>
        </div>

        <div id="options-container" class="space-y-3"></div>

        <div class="flex items-center justify-between mt-8 pt-6 border-t border-white/10">
          <button id="prev-btn" onclick="prevQuestion()" class="px-5 py-2.5 rounded-xl border border-white/10 text-slate-300 hover:bg-white/5 disabled:opacity-30 disabled:pointer-events-none text-sm font-medium transition">
            ← Назад
          </button>

          <button id="next-btn" onclick="nextQuestion()" disabled class="px-6 py-3 rounded-xl bg-lime-400 hover:bg-lime-300 disabled:opacity-40 disabled:pointer-events-none text-obsidian font-display font-bold text-sm transition">
            Далее →
          </button>
        </div>
      </div>
    </section>

    <!-- 3. ЭКРАН РЕЗУЛЬТАТОВ И СЕРТИФИКАТА -->
    <section id="section-result" class="hidden space-y-8">
      <div class="glass-card rounded-3xl p-6 sm:p-10 text-center max-w-3xl mx-auto">
        <div id="result-badge-top" class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-lime-400/15 border border-lime-400/30 text-lime-300 text-xs font-mono mb-4">
          ТЕСТИРОВАНИЕ ЗАВЕРШЕНО
        </div>

        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white mb-2">
          Отличный результат, <span id="result-greeting-name" class="text-lime-400"></span>!
        </h2>
        <p class="text-slate-400 text-sm sm:text-base mb-6">
          Вы ответили правильно на <strong id="result-score-text" class="text-white"></strong> вопросов за <strong id="result-time-text" class="text-white"></strong>.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4">
          <button id="download-pdf-btn" onclick="downloadCertificatePDF()" class="px-7 py-3.5 rounded-2xl bg-lime-400 hover:bg-lime-300 text-obsidian font-display font-bold text-base transition neon-glow flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            <span>Скачать сертификат (PDF)</span>
          </button>

          <button onclick="showSection('home')" class="px-6 py-3.5 rounded-2xl border border-white/15 hover:bg-white/5 text-slate-200 font-medium text-sm transition">
            На главную к таблице
          </button>
        </div>
      </div>

      <div class="cert-scale-wrapper flex justify-center">
        <div id="certificate-capture" class="rounded-2xl shadow-2xl select-none"></div>
      </div>
    </section>

  </main>

  <footer class="border-t border-white/10 py-6 text-center text-xs font-mono text-slate-500 relative z-10">
    NEURO.PULSE • Образовательная платформа тестирования по искусственному интеллекту
  </footer>

  <!-- МОДАЛЬНОЕ ОКНО: ВВОД ФИО + ПАСХАЛКА ДЛЯ УЧИТЕЛЯ ЕРКЕБУЛАНА -->
  <div id="auth-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-md">
    <div class="glass-card rounded-3xl max-w-md w-full p-7 sm:p-8 relative border border-white/15">
      <button onclick="closeAuthModal()" class="absolute top-5 right-5 text-slate-400 hover:text-white transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

      <!-- Шаг 1: Ввод ФИО -->
      <div id="modal-step-name">
        <div class="w-11 h-11 rounded-2xl bg-lime-400/15 border border-lime-400/30 flex items-center justify-center text-lime-400 mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
        </div>
        <h3 class="font-display text-2xl font-bold text-white">Регистрация участника</h3>
        <p class="text-sm text-slate-400 mt-1 mb-6">
          Введите ваше ФИО — оно будет указано в таблице результатов и в именном PDF-сертификате.
        </p>

        <form onsubmit="handleNameSubmit(event)" class="space-y-4">
          <div>
            <label class="block text-xs font-mono uppercase text-slate-400 mb-2">Фамилия Имя Отчество</label>
            <input
              id="input-fullname"
              type="text"
              required
              placeholder="Например: Иванов Иван Иванович"
              class="w-full px-4 py-3.5 rounded-xl bg-white/5 border border-white/15 text-white placeholder-slate-500 focus:outline-none focus:border-lime-400 transition"
            />
          </div>
          <button type="submit" class="w-full py-3.5 rounded-xl bg-lime-400 hover:bg-lime-300 text-obsidian font-display font-bold text-base transition">
            Продолжить
          </button>
        </form>
      </div>

      <!-- Шаг 2: Вопрос 1 для Еркебулана ("Вы учитель?") -->
      <div id="modal-step-teacher-q1" class="hidden text-center py-2">
        <div class="w-14 h-14 rounded-2xl bg-amber-400/20 border border-amber-400/40 flex items-center justify-center text-amber-300 mx-auto mb-4 text-2xl">
          🎓
        </div>
        <div class="text-xs font-mono text-amber-400 uppercase tracking-wider mb-1">Система распознала имя</div>
        <h3 class="font-display text-2xl font-bold text-white mb-2">Вы учитель?</h3>
        <p class="text-sm text-slate-400 mb-6">
          Приветствуем, <span id="teacher-detected-name" class="text-white font-semibold"></span>! Подтвердите ваш статус.
        </p>
        <div class="grid grid-cols-2 gap-3">
          <button onclick="answerTeacherQ1(true)" class="py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-obsidian font-display font-bold transition">
            Да
          </button>
          <button onclick="answerTeacherQ1(false)" class="py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-medium transition">
            Нет
          </button>
        </div>
      </div>

      <!-- Шаг 3: Вопрос 2 для Еркебулана ("Хотите пройти тест?") -->
      <div id="modal-step-teacher-q2" class="hidden text-center py-2">
        <div class="w-14 h-14 rounded-2xl bg-lime-400/20 border border-lime-400/40 flex items-center justify-center text-lime-300 mx-auto mb-4 text-2xl">
          ⚡
        </div>
        <div class="text-xs font-mono text-amber-400 uppercase tracking-wider mb-1">VIP-доступ активирован</div>
        <h3 class="font-display text-2xl font-bold text-white mb-2">Хотите пройти тест?</h3>
        <p class="text-sm text-slate-400 mb-6">
          После прохождения теста вам будет выдан эксклюзивный сертификат <strong class="text-amber-300">«Самый крутой учитель»</strong>!
        </p>
        <div class="grid grid-cols-2 gap-3">
          <button onclick="answerTeacherQ2(true)" class="py-3 rounded-xl bg-lime-400 hover:bg-lime-300 text-obsidian font-display font-bold transition">
            Да, поехали!
          </button>
          <button onclick="answerTeacherQ2(false)" class="py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-medium transition">
            Позже
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Начальные данные из Laravel БД
    let participantsList = @json($participants);
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const QUIZ_QUESTIONS = [
      {
        question: "Как расшифровывается ИИ (или AI)?",
        options: [
          "Интерактивный интернет",
          "Информационный интерфейс",
          "Искусственный интеллект",
          "Инженерный инструмент"
        ],
        correct: 2 // C
      },
      {
        question: "Какая из этих программ является популярным чат-ботом с искусственным интеллектом?",
        options: [
          "ChatGPT",
          "Adobe Photoshop",
          "Microsoft Excel",
          "WinRAR"
        ],
        correct: 0 // A
      },
      {
        question: "Что такое «промпт» (prompt) при общении с нейросетью?",
        options: [
          "Ошибка в работе компьютера",
          "Вирусная программа",
          "Название видеокарты",
          "Текстовый запрос или команда, которую человек пишет нейросети"
        ],
        correct: 3 // D
      },
      {
        question: "Как называется ситуация, когда нейросеть придумывает несуществующие факты и выдаёт их за правду?",
        options: [
          "Зависание",
          "Галлюцинация",
          "Перезагрузка",
          "Копирование"
        ],
        correct: 1 // B
      },
      {
        question: "Что умеют делать нейросети вроде Midjourney или DALL-E?",
        options: [
          "Чинить сломанный экран телефона",
          "Ускорять скорость Wi-Fi",
          "Создавать картинки и арты по текстовому описанию",
          "Заряжать батарею ноутбука"
        ],
        correct: 2 // C
      },
      {
        question: "Что такое дипфейк (Deepfake)?",
        options: [
          "Поддельное фото, видео или голос, созданные с помощью нейросети",
          "Очень глубокий сон",
          "Новый вид компьютерной мыши",
          "Секретный пароль от почты"
        ],
        correct: 0 // A
      },
      {
        question: "Кто предложил знаменитый тест для проверки, умеет ли машина мыслить как человек?",
        options: [
          "Илон Маск",
          "Билл Гейтс",
          "Стив Джобс",
          "Алан Тьюринг"
        ],
        correct: 3 // D
      },
      {
        question: "Где в повседневной жизни мы чаще всего сталкиваемся с алгоритмами ИИ?",
        options: [
          "В обычной шариковой ручке",
          "В механическом замке двери",
          "В рекомендациях видео (TikTok, YouTube) и голосовых помощниках (Алиса, Siri)",
          "В бумажной книге"
        ],
        correct: 2 // C
      },
      {
        question: "Может ли современный искусственный интеллект испытывать настоящие человеческие эмоции (любовь, обиду, страх)?",
        options: [
          "Да, он плачет, если ему нагрубить",
          "Нет, он только имитирует стиль общения на основе данных",
          "Да, но только по выходным",
          "Только если подключить к нему наушники"
        ],
        correct: 1 // B
      },
      {
        question: "Какое главное правило безопасности нужно соблюдать при работе с онлайн-нейросетями?",
        options: [
          "Писать им только заглавными буквами",
          "Всегда выключать звук на компьютере",
          "Использовать их только ночью",
          "Не отправлять в чат свои пароли, номера карт и личные документы"
        ],
        correct: 3 // D
      }
    ];

    let currentUser = { fullName: '', isVipTeacher: false };
    let currentQuestionIndex = 0;
    let userAnswers = new Array(QUIZ_QUESTIONS.length).fill(null);
    let timerInterval = null;
    let secondsElapsed = 0;

    function isErkebulanName(fullName) {
      const normalized = fullName.toLowerCase().trim();
      const patterns = [
        'еркебулан', 'еркебұлан', 'еркеболан', 'еркебүлан', 'еркибулан',
        'erkebulan', 'yerkebulan', 'erkebolan', 'yerkebolan'
      ];
      return patterns.some(variant => normalized.includes(variant));
    }

    function showSection(sectionName) {
      document.getElementById('section-home').classList.add('hidden');
      document.getElementById('section-quiz').classList.add('hidden');
      document.getElementById('section-result').classList.add('hidden');

      document.getElementById(`section-${sectionName}`).classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      if (sectionName === 'home') {
        renderLeaderboard();
      }
    }

    function scrollToLeaderboard() {
      showSection('home');
      setTimeout(() => {
        document.getElementById('leaderboard-block').scrollIntoView({ behavior: 'smooth' });
      }, 100);
    }

    function openAuthModal() {
      document.getElementById('auth-modal').classList.remove('hidden');
      document.getElementById('modal-step-name').classList.remove('hidden');
      document.getElementById('modal-step-teacher-q1').classList.add('hidden');
      document.getElementById('modal-step-teacher-q2').classList.add('hidden');
      document.getElementById('input-fullname').value = '';
      setTimeout(() => document.getElementById('input-fullname').focus(), 100);
    }

    function closeAuthModal() {
      document.getElementById('auth-modal').classList.add('hidden');
    }

    function handleNameSubmit(e) {
      e.preventDefault();
      const rawName = document.getElementById('input-fullname').value.trim();
      if (!rawName) return;

      currentUser.fullName = rawName;
      currentUser.isVipTeacher = false;

      if (isErkebulanName(rawName)) {
        document.getElementById('teacher-detected-name').textContent = rawName;
        document.getElementById('modal-step-name').classList.add('hidden');
        document.getElementById('modal-step-teacher-q1').classList.remove('hidden');
      } else {
        closeAuthModal();
        startQuiz();
      }
    }

    function answerTeacherQ1(isTeacher) {
      if (isTeacher) {
        currentUser.isVipTeacher = true;
        document.getElementById('modal-step-teacher-q1').classList.add('hidden');
        document.getElementById('modal-step-teacher-q2').classList.remove('hidden');
      } else {
        currentUser.isVipTeacher = false;
        closeAuthModal();
        startQuiz();
      }
    }

    function answerTeacherQ2(wantsTest) {
      closeAuthModal();
      if (wantsTest) {
        startQuiz();
      }
    }

    function startQuiz() {
      currentQuestionIndex = 0;
      userAnswers = new Array(QUIZ_QUESTIONS.length).fill(null);
      secondsElapsed = 0;

      document.getElementById('quiz-user-name').textContent = currentUser.fullName;
      const vipBadge = document.getElementById('quiz-vip-badge');
      if (currentUser.isVipTeacher) {
        vipBadge.classList.remove('hidden');
      } else {
        vipBadge.classList.add('hidden');
      }

      showSection('quiz');
      renderQuestion();
      startTimer();
    }

    function startTimer() {
      clearInterval(timerInterval);
      updateTimerDisplay();
      timerInterval = setInterval(() => {
        secondsElapsed++;
        updateTimerDisplay();
      }, 1000);
    }

    function formatTime(totalSec) {
      const mins = String(Math.floor(totalSec / 60)).padStart(2, '0');
      const secs = String(totalSec % 60).padStart(2, '0');
      return `${mins}:${secs}`;
    }

    function updateTimerDisplay() {
      document.getElementById('quiz-timer').textContent = formatTime(secondsElapsed);
    }

    function renderQuestion() {
      const q = QUIZ_QUESTIONS[currentQuestionIndex];
      const total = QUIZ_QUESTIONS.length;

      document.getElementById('quiz-progress-text').textContent = `Вопрос ${currentQuestionIndex + 1} из ${total}`;
      document.getElementById('quiz-progress-bar').style.width = `${((currentQuestionIndex + 1) / total) * 100}%`;
      document.getElementById('question-title').textContent = `${currentQuestionIndex + 1}. ${q.question}`;

      const optionsContainer = document.getElementById('options-container');
      optionsContainer.innerHTML = '';

      const letters = ['A', 'B', 'C', 'D'];

      q.options.forEach((optText, idx) => {
        const isSelected = userAnswers[currentQuestionIndex] === idx;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.onclick = () => selectOption(idx);

        btn.className = `w-full text-left p-4 sm:p-5 rounded-2xl border transition flex items-center gap-4 ${
          isSelected
            ? 'bg-lime-400/15 border-lime-400 text-white shadow-lg'
            : 'bg-white/[0.03] border-white/10 text-slate-300 hover:bg-white/[0.07] hover:border-white/25'
        }`;

        btn.innerHTML = `
          <span class="w-8 h-8 rounded-xl font-mono text-sm font-bold flex items-center justify-center flex-shrink-0 ${
            isSelected ? 'bg-lime-400 text-obsidian' : 'bg-white/10 text-slate-300'
          }">
            ${letters[idx]}
          </span>
          <span class="text-sm sm:text-base font-medium leading-snug">${optText}</span>
        `;

        optionsContainer.appendChild(btn);
      });

      document.getElementById('prev-btn').disabled = currentQuestionIndex === 0;
      const nextBtn = document.getElementById('next-btn');
      nextBtn.disabled = userAnswers[currentQuestionIndex] === null;
      nextBtn.textContent = currentQuestionIndex === total - 1 ? 'Завершить тест ✓' : 'Далее →';
    }

    function selectOption(optionIdx) {
      userAnswers[currentQuestionIndex] = optionIdx;
      renderQuestion();
    }

    function prevQuestion() {
      if (currentQuestionIndex > 0) {
        currentQuestionIndex--;
        renderQuestion();
      }
    }

    function nextQuestion() {
      if (userAnswers[currentQuestionIndex] === null) return;

      if (currentQuestionIndex < QUIZ_QUESTIONS.length - 1) {
        currentQuestionIndex++;
        renderQuestion();
      } else {
        finishQuiz();
      }
    }

    async function finishQuiz() {
      clearInterval(timerInterval);

      let score = 0;
      QUIZ_QUESTIONS.forEach((q, idx) => {
        if (userAnswers[idx] === q.correct) {
          score++;
        }
      });

      const timeFormatted = formatTime(secondsElapsed);

      // Отправляем результат на сервер Laravel в БД
      try {
        const res = await fetch('/api/participants', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          },
          body: JSON.stringify({
            full_name: currentUser.fullName,
            is_vip_teacher: currentUser.isVipTeacher,
            score: score,
            total: QUIZ_QUESTIONS.length,
            time_spent: timeFormatted
          })
        });

        if (res.ok) {
          const data = await res.json();
          participantsList = data.all;
        }
      } catch (err) {
        console.error('Ошибка сохранения в БД:', err);
      }

      document.getElementById('result-greeting-name').textContent = currentUser.fullName;
      document.getElementById('result-score-text').textContent = `${score} из ${QUIZ_QUESTIONS.length}`;
      document.getElementById('result-time-text').textContent = timeFormatted;

      const topBadge = document.getElementById('result-badge-top');
      if (currentUser.isVipTeacher) {
        topBadge.className = 'inline-flex items-center gap-2 px-4 py-1 rounded-full bg-amber-400/20 border border-amber-400/40 text-amber-300 text-xs font-mono mb-4';
        topBadge.textContent = '★ СПЕЦИАЛЬНЫЙ СЕРТИФИКАТ ПРЕПОДАВАТЕЛЯ ★';
      } else {
        topBadge.className = 'inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-lime-400/15 border border-lime-400/30 text-lime-300 text-xs font-mono mb-4';
        topBadge.textContent = 'ТЕСТИРОВАНИЕ ЗАВЕРШЕНО';
      }

      renderCertificate(score, QUIZ_QUESTIONS.length);
      showSection('result');
    }

    async function clearParticipants() {
      if (!confirm('Очистить базу всех прошедших тест?')) return;

      try {
        const res = await fetch('/api/participants', {
          method: 'DELETE',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          }
        });
        if (res.ok) {
          participantsList = [];
          renderLeaderboard();
        }
      } catch (err) {
        console.error('Ошибка очистки БД:', err);
      }
    }

    function renderLeaderboard() {
      const countEl = document.getElementById('participants-count');
      const emptyEl = document.getElementById('empty-leaderboard');
      const tableWrap = document.getElementById('leaderboard-table-wrap');
      const tbody = document.getElementById('leaderboard-tbody');
      const clearBtn = document.getElementById('clear-history-btn');

      countEl.textContent = participantsList.length;

      if (participantsList.length === 0) {
        emptyEl.classList.remove('hidden');
        tableWrap.classList.add('hidden');
        clearBtn.classList.add('hidden');
        return;
      }

      emptyEl.classList.add('hidden');
      tableWrap.classList.remove('hidden');
      clearBtn.classList.remove('hidden');

      tbody.innerHTML = participantsList.map((item, idx) => {
        const statusBadge = item.is_vip_teacher
          ? `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs font-mono">★ Самый крутой учитель</span>`
          : `<span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 text-slate-300 text-xs font-mono">Участник</span>`;

        return `
          <tr class="hover:bg-white/[0.02] transition">
            <td class="py-4 px-4 font-mono text-slate-500">${idx + 1}</td>
            <td class="py-4 px-4 font-semibold text-white">${escapeHtml(item.full_name)}</td>
            <td class="py-4 px-4">${statusBadge}</td>
            <td class="py-4 px-4 font-mono">
              <span class="text-lime-400 font-bold">${item.score}</span>
              <span class="text-slate-500">/ ${item.total}</span>
            </td>
            <td class="py-4 px-4 font-mono text-slate-400">${item.time_spent}</td>
          </tr>
        `;
      }).join('');
    }

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    function renderCertificate(score, total) {
      const certEl = document.getElementById('certificate-capture');
      const today = new Date().toLocaleDateString('ru-RU');
      const certId = 'NP-' + Math.floor(100000 + Math.random() * 900000);

      if (currentUser.isVipTeacher) {
        certEl.innerHTML = `
          <div style="width:100%; height:100%; background: radial-gradient(circle at top right, #2b210a 0%, #0d0f17 55%, #08090e 100%); border: 3px solid #FBBF24; padding: 36px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between; position: relative; font-family: 'Plus Jakarta Sans', sans-serif;">
            <div style="position:absolute; inset:14px; border:1px solid rgba(251, 191, 36, 0.35); pointer-events:none;"></div>

            <div style="display:flex; justify-content:space-between; align-items:center; z-index:2;">
              <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:42px; height:42px; border-radius:12px; background:linear-gradient(135deg, #FBBF24, #D97706); color:#090A0F; font-family:'Space Grotesk', sans-serif; font-weight:700; font-size:22px; display:flex; align-items:center; justify-content:center;">N</div>
                <div>
                  <div style="font-family:'Space Grotesk', sans-serif; font-weight:700; font-size:20px; color:#FFFFFF; letter-spacing:0.5px;">NEURO<span style="color:#FBBF24;">.PULSE</span></div>
                  <div style="font-family:'JetBrains Mono', monospace; font-size:11px; color:#FCD34D; letter-spacing:1.5px;">VIP EDITION • AI &amp; TECH</div>
                </div>
              </div>
              <div style="padding:6px 14px; border-radius:999px; background:rgba(251,191,36,0.15); border:1px solid rgba(251,191,36,0.5); color:#FCD34D; font-family:'JetBrains Mono', monospace; font-size:12px; font-weight:700;">
                ★ ОСОБЫЙ СТАТУС ★
              </div>
            </div>

            <div style="text-align:center; z-index:2; margin: 10px 0;">
              <div style="font-family:'JetBrains Mono', monospace; font-size:13px; letter-spacing:4px; color:#FBBF24; text-transform:uppercase; margin-bottom:10px;">
                ПОЧЁТНЫЙ СЕРТИФИКАТ
              </div>
              <div style="font-family:'Space Grotesk', sans-serif; font-size:44px; font-weight:700; color:#FBBF24; letter-spacing:1px; line-height:1.1; text-shadow: 0 4px 24px rgba(251,191,36,0.35);">
                САМЫЙ КРУТОЙ УЧИТЕЛЬ
              </div>

              <div style="margin: 24px auto 10px; font-size:14px; color:#94A3B8;">
                Настоящим сертификатом награждается
              </div>

              <div style="font-family:'Space Grotesk', sans-serif; font-size:34px; font-weight:700; color:#FFFFFF; padding: 8px 28px; border-bottom: 2px solid rgba(251,191,36,0.55); display:inline-block; max-width: 780px;">
                ${escapeHtml(currentUser.fullName)}
              </div>

              <p style="font-size:15px; color:#CBD5E1; max-width:650px; margin: 18px auto 0; line-height:1.5;">
                За блестящее прохождение интеллектуального тестирования по искусственному интеллекту, высокий профессионализм и вдохновение студентов!
              </p>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:flex-end; z-index:2; padding-top:12px; border-top:1px solid rgba(255,255,255,0.1);">
              <div style="font-family:'JetBrains Mono', monospace; font-size:12px; color:#94A3B8;">
                <div>Результат: <strong style="color:#FBBF24;">${score} из ${total} баллов</strong></div>
                <div style="margin-top:4px;">Дата выдачи: ${today} • ID: ${certId}</div>
              </div>

              <div style="width:84px; height:84px; border-radius:50%; border:2px dashed #FBBF24; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#FBBF24; font-family:'JetBrains Mono', monospace; text-align:center; transform: rotate(-8deg); background:rgba(251,191,36,0.08);">
                <span style="font-size:9px; letter-spacing:1px;">VERIFIED</span>
                <span style="font-size:13px; font-weight:700; margin:2px 0;">TOP TEACHER</span>
                <span style="font-size:9px;">NEURO.PULSE</span>
              </div>
            </div>
          </div>
        `;
      } else {
        certEl.innerHTML = `
          <div style="width:100%; height:100%; background: radial-gradient(circle at top left, #151b2e 0%, #0b0d14 60%, #090A0F 100%); border: 3px solid #A3E635; padding: 36px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between; position: relative; font-family: 'Plus Jakarta Sans', sans-serif;">
            <div style="position:absolute; inset:14px; border:1px solid rgba(163, 230, 53, 0.25); pointer-events:none;"></div>

            <div style="display:flex; justify-content:space-between; align-items:center; z-index:2;">
              <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:42px; height:42px; border-radius:12px; background:linear-gradient(135deg, #A3E635, #6366F1); color:#090A0F; font-family:'Space Grotesk', sans-serif; font-weight:700; font-size:22px; display:flex; align-items:center; justify-content:center;">N</div>
                <div>
                  <div style="font-family:'Space Grotesk', sans-serif; font-weight:700; font-size:20px; color:#FFFFFF; letter-spacing:0.5px;">NEURO<span style="color:#A3E635;">.PULSE</span></div>
                  <div style="font-family:'JetBrains Mono', monospace; font-size:11px; color:#94A3B8; letter-spacing:1.2px;">DIGITAL EDUCATION PLATFORM</div>
                </div>
              </div>
              <div style="padding:6px 14px; border-radius:999px; background:rgba(163,230,53,0.12); border:1px solid rgba(163,230,53,0.4); color:#A3E635; font-family:'JetBrains Mono', monospace; font-size:12px;">
                AI &amp; NEURAL NETWORKS
              </div>
            </div>

            <div style="text-align:center; z-index:2; margin: 10px 0;">
              <div style="font-family:'Space Grotesk', sans-serif; font-size:36px; font-weight:700; color:#FFFFFF; letter-spacing:1.5px; text-transform:uppercase;">
                СЕРТИФИКАТ ЗА ПРОХОЖДЕНИЕ ТЕСТА
              </div>

              <div style="margin: 24px auto 10px; font-size:14px; color:#94A3B8;">
                Настоящим подтверждается, что
              </div>

              <div style="font-family:'Space Grotesk', sans-serif; font-size:34px; font-weight:700; color:#A3E635; padding: 8px 28px; border-bottom: 2px solid rgba(163,230,53,0.45); display:inline-block; max-width: 780px;">
                ${escapeHtml(currentUser.fullName)}
              </div>

              <p style="font-size:15px; color:#CBD5E1; max-width:640px; margin: 18px auto 0; line-height:1.5;">
                успешно прошёл(а) образовательное онлайн-тестирование по теме «Основы искусственного интеллекта и нейронных сетей».
              </p>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:flex-end; z-index:2; padding-top:12px; border-top:1px solid rgba(255,255,255,0.1);">
              <div style="font-family:'JetBrains Mono', monospace; font-size:12px; color:#94A3B8;">
                <div>Результат тестирования: <strong style="color:#A3E635;">${score} из ${total} правильных ответов</strong></div>
                <div style="margin-top:4px;">Дата выдачи: ${today} • ID: ${certId}</div>
              </div>

              <div style="width:82px; height:82px; border-radius:50%; border:2px dashed #A3E635; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#A3E635; font-family:'JetBrains Mono', monospace; text-align:center; transform: rotate(-6deg); background:rgba(163,230,53,0.06);">
                <span style="font-size:9px;">PASSED</span>
                <span style="font-size:13px; font-weight:700; margin:2px 0;">CERTIFIED</span>
                <span style="font-size:9px;">NEURO.PULSE</span>
              </div>
            </div>
          </div>
        `;
      }
    }

    async function downloadCertificatePDF() {
      const btn = document.getElementById('download-pdf-btn');
      const originalHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = `<span>Формирование PDF...</span>`;

      try {
        const element = document.getElementById('certificate-capture');
        const canvas = await html2canvas(element, {
          scale: 2,
          useCORS: true,
          backgroundColor: '#090A0F'
        });

        const imgData = canvas.toDataURL('image/png');
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
          orientation: 'landscape',
          unit: 'mm',
          format: 'a4'
        });

        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = pdf.internal.pageSize.getHeight();
        pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);

        const safeFileName = currentUser.fullName.replace(/[^a-zA-Zа-яА-ЯёЁқҚғҒңҢүҮұҰһҺәӘөӨіІ0-9_\- ]/g, '').trim() || 'certificate';
        pdf.save(`Сертификат_${safeFileName}.pdf`);
      } catch (err) {
        alert('Не удалось создать PDF. Попробуйте обновить страницу.');
        console.error(err);
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
      }
    }

    renderLeaderboard();
  </script>
</body>
</html>