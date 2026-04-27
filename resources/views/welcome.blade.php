@php
    $appName = config('app.name', 'BlueGuardian');
    $apkRelativePath = 'downloads/app-release.apk';
    $apkUrl = asset($apkRelativePath);

    $highlights = [
        [
            'title' => 'Comunidades com propósito',
            'description' => 'Espaços para trocar experiências, compartilhar atualizações e manter a rede de apoio sempre ativa.',
        ],
        [
            'title' => 'Profissionais e clínicas por perto',
            'description' => 'Encontre profissionais de saúde e clínicas próximas para tomar decisões com mais segurança e rapidez.',
        ],
        [
            'title' => 'Conexões mais humanas',
            'description' => 'Mensagens privadas, convites e relacionamento entre responsáveis em um único lugar.',
        ],
        [
            'title' => 'Conteúdo sobre TEA',
            'description' => 'Acesse materiais introdutórios e educativos para aprender mais sobre o transtorno do espectro autista.',
        ],
    ];

    $features = [
        [
            'eyebrow' => 'Comunidades e posts',
            'title' => 'Transforme informações soltas em troca contínua.',
            'description' => 'O app organiza grupos temáticos, posts e participação de membros para que dúvidas, aprendizados e atualizações circulem com contexto e acolhimento.',
            'items' => ['Criação de comunidades', 'Posts para atualizações importantes', 'Convites e gestão de membros'],
        ],
        [
            'eyebrow' => 'Conteúdo e descoberta',
            'title' => 'Descubra orientação sobre TEA e apoio prático em um só lugar.',
            'description' => 'Além do conteúdo introdutório sobre TEA, o usuário encontra profissionais e clínicas por proximidade para agir com mais clareza na rotina.',
            'items' => ['Conteúdos educativos sobre TEA', 'Busca por proximidade', 'Clínicas conectadas ao perfil profissional'],
        ],
        [
            'eyebrow' => 'Mensagens e relacionamento',
            'title' => 'Mantenha a conversa fluindo sem sair da plataforma.',
            'description' => 'Além de seguir outros responsáveis, o usuário consegue trocar mensagens privadas e fortalecer a própria rede de apoio.',
            'items' => ['Conversas privadas', 'Novas mensagens e não lidas', 'Relações entre usuários e comunidades'],
        ],
    ];

    $steps = [
        [
            'number' => '01',
            'title' => 'Descubra comunidades, conteúdos e profissionais',
            'description' => 'A jornada começa na busca: pessoas, grupos, conteúdos sobre TEA e especialistas aparecem no mesmo ecossistema.',
        ],
        [
            'number' => '02',
            'title' => 'Participe, converse e acompanhe a rotina',
            'description' => 'O usuário entra em comunidades, recebe convites, troca mensagens e compartilha atualizações que fazem sentido para a sua realidade.',
        ],
        [
            'number' => '03',
            'title' => 'Transforme conexão em cuidado prático',
            'description' => 'Da mensagem privada ao profissional mais próximo, o app aproxima apoio emocional, informação e ação concreta.',
        ],
    ];

    $audiences = [
        [
            'title' => 'Para responsáveis e famílias',
            'description' => 'Uma experiência pensada para reunir acolhimento, informação e apoio prático sem depender de vários canais desconectados.',
            'points' => ['Encontrar comunidades relevantes', 'Aprender mais sobre TEA', 'Descobrir profissionais próximos'],
        ],
        [
            'title' => 'Para profissionais de saúde',
            'description' => 'Um espaço onde presença digital, localização e vínculo com clínicas ajudam a reduzir a distância entre serviço e família.',
            'points' => ['Ganhar visibilidade local', 'Conectar perfil e clínica', 'Participar de uma rede com mais contexto'],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta
            name="description"
            content="{{ $appName }} conecta famílias, responsáveis, comunidades e profissionais de saúde em uma experiência mais humana, próxima e organizada para a jornada com o TEA."
        >
        <meta name="theme-color" content="#04111d">

        <title>{{ $appName }} | Apoio, comunidade e cuidado para a jornada com o TEA</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
            <style>
                @import url('https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&family=sora:400,500,600,700,800');

                :root {
                    color-scheme: dark;
                    --font-sans: 'Manrope', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji',
                        'Segoe UI Symbol', 'Noto Color Emoji';
                    --font-display: 'Sora', 'Manrope', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji',
                        'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
                    --brand-midnight: #06233b;
                    --brand-ocean: #054f84;
                    --brand-sky: #4fb3e8;
                    --brand-coral: #ff8641;
                    --landing-copy: #e6f0f8;
                    --landing-border: rgba(79, 179, 232, 0.18);
                }

                html {
                    scroll-behavior: smooth;
                }

                body {
                    min-height: 100vh;
                    background:
                        radial-gradient(circle at 12% 10%, rgba(79, 179, 232, 0.18), transparent 28%),
                        radial-gradient(circle at 88% 14%, rgba(255, 134, 65, 0.16), transparent 24%),
                        radial-gradient(circle at 58% 115%, rgba(11, 92, 150, 0.18), transparent 32%),
                        linear-gradient(180deg, #08233a 0%, #051523 48%, #04111d 100%);
                    color: var(--landing-copy);
                    font-family: var(--font-sans);
                }

                body::before {
                    content: '';
                    position: fixed;
                    inset: 0;
                    pointer-events: none;
                    background-image:
                        linear-gradient(rgba(148, 163, 184, 0.08) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(79, 179, 232, 0.08) 1px, transparent 1px);
                    background-size: 120px 120px;
                    mask-image: radial-gradient(circle at center, black 28%, transparent 75%);
                    opacity: 0.14;
                    z-index: -2;
                }

                body::after {
                    content: '';
                    position: fixed;
                    inset: 0;
                    pointer-events: none;
                    background: linear-gradient(180deg, rgba(4, 17, 29, 0) 0%, rgba(4, 17, 29, 0.28) 45%, rgba(4, 17, 29, 0.82) 100%);
                    z-index: -1;
                }

                ::selection {
                    background: rgba(255, 134, 65, 0.3);
                    color: white;
                }

                .font-display {
                    font-family: var(--font-display);
                }

                .text-balance {
                    text-wrap: balance;
                }

                .text-pretty {
                    text-wrap: pretty;
                }

                .glass-panel {
                    background: linear-gradient(180deg, rgba(8, 35, 58, 0.9) 0%, rgba(6, 27, 46, 0.74) 100%);
                    border: 1px solid var(--landing-border);
                    box-shadow:
                        0 32px 90px rgba(2, 11, 20, 0.38),
                        inset 0 1px 0 rgba(255, 255, 255, 0.05);
                    backdrop-filter: blur(22px);
                }

                .feature-panel {
                    background: linear-gradient(180deg, rgba(8, 35, 58, 0.86) 0%, rgba(7, 24, 41, 0.7) 100%);
                    border: 1px solid rgba(79, 179, 232, 0.14);
                    box-shadow: 0 22px 60px rgba(2, 11, 20, 0.28);
                }

                .mesh-overlay {
                    background-image:
                        linear-gradient(rgba(79, 179, 232, 0.08) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(79, 179, 232, 0.08) 1px, transparent 1px);
                    background-size: 44px 44px;
                    mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.78), transparent 90%);
                }

                .radiant-border {
                    position: relative;
                }

                .radiant-border::before {
                    content: '';
                    position: absolute;
                    inset: -1px;
                    border-radius: inherit;
                    background: linear-gradient(135deg, rgba(79, 179, 232, 0.34), rgba(255, 134, 65, 0.26), rgba(5, 79, 132, 0.16));
                    opacity: 0.7;
                    z-index: -1;
                }

                .shine {
                    position: relative;
                    overflow: hidden;
                }

                .shine::after {
                    content: '';
                    position: absolute;
                    inset: -40% auto -40% -120%;
                    width: 42%;
                    transform: rotate(18deg);
                    background: linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.15) 48%, transparent 100%);
                    animation: shine 9s ease-in-out infinite;
                }

                .floating {
                    animation: float 12s ease-in-out infinite;
                }

                .floating-delay {
                    animation: float 15s ease-in-out infinite -5s;
                }

                .pulse-rise {
                    animation: pulse-rise 6s ease-in-out infinite;
                }

                .site-header {
                    position: fixed;
                    inset-inline: 0;
                    top: 0;
                    z-index: 40;
                    padding: 1rem 1rem 0;
                    animation: header-enter 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
                    transition:
                        padding 0.28s ease,
                        transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
                }

                .site-header__shell {
                    background: rgba(6, 35, 59, 0.28);
                    border: 1px solid rgba(79, 179, 232, 0.1);
                    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
                    backdrop-filter: blur(6px);
                    transition:
                        background 0.35s ease,
                        border-color 0.35s ease,
                        box-shadow 0.35s ease,
                        transform 0.35s ease,
                        padding 0.35s ease,
                        backdrop-filter 0.35s ease;
                }

                .site-header.is-scrolled {
                    padding-top: 0.75rem;
                }

                .site-header.is-scrolled .site-header__shell {
                    background: rgba(6, 35, 59, 0.8);
                    border-color: rgba(79, 179, 232, 0.24);
                    box-shadow:
                        0 18px 56px rgba(2, 11, 20, 0.34),
                        inset 0 1px 0 rgba(255, 255, 255, 0.06);
                    backdrop-filter: blur(22px);
                    transform: scale(0.985);
                }

                .download-button {
                    position: relative;
                    overflow: hidden;
                    box-shadow:
                        0 18px 42px rgba(255, 134, 65, 0.22),
                        inset 0 1px 0 rgba(255, 255, 255, 0.08);
                }

                .download-button::after {
                    content: '';
                    position: absolute;
                    inset: -35% auto -35% -120%;
                    width: 42%;
                    transform: rotate(18deg);
                    background: linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.3) 48%, transparent 100%);
                    transition: left 0.7s ease;
                }

                .download-button:hover::after {
                    left: 140%;
                }

                @keyframes float {
                    0%,
                    100% {
                        transform: translateY(0);
                    }

                    50% {
                        transform: translateY(-16px);
                    }
                }

                @keyframes pulse-rise {
                    0%,
                    100% {
                        opacity: 0.78;
                        transform: translateY(0) scale(1);
                    }

                    50% {
                        opacity: 1;
                        transform: translateY(-6px) scale(1.03);
                    }
                }

                @keyframes shine {
                    0% {
                        left: -120%;
                    }

                    30%,
                    100% {
                        left: 140%;
                    }
                }

                @keyframes header-enter {
                    0% {
                        opacity: 0;
                        transform: translateY(-18px);
                    }

                    100% {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            </style>
        @endif
    </head>
    <body>
        <div id="top" class="relative isolate overflow-x-hidden">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-[42rem]">
                <div class="absolute left-0 top-20 h-72 w-72 rounded-full bg-[#4FB3E8]/15 blur-3xl"></div>
                <div class="absolute right-10 top-16 h-80 w-80 rounded-full bg-[#FF8641]/16 blur-3xl"></div>
                <div class="mesh-overlay absolute inset-x-0 top-0 mx-auto h-full max-w-6xl opacity-70"></div>
            </div>

            <header class="site-header" data-site-header>
                <div class="site-header__shell mx-auto flex max-w-7xl items-center justify-between gap-4 rounded-[1.75rem] px-4 py-4 sm:px-6 lg:px-8">
                    <a href="#top" class="inline-flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-[1.35rem] bg-gradient-to-br from-[#4FB3E8] to-[#054F84] text-sm font-black tracking-[0.18em] text-white shadow-lg shadow-[#054F84]/35">
                            BG
                        </span>
                        <span>
                            <span class="font-display block text-lg font-semibold text-white">{{ $appName }}</span>
                            <span class="block text-xs uppercase tracking-[0.28em] text-slate-400">Rede de apoio digital</span>
                        </span>
                    </a>

                    <nav class="hidden items-center gap-8 text-sm text-slate-300 md:flex">
                        <a href="#sobre" class="transition hover:text-white">Sobre</a>
                        <a href="#recursos" class="transition hover:text-white">Recursos</a>
                        <a href="#como-funciona" class="transition hover:text-white">Como funciona</a>
                    </nav>

                    <div class="flex items-center gap-3">
                        <a
                            href="#recursos"
                            class="hidden items-center justify-center rounded-full border border-[#4FB3E8]/25 bg-white/5 px-5 py-2.5 text-sm font-semibold text-[#DDF5FF] transition hover:border-[#4FB3E8]/45 hover:bg-white/10 sm:inline-flex"
                        >
                            Explorar
                        </a>
                        <a
                            href="{{ $apkUrl }}"
                            download
                            class="download-button inline-flex items-center justify-center gap-2 rounded-full bg-[#FF8641] px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#ff9b65]"
                        >
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/18 text-xs font-black">↓</span>
                            Baixar APK
                        </a>
                    </div>
                </div>
            </header>

            <main class="relative z-10 pt-24 sm:pt-28">
                <section class="px-6 pb-24 pt-8 lg:px-8 lg:pb-32 lg:pt-10">
                    <div class="mx-auto grid max-w-7xl gap-14 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)] lg:items-center">
                        <div class="max-w-3xl">
                            <span class="inline-flex items-center gap-2 rounded-full border border-[#4FB3E8]/20 bg-[#054F84]/20 px-4 py-2 text-[0.68rem] font-semibold uppercase tracking-[0.34em] text-[#DDF5FF]">
                                Apoio, informação e proximidade
                            </span>

                            <h1 class="font-display text-balance mt-8 text-5xl font-semibold leading-[0.98] text-white sm:text-6xl lg:text-[5.15rem]">
                                A plataforma que apoia famílias na jornada com o TEA.
                            </h1>

                            <p class="text-pretty mt-7 max-w-2xl text-lg leading-8 text-slate-300 sm:text-xl">
                                O {{ $appName }} reúne comunidades, conteúdo introdutório sobre TEA, mensagens privadas e descoberta de profissionais por proximidade em uma experiência feita para acolher, orientar e conectar.
                            </p>

                            <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                                <a
                                    href="{{ $apkUrl }}"
                                    download
                                    class="download-button inline-flex items-center justify-center gap-3 rounded-full bg-[#FF8641] px-6 py-3.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#ff9b65]"
                                >
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/18 text-sm font-black">↓</span>
                                    Baixar APK
                                </a>
                                <a
                                    href="#recursos"
                                    class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:border-white/20 hover:bg-white/10"
                                >
                                    Explorar funcionalidades
                                </a>
                            </div>

                            <p class="mt-4 text-sm text-slate-400">
                                Instalação direta no Android por arquivo APK.
                            </p>

                            <div class="mt-10 flex flex-wrap gap-3 text-sm text-slate-300">
                                <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2">Comunidades e posts</span>
                                <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2">Conteúdo sobre TEA</span>
                                <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2">Mensagens privadas</span>
                                <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2">Profissionais por proximidade</span>
                            </div>
                        </div>

                        <div class="relative lg:pl-4">
                            <div class="floating absolute -left-4 top-8 hidden rounded-3xl border border-[#4FB3E8]/20 bg-slate-950/80 px-5 py-4 text-sm text-slate-200 shadow-2xl shadow-[#054F84]/30 lg:block">
                                Rede integrada
                                <span class="mt-1 block text-xs uppercase tracking-[0.28em] text-[#9fdcff]/75">comunidades + conteúdo + profissionais</span>
                            </div>

                            <div class="floating-delay absolute -bottom-6 right-2 hidden rounded-3xl border border-[#FF8641]/25 bg-slate-950/80 px-5 py-4 text-sm text-slate-200 shadow-2xl shadow-slate-950/40 lg:block">
                                Cuidado com contexto
                                <span class="mt-1 block text-xs uppercase tracking-[0.28em] text-[#ffb997]/75">apoio emocional e ação prática</span>
                            </div>

                            <div class="glass-panel radiant-border shine relative overflow-hidden rounded-[2rem] p-5 sm:p-6">
                                <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-[#FF8641]/10 to-transparent"></div>
                                <div class="relative flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.32em] text-[#DDF5FF]/70">Jornada com acolhimento</p>
                                        <h2 class="font-display mt-3 text-3xl font-semibold text-white">Uma rede viva para apoiar cada etapa da jornada.</h2>
                                    </div>
                                    <span class="pulse-rise inline-flex items-center gap-2 rounded-full border border-[#FF8641]/25 bg-[#FF8641]/12 px-3 py-1 text-xs font-medium text-[#FFE4D4]">
                                        <span class="h-2 w-2 rounded-full bg-[#FF8641]"></span>
                                        apoio ativo
                                    </span>
                                </div>

                                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                                    <article class="rounded-[1.6rem] border border-white/10 bg-white/5 p-5">
                                        <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Comunidades</p>
                                        <h3 class="mt-3 text-xl font-semibold text-white">Troca contínua com mais contexto</h3>
                                        <p class="mt-3 text-sm leading-7 text-slate-300">
                                            Grupos temáticos, posts e convites para que experiências, dúvidas e orientações circulem com acolhimento.
                                        </p>
                                        <div class="mt-5 flex flex-wrap gap-2 text-xs text-[#DDF5FF]">
                                            <span class="rounded-full bg-[#054F84]/25 px-3 py-1.5">Posts</span>
                                            <span class="rounded-full bg-[#054F84]/25 px-3 py-1.5">Membros</span>
                                            <span class="rounded-full bg-[#054F84]/25 px-3 py-1.5">Trocas</span>
                                        </div>
                                    </article>

                                    <article class="rounded-[1.6rem] border border-white/10 bg-white/5 p-5">
                                        <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Profissionais e clínicas</p>
                                        <h3 class="mt-3 text-xl font-semibold text-white">Descoberta local com menos atrito</h3>
                                        <p class="mt-3 text-sm leading-7 text-slate-300">
                                            Perfis profissionais conectados a clínicas e busca por proximidade para facilitar a decisão no momento de procurar atendimento.
                                        </p>
                                        <div class="mt-5 space-y-2 text-sm text-slate-200">
                                            <div class="flex items-center justify-between rounded-2xl bg-slate-900/70 px-3 py-2">
                                                <span>Busca por proximidade</span>
                                                <span class="text-[#7fd3ff]">ativa</span>
                                            </div>
                                            <div class="flex items-center justify-between rounded-2xl bg-slate-900/70 px-3 py-2">
                                                <span>Clínicas associadas</span>
                                                <span class="text-[#ffb997]">visíveis</span>
                                            </div>
                                        </div>
                                    </article>
                                </div>

                                <article class="mt-4 rounded-[1.8rem] border border-white/10 bg-slate-950/60 p-5">
                                    <div class="flex items-center justify-between gap-4">
                                        <div>
                                            <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Mensagens privadas</p>
                                            <h3 class="mt-2 text-lg font-semibold text-white">Conversas que aproximam apoio e ação</h3>
                                        </div>
                                        <span class="rounded-full bg-white/5 px-3 py-1 text-xs text-slate-300">tempo real</span>
                                    </div>

                                    <div class="mt-5 space-y-3">
                                        <div class="ml-auto max-w-[82%] rounded-[1.4rem] rounded-br-md bg-[#054F84]/30 px-4 py-3 text-sm leading-6 text-slate-100">
                                            Encontrei um conteúdo sobre sobrecarga sensorial e uma comunidade que pode ajudar. Quer que eu te envie?
                                        </div>
                                        <div class="max-w-[84%] rounded-[1.4rem] rounded-bl-md bg-white/6 px-4 py-3 text-sm leading-6 text-slate-200">
                                            Sim. E também vi uma clínica próxima. Assim fica mais fácil organizar os próximos passos.
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="sobre" class="px-6 pb-24 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        <div class="mb-10 max-w-3xl">
                            <p class="text-xs uppercase tracking-[0.32em] text-[#DDF5FF]/70">O que é o {{ $appName }}</p>
                            <h2 class="font-display text-balance mt-4 text-4xl font-semibold text-white sm:text-5xl">
                                Um ecossistema digital para apoiar famílias, responsáveis e profissionais na jornada do TEA.
                            </h2>
                            <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                                Em vez de espalhar a rotina entre grupos improvisados, contatos perdidos, conteúdos desconectados e buscas isoladas, o {{ $appName }} reúne comunidade, relacionamento, informação e descoberta local em uma experiência só.
                            </p>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                            @foreach ($highlights as $highlight)
                                <article class="feature-panel rounded-[1.75rem] p-6">
                                    <div class="mb-5 h-1.5 w-16 rounded-full bg-gradient-to-r from-[#054F84] via-[#4FB3E8] to-[#FF8641]"></div>
                                    <h3 class="text-xl font-semibold text-white">{{ $highlight['title'] }}</h3>
                                    <p class="mt-3 text-sm leading-7 text-slate-300">
                                        {{ $highlight['description'] }}
                                    </p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section id="recursos" class="px-6 pb-24 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        <div class="mb-12 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                            <div class="max-w-3xl">
                                <p class="text-xs uppercase tracking-[0.32em] text-[#DDF5FF]/70">O que o aplicativo faz</p>
                                <h2 class="font-display text-balance mt-4 text-4xl font-semibold text-white sm:text-5xl">
                                    Tudo o que o usuário precisa para se sentir acolhido, orientado e conectado.
                                </h2>
                            </div>
                            <p class="max-w-xl text-sm leading-7 text-slate-300 sm:text-base">
                                A proposta do produto fica clara desde o primeiro olhar: existe comunidade, comunicação, conteúdo sobre TEA e descoberta prática dentro da mesma jornada.
                            </p>
                        </div>

                        <div class="grid gap-6 lg:grid-cols-3">
                            @foreach ($features as $feature)
                                <article class="glass-panel rounded-[2rem] p-6 sm:p-7">
                                    <p class="text-xs uppercase tracking-[0.28em] text-slate-400">{{ $feature['eyebrow'] }}</p>
                                    <h3 class="font-display text-balance mt-4 text-2xl font-semibold text-white">{{ $feature['title'] }}</h3>
                                    <p class="mt-4 text-sm leading-7 text-slate-300">
                                        {{ $feature['description'] }}
                                    </p>

                                    <div class="mt-6 space-y-3">
                                        @foreach ($feature['items'] as $item)
                                            <div class="flex items-center gap-3 rounded-2xl border border-white/8 bg-white/5 px-4 py-3 text-sm text-slate-200">
                                                <span class="h-2.5 w-2.5 rounded-full bg-[#4FB3E8]"></span>
                                                <span>{{ $item }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section id="como-funciona" class="px-6 pb-24 lg:px-8">
                    <div class="mx-auto grid max-w-7xl gap-12 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
                        <div class="max-w-2xl">
                            <p class="text-xs uppercase tracking-[0.32em] text-[#DDF5FF]/70">Como funciona</p>
                            <h2 class="font-display text-balance mt-4 text-4xl font-semibold text-white sm:text-5xl">
                                Uma jornada simples para descobrir, se conectar e agir com mais segurança.
                            </h2>
                            <p class="mt-5 text-base leading-8 text-slate-300 sm:text-lg">
                                O usuário encontra pessoas, comunidades, conteúdos e profissionais relevantes, participa das conversas e transforma essa conexão em cuidado prático.
                            </p>

                            <div class="mt-8 grid gap-4">
                                @foreach ($audiences as $audience)
                                    <article class="feature-panel rounded-[1.75rem] p-5">
                                        <h3 class="text-xl font-semibold text-white">{{ $audience['title'] }}</h3>
                                        <p class="mt-3 text-sm leading-7 text-slate-300">
                                            {{ $audience['description'] }}
                                        </p>
                                        <div class="mt-5 flex flex-wrap gap-2 text-xs text-slate-200">
                                            @foreach ($audience['points'] as $point)
                                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5">{{ $point }}</span>
                                            @endforeach
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>

                        <div class="relative">
                            <div class="absolute left-[1.3rem] top-6 hidden h-[calc(100%-3rem)] w-px bg-gradient-to-b from-[#4FB3E8]/60 via-[#4FB3E8]/20 to-transparent md:block"></div>
                            <div class="space-y-5">
                                @foreach ($steps as $step)
                                    <article class="glass-panel rounded-[1.9rem] p-6 sm:p-7">
                                        <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#054F84]/30 text-sm font-bold tracking-[0.18em] text-[#DDF5FF]">
                                                {{ $step['number'] }}
                                            </div>
                                            <div>
                                                <h3 class="font-display text-2xl font-semibold text-white">{{ $step['title'] }}</h3>
                                                <p class="mt-3 text-sm leading-7 text-slate-300 sm:text-base">
                                                    {{ $step['description'] }}
                                                </p>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                <section id="cta" class="px-6 pb-24 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        <div class="glass-panel relative overflow-hidden rounded-[2.25rem] px-6 py-10 sm:px-10 sm:py-12">
                            <div class="absolute -right-10 top-0 h-44 w-44 rounded-full bg-[#4FB3E8]/10 blur-3xl"></div>
                            <div class="absolute bottom-0 left-0 h-40 w-40 rounded-full bg-[#FF8641]/10 blur-3xl"></div>

                            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                                <div class="max-w-3xl">
                                    <p class="text-xs uppercase tracking-[0.32em] text-[#DDF5FF]/70">Identidade alinhada ao mobile</p>
                                    <h2 class="font-display text-balance mt-4 text-4xl font-semibold text-white sm:text-5xl">
                                        Uma landing mais próxima da identidade real do aplicativo.
                                    </h2>
                                    <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                                        A mensagem agora conversa com a proposta do produto e com a linguagem visual do mobile, usando a base azul e laranja para reforçar comunidade, conteúdo sobre TEA, mensagens privadas e descoberta de profissionais.
                                    </p>
                                </div>

                                <div class="flex flex-col gap-4 sm:flex-row">
                                    <a
                                        href="{{ $apkUrl }}"
                                        download
                                        class="download-button inline-flex items-center justify-center gap-3 rounded-full bg-[#FF8641] px-6 py-3.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#ff9b65]"
                                    >
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/18 text-sm font-black">↓</span>
                                        Baixar APK
                                    </a>
                                    <a
                                        href="#top"
                                        class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:border-white/20 hover:bg-white/10"
                                    >
                                        Voltar ao topo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const header = document.querySelector('[data-site-header]');

                if (! header) {
                    return;
                }

                const syncHeaderState = () => {
                    header.classList.toggle('is-scrolled', window.scrollY > 24);
                };

                syncHeaderState();
                window.addEventListener('scroll', syncHeaderState, { passive: true });
            });
        </script>
    </body>
</html>
