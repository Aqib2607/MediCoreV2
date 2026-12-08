@extends('layouts.app')

@section('title', 'MediCore Hospital — Trusted Multi-Specialty Hospital & Clinic')

@section('content')
@php
    $currencyCode = $activeCurrency?->code ?? 'BDT';
@endphp

<div class="relative overflow-x-clip bg-mc-bg text-mc-ink">
    {{-- Section 1: Morphing Floating White Pill Navbar over Lavender Silk Backdrop --}}
    <div class="relative bg-cover bg-center pb-space-14" style="background-image: url('{{ asset('images/medicore/silk.webp') }}');">
        <div class="max-w-[1280px] mx-auto px-space-8 pt-space-8">
            <div data-mc-navbar-spacer class="transition-all duration-base ease-standard"></div>
            <header data-mc-navbar class="mc-nav-pill rounded-full bg-mc-white border border-mc-ink shadow-sm px-space-8 py-space-5 flex flex-wrap items-center justify-between gap-space-6">
                <a href="{{ route('home') }}" class="flex items-center gap-space-5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-mc-primary border border-mc-ink font-display text-lg font-semibold text-mc-ink">M</span>
                    <div>
                        <span class="block font-display text-base font-semibold leading-none">MediCore</span>
                        <span class="block text-xs tracking-wider text-mc-ink/70">HOSPITAL</span>
                    </div>
                </a>

                <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-space-8 text-sm font-medium">
                    <a href="#hero" class="hover:text-mc-link transition duration-fast">Home</a>
                    <a href="#about" class="hover:text-mc-link transition duration-fast">About</a>
                    <a href="#departments" class="hover:text-mc-link transition duration-fast">Departments</a>
                    <a href="{{ route('doctors.index', ['currency' => $currencyCode]) }}" class="hover:text-mc-link transition duration-fast">Doctors</a>
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="text-mc-link underline">My portal</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-mc-link transition duration-fast">Portal login</a>
                    @endauth
                </nav>

                <div class="flex items-center gap-space-5">
                    <form method="GET" action="{{ route('home') }}" class="inline-flex items-center rounded-full border border-mc-ink bg-mc-surface-indigo p-space-1">
                        @foreach ($currencies as $curr)
                            <button type="submit" name="currency" value="{{ $curr->code }}"
                                class="rounded-full px-space-4 py-space-1 text-xs font-semibold transition duration-fast {{ $curr->code === $currencyCode ? 'bg-mc-primary border border-mc-ink text-mc-ink' : 'text-mc-ink/75 hover:text-mc-ink' }}">
                                {{ $curr->code }}
                            </button>
                        @endforeach
                    </form>

                    <x-mc.button href="{{ route('doctors.index', ['currency' => $currencyCode]) }}">
                        Book appointment
                    </x-mc.button>
                </div>
            </header>

            {{-- Section 2: Hero Section with 3D Scroll-Linked Parallax & Staggered Bento --}}
            <section id="hero" class="pt-space-13">
                <div class="text-center max-w-6xl mx-auto" data-mc-reveal="slideUp">
                    <div class="flex flex-wrap items-center justify-center gap-space-5 md:gap-space-7">
                        <span class="hero-display text-mc-ink tracking-tight">OUR</span>
                        <img src="{{ asset('images/medicore/doctor-character.webp') }}" alt="MediCore 3D Doctor Illustration"
                            data-mc-parallax="-26"
                            class="w-24 h-24 md:w-32 md:h-32 object-contain rounded-7 border border-mc-ink bg-mc-white shadow-sm p-space-2 mo-pop">
                        <span class="hero-display text-mc-primary tracking-tight">FOCUS</span>
                    </div>
                    <div class="mt-space-3 flex flex-wrap items-center justify-center gap-space-5 md:gap-space-7">
                        <span class="hero-display text-mc-ink tracking-tight">YOUR</span>
                        <span class="hero-display text-mc-primary tracking-tight">HEALTH</span>
                        <img src="{{ asset('images/medicore/hospital-building.webp') }}" alt="MediCore 3D Hospital Building"
                            data-mc-parallax="-42"
                            class="w-24 h-24 md:w-32 md:h-32 object-contain rounded-7 border border-mc-ink bg-mc-white shadow-sm p-space-2 mo-pop">
                    </div>
                </div>

                <div class="mt-space-12 grid grid-cols-1 lg:grid-cols-12 gap-space-8 items-stretch" data-mc-stagger>
                    {{-- Left column: Patient avatars + trust copy + CTA --}}
                    <div class="lg:col-span-4 mc-card-lift rounded-7 border border-mc-ink bg-mc-white/95 shadow-sm p-space-10 flex flex-col justify-between">
                        <div>
                            <div class="flex -space-x-3">
                                <img src="{{ asset('images/medicore/patient-1.webp') }}" alt="Patient Chloe Watson" class="w-11 h-11 rounded-full border-2 border-mc-ink object-cover">
                                <img src="{{ asset('images/medicore/patient-2.webp') }}" alt="Patient Marcus Reyes" class="w-11 h-11 rounded-full border-2 border-mc-ink object-cover">
                                <img src="{{ asset('images/medicore/patient-3.webp') }}" alt="Patient Priya Nair" class="w-11 h-11 rounded-full border-2 border-mc-ink object-cover">
                            </div>
                            <h2 class="mt-space-8 font-display text-lg font-semibold">Trusted by thousands of patients</h2>
                            <p class="mt-space-4 text-sm text-mc-ink/80">
                                Reserve shift-based serial tokens online, merge walk-in hospital slips anytime, and receive coordinated multi-specialty care.
                            </p>
                        </div>
                        <div class="mt-space-8 flex flex-wrap gap-space-4">
                            <x-mc.button href="{{ route('doctors.index', ['currency' => $currencyCode]) }}">Book serial</x-mc.button>
                            <x-mc.button variant="secondary" href="{{ route('register') }}">Claim walk-in slip</x-mc.button>
                        </div>
                    </div>

                    {{-- Center column: Tall portrait card of Dr. Sarah Mitchell --}}
                    <div data-mc-parallax="-18" class="lg:col-span-4 mc-card-lift relative rounded-7 border border-mc-ink bg-mc-surface-indigo shadow-sm overflow-hidden min-h-[340px]">
                        <img src="{{ asset('images/medicore/dr-sarah-mitchell.webp') }}" alt="Dr. Sarah Mitchell — Dermatologist"
                            class="mc-img-zoom w-full h-full object-cover min-h-[340px]">
                        <div class="absolute inset-x-space-6 bottom-space-6 rounded-full border border-mc-ink bg-mc-white px-space-8 py-space-5 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="font-display text-base font-semibold">Dr. Sarah Mitchell</p>
                                <p class="text-xs text-mc-ink/75">Dermatologist — Senior Consultant</p>
                            </div>
                            <x-mc.badge tone="lavender">Available</x-mc.badge>
                        </div>
                    </div>

                    {{-- Right column: Frosted lavender stat cards --}}
                    <div class="lg:col-span-4 flex flex-col gap-space-8">
                        <div class="flex-1 mc-card-lift rounded-7 border border-mc-ink bg-mc-surface-lavender/90 shadow-sm p-space-10 flex flex-col justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wider text-mc-ink/70">Clinical leadership</span>
                            <div>
                                <p class="font-display text-section-heading font-semibold" data-mc-countup="10" data-mc-suffix="+ Years">10+ Years</p>
                                <p class="mt-space-2 text-sm">Of continuous multi-specialty experience across OPD, IPD, and critical ICU pathways.</p>
                            </div>
                        </div>
                        <div class="flex-1 mc-card-lift rounded-7 border border-mc-ink bg-mc-surface-indigo/95 shadow-sm p-space-10 flex flex-col justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wider text-mc-ink/70">Specialist network</span>
                            <div>
                                <p class="font-display text-section-heading font-semibold" data-mc-countup="50" data-mc-suffix="+ Certified">50+ Certified</p>
                                <p class="mt-space-2 text-sm">Board-certified doctors operating morning and evening shifts six days a week.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- Section 3: About MediCore Hospital on #FFFFFF canvas --}}
    <section id="about" class="bg-mc-white border-y border-mc-ink py-space-15">
        <div class="max-w-[1280px] mx-auto px-space-8 grid grid-cols-1 lg:grid-cols-12 gap-space-11 items-center">
            <div class="lg:col-span-5" data-mc-reveal="slideUp">
                <x-mc.badge tone="pink">About MediCore Hospital</x-mc.badge>
                <h2 class="mt-space-6 font-display text-section-heading font-semibold">Care designed around you</h2>
                <p class="mt-space-6 text-base text-mc-ink/80">
                    MediCore unifies online appointment serials, front-desk walk-in triage, inpatient bed management, and transparent multi-currency billing in one calm clinical experience.
                </p>
                <div class="mt-space-8">
                    <x-mc.button href="{{ route('doctors.index', ['currency' => $currencyCode]) }}">Explore specialists</x-mc.button>
                </div>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-space-8">
                <div data-mc-parallax="-16" data-mc-reveal="scaleIn" class="overflow-hidden rounded-7 border border-mc-ink shadow-sm">
                    <img src="{{ asset('images/medicore/about-team.webp') }}" alt="MediCore clinical team in teal scrubs"
                        class="mc-img-zoom w-full h-72 object-cover">
                </div>
                <div data-mc-parallax="-32" data-mc-reveal="scaleIn" data-mc-delay="100" class="overflow-hidden rounded-7 border border-mc-ink shadow-sm sm:mt-space-11">
                    <img src="{{ asset('images/medicore/about-surgery.webp') }}" alt="MediCore modern surgical suite"
                        class="mc-img-zoom w-full h-72 object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- Section 4: Metrics Bento & Accreditations Marquee --}}
    <section class="py-space-15 max-w-[1280px] mx-auto px-space-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-8 mb-space-11" data-mc-reveal="slideUp">
            <div>
                <x-mc.badge tone="indigo">Hospital outcomes</x-mc.badge>
                <h2 class="mt-space-5 font-display text-section-heading font-semibold">A hospital built around patients</h2>
            </div>
            <p class="max-w-md text-sm text-mc-ink/75">Zero serial collisions, deterministic vital red-flag triage, and seamless walk-in continuity.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-8" data-mc-stagger>
            <div class="mc-card-lift rounded-7 border border-mc-ink bg-mc-bg shadow-sm p-space-10">
                <p class="font-display text-section-heading font-semibold" data-mc-countup="10000" data-mc-suffix="+" data-mc-comma="1">10,000+</p>
                <p class="mt-space-3 text-sm font-medium">Patients treated safely across OPD and inpatient wards</p>
            </div>
            <div class="mc-card-lift rounded-7 border border-mc-ink bg-mc-surface-indigo shadow-sm p-space-10">
                <p class="font-display text-section-heading font-semibold" data-mc-countup="15" data-mc-suffix="+ Years">15+ Years</p>
                <p class="mt-space-3 text-sm font-medium">Serving families with evidence-based medical standards</p>
            </div>
            <div class="mc-card-lift rounded-7 border border-mc-ink bg-mc-surface-lavender shadow-sm p-space-10">
                <p class="font-display text-section-heading font-semibold" data-mc-countup="50" data-mc-suffix="+ Doctors">50+ Doctors</p>
                <p class="mt-space-3 text-sm font-medium">Dedicated specialists with transparent multi-shift capacity</p>
            </div>
            <div class="mc-card-lift rounded-7 border border-mc-ink bg-mc-white shadow-sm p-space-10">
                <p class="font-display text-section-heading font-semibold" data-mc-countup="98" data-mc-suffix="%">98%</p>
                <p class="mt-space-3 text-sm font-medium">Patient satisfaction with wait-time clarity and billing</p>
            </div>
        </div>

        <div data-mc-reveal="slideUp" class="mt-space-8 rounded-full border border-mc-ink bg-mc-white px-space-8 py-space-5 flex flex-col md:flex-row items-center gap-space-6 text-sm font-medium">
            <span class="shrink-0 font-display text-base font-semibold">Our Accreditations &amp; Partners</span>
            <div class="mc-marquee-viewport flex-1 w-full">
                <div class="mc-marquee-track">
                    @foreach (range(1, 2) as $loopCopy)
                        <span class="rounded-full bg-mc-surface-indigo border border-mc-ink/20 px-space-6 py-space-2 whitespace-nowrap">ISO-9001 Clinical Quality</span>
                        <span class="rounded-full bg-mc-surface-lavender border border-mc-ink/20 px-space-6 py-space-2 whitespace-nowrap">24/7 ICU &amp; Trauma Triage</span>
                        <span class="rounded-full bg-mc-surface-indigo border border-mc-ink/20 px-space-6 py-space-2 whitespace-nowrap">Multi-Currency Ledger (BDT / USD / EUR / INR)</span>
                        <span class="rounded-full bg-mc-surface-pink border border-mc-ink/20 px-space-6 py-space-2 whitespace-nowrap">Atomic Serial Queue Engine</span>
                        <span class="rounded-full bg-mc-surface-indigo border border-mc-ink/20 px-space-6 py-space-2 whitespace-nowrap">PHI-Scrubbed Clinical Copilot</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Section 5: Interactive 3-Column Department Showcase --}}
    @php
        $departmentCards = [
            ['slug' => 'cardiology', 'name' => 'Cardiology', 'image' => 'organ-heart.webp', 'desc' => 'Interventional & preventive heart care, ECG, and hypertension clinics.'],
            ['slug' => 'neurology', 'name' => 'Neurology', 'image' => 'organ-brain.webp', 'desc' => 'Acute stroke pathway, migraine care, and neuro-diagnostics.'],
            ['slug' => 'pediatrics', 'name' => 'Pediatrics', 'image' => 'organ-pediatric.webp', 'desc' => 'Newborn, child, and adolescent wellness and immunization clinics.'],
            ['slug' => 'orthopedics', 'name' => 'Orthopedics', 'image' => 'organ-joint.webp', 'desc' => 'Joint reconstruction, fracture care, and sports medicine.'],
            ['slug' => 'dermatology', 'name' => 'Dermatology', 'image' => 'organ-skin.webp', 'desc' => 'Clinical skin, allergy, and hair disorder consultations.'],
            ['slug' => 'emergency-care', 'name' => 'Emergency Care', 'image' => 'organ-emergency.webp', 'desc' => '24/7 critical triage, stabilization, and rapid ICU admission.'],
        ];
    @endphp
    <section id="departments" class="bg-mc-white border-y border-mc-ink py-space-15" data-department-showcase>
        <div class="max-w-[1280px] mx-auto px-space-8">
            <div class="text-center max-w-2xl mx-auto mb-space-11" data-mc-reveal="slideUp">
                <x-mc.badge tone="lavender">Clinical departments</x-mc.badge>
                <h2 class="mt-space-5 font-display text-section-heading font-semibold">Specialist care, all in one place</h2>
                <p class="mt-space-4 text-sm text-mc-ink/75">Hover or select any specialty below to preview the department and browse available shifts.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-8 items-center">
                <div class="lg:col-span-4 space-y-space-6" data-mc-stagger>
                    @foreach (array_slice($departmentCards, 0, 3) as $index => $deptCard)
                        @php $matchedDept = $departments->firstWhere('slug', $deptCard['slug']); @endphp
                        <button type="button"
                            data-dept-card
                            aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                            data-dept-name="{{ $deptCard['name'] }}"
                            data-dept-desc="{{ $deptCard['desc'] }}"
                            data-dept-img="{{ asset('images/medicore/'.$deptCard['image']) }}"
                            data-dept-url="{{ route('doctors.index', ['department_id' => $matchedDept?->id, 'currency' => $currencyCode]) }}"
                            class="w-full text-left rounded-7 border border-mc-ink p-space-8 shadow-sm transition duration-base ease-standard {{ $index === 0 ? 'bg-mc-surface-lavender -translate-y-0.5' : 'bg-mc-white hover:bg-mc-surface-indigo' }}">
                            <p class="font-display text-lg font-semibold">{{ $deptCard['name'] }}</p>
                            <p class="mt-space-2 text-sm text-mc-ink/75">{{ $deptCard['desc'] }}</p>
                        </button>
                    @endforeach
                </div>

                <div data-mc-reveal="scaleIn" class="lg:col-span-4 rounded-7 border border-mc-ink bg-mc-surface-indigo shadow-sm p-space-10 text-center">
                    <img id="dept-showcase-image" src="{{ asset('images/medicore/organ-heart.webp') }}" alt="Cardiology 3D anatomical illustration"
                        class="w-56 h-56 mx-auto object-contain">
                    <h3 id="dept-showcase-title" class="mt-space-6 font-display text-lg font-semibold">Cardiology</h3>
                    <p id="dept-showcase-desc" class="mt-space-2 text-sm text-mc-ink/80">Interventional &amp; preventive heart care, ECG, and hypertension clinics.</p>
                    <div class="mt-space-7">
                        <a id="dept-showcase-link" href="{{ route('doctors.index', ['department_id' => $departments->firstWhere('slug', 'cardiology')?->id, 'currency' => $currencyCode]) }}"
                            class="inline-flex items-center justify-center rounded-full border border-mc-ink bg-mc-primary px-space-8 py-space-5 text-sm font-semibold text-mc-ink shadow-sm hover:bg-mc-surface-lavender">
                            View department doctors
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-space-6" data-mc-stagger>
                    @foreach (array_slice($departmentCards, 3, 3) as $deptCard)
                        @php $matchedDept = $departments->firstWhere('slug', $deptCard['slug']); @endphp
                        <button type="button"
                            data-dept-card
                            aria-pressed="false"
                            data-dept-name="{{ $deptCard['name'] }}"
                            data-dept-desc="{{ $deptCard['desc'] }}"
                            data-dept-img="{{ asset('images/medicore/'.$deptCard['image']) }}"
                            data-dept-url="{{ route('doctors.index', ['department_id' => $matchedDept?->id, 'currency' => $currencyCode]) }}"
                            class="w-full text-left rounded-7 border border-mc-ink bg-mc-white hover:bg-mc-surface-indigo p-space-8 shadow-sm transition duration-base ease-standard">
                            <p class="font-display text-lg font-semibold">{{ $deptCard['name'] }}</p>
                            <p class="mt-space-2 text-sm text-mc-ink/75">{{ $deptCard['desc'] }}</p>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Section 6: Featured Doctors & 250+ Specialists Bento --}}
    <section class="py-space-15 max-w-[1280px] mx-auto px-space-8">
        <div class="flex flex-wrap items-end justify-between gap-space-6 mb-space-11" data-mc-reveal="slideUp">
            <div>
                <x-mc.badge tone="indigo">Our clinical team</x-mc.badge>
                <h2 class="mt-space-5 font-display text-section-heading font-semibold">Meet our expert doctors</h2>
            </div>
            <x-mc.button variant="secondary" href="{{ route('doctors.index', ['currency' => $currencyCode]) }}">
                All doctors &amp; shifts
            </x-mc.button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-8" data-mc-stagger>
            @foreach ([
                ['name' => 'Dr. Marcus Lee', 'role' => 'Senior Cardiologist', 'img' => 'dr-marcus-lee.webp'],
                ['name' => 'Dr. Emily Rhodes', 'role' => 'Consultant Pediatrician', 'img' => 'dr-emily-rhodes.webp'],
                ['name' => 'Dr. Aisha Rahman', 'role' => 'Neurology Specialist', 'img' => 'dr-aisha-rahman.webp'],
            ] as $featured)
                <div class="mc-card-lift relative rounded-7 border border-mc-ink bg-mc-white shadow-sm overflow-hidden h-80">
                    <img src="{{ asset('images/medicore/'.$featured['img']) }}" alt="{{ $featured['name'] }}" class="mc-img-zoom w-full h-full object-cover">
                    <div class="absolute inset-x-space-6 bottom-space-6 rounded-full border border-mc-ink bg-mc-white px-space-7 py-space-4 shadow-sm">
                        <p class="font-display text-base font-semibold">{{ $featured['name'] }}</p>
                        <p class="text-xs text-mc-ink/75">{{ $featured['role'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-space-8 grid grid-cols-1 lg:grid-cols-12 gap-space-8" data-mc-stagger>
            <div class="lg:col-span-5 mc-card-lift rounded-7 border border-mc-ink bg-mc-surface-lavender shadow-sm p-space-11 flex flex-col justify-between">
                <div>
                    <p class="font-display text-section-heading font-semibold">250+ Medical Specialists</p>
                    <p class="mt-space-5 text-base text-mc-ink/85">
                        Coordinated multi-disciplinary consults, morning and evening shifts, and live serial transparency.
                    </p>
                </div>
                <div class="mt-space-8">
                    <x-mc.button href="{{ route('doctors.index', ['currency' => $currencyCode]) }}">Find your specialist</x-mc.button>
                </div>
            </div>

            <div class="lg:col-span-7 mc-card-lift relative rounded-7 border border-mc-ink bg-mc-white shadow-sm overflow-hidden min-h-[260px]">
                <img src="{{ asset('images/medicore/dr-sarah-ahmed.webp') }}" alt="Dr. Sarah Ahmed — Orthopedics" class="mc-img-zoom w-full h-72 object-cover">
                <div class="absolute inset-x-space-7 bottom-space-7 rounded-full border border-mc-ink bg-mc-white px-space-8 py-space-5 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="font-display text-base font-semibold">Dr. Sarah Ahmed</p>
                        <p class="text-xs text-mc-ink/75">Joint &amp; Sports Orthopedics</p>
                    </div>
                    <a href="{{ route('doctors.index', ['q' => 'Sarah Ahmed', 'currency' => $currencyCode]) }}" class="text-sm font-semibold text-mc-link underline">Book shift</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 7: Comprehensive Care 3x2 Services Grid --}}
    <section class="bg-mc-white border-y border-mc-ink py-space-15">
        <div class="max-w-[1280px] mx-auto px-space-8">
            <div class="max-w-2xl mb-space-11" data-mc-reveal="slideUp">
                <x-mc.badge tone="pink">Comprehensive care</x-mc.badge>
                <h2 class="mt-space-5 font-display text-section-heading font-semibold">Integrated hospital services</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-8" data-mc-stagger>
                @foreach ([
                    ['title' => 'Cardiology', 'tag' => 'ECG & Echo', 'img' => 'svc-cardiology.webp', 'desc' => 'Comprehensive heart care from diagnostics to interventional recovery.'],
                    ['title' => 'Neurology', 'tag' => 'Stroke Unit', 'img' => 'svc-neurology.webp', 'desc' => 'Expert diagnosis and treatment for brain, spine, and nervous system.'],
                    ['title' => 'Orthopedics', 'tag' => 'Joint Care', 'img' => 'svc-orthopedics.webp', 'desc' => 'Advanced treatment for bones, joints, and muscles to restore mobility.'],
                    ['title' => 'Dental Care', 'tag' => 'Oral Surgery', 'img' => 'svc-dental.webp', 'desc' => 'Preventive dentistry, restorative care, and gentle oral surgery.'],
                    ['title' => 'Gynecology', 'tag' => 'Maternal Care', 'img' => 'svc-gynecology.webp', 'desc' => 'Personalized women\'s wellness, prenatal monitoring, and obstetric care.'],
                    ['title' => 'Diagnostic Lab', 'tag' => '24/7 Pathology', 'img' => 'svc-lab.webp', 'desc' => 'Rapid clinical chemistry, hematology, and imaging reporting.'],
                ] as $svc)
                    <article class="mc-card-lift rounded-7 border border-mc-ink bg-mc-surface-indigo shadow-sm overflow-hidden">
                        <div class="overflow-hidden border-b border-mc-ink">
                            <img src="{{ asset('images/medicore/'.$svc['img']) }}" alt="{{ $svc['title'] }} service" class="mc-img-zoom w-full h-48 object-cover">
                        </div>
                        <div class="p-space-8 space-y-space-3">
                            <div class="flex items-center justify-between gap-space-4">
                                <h3 class="font-display text-lg font-semibold">{{ $svc['title'] }}</h3>
                                <x-mc.badge tone="white">{{ $svc['tag'] }}</x-mc.badge>
                            </div>
                            <p class="text-sm text-mc-ink/80">{{ $svc['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 8: Patient Testimonials & Featured Story --}}
    <section class="py-space-15 max-w-[1280px] mx-auto px-space-8">
        <div class="max-w-xl mb-space-11" data-mc-reveal="slideUp">
            <x-mc.badge tone="indigo">Patient voices</x-mc.badge>
            <h2 class="mt-space-5 font-display text-section-heading font-semibold">Stories of calm recovery</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-8" data-mc-stagger>
            @foreach ([
                ['name' => 'Chloe Watson', 'img' => 'patient-1.webp', 'quote' => 'Booking serial #04 for the evening shift took less than a minute and my queue status updated live.'],
                ['name' => 'Marcus Reyes', 'img' => 'patient-2.webp', 'quote' => 'Claiming my walk-in emergency slip online merged all my vitals and receipts straight into my account.'],
                ['name' => 'Priya Nair', 'img' => 'patient-3.webp', 'quote' => 'Transparent BDT and USD invoice breakdowns made our family discharge smooth and stress-free.'],
            ] as $testimonial)
                <div class="mc-card-lift rounded-7 border border-mc-ink bg-mc-surface-indigo shadow-sm p-space-10 flex flex-col justify-between">
                    <div>
                        <p class="text-sm font-semibold text-mc-ink">&#9733;&#9733;&#9733;&#9733;&#9733; Verified Patient</p>
                        <p class="mt-space-5 text-base text-mc-ink/85">"{{ $testimonial['quote'] }}"</p>
                    </div>
                    <div class="mt-space-8 flex items-center gap-space-5">
                        <img src="{{ asset('images/medicore/'.$testimonial['img']) }}" alt="{{ $testimonial['name'] }}" class="w-11 h-11 rounded-full border border-mc-ink object-cover">
                        <span class="font-display text-base font-semibold">{{ $testimonial['name'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div data-mc-reveal="scaleIn" class="mt-space-8 rounded-7 border border-mc-ink bg-mc-white shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-7 p-space-11 flex flex-col justify-center">
                <x-mc.badge tone="lavender">Featured patient story</x-mc.badge>
                <blockquote class="mt-space-6 font-display text-2xl font-medium leading-snug">
                    "From emergency triage to my ICU transfer and recovery in a private cabin, every caregiver had my complete medical history ready."
                </blockquote>
                <p class="mt-space-6 text-sm font-semibold">Carla Mendes — Cardiology Inpatient</p>
            </div>
            <div class="lg:col-span-5 overflow-hidden border-t lg:border-t-0 lg:border-l border-mc-ink">
                <img src="{{ asset('images/medicore/consultation.webp') }}" alt="MediCore clinical consultation"
                    data-mc-parallax="-20"
                    class="w-full h-full min-h-[260px] object-cover">
            </div>
        </div>
    </section>

    {{-- Section 9: Lavender Silk CTA Banner --}}
    <section class="py-space-14 bg-cover bg-center border-y border-mc-ink" style="background-image: url('{{ asset('images/medicore/silk.webp') }}');">
        <div class="max-w-3xl mx-auto px-space-8 text-center" data-mc-reveal="pop">
            <h2 class="font-display text-section-heading font-semibold">Your health journey starts here</h2>
            <p class="mt-space-5 text-base text-mc-ink/85">Book an upcoming morning or evening doctor shift, or claim your walk-in hospital record.</p>
            <div class="mt-space-8 flex flex-wrap justify-center gap-space-6">
                <x-mc.button href="{{ route('doctors.index', ['currency' => $currencyCode]) }}">Book appointment</x-mc.button>
                <x-mc.button variant="secondary" href="{{ route('register') }}">Patient portal / Claim walk-in</x-mc.button>
            </div>
        </div>
    </section>

    {{-- Section 10: Hospital FAQs (Sticky left header + interactive accordion) --}}
    <section class="py-space-15 max-w-[1280px] mx-auto px-space-8 grid grid-cols-1 lg:grid-cols-12 gap-space-11 items-start">
        <div class="lg:col-span-5 lg:sticky lg:top-space-15" data-mc-reveal="slideUp">
            <x-mc.badge tone="lavender">Hospital FAQs</x-mc.badge>
            <h2 class="mt-space-5 font-display text-section-heading font-semibold">Frequently asked questions</h2>
            <p class="mt-space-4 text-sm text-mc-ink/75">Everything you need to know about sequential serials, cancellations, walk-in merging, and shifts.</p>
        </div>
        <div class="lg:col-span-7 space-y-space-6" data-mc-stagger>
            @foreach ([
                ['q' => 'How does sequential serial booking work?', 'a' => 'Each doctor shift on a specific date maintains its own sequential token counter (#01, #02...). Cancelling a booking reopens capacity without changing any other patient\'s serial number.', 'open' => true],
                ['q' => 'When can I cancel an online appointment?', 'a' => 'Patients can cancel online up to 2 hours before the shift start time. Within 2 hours, please contact our front desk reception directly.', 'open' => false],
                ['q' => 'How do I claim a walk-in hospital slip online?', 'a' => 'Use your PAT-YYYY-NNNNN patient code and 6-character claim code printed on your 80mm reception slip during registration to merge all past vitals and invoices.', 'open' => false],
                ['q' => 'Can doctors have multiple shifts in a single day?', 'a' => 'Yes. Specialists configure independent Morning and Evening shifts with separate serial limits and live slot availability.', 'open' => false],
            ] as $faq)
                <details data-mc-faq @if($faq['open']) open @endif class="rounded-7 border border-mc-ink bg-mc-surface-indigo shadow-sm p-space-8">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-space-4 font-display text-base font-semibold">
                        <span>{{ $faq['q'] }}</span>
                        <span data-mc-faq-icon aria-hidden="true" class="text-lg font-sans font-semibold">{{ $faq['open'] ? '−' : '+' }}</span>
                    </summary>
                    <p data-mc-faq-body class="mt-space-4 text-sm text-mc-ink/80">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </section>

    {{-- Section 11: Contact & Location --}}
    <section class="bg-mc-white border-t border-mc-ink py-space-15">
        <div class="max-w-[1280px] mx-auto px-space-8 grid grid-cols-1 lg:grid-cols-12 gap-space-8">
            <div class="lg:col-span-5 space-y-space-6" data-mc-reveal="slideUp">
                <x-mc.badge tone="indigo">Contact MediCore Hospital</x-mc.badge>
                <h2 class="font-display text-section-heading font-semibold">We're here to help</h2>
                <div class="rounded-7 border border-mc-ink bg-mc-bg p-space-8 space-y-space-4 text-sm">
                    <p><strong>Hospital Campus:</strong> Plot 14, Road 71, Gulshan-2, Dhaka 1212</p>
                    <p><strong>Email Desk:</strong> care@medicorehospital.local</p>
                    <p><strong>24/7 Emergency Hotline:</strong> +880 1700-999111</p>
                </div>
            </div>
            <div class="lg:col-span-7 rounded-7 border border-mc-ink bg-mc-surface-indigo p-space-10" data-mc-reveal="scaleIn">
                <h3 class="font-display text-lg font-semibold">Quick patient inquiry</h3>
                <p class="mt-space-2 text-sm text-mc-ink/75">Need help picking a shift or transferring inpatient records? Reach our front desk team.</p>
                <div class="mt-space-6 grid grid-cols-1 sm:grid-cols-2 gap-space-6">
                    <input type="text" placeholder="Full Name" aria-label="Full Name" class="rounded-md border border-mc-ink bg-mc-white px-space-7 py-space-5 text-sm">
                    <input type="email" placeholder="Your Email" aria-label="Your Email" class="rounded-md border border-mc-ink bg-mc-white px-space-7 py-space-5 text-sm">
                </div>
                <textarea rows="3" placeholder="How can our care coordinators help?" aria-label="Inquiry message" class="mt-space-6 w-full rounded-md border border-mc-ink bg-mc-white px-space-7 py-space-5 text-sm"></textarea>
                <div class="mt-space-6">
                    <x-mc.button href="{{ route('doctors.index', ['currency' => $currencyCode]) }}">Browse doctors instead</x-mc.button>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 12: Lavender Silk Footer --}}
    <footer class="border-t border-mc-ink bg-cover bg-center py-space-13" style="background-image: url('{{ asset('images/medicore/silk.webp') }}');">
        <div class="max-w-[1280px] mx-auto px-space-8 grid grid-cols-1 md:grid-cols-12 gap-space-10 items-start">
            <div class="md:col-span-5 space-y-space-5">
                <p class="font-display text-xl font-semibold">MediCore Hospital</p>
                <p class="text-sm text-mc-ink/80 max-w-sm">
                    Calm, transparent multi-specialty hospital workflows powered by atomic serial booking, inpatient care coordination, and role-aware clinical assistance.
                </p>
                <form onsubmit="return false;" class="flex flex-wrap gap-space-3 max-w-sm">
                    <input type="email" placeholder="Your email" aria-label="Newsletter email" class="flex-1 min-w-[180px] rounded-full border border-mc-ink bg-mc-white px-space-7 py-space-4 text-sm">
                    <x-mc.button type="submit">Submit</x-mc.button>
                </form>
            </div>
            <div class="md:col-span-3 space-y-space-3 text-sm">
                <p class="font-semibold">Menu</p>
                <a href="#about" class="block hover:text-mc-link">About MediCore</a>
                <a href="#departments" class="block hover:text-mc-link">Departments</a>
                <a href="{{ route('doctors.index', ['currency' => $currencyCode]) }}" class="block hover:text-mc-link">Doctor directory</a>
            </div>
            <div class="md:col-span-4 space-y-space-3 text-sm">
                <p class="font-semibold">Connect</p>
                <a href="{{ route('login') }}" class="block hover:text-mc-link">Portal sign in</a>
                <a href="{{ route('register') }}" class="block hover:text-mc-link">Patient registration &amp; walk-in claim</a>
                <p class="pt-space-4 text-xs text-mc-ink/70">&copy; {{ date('Y') }} MediCore Hospital. All rights reserved.</p>
            </div>
        </div>
    </footer>
</div>
@endsection
