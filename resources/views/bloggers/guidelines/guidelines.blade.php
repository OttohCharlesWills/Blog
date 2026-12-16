@extends('layouts.blogger')

@section('blogcontent')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.bunny.net/css?family=barlow:400,500,600|barlow-semi-condensed:600,700" rel="stylesheet">
<style>
    .guide {
        --ink: #14232b;
        --muted: #5b6b73;
        --line: #dfe5e8;
        --paper: #f4f6f7;
        --amber: #f0a30a;
        --amber-dark: #d98f00;
        --good: #2f7d57;
        --bad: #b42318;
        font-family: 'Barlow', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--ink);
        max-width: 820px;
        margin: 0 auto;
        padding: 2.5rem 1.25rem 3.5rem;
    }
    .guide *, .guide *::before, .guide *::after { box-sizing: border-box; }

    .guide-head { margin-bottom: 1.75rem; }
    .guide-head .bar { width: 44px; height: 4px; background: var(--amber); border-radius: 2px; margin-bottom: .9rem; }
    .guide-head h1 {
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 2.1rem;
        line-height: 1.1;
        margin: 0 0 .4rem;
    }
    .guide-head p { margin: 0; color: var(--muted); font-size: 1.02rem; }

    /* Sections */
    .g-sec {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 1.5rem 1.6rem;
        margin-bottom: 1.1rem;
    }
    .g-title {
        display: flex;
        align-items: center;
        gap: .8rem;
        margin: 0 0 .9rem;
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 1.4rem;
        line-height: 1.2;
    }
    .g-icon {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 8px;
        font-size: 1.1rem;
        color: #1d3440;
        background: #eaf0f3;
    }
    .g-text { margin: 0; font-size: 1.05rem; line-height: 1.65; max-width: 68ch; }
    .g-text + .g-text { margin-top: .6rem; }

    /* Rule lists */
    .rules { list-style: none; margin: 0; padding: 0; }
    .rules li {
        display: flex;
        align-items: flex-start;
        gap: .7rem;
        padding: .6rem 0;
        border-bottom: 1px solid var(--line);
        font-size: 1.03rem;
        line-height: 1.55;
    }
    .rules li:last-child { border-bottom: 0; padding-bottom: 0; }
    .rules li:first-child { padding-top: 0; }
    .rules i { flex: 0 0 auto; margin-top: .2rem; font-size: 1rem; }
    .rules .ok i { color: var(--good); }
    .rules .no i { color: var(--bad); }
    .rules .warn i { color: var(--amber-dark); }
    .rules .ask i { color: #2b7a8c; }

    /* Encourage / avoid */
    .split { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: .4rem; }
    .split-box { border-radius: 8px; padding: 1.1rem 1.2rem; border: 1px solid var(--line); }
    .split-box.yes { background: #f2f8f5; border-color: #cfe5da; }
    .split-box.nope { background: #fdf4f3; border-color: #f0d3cf; }
    .split-box h3 {
        display: flex;
        align-items: center;
        gap: .5rem;
        margin: 0 0 .8rem;
        font-family: 'Barlow Semi Condensed', 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 1.15rem;
    }
    .split-box.yes h3 { color: var(--good); }
    .split-box.nope h3 { color: var(--bad); }
    .split-box .rules li { border-bottom-color: rgba(20, 35, 43, .09); }

    @media (max-width: 640px) {
        .split { grid-template-columns: 1fr; }
        .guide { padding: 1.75rem .9rem 2.5rem; }
        .guide-head h1 { font-size: 1.7rem; }
        .g-sec { padding: 1.25rem 1.1rem; }
    }
</style>

<div class="guide">

    <div class="guide-head">
        <div class="bar"></div>
        <h1>Guidelines for {{ ucwords(str_replace('-', ' ', $focus)) }} bloggers</h1>
        <p>Read these before you publish. They keep the blog useful, accurate and safe to share.</p>
    </div>

    {{-- Introduction --}}
    @if(!empty($global['introduction']['content']))
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-book"></i></span>{{ $global['introduction']['title'] }}</h2>
        <p class="g-text">{{ $global['introduction']['content'] }}</p>
    </section>
    @endif

    {{-- Mission --}}
    @if(!empty($global['mission']['content']))
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-lightbulb"></i></span>{{ $global['mission']['title'] }}</h2>
        <p class="g-text">{{ $global['mission']['content'] }}</p>
    </section>
    @endif

    {{-- Who Can Publish --}}
    @if(!empty($global['who_can_publish']['content']))
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-people"></i></span>{{ $global['who_can_publish']['title'] }}</h2>
        <p class="g-text">{{ $global['who_can_publish']['content'] }}</p>
    </section>
    @endif

    {{-- Commitment --}}
    @if(!empty($global['commitment']['content']))
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-hand-thumbs-up"></i></span>{{ $global['commitment']['title'] }}</h2>
        <p class="g-text">{{ $global['commitment']['content'] }}</p>
    </section>
    @endif

    {{-- Content Quality Standards --}}
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-patch-check"></i></span>Content quality standards</h2>

        <div class="split">
            <div class="split-box yes">
                <h3><i class="bi bi-check-circle-fill"></i>What we encourage</h3>
                <ul class="rules">
                    @foreach($baseRules['encourage'] ?? [] as $rule)
                        <li class="ok"><i class="bi bi-check2"></i><span>{{ $rule }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="split-box nope">
                <h3><i class="bi bi-x-circle-fill"></i>What to avoid</h3>
                <ul class="rules">
                    @foreach($baseRules['avoid'] ?? [] as $rule)
                        <li class="no"><i class="bi bi-x-lg"></i><span>{{ $rule }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Copyright & Intellectual Property --}}
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-shield-lock"></i></span>Copyright &amp; intellectual property</h2>
        @if(!empty($copyright))
            @foreach($copyright as $line)
                <p class="g-text">{{ $line }}</p>
            @endforeach
        @else
            <p class="g-text">Respect all copyrights and intellectual property rules.</p>
        @endif
    </section>

    {{-- Special Guidelines for Focus --}}
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-gear-fill"></i></span>Special guidelines for {{ ucwords(str_replace('-', ' ', $focus)) }}</h2>
        <ul class="rules">
            @foreach($focusRules as $rule)
                <li class="ok"><i class="bi bi-check-circle"></i><span>{{ $rule }}</span></li>
            @endforeach
        </ul>
    </section>

    {{-- Politics ALWAYS --}}
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-bank"></i></span>Political and civic guidelines</h2>
        <ul class="rules">
            @foreach($politicsRules as $rule)
                <li class="warn"><i class="bi bi-exclamation-circle"></i><span>{{ $rule }}</span></li>
            @endforeach
        </ul>
    </section>

    {{-- FAQs --}}
    <section class="g-sec">
        <h2 class="g-title"><span class="g-icon"><i class="bi bi-question-circle"></i></span>FAQs</h2>
        <ul class="rules">
            <li class="ask"><i class="bi bi-info-circle"></i><span>Can I preview a blog before publishing?</span></li>
            <li class="ask"><i class="bi bi-info-circle"></i><span>Do I need to meet a certain word count?</span></li>
            <li class="ask"><i class="bi bi-info-circle"></i><span>What content is prohibited?</span></li>
            <li class="ask"><i class="bi bi-info-circle"></i><span>How do I report issues or plagiarism?</span></li>
            <li class="ask"><i class="bi bi-info-circle"></i><span>Who can I contact for support?</span></li>
        </ul>
    </section>

</div>
@endsection