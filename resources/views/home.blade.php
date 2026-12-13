@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
    {{-- Hero --}}
    <section class="relative grid items-center gap-12 py-10 md:grid-cols-[1.25fr_1fr] md:py-16">
        <div class="min-w-0">
            <p class="label-mono mb-8 flex w-fit items-center gap-2 rounded-full border border-neutral-200 bg-white px-3 py-1 !normal-case !tracking-normal">
                <span class="h-2 w-2 rounded-full bg-mint-500"></span> TRPL &middot; Universitas Gadjah Mada
            </p>
            <x-select-frame color="blue" class="mb-8 inline-block px-4 py-3 md:px-6">
                <h1 class="!mb-0 !text-[2.5rem] sm:!text-5xl lg:!text-7xl" aria-label="Halo, saya Achwan Hakim.">
                    Halo, saya <span class="whitespace-nowrap"><span class="text-select" data-type="Achwan Hakim"><i class="knob-start"></i><span class="typed">Achwan Hakim</span><i class="knob-end"></i></span>.</span>
                </h1>
            </x-select-frame>
            <p class="max-w-xl text-lg text-neutral-600">
                UI/UX designer dan full-stack web developer.
                Saya merancang di Figma, lalu membangunnya sendiri dengan Laravel.
            </p>
            <div class="mt-8 flex flex-wrap gap-2">
                <a href="{{ route('portfolio.index') }}" class="btn btn-primary">Lihat Project</a>
                <a href="{{ route('contact') }}" class="btn btn-secondary">Hubungi Saya</a>
            </div>
            <x-social-links class="mt-6" />
        </div>

        <div class="relative mx-auto mt-6 w-full max-w-[17rem] sm:max-w-sm md:mr-0 md:mt-0">
            <div class="tool-chip anim-float -left-20 top-10 rotate-[-6deg]" title="Figma"><x-tool-logo name="figma" class="h-7 w-7" /></div>
            <div class="tool-chip anim-float-slow -left-24 top-[32%] rotate-[5deg]" title="VS Code"><x-tool-logo name="vscode" class="h-7 w-7" /></div>
            <div class="tool-chip anim-float -left-20 top-[54%] rotate-[-4deg]" title="Antigravity"><x-tool-logo name="antigravity" class="h-7 w-7" /></div>
            <div class="tool-chip anim-float-slow -left-24 top-[76%] rotate-[4deg]" title="Android Studio"><x-tool-logo name="android-studio" class="h-8 w-8" /></div>
            <div class="cursor-tag anim-cursor-a -right-4 bottom-16">
                <svg width="14" height="14" viewBox="0 0 14 14" class="mt-[-6px] fill-mint-500"><path d="M0 0l14 5-6 2-2 6z"/></svg>
                <span class="bg-mint-500">UI/UX Designer</span>
            </div>
            <div class="cursor-tag anim-cursor-b -top-6 left-1/3">
                <svg width="14" height="14" viewBox="0 0 14 14" class="mt-[-6px] fill-brand-500"><path d="M0 0l14 5-6 2-2 6z"/></svg>
                <span class="bg-brand-500">Full-stack Developer</span>
            </div>

            @php $photos = ['achwan.jpg', 'achwan-3.jpg', 'achwan-2.jpg', 'achwan-4.jpg', 'achwan-5.jpg']; @endphp
            <div id="photo-stack" data-count="{{ count($photos) }}">
                <p class="mb-2 flex justify-between font-mono text-[11px] text-neutral-500">
                    <span>Frame / <span data-photo-name>{{ $photos[0] }}</span></span>
                    <span><span data-photo-index>01</span> / {{ str_pad(count($photos), 2, '0', STR_PAD_LEFT) }}</span>
                </p>
                @php $deckColors = ['mint', 'amber', 'blue', 'pink', 'sky']; @endphp
                <button type="button" data-photo-next class="relative block aspect-[4/5] w-full cursor-pointer" aria-label="Foto berikutnya">
                    @foreach ($photos as $photo)
                        <x-select-frame :color="$deckColors[$loop->index]" data-photo="{{ $photo }}"
                                        class="photo-card absolute inset-0 bg-white p-2 shadow-soft">
                            <img src="{{ asset('images/' . $photo) }}" alt="Foto Achwan Anwar Hakim" class="h-full w-full object-cover">
                        </x-select-frame>
                    @endforeach
                </button>
                <p class="mt-14 text-right text-sm italic text-neutral-500">Just being human and vibing in real life.</p>
            </div>
        </div>
    </section>

    {{-- Project unggulan --}}
    @php $frameColors = ['blue', 'mint', 'sky', 'amber', 'pink']; @endphp
    <h2 class="!mt-20">Project Unggulan</h2>
    <div class="mb-10 grid gap-x-10 gap-y-14 md:grid-cols-2">
        @forelse ($featured as $project)
            <a href="{{ route('portfolio.show', $project) }}" class="group block no-underline {{ $loop->first && $featured->count() % 2 ? 'md:col-span-2' : '' }}">
                <p class="mb-2 font-mono text-[11px] text-neutral-500 group-hover:text-brand-600">
                    Frame / {{ $project->title }}
                </p>
                <x-select-frame :color="$frameColors[$loop->index % count($frameColors)]" class="p-2">
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                             class="w-full object-cover {{ $loop->first && $featured->count() % 2 ? 'aspect-[4/3] md:aspect-[16/8]' : 'aspect-[4/3]' }}">
                    @endif
                </x-select-frame>
                <div class="mt-4 flex items-baseline justify-between gap-4">
                    <h3 class="text-xl font-semibold text-ink group-hover:text-brand-600">{{ $project->title }}</h3>
                    <span class="shrink-0 font-mono text-xs uppercase tracking-widest text-brand-600">{{ $project->category?->name ?? 'Tanpa kategori' }}</span>
                </div>
                <p class="mt-1 text-sm text-neutral-600">{{ $project->short_description ?? Str::limit($project->description, 90) }}</p>
            </a>
        @empty
            <p class="col-span-full">Belum ada project unggulan.</p>
        @endforelse
    </div>
    <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Semua project &rarr;</a>

    {{-- Skill --}}
    <h2 class="!mt-14">Skill</h2>
    <ul class="cell-grid md:grid-cols-2">
        @foreach ($skills as $skill)
            <li class="cell p-4">
                <div class="mb-2 flex justify-between text-sm">
                    <span class="font-medium">{{ $skill->name }}</span>
                    <span class="font-mono text-xs">{{ $skill->level }}%</span>
                </div>
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-neutral-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-sky2-500" style="width: {{ (int) $skill->level }}%"></div>
                </div>
            </li>
        @endforeach
        @if ($skills->count() % 2)
            <li class="cell hidden md:block"></li>
        @endif
    </ul>

    <script>
        // Animasi ketik nama saat halaman dibuka
        document.querySelectorAll('.text-select[data-type]').forEach((el) => {
            const target = el.querySelector('.typed');
            const text = el.dataset.type;
            if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            target.textContent = '';
            el.classList.add('is-typing');
            let i = 0;
            setTimeout(function tick() {
                target.textContent = text.slice(0, ++i);
                if (i < text.length) setTimeout(tick, 120);
                else el.classList.remove('is-typing');
            }, 500);
        });

        // Tumpukan foto hero: kartu teratas pindah ke belakang saat diklik atau di-scroll
        (() => {
            const stack = document.getElementById('photo-stack');
            if (!stack) return;
            const cards = [...stack.querySelectorAll('[data-photo]')];
            const n = cards.length;
            const pose = [
                'translate(0, 0) rotate(0deg)',
                'translate(-26px, 18px) rotate(-6deg)',
                'translate(22px, 26px) rotate(5deg)',
                'translate(-10px, 34px) rotate(-2deg)',
                'translate(14px, 40px) rotate(3deg)',
            ];
            let clicks = 0, shown = -1;

            const show = (i) => {
                if (i === shown) return;
                shown = i;
                cards.forEach((card, k) => {
                    const depth = (k - i + n) % n;
                    card.style.transform = pose[depth % pose.length];
                    card.style.zIndex = n - depth;
                    card.classList.toggle('is-top', depth === 0);
                });
                stack.querySelector('[data-photo-name]').textContent = cards[i].dataset.photo;
                stack.querySelector('[data-photo-index]').textContent = String(i + 1).padStart(2, '0');
            };
            const current = () => (clicks + Math.floor(window.scrollY / 160)) % n;

            stack.querySelectorAll('[data-photo-next]').forEach((btn) =>
                btn.addEventListener('click', () => { clicks++; show(current()); }));
            window.addEventListener('scroll', () => {
                if (stack.getBoundingClientRect().bottom > 0) show(current());
            }, { passive: true });
            show(0);
        })();
    </script>
@endsection
