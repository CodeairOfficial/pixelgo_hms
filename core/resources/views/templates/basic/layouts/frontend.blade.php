<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- mistral_layout v1 (2026-11-10) -->
    <title>{{ $pageTitle ?? gs('site_name') }}</title>
    <meta name="description" content="{{ $seoContents->description ?? ($currentWebsite->seo_description ?? 'PixelGo HMS - the all-in-one operating system for hotels, restaurants, bars, resorts and banquets.') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    {{-- Line Awesome was never linked on this public layout (admin/owner/guest
         layouts all link it): every `las` icon on the vendor + platform site
         rendered as an empty box. Root-relative on purpose: asset() builds
         from APP_URL, whose host/scheme is wrong on tenant subdomains and
         under the local http server (AppServiceProvider forceScheme). --}}
    <link rel="stylesheet" href="/assets/global/css/line-awesome.min.css">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <style>
    @verbatim

:root{
  color-scheme: light only;
  /* Mistral.ai audited tokens (exact) */
  --bg:#fbfbf8;
  --bg-soft:#f5f4ef;
  --bg-tert:#ebe9e0;
  --surface:#ffffff;
  --ink:#18181b;
  --ink-2:#3a3a41;
  --muted:#6d6d78;
  --steel-950:#101013;
  --steel-900:#1a1a1e;
  --steel-500:#6d6d78;
  --line:#e4e3de;
  --line-dark:#e4e3de;
  --yellow:#ffaf01;
  --orange:#ff8204;
  --orange-deep:#ff5229;
  --red:#e51300;
  --red-dark:#c4001d;
  --green:#0a6c3a;
  --green-deep:#07522c;
  --mint:#a8dcc0;
  --blue:#1d6fe0;
  --sky:#a9ccf5;
  --ease:cubic-bezier(.4,0,.2,1);
  --ease-slow:cubic-bezier(.65,0,.15,.99);
  --font-d:"Inter Tight","Inter",system-ui,sans-serif;
  --font-b:"Inter",system-ui,sans-serif;
  --font-m:"Space Mono",ui-monospace,monospace;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;font-family:var(--font-b);background:var(--bg);color:var(--ink);font-size:1rem;line-height:1.5;-webkit-font-smoothing:antialiased}
::selection{background:var(--yellow);color:var(--ink)}
img{max-width:100%;display:block}
a{color:inherit}
button{font-family:inherit}
h1,h2,h3{font-family:var(--font-d);margin:0;font-weight:600;letter-spacing:-.025em}
h1{font-size:2.5rem;line-height:3rem}
h2{font-size:1.75rem;line-height:2.5rem}
h3{font-size:1.5rem;line-height:1.75rem}
.frame{max-width:1728px;margin:0 auto;border-left:1px solid var(--line);border-right:1px solid var(--line);min-width:0}
.wrap{max-width:1728px;margin:0 auto;padding-left:16px;padding-right:16px;min-width:0}
@media(min-width:1024px){.wrap{padding-left:40px;padding-right:40px}}
.sec{padding:40px 0;border-top:1px solid var(--line)}
@media(min-width:1024px){.sec{padding:160px 0 80px}}
.sec-head{max-width:820px;margin-bottom:40px;min-width:0}
@media(min-width:1024px){.sec-head{margin-bottom:56px}}
.sec-head.center{margin-left:auto;margin-right:auto;text-align:center}
.sec-head h2{font-size:1.75rem;line-height:2.5rem}
@media(min-width:1024px){.sec-head h2{font-size:2.5rem;line-height:3rem}}
.sec-head p{color:var(--ink-2);font-size:1rem;line-height:1.5;margin:18px 0 0;max-width:640px}
.sec-head.center p{margin-left:auto;margin-right:auto}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:40px;min-width:40px;font-family:var(--font-d);font-weight:600;font-size:1rem;padding:8px 12px;border:1px solid var(--steel-950);border-radius:6px;background:var(--steel-950);color:#fff;cursor:pointer;text-decoration:none;transition:background-color .2s,border-color .2s,opacity .2s,transform .3s var(--ease);white-space:nowrap;max-width:100%}
.btn:hover{background:var(--steel-900);border-color:var(--steel-900)}
.btn svg{transition:transform .3s var(--ease)}
.btn:hover svg{transform:translateX(3px)}
.btn:active{transform:translateY(1px)}
.btn-ghost{background:transparent;color:var(--ink);border-color:var(--line-dark)}
.btn-ghost:hover{background:var(--bg-soft);border-color:var(--ink)}
.btn-sm{height:36px;font-size:.875rem;padding:6px 12px}
.btn-white{background:#fff;color:var(--ink);border-color:#fff}
.link-arrow{display:inline-flex;align-items:center;gap:9px;font-family:var(--font-d);font-weight:600;font-size:1rem;text-decoration:none;background:var(--bg-soft);border:1px solid transparent;border-radius:6px;padding:10px 14px;transition:background-color .2s,border-color .2s;max-width:100%}
.link-arrow svg{transition:transform .3s var(--ease);flex:none}
.link-arrow:hover{background:#fff;border-color:var(--line-dark)}
.link-arrow:hover svg{transform:translateX(3px)}
/* Mistral motion keyframes (audited) */
@keyframes scaleIn{from{transform:scale(0) translateY(10px)}to{transform:scale(1) translateY(0)}}
@keyframes pageIn{from{opacity:0;transform:translateY(50px) scale(.9)}to{opacity:1;transform:translateY(0) scale(1)}}
@keyframes markitecture-fall{0%{opacity:0;transform:translateY(-300px)}50%{opacity:1;transform:translateY(0) scaleY(1)}65%{transform:translateY(0) scaleY(.95)}80%{transform:translateY(0) scaleY(1.02)}to{transform:translateY(0) scaleY(1)}}
@keyframes markitecture-fall-rotated{0%{opacity:0;transform:translateY(-200px) scale(0)}60%{opacity:1;transform:translateY(0) scale(1.05)}to{transform:translateY(0) scale(1)}}
@keyframes fading-arrow-scroll{0%,100%{opacity:.2}50%{opacity:1}}
@keyframes hero-sentence-enter{from{clip-path:polygon(100% 0,100% 0,100% 0,100% 0);opacity:0}to{clip-path:polygon(0 0,100% 0,100% 100%,0 100%);opacity:1}}
@keyframes hero-sentence-leave{from{clip-path:polygon(0 0,100% 0,100% 100%,0 100%);opacity:1}to{clip-path:polygon(0 0,0 0,0 100%,0 100%);opacity:0}}
/* ================= Header (first element, nothing above) — Mistral exact: fixed, 48px, never changes on scroll ================= */
header.site{position:fixed;top:0;left:0;right:0;z-index:50;background:var(--bg);border-bottom:1px solid var(--line);transition:background-color .2s}
.nav{display:flex;align-items:stretch;height:48px;max-width:1728px;margin:0 auto;min-width:0}
.logo{display:flex;align-items:center;gap:10px;text-decoration:none;padding:0 16px;border-right:1px solid var(--line);flex:none;min-width:0}
.pixmark{display:grid;grid-template-columns:repeat(3,7px);grid-auto-rows:7px;gap:2px;flex:none}
.pixmark i{display:block}
.logo-mark{width:27px;height:27px;flex:none;display:block}
.logo-txt{font-family:var(--font-d);font-weight:700;font-size:18px;letter-spacing:-.02em;line-height:1;white-space:nowrap}
.logo-txt small{display:block;font-family:var(--font-m);font-size:9px;letter-spacing:.3em;color:var(--muted);font-weight:400;margin-top:3px}
.nav-links{display:flex;align-items:stretch;min-width:0}
.nav-links a{display:flex;align-items:center;padding:0 16px;text-decoration:none;font-family:var(--font-d);font-weight:500;font-size:1rem;color:var(--ink);border-right:1px solid var(--line);transition:background-color .2s;white-space:nowrap}
.nav-links a:hover{background:var(--bg-soft)}
.nav-right{margin-left:auto;display:flex;align-items:stretch;flex:none}
.nav-touch{display:flex;align-items:center;padding:0 16px;text-decoration:none;font-family:var(--font-d);font-weight:500;font-size:1rem;border-left:1px solid var(--line);transition:background-color .2s;white-space:nowrap}
.nav-touch:hover{background:var(--bg-soft)}
.nav-cta{display:flex;align-items:center;gap:8px;height:48px;padding:0 16px;background:var(--steel-950);color:#fff;text-decoration:none;font-family:var(--font-d);font-weight:600;font-size:1rem;border-left:1px solid var(--line);transition:background-color .2s;white-space:nowrap}
.nav-cta:hover{background:var(--steel-900)}
.nav-cta svg{transition:transform .3s var(--ease);flex:none}
.nav-cta:hover svg{transform:translateX(3px)}
.nav-cta .cta-short{display:none}
.burger{display:none;width:48px;height:48px;border:none;border-left:1px solid var(--line);background:transparent;cursor:pointer;place-items:center;flex:none;padding:0}
.burger .pixmark{transition:transform .35s cubic-bezier(.55,.055,.675,.19)}
.burger .pixmark i{transition:transform .35s cubic-bezier(.55,.055,.675,.19),opacity .3s cubic-bezier(.55,.055,.675,.19)}
.burger[aria-expanded="true"] .pixmark{transform:scale(1.15);transition-timing-function:cubic-bezier(.215,.61,.355,1)}
.burger[aria-expanded="true"] .pixmark i{transition-timing-function:cubic-bezier(.215,.61,.355,1)}
.burger[aria-expanded="true"] .pixmark i:nth-child(2),.burger[aria-expanded="true"] .pixmark i:nth-child(4),.burger[aria-expanded="true"] .pixmark i:nth-child(6),.burger[aria-expanded="true"] .pixmark i:nth-child(8){transform:scale(0);opacity:0}
.burger[aria-expanded="true"]{background:var(--bg-soft)}
.pixmark.is-x{transform:scale(1.15)}
.pixmark.is-x i:nth-child(2),.pixmark.is-x i:nth-child(4),.pixmark.is-x i:nth-child(6),.pixmark.is-x i:nth-child(8){transform:scale(0);opacity:0}
/* Mobile drawer — Mistral mechanics (live mistral.ai code): panel slides in
   from the right, translateX(100%) to 0, .35s, power3.out open / power3.in
   close; header centre swaps to MENU; grid icon morphs to a pixel X. */
.mobile-menu{position:fixed;top:48px;left:0;width:100%;height:calc(100dvh - 48px);z-index:40;background:var(--bg);border-top:1px solid var(--line);display:flex;flex-direction:column;overflow:hidden;transform:translateX(100%);visibility:hidden;transition:transform .35s cubic-bezier(.55,.055,.675,.19),visibility 0s linear .35s}
.mobile-menu.open{transform:translateX(0);visibility:visible;transition:transform .35s cubic-bezier(.215,.61,.355,1),visibility 0s}
@media(min-width:901px){.mobile-menu{display:none}}
.mm-rows{flex:1;overflow-y:auto}
.mm-rows a{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 16px;text-decoration:none;font-family:var(--font-d);font-weight:600;font-size:1.5rem;line-height:1.2;color:var(--ink);border-bottom:1px solid var(--line);transform:translateX(24px);opacity:0;transition:transform .35s cubic-bezier(.215,.61,.355,1),opacity .3s,background-color .2s}
.mobile-menu.open .mm-rows a{transform:none;opacity:1}
.mobile-menu.open .mm-rows a:nth-child(2){transition-delay:.04s}
.mobile-menu.open .mm-rows a:nth-child(3){transition-delay:.08s}
.mobile-menu.open .mm-rows a:nth-child(4){transition-delay:.12s}
.mobile-menu.open .mm-rows a:nth-child(5){transition-delay:.16s}
.mobile-menu.open .mm-rows a:nth-child(6){transition-delay:.2s}
.mobile-menu.open .mm-rows a:nth-child(7){transition-delay:.24s}
.mobile-menu.open .mm-rows a:nth-child(8){transition-delay:.28s}
.mobile-menu.open .mm-rows a:nth-child(9){transition-delay:.32s}
.mm-rows a:hover{background:var(--bg-soft)}
.mm-rows a .px-chev{flex:none;color:var(--ink)}
.mm-ctas{padding:16px;display:grid;gap:12px;border-top:1px solid var(--line);background:var(--bg);flex:none}
.mm-ctas .btn{width:100%;height:52px;font-size:1rem;justify-content:space-between;padding:8px 16px}
.mm-ctas .btn .px-chev{flex:none}
.nav-center{position:absolute;top:0;left:0;right:0;height:48px;display:none;align-items:center;justify-content:center;pointer-events:none;overflow:hidden}
.nav-center span{font-family:var(--font-d);font-weight:600;font-size:.85rem;letter-spacing:.22em;color:var(--ink-2);transform:translateY(-48px);transition:transform .35s cubic-bezier(.55,.055,.675,.19)}
header.menu-open .nav-center span{transform:translateY(0);transition-timing-function:cubic-bezier(.215,.61,.355,1)}
@media(max-width:900px){.nav-center{display:flex}}
@media(max-width:900px){.nav-links{display:none}.nav-touch{display:none}.burger{display:grid}}
@media(max-width:640px){
  .logo{width:48px;padding:0;justify-content:center}
  .logo-txt{display:none}
  .nav-cta{padding:0 12px}
  .nav-cta .cta-long{display:none}
  .nav-cta .cta-short{display:inline}
}
/* ================= Hero — Mistral exact: bg secondary, pt-20 / md:pt-40 ================= */
.hero{position:relative;overflow:hidden;border-bottom:1px solid var(--line);background:var(--bg-soft)}
.hero-inner{position:relative;padding:80px 16px 0;text-align:center;max-width:1728px;margin:0 auto;min-width:0}
@media(min-width:768px){.hero-inner{padding-top:160px}}
@media(min-width:1024px){.hero-inner{padding-left:40px;padding-right:40px}}
.hero h1{font-size:2.5rem;line-height:3rem;font-weight:600;max-width:1000px;margin:0 auto}
@media(min-width:1024px){.hero h1{font-size:4rem;line-height:4.25rem}}
.hero h1 .flag{display:inline-block;vertical-align:baseline;margin:0 .04em}
.hero-sub{color:var(--ink-2);font-size:1rem;line-height:1.5;max-width:600px;margin:24px auto 0}
.hero-sentence{display:block;position:relative;overflow:hidden;min-height:1.75rem;margin:20px auto 0;max-width:680px;font-family:var(--font-d);font-weight:600;font-size:1.25rem;line-height:1.5rem;letter-spacing:-.02em;color:var(--ink)}
.hero-sentence span{display:inline-block}
.hero-sentence span.enter{animation:hero-sentence-enter .45s var(--ease) both}
.hero-sentence span.leave{animation:hero-sentence-leave .3s var(--ease) both}
.hero-pill{display:inline-flex;align-items:center;gap:12px;margin-top:32px;max-width:100%;background:#fff;border:1px solid var(--line-dark);border-radius:8px;padding:9px 10px 9px 12px;text-decoration:none;font-family:var(--font-d);font-weight:600;font-size:14.5px;transition:transform .3s var(--ease),background-color .2s,border-color .2s;position:relative;z-index:5;text-align:left}
.hero-pill:hover{transform:translateY(-2px)}
.hero-pill .pill-ic{width:34px;height:34px;flex:none;background:var(--green);display:grid;place-items:center;border-radius:6px}
.hero-pill .pill-ic svg{width:19px;height:19px}
.hero-pill .pill-go{width:30px;height:30px;flex:none;display:grid;place-items:center;color:var(--muted)}
.hero-pill>span:nth-child(2){min-width:0}
.scroll-cue{display:flex;flex-direction:column;align-items:center;gap:2px;margin-top:36px;position:relative;z-index:4;color:var(--steel-500)}
.scroll-cue svg{display:block;animation:fading-arrow-scroll 1.8s ease-in-out infinite}
.scroll-cue svg:nth-child(2){animation-delay:.3s}
.hero-meta{display:flex;gap:0;justify-content:center;flex-wrap:wrap;margin-top:40px;border-top:1px solid var(--line);position:relative;z-index:4;background:var(--bg-soft)}
.hero-meta div{padding:18px 24px;text-align:left;min-width:0}
.hero-meta div+div{border-left:1px solid var(--line)}
.hero-meta b{display:block;font-family:var(--font-d);font-size:1.75rem;line-height:2rem;font-weight:600;letter-spacing:-.025em}
.hero-meta span{font-size:13px;color:var(--muted)}
/* pixel towers — markitecture-fall, squash-and-stretch, .5s ease-in */
.towers{position:absolute;left:0;right:0;bottom:0;height:340px;pointer-events:none;z-index:1}
.tower{position:absolute;bottom:0;display:flex;align-items:flex-end;gap:0}
.tower .col{display:flex;flex-direction:column-reverse}
.tower .sq{width:clamp(44px,6.2vw,96px);height:clamp(44px,6.2vw,96px);transform-origin:bottom center}
.tower .dia{width:clamp(44px,6.2vw,96px);height:clamp(44px,6.2vw,96px);margin-bottom:calc(clamp(44px,6.2vw,96px)*.14)}
.t-l{left:0}
.t-r{right:0}
.tower .sq{animation:markitecture-fall .5s ease-in both}
@keyframes fallDia{0%{opacity:0;transform:translateY(-200px) rotate(45deg) scale(.72)}60%{opacity:1;transform:translateY(0) rotate(45deg) scale(.79)}80%{transform:translateY(0) rotate(45deg) scale(.68)}to{transform:translateY(0) rotate(45deg) scale(.72)}}
.tower .dia{animation:fallDia .5s ease-in both}
.hero h1,.hero-sub,.hero-pill,.hero-sentence{animation:pageIn .5s var(--ease) both}
.hero-sub{animation-delay:.1s}
.hero-sentence{animation-delay:.18s}
.hero-pill{animation-delay:.26s}
@media(max-width:900px){.towers{height:190px;opacity:.9}.hero-meta div{flex:1 1 40%;padding:14px 16px}.hero-meta div:nth-child(3){border-left:none;border-top:1px solid var(--line)}.hero-meta div:nth-child(4){border-top:1px solid var(--line)}}
/* ================= Logo / city strip ================= */
.strip{border-bottom:1px solid var(--line);overflow:hidden;background:var(--bg)}
.strip-label{text-align:center;font-size:13.5px;color:var(--ink-2);padding:22px 20px 4px;margin:0}
.strip-label b{color:var(--ink)}
.marquee{display:flex;overflow:hidden;width:100%;max-width:100%;-webkit-mask-image:linear-gradient(90deg,transparent,#000 6%,#000 94%,transparent);mask-image:linear-gradient(90deg,transparent,#000 6%,#000 94%,transparent)}
.marquee-track{display:flex;flex:none;min-width:100%;animation:scrollX 30s linear infinite}
.strip:hover .marquee-track{animation-play-state:paused}
@keyframes scrollX{from{transform:translateX(0)}to{transform:translateX(-100%)}}
.mq-cell{flex:none;width:270px;height:104px;display:flex;align-items:center;justify-content:center;border-right:1px solid var(--line);font-family:var(--font-d);font-weight:600;font-size:21px;letter-spacing:-.02em;color:var(--ink)}
.mq-cell small{font-family:var(--font-m);font-weight:400;font-size:10.5px;letter-spacing:.18em;color:var(--muted);display:block;text-align:center;margin-top:4px}
.mq-cell .inner{text-align:center}
@media(max-width:900px){.mq-cell{width:200px;height:84px;font-size:17px}}
/* ================= Strings section ================= */
.strings{position:relative;overflow:hidden}
.strings h2{font-size:1.75rem;line-height:2.5rem;font-weight:600;text-align:center;max-width:820px;margin:0 auto}
@media(min-width:1024px){.strings h2{font-size:2.5rem;line-height:3rem}}
.strings .sub{text-align:center;color:var(--ink-2);font-size:1rem;line-height:1.5;max-width:560px;margin:20px auto 0}
.chip-field{position:relative;max-width:980px;margin:44px auto 0;padding:10px 0 6px;min-width:0}
@media(min-width:1024px){.chip-field{margin-top:72px}}
.chip-lines{position:absolute;inset:0;width:100%;height:100%;overflow:hidden}
.chip-lines path{stroke:var(--line-dark);stroke-width:1;fill:none}
.chip-rows{position:relative;display:flex;flex-direction:column;gap:24px;align-items:center}
@media(min-width:1024px){.chip-rows{gap:40px}}
.chip-row{display:flex;gap:14px;flex-wrap:wrap;justify-content:center;max-width:100%}
.chip{position:relative;display:inline-flex;align-items:center;gap:9px;background:#fff;border:1px solid var(--line-dark);border-radius:8px;padding:8px 16px;font-family:var(--font-d);font-weight:600;font-size:1.25rem;line-height:1.5rem;letter-spacing:-.01em;user-select:none;-webkit-user-select:none;animation:scaleIn .5s cubic-bezier(.68,-.55,.27,1.55) backwards;max-width:100%}
.chip::before,.chip::after{content:"";position:absolute;top:50%;width:5px;height:5px;background:var(--steel-950);transform:translateY(-50%);flex:none}
.chip::before{left:-3px}
.chip::after{right:-3px}
.chip.dim{color:var(--muted);font-weight:500}
.chip .dot{width:9px;height:9px;flex:none}
.chip.dragging{z-index:6;cursor:grabbing!important}
@media(min-width:768px){.chip{cursor:grab;touch-action:none}.chip:active{cursor:grabbing}}
@media(max-width:900px){.chip{font-size:1rem;line-height:1.25rem;padding:8px 14px}.chip-row{gap:9px}.chip-rows{gap:12px}}

/* ================= Decide (sticky scrollspy panels) ================= */
.decide-head{text-align:center;max-width:900px;margin:0 auto 40px}
@media(min-width:1024px){.decide-head{margin-bottom:72px}}
.decide-head h2{font-size:1.75rem;line-height:2.5rem;font-weight:600}
@media(min-width:1024px){.decide-head h2{font-size:2.5rem;line-height:3rem}}
.decide{display:grid;grid-template-columns:250px 1fr;gap:0;align-items:start;min-width:0}
.decide-nav{position:sticky;top:64px;border:1px solid var(--line-dark);background:#fff;border-radius:8px 0 0 8px}
.decide-nav button{display:flex;width:100%;align-items:center;justify-content:space-between;gap:10px;text-align:left;background:none;border:none;border-bottom:1px solid var(--line);padding:16px;font-family:var(--font-d);font-weight:500;font-size:1rem;color:var(--muted);cursor:pointer;transition:color .2s,background-color .2s;min-width:0}
.decide-nav button:last-child{border-bottom:none}
.decide-nav button svg{opacity:0;transform:translateX(-4px);transition:opacity .2s,transform .3s var(--ease);flex:none}
.decide-nav button.active{color:var(--ink);font-weight:600;background:var(--bg)}
.decide-nav button.active svg{opacity:1;transform:none}
.decide-panels{border:1px solid var(--line-dark);border-left:none;background:#fff;min-width:0;border-radius:0 8px 8px 0}
.panel{padding:24px 16px;border-bottom:1px solid var(--line);scroll-margin-top:56px;min-width:0}
@media(min-width:1024px){.panel{padding:54px}}
.panel:last-child{border-bottom:none}
.panel-grid{display:grid;grid-template-columns:minmax(250px,.85fr) 1.4fr;gap:24px;align-items:start;min-width:0}
@media(min-width:1024px){.panel-grid{gap:52px}}
.panel-txt{min-width:0}
.panel-txt h3{font-size:1.5rem;line-height:1.75rem;font-weight:600;margin-bottom:14px}
@media(min-width:1024px){.panel-txt h3{font-size:2rem;line-height:2.25rem}}
.panel-txt p{color:var(--ink-2);font-size:1rem;line-height:1.5;margin:0 0 22px}
.panel-visual{position:relative;min-width:0}
.panel-photo{position:relative;overflow:hidden;border:1px solid var(--line-dark);border-radius:8px}
.panel-photo img{width:100%;height:300px;object-fit:cover;transition:transform 1s var(--ease-slow)}
.panel:hover .panel-photo img{transform:scale(1.04)}
.pix-frame{position:absolute;inset:0;pointer-events:none}
.pix-frame i{position:absolute;width:26px;height:26px}
.widget{border:1px solid var(--line-dark);background:var(--bg);padding:22px;border-radius:8px;min-width:0}
.widget-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap;min-width:0}
.widget-head b{font-family:var(--font-d);font-size:15.5px;font-weight:600;min-width:0}
.sync-tag{font-family:var(--font-m);font-size:11px;color:var(--green-deep);border:1px solid #bfe0cd;background:#e9f6ee;padding:4px 10px;border-radius:999px;white-space:normal;text-align:center;min-width:0}
@media(max-width:900px){.sync-tag{font-size:10px;padding:3px 8px}.btn{white-space:normal;text-align:center}.dash-actions .btn{height:auto;min-height:36px}}
/* folio */
.folio-line{display:flex;justify-content:space-between;gap:14px;font-size:14.5px;color:var(--ink-2);padding:8px 0;border-bottom:1px dashed var(--line-dark);flex-wrap:wrap;min-width:0}
.folio-line span:first-child{min-width:0;overflow-wrap:anywhere}
.folio-line span:last-child{font-family:var(--font-m);font-size:13.5px;white-space:nowrap;flex:none;margin-left:auto}
.folio-line.added{color:var(--ink);font-weight:600;animation:lineIn .45s var(--ease)}
@keyframes lineIn{from{opacity:0;transform:translateY(7px)}to{opacity:1;transform:none}}
.folio-total{display:flex;justify-content:space-between;padding-top:13px;font-family:var(--font-d);font-weight:700;font-size:17px}
.folio-total span:last-child{font-family:var(--font-m)}
.sync-flow{display:flex;align-items:center;gap:7px;margin:16px 0 4px;flex-wrap:wrap}
.flow-step{font-size:11.5px;font-weight:600;color:var(--muted);border:1px solid var(--line-dark);background:#fff;padding:5px 11px;transition:all .3s}
.flow-step.on{color:#fff;background:var(--green);border-color:var(--green)}
.flow-arrow{color:var(--line-dark);font-size:12px}
.dash-actions{display:flex;gap:9px;margin-top:16px;flex-wrap:wrap}
.dash-note{font-size:12.5px;color:var(--muted);margin:12px 0 0}
/* booking */
.mode-tabs{display:grid;gap:10px;margin-bottom:18px}
.mode-card{text-align:left;background:#fff;border:1.5px solid var(--line-dark);border-radius:8px;padding:16px 18px;cursor:pointer;width:100%;transition:border-color .2s,background-color .2s;min-width:0}
.mode-card h4{font-family:var(--font-d);font-size:16.5px;font-weight:600;margin:0 0 3px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;min-width:0}
.mode-card h4 .tag{font-family:var(--font-m);font-size:10px;font-weight:500;letter-spacing:.1em;background:#fdf3d3;color:#8a6100;padding:3px 8px;border-radius:999px;text-transform:uppercase;white-space:normal;text-align:center}
.mode-card p{margin:0;color:var(--ink-2);font-size:13.5px}
.mode-card.active{border-color:var(--green);background:#f2faf5}
.rate-box{border:1px solid var(--line-dark);background:#fff;padding:20px;border-radius:8px;min-width:0}
.rate-row{display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px dashed var(--line-dark)}
.rate-row label{font-weight:600;font-size:14px;font-family:var(--font-d)}
.stepper{display:flex;align-items:center;gap:12px}
.stepper button{width:32px;height:32px;border:1px solid var(--line-dark);background:var(--bg);font-size:16px;cursor:pointer;transition:background .2s}
.stepper button:hover{background:var(--bg-soft)}
.stepper b{font-family:var(--font-m);min-width:44px;text-align:center;font-size:14px}
.rate-total{padding-top:13px}
.rate-total .line{display:flex;justify-content:space-between;font-size:13.5px;color:var(--ink-2);padding:3px 0}
.rate-total .line span:last-child{font-family:var(--font-m)}
.rate-total .grand{display:flex;justify-content:space-between;font-family:var(--font-d);font-weight:700;font-size:19px;border-top:1px solid var(--line-dark);margin-top:9px;padding-top:11px}
.rate-total .grand span:last-child{font-family:var(--font-m);color:var(--green-deep)}
.rate-note{font-size:12.5px;color:var(--muted);margin:11px 0 0}
/* phone */
.phone{width:300px;max-width:100%;margin:0 auto;background:var(--ink);padding:10px;box-shadow:0 34px 64px -30px rgba(22,21,15,.45)}
.phone-scr{background:#fff;overflow:hidden}
.phone-top{padding:15px 15px 10px;display:flex;justify-content:space-between;align-items:center}
.phone-top b{font-family:var(--font-d);font-size:14px}
.phone-top span{font-family:var(--font-m);font-size:10px;color:var(--green-deep);letter-spacing:.06em}
.outlet-switch{display:flex;gap:6px;padding:0 12px 12px}
.outlet-switch button{flex:1;font-family:var(--font-d);font-weight:600;font-size:11.5px;padding:8px 2px;border:1px solid var(--line-dark);background:#fff;color:var(--muted);cursor:pointer}
.outlet-switch button.active{background:var(--green);color:#fff;border-color:var(--green)}
.phone-stats{display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:0 12px}
.pstat{background:var(--bg);border:1px solid var(--line);padding:10px 11px}
.pstat span{font-family:var(--font-m);font-size:9.5px;letter-spacing:.08em;color:var(--muted);display:block}
.pstat b{font-family:var(--font-d);font-size:14.5px}
.stream{padding:13px 12px 15px}
.stream h4{font-family:var(--font-m);font-weight:500;font-size:10.5px;letter-spacing:.12em;color:var(--muted);margin:0 0 10px}
.stream-item{display:flex;gap:10px;background:var(--bg);border:1px solid var(--line);padding:10px 11px;margin-bottom:8px;animation:lineIn .4s var(--ease)}
.stream-item .ic{width:30px;height:30px;flex:none;display:grid;place-items:center;color:#fff}
.stream-item b{display:block;font-size:13px;font-family:var(--font-d)}
.stream-item span{font-size:11.5px;color:var(--muted)}
.stream-item time{margin-left:auto;font-size:10.5px;color:var(--muted);white-space:nowrap;font-family:var(--font-m)}
.app-feats{display:grid;gap:9px;margin-top:4px}
.app-feat{display:flex;gap:12px;background:#fff;border:1px solid var(--line-dark);padding:13px 15px;text-align:left;width:100%;cursor:pointer;transition:border-color .25s,background .25s}
.app-feat.active{border-color:var(--green);background:#f2faf5}
.app-feat .sqic{width:34px;height:34px;flex:none;display:grid;place-items:center;color:#fff}
.app-feat h4{font-family:var(--font-d);font-size:15px;margin:0 0 2px}
.app-feat p{margin:0;color:var(--ink-2);font-size:13px}
/* layers */
.layers{display:grid;gap:10px;margin-bottom:16px}
.layer{text-align:left;width:100%;background:#fff;border:1.5px solid var(--line-dark);padding:16px 18px;cursor:pointer;transition:border-color .25s,background .25s}
.layer .lrow{display:flex;justify-content:space-between;align-items:center;gap:12px}
.layer h4{font-family:var(--font-d);font-size:16.5px;margin:0}
.layer .ltag{font-family:var(--font-m);font-size:11px;color:var(--green-deep);border:1px solid #bfe0cd;padding:2px 9px}
.layer p{margin:5px 0 0;color:var(--ink-2);font-size:13.5px}
.layer.active{border-color:var(--green);background:#f2faf5}
.arch-detail{border:1px solid var(--line-dark);background:var(--bg);padding:20px}
.arch-detail h4{font-family:var(--font-d);font-size:18px;margin:0 0 8px}
.arch-detail p{color:var(--ink-2);margin:0 0 14px;font-size:14.5px}
.arch-detail ul{list-style:none;margin:0;padding:0;display:grid;gap:8px}
.arch-detail li{display:flex;gap:10px;font-size:14px;color:var(--ink-2)}
.arch-detail li::before{content:"";width:9px;height:9px;flex:none;background:var(--green);margin-top:6px}
@media(max-width:900px){
  .decide{grid-template-columns:1fr}
  .decide-nav{position:sticky;top:48px;z-index:40;display:grid;grid-template-columns:1fr 1fr;border-radius:8px 8px 0 0}
  .decide-nav button{border-bottom:1px solid var(--line);padding:13px 14px;font-size:14.5px;white-space:normal;justify-content:flex-start}
  .decide-nav button:nth-child(odd){border-right:1px solid var(--line)}
  .decide-nav button:nth-child(3),.decide-nav button:nth-child(4){border-bottom:none}
  .decide-nav button svg{display:none}
  .decide-panels{border-left:1px solid var(--line-dark);border-top:none;border-radius:0 0 8px 8px}
  .panel-grid{grid-template-columns:1fr}
  .panel{scroll-margin-top:180px}
  .panel-photo img{height:220px}
}
/* ================= Five worlds ================= */
.worlds{display:grid;grid-template-columns:repeat(5,1fr);border:1px solid var(--line-dark);background:#fff;border-radius:8px;min-width:0}
.world{padding:26px 22px 30px;border-right:1px solid var(--line);cursor:pointer;background:#fff;text-align:left;font-family:var(--font-b);transition:background-color .2s;width:100%;min-width:0}
.world:last-child{border-right:none}
.world:hover{background:var(--bg-soft)}
.world .wnum{font-family:var(--font-m);font-size:11px;color:var(--muted);letter-spacing:.1em}
.world .wsq{width:15px;height:15px;margin:16px 0 14px;transition:transform .35s var(--ease)}
.world:hover .wsq{transform:rotate(45deg)}
.world h3{font-size:19px;margin-bottom:7px}
.world p{margin:0;color:var(--ink-2);font-size:13.5px;line-height:1.55}
@media(max-width:900px){.worlds{grid-template-columns:1fr 1fr}.world{border-bottom:1px solid var(--line)}.world:nth-child(2n){border-right:none}.world:last-child{grid-column:1/-1;border-bottom:none;border-right:none}}
/* ================= Leakage ================= */
.leak-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(32px,5vw,64px);align-items:start}
.pain{display:flex;gap:16px;padding:22px 0;border-bottom:1px solid var(--line)}
.pain:first-of-type{padding-top:6px}
.pain:last-child{border-bottom:none}
.pain-sq{width:15px;height:15px;flex:none;margin-top:6px}
.pain h3{font-size:18px;margin-bottom:5px}
.pain p{margin:0;color:var(--ink-2);font-size:15px}
.calc{border:1px solid var(--line-dark);background:#fff;padding:clamp(24px,3.4vw,34px);border-radius:8px;min-width:0}
.calc h3{font-size:22px;margin-bottom:6px}
.calc .sub{color:var(--muted);font-size:14px;margin:0 0 8px}
.calc label{display:flex;justify-content:space-between;font-weight:600;font-size:14px;font-family:var(--font-d);margin:18px 0 8px}
.calc label output{font-family:var(--font-m);color:var(--green-deep);font-size:13.5px}
.calc input[type=range]{width:100%;accent-color:var(--green);height:28px}
.calc-out{margin-top:22px;background:#fdf6e0;border:1px solid #ecd88a;padding:20px;text-align:center}
.calc-out span{font-family:var(--font-m);font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--ink-2)}
.calc-out b{display:block;font-family:var(--font-d);font-size:38px;font-weight:600;letter-spacing:-.03em;color:var(--red);margin:4px 0}
.calc-out p{margin:0;font-size:13.5px;color:var(--ink-2)}
@media(max-width:900px){.leak-grid{grid-template-columns:1fr}}
/* ================= Stats ================= */
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid var(--line-dark);background:#fff;border-radius:8px;min-width:0}
.stat{padding:30px 26px 34px;border-right:1px solid var(--line);min-width:0}
.stat:last-child{border-right:none}
.stat b{font-family:var(--font-d);font-size:clamp(38px,4.4vw,54px);font-weight:600;letter-spacing:-.03em;display:block}
.stat span{font-family:var(--font-d);font-weight:600;font-size:15px;display:block;margin-top:6px}
.stat p{margin:4px 0 0;font-size:13.5px;color:var(--muted)}
@media(max-width:900px){.stats-row{grid-template-columns:1fr 1fr}.stat{border-bottom:1px solid var(--line)}.stat:nth-child(2n){border-right:none}.stat:nth-child(3),.stat:nth-child(4){border-bottom:none}}
/* ================= Customers ================= */
.cust-head{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;flex-wrap:wrap;margin-bottom:40px;min-width:0}
@media(min-width:1024px){.cust-head{margin-bottom:48px}}
.cust-head h2{font-size:1.75rem;line-height:2.5rem;font-weight:600}
@media(min-width:1024px){.cust-head h2{font-size:2.5rem;line-height:3rem}}
.cust-progress{height:3px;background:var(--line);margin-bottom:0;overflow:hidden}
.cust-progress i{display:block;height:100%;width:0;background:var(--steel-950)}
.cust{display:grid;grid-template-columns:250px 1fr 1.35fr;border:1px solid var(--line-dark);background:#fff;border-radius:8px;min-width:0}
.cust-nav{display:flex;flex-direction:column;min-width:0}
.cust-nav button{flex:1;text-align:left;background:#fff;border:none;border-bottom:1px solid var(--line);border-right:1px solid var(--line);padding:24px 22px;cursor:pointer;font-family:var(--font-d);font-size:17.5px;font-weight:500;color:var(--muted);transition:background-color .2s,color .2s;display:flex;flex-direction:column;gap:12px;min-width:0;flex-wrap:wrap;overflow-wrap:anywhere}
.cust-nav button:last-child{border-bottom:none}
.cust-nav button .csq{width:13px;height:13px;background:var(--line-dark);transition:background .25s,transform .35s var(--ease)}
.cust-nav button.active{color:var(--ink);background:var(--bg);font-weight:600}
.cust-nav button.active .csq{transform:rotate(45deg)}
.cust-stat{padding:clamp(26px,3.6vw,44px);display:flex;flex-direction:column;border-right:1px solid var(--line)}
.cust-stat .clogo{font-family:var(--font-m);font-size:11px;letter-spacing:.14em;color:var(--muted);text-transform:uppercase}
.cust-stat .cbig{font-family:var(--font-d);font-size:clamp(24px,2.8vw,33px);font-weight:560;letter-spacing:-.025em;line-height:1.18;margin-top:auto;padding-top:36px}
.cust-quote{padding:clamp(26px,3.6vw,44px);color:#fff;display:flex;flex-direction:column;transition:background .5s var(--ease)}
.cust-quote blockquote{font-family:var(--font-d);font-size:clamp(21px,2.5vw,29px);font-weight:560;letter-spacing:-.02em;line-height:1.3;margin:0}
.cust-quote .who{margin-top:auto;padding-top:36px;font-size:14.5px}
.cust-quote .who b{display:block;font-family:var(--font-d);font-size:16px}
.cust-quote .who span{opacity:.85}
@media(max-width:900px){.cust{grid-template-columns:1fr}.cust-nav{flex-direction:row;flex-wrap:wrap}.cust-nav button{flex:1 1 30%;border-right:1px solid var(--line);border-bottom:1px solid var(--line);font-size:14.5px;padding:16px 14px}.cust-nav button:last-child{border-right:none}.cust-stat{border-right:none;border-bottom:1px solid var(--line)}.cust-stat .cbig{padding-top:20px}}
/* ================= Comparison ================= */
.cmp-wrap{border:1px solid var(--line-dark);background:#fff;overflow:hidden;border-radius:8px;min-width:0}
table.cmp{width:100%;border-collapse:collapse;font-size:15px}
table.cmp th,table.cmp td{padding:17px 22px;text-align:left;border-bottom:1px solid var(--line);vertical-align:middle}
table.cmp thead th{font-family:var(--font-d);font-size:15px;font-weight:600;background:var(--bg)}
table.cmp thead th.us{background:var(--ink);color:#fff}
table.cmp thead th.us small{display:block;color:var(--yellow);font-family:var(--font-m);font-weight:400;font-size:10px;letter-spacing:.14em;text-transform:uppercase;margin-top:3px}
table.cmp tbody tr{transition:background .2s}
table.cmp tbody tr:hover{background:var(--bg)}
table.cmp td b{display:block;font-family:var(--font-d);font-size:15.5px}
table.cmp td span{font-size:13px;color:var(--muted)}
table.cmp td.us{background:#f2faf5;font-weight:700}
.yes{color:var(--green-deep);font-size:18px;font-weight:700}
.no{color:var(--red);font-size:16px;font-weight:600}
.mid{color:#a86e00;font-size:14px;font-weight:600}
table.cmp td.mark,table.cmp th.mark{text-align:center;width:150px}
@media(max-width:900px){
  table.cmp thead{display:none}
  table.cmp tr{display:block;border-bottom:1px solid var(--line);padding:13px 18px}
  table.cmp td{display:flex;justify-content:space-between;align-items:center;border-bottom:none;padding:7px 0;gap:14px}
  table.cmp td.mark{width:auto;text-align:right}
  table.cmp td::before{content:attr(data-th);font-family:var(--font-m);font-size:10.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
  table.cmp td.feat::before{content:""}
  table.cmp td.feat{display:block;padding-bottom:3px}
}

/* ================= Steps ================= */
.steps{display:grid;grid-template-columns:repeat(3,1fr);border:1px solid var(--line-dark);background:#fff;border-radius:8px;min-width:0}
.step{padding:28px 26px 32px;border-right:1px solid var(--line)}
.step:last-child{border-right:none}
.step .snum{font-family:var(--font-m);font-size:11px;letter-spacing:.12em;color:var(--muted)}
.step img{width:100%;height:150px;object-fit:cover;margin:18px 0;border:1px solid var(--line)}
.step h3{font-size:21px;margin-bottom:8px}
.step p{color:var(--ink-2);font-size:14.5px;margin:0 0 14px}
.step ul{list-style:none;margin:0;padding:0;display:grid;gap:7px}
.step li{font-size:14px;font-weight:500;color:var(--ink-2);display:flex;gap:10px;align-items:center}
.step li::before{content:"";width:8px;height:8px;flex:none;background:var(--green)}
@media(max-width:900px){.steps{grid-template-columns:1fr}.step{border-right:none;border-bottom:1px solid var(--line)}.step:last-child{border-bottom:none}}
/* ================= Go deeper (playbooks) — light, like Mistral: no dark band ================= */
.deeper{background:var(--bg);color:var(--ink)}
.deeper h2{font-size:1.75rem;line-height:2.5rem;font-weight:600;color:var(--ink);margin-bottom:40px}
@media(min-width:1024px){.deeper h2{font-size:2.5rem;line-height:3rem;margin-bottom:56px}}
.deeper-grid{display:grid;grid-template-columns:repeat(3,1fr);border-top:1px solid var(--line);border-left:1px solid var(--line);border-radius:8px;min-width:0}
.deep-cell{border-right:1px solid var(--line);border-bottom:1px solid var(--line);padding:30px 28px 34px;text-decoration:none;display:flex;flex-direction:column;min-height:300px;transition:background-color .2s;min-width:0;background:var(--bg)}
.deep-cell:hover{background:var(--bg-soft)}
.deep-cell .dsq{width:14px;height:14px;margin-bottom:22px;flex:none}
.deep-cell .dmeta{font-family:var(--font-m);font-size:.75rem;line-height:1rem;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.deep-cell h3{color:var(--ink);font-size:1.5rem;line-height:1.75rem;margin:10px 0 12px}
.deep-cell p{color:var(--ink-2);font-size:14.5px;line-height:1.6;margin:0}
.deep-cell .dgo{margin-top:auto;padding-top:26px;font-family:var(--font-d);font-weight:600;font-size:14.5px;color:var(--ink);display:inline-flex;gap:9px;align-items:center}
.deep-cell .dgo svg{transition:transform .3s var(--ease)}
.deep-cell:hover .dgo svg{transform:translateX(3px)}
@media(max-width:900px){.deeper-grid{grid-template-columns:1fr}.deep-cell{min-height:0}}
/* ================= FAQ ================= */
.faq{max-width:820px;margin:0 auto;border:1px solid var(--line-dark);background:#fff}
.faq-item{border-bottom:1px solid var(--line)}
.faq-item:last-child{border-bottom:none}
.faq-q{width:100%;text-align:left;background:none;border:none;cursor:pointer;padding:20px 24px;font-family:var(--font-d);font-weight:600;font-size:16.5px;color:var(--ink);display:flex;justify-content:space-between;gap:14px;align-items:center;transition:background .2s}
.faq-q:hover{background:var(--bg)}
.faq-q .chev{transition:transform .3s var(--ease);color:var(--green-deep);flex:none;display:grid;place-items:center}
.faq-item.open .faq-q .chev{transform:rotate(45deg)}
.faq-a{max-height:0;overflow:hidden;transition:max-height .35s var(--ease)}
.faq-a p{margin:0;padding:0 24px 22px;color:var(--ink-2);font-size:15px;line-height:1.65}
/* ================= Demo ================= */
.demo-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;min-width:0}
@media(min-width:1024px){.demo-grid{gap:64px}}
.demo-grid h2{font-size:1.75rem;line-height:2.5rem;font-weight:600}
@media(min-width:1024px){.demo-grid h2{font-size:2.5rem;line-height:3rem}}
.demo-grid .lead{color:var(--ink-2);font-size:1rem;line-height:1.5;margin:20px 0 28px;max-width:480px}
.cta-points{display:grid}
.cta-points div{display:flex;gap:13px;align-items:center;font-family:var(--font-d);font-weight:500;font-size:16.5px;padding:15px 0;border-bottom:1px solid var(--line)}
.cta-points div:first-child{border-top:1px solid var(--line)}
.cta-points .csq{width:11px;height:11px;flex:none}
.demo-form{border:1px solid var(--line-dark);background:#fff;padding:clamp(24px,3.4vw,34px);border-radius:8px;min-width:0}
.demo-form h3{font-size:23px;margin-bottom:5px}
.demo-form .sub{color:var(--muted);font-size:14px;margin:0 0 20px}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:13px}
.fgroup{margin-bottom:13px}
.fgroup label{display:block;font-size:13px;font-weight:600;font-family:var(--font-d);margin-bottom:6px}
.fgroup input,.fgroup select{width:100%;padding:12px 13px;border:1px solid var(--line-dark);background:var(--bg);font-family:var(--font-b);font-size:14.5px;color:var(--ink)}
.fgroup input:focus,.fgroup select:focus{outline:2px solid var(--green);outline-offset:1px}
.demo-success{display:none;border:1px solid #bfe0cd;background:#e9f6ee;padding:17px;margin-top:16px;font-size:14.5px;color:var(--ink-2)}
.demo-success.show{display:block}
.demo-success b{color:var(--ink)}
@media(max-width:900px){.demo-grid{grid-template-columns:1fr}.frow{grid-template-columns:1fr}}
/* ================= Footer — Mistral: border-t, divide columns, px-4 py-6 / md:px-6 md:py-10 ================= */
footer{border-top:1px solid var(--line);background:var(--bg)}
.foot-grid{display:grid;grid-template-columns:1.2fr 1fr 1fr 1fr;max-width:1728px;margin:0 auto;min-width:0}
.foot-col{padding:24px 16px;border-right:1px solid var(--line);min-width:0}
@media(min-width:768px){.foot-col{padding:40px 24px}}
.foot-col:last-child{border-right:none}
.foot-col h4{font-family:var(--font-m);font-weight:400;font-size:.75rem;line-height:1rem;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin:0 0 20px}
.foot-col ul{list-style:none;margin:0;padding:0;display:grid;gap:11px}
.foot-col ul a{text-decoration:none;font-family:var(--font-d);font-weight:600;font-size:15.5px;color:#101013}
.foot-col ul a:hover{color:var(--blue)}
.foot-col ul a:active,.foot-col ul a.active{color:var(--orange)}
.foot-brand p{font-size:14.5px;color:var(--ink-2);max-width:300px;margin:16px 0 18px}
.foot-badges{display:flex;gap:8px;flex-wrap:wrap}
.foot-badges span{font-family:var(--font-m);font-size:10px;letter-spacing:.1em;border:1px solid var(--line-dark);border-radius:999px;padding:5px 10px;text-transform:uppercase;color:var(--ink-2)}
.foot-lang{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:20px}
.foot-lang span{font-family:var(--font-m);font-size:.75rem;color:var(--muted)}
.foot-lang button{font-family:var(--font-b);font-size:13px;padding:6px 12px;border:1px solid var(--line-dark);border-radius:999px;background:transparent;color:var(--ink-2);cursor:pointer;transition:background-color .2s,border-color .2s,color .2s}
.foot-lang button:hover{background:var(--bg-soft)}
.foot-lang button.active{background:var(--steel-950);border-color:var(--steel-950);color:#fff}
.foot-mark{max-width:1728px;margin:0 auto;border-top:1px solid var(--line);padding:24px 16px 0;display:flex;justify-content:space-between;align-items:flex-end;gap:24px;overflow:hidden;flex-wrap:wrap}
@media(min-width:768px){.foot-mark{padding:40px 24px 0}}
.foot-mark .copy{font-size:13px;color:var(--muted);padding-bottom:26px;min-width:0}
.big-word{--cell:22px;display:flex;gap:calc(var(--cell)*.7);flex:none;align-items:flex-end;cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
.big-word .px-letter{display:grid;grid-auto-rows:var(--cell)}
.big-word .px-letter i{display:block}
.big-word:focus-visible{outline:2px solid var(--orange);outline-offset:6px}
@keyframes pxwave{0%{background:var(--ink);transform:scale(1)}35%{background:var(--orange);transform:scale(1.22)}100%{background:var(--ink);transform:scale(1)}}
.big-word.waving .px-letter i.lit{animation:pxwave .7s var(--ease-slow) var(--d,0ms) 1}
.stripes{height:120px;display:flex;flex-direction:column}
.stripes i{flex:1;display:block}
@media(max-width:900px){.foot-grid{grid-template-columns:1fr 1fr}.foot-col{border-bottom:1px solid var(--line)}.foot-brand{grid-column:1/-1;border-right:none}.big-word{--cell:12px}.stripes{height:84px}.foot-mark{flex-direction:column;align-items:center;justify-content:center;text-align:center;gap:16px}.foot-mark .copy{padding-bottom:0}}
/* ================= Reveal motion — one-shot, Mistral timings ================= */
.rv{opacity:0;transform:translateY(26px);transition:opacity .2s,transform 1s var(--ease-slow)}
.rv.in{opacity:1;transform:none}
#decide,#worlds,#problem,#stories,#compare,#how,#playbooks,#faq,#demo,#booking,#sync{scroll-margin-top:56px}
@media (prefers-reduced-motion: reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation-duration:.001s!important;animation-iteration-count:1!important;transition-duration:.001s!important}
  .rv{opacity:1;transform:none}
  .marquee-track{animation:none}
  .big-word.waving .px-letter i.lit{animation:none!important}
}

/* ================= MISTRAL SUBPAGE LAYER v1 (2026-11-10) =================
   Legacy design tokens mapped onto the Mistral palette, plus the shared
   subpage / page / faq / blog-details classes and a small Bootstrap subset
   for the views that never had their own stylesheet. Light only. */

/* --- legacy tokens (old views reference these names) --- */
:root{
  --text-primary:#18181b; --text-secondary:#3a3a41; --text-muted:#6d6d78; --text-3:#6d6d78;
  --bg-surface:#ffffff; --bg-surface-solid:#ffffff; --bg-muted:#f5f4ef;
  --border-color:#e4e3de; --gold:#c9a84c; --gold-dim:rgba(201,168,76,.12);
  --shadow-xl:0 20px 40px rgba(24,24,27,.08);
  --font-display:"Inter Tight","Inter",system-ui; --font-body:"Inter",system-ui;
}
body{background:var(--bg);color:var(--ink)}
img{max-width:100%}
a{color:var(--blue)}

/* --- reveal / animation helpers: always visible (no JS dependency) --- */
.gsap-reveal,.reveal-inview{opacity:1 !important;transform:none !important;transition:none}
.js-hover-lift{transition:transform .25s ease,box-shadow .25s ease}
.js-hover-lift:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(24,24,27,.10)}

/* --- icon marker (replaces Font Awesome / Line Awesome <i> glyphs) --- */
.mk{display:inline-block;width:12px;height:12px;background:var(--orange);border-radius:3px;flex:none}
.subpage-icon-box .mk,.mobile-card-icon .mk,.careers-card-icon .mk{width:14px;height:14px}

/* --- old header button class, reused as a CTA inside dedicated views --- */
.h-auth-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--ink);color:#fff;padding:13px 24px;border-radius:999px;font:600 14px/1 var(--font-b);text-decoration:none;border:1px solid var(--ink)}
.h-auth-btn:not(.primary){background:#fff;color:var(--ink);border-color:var(--line)}

/* --- subpage hero + sections (about, mission, contact, solutions, faq, policy) --- */
.subpage-hero{max-width:1120px;margin:0 auto;padding:148px 20px 56px;text-align:center}
.subpage-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border:1px solid var(--line);border-radius:999px;background:#fff;color:var(--ink-2);font:600 11px/1 var(--font-b);letter-spacing:.14em;text-transform:uppercase}
.subpage-title{font:600 clamp(34px,6vw,56px)/1.05 var(--font-d);letter-spacing:-.02em;color:var(--ink);margin:18px 0 14px}
.subpage-title span{color:var(--orange)}
.subpage-subtitle{max-width:660px;margin:0 auto;color:var(--muted);font:400 17px/1.65 var(--font-b)}
.subpage-btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--ink);color:#fff;padding:13px 22px;border-radius:999px;font:600 14px/1 var(--font-b);text-decoration:none;border:1px solid var(--ink)}
.subpage-btn-secondary{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:#fff;border:1px solid var(--line);color:var(--ink);padding:13px 22px;border-radius:999px;font:600 14px/1 var(--font-b);text-decoration:none}
.subpage-btn-text-col{display:flex;flex-direction:column;align-items:center;gap:10px;margin-top:26px}
.subpage-card-section{max-width:1120px;margin:0 auto 56px;padding:56px 20px;background:#fff;border:1px solid var(--line);border-radius:24px}
.subpage-heading{font:600 clamp(26px,4vw,38px)/1.1 var(--font-d);letter-spacing:-.015em;color:var(--ink);margin:0 0 14px}
.subpage-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:28px}
.subpage-feature-card{background:var(--bg-soft);border:1px solid var(--line);border-radius:18px;padding:24px}
.subpage-icon-box{width:44px;height:44px;border-radius:12px;background:var(--ink);color:#fff;display:grid;place-items:center;margin-bottom:14px}
.subpage-card-title{font:600 17px/1.3 var(--font-d);color:var(--ink);margin:0 0 6px}
.subpage-card-desc{color:var(--muted);font:400 14px/1.6 var(--font-b);margin:0}
@media(max-width:820px){.subpage-grid{grid-template-columns:1fr 1fr}.subpage-card-section{padding:40px 20px}}
@media(max-width:560px){.subpage-grid{grid-template-columns:1fr}.subpage-hero{padding-top:128px}}

/* --- testimonials --- */
.eyebrow{font:600 11px/1 var(--font-b);letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.eyebrow.tone-dark{color:var(--ink-2)}
.testimonials-section{max-width:1120px;margin:0 auto 64px;padding:0 20px}
.testimonials-title{font:600 clamp(26px,4vw,38px)/1.1 var(--font-d);letter-spacing:-.015em;color:var(--ink);margin:12px 0 28px}
.testimonials-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;list-style:none;margin:0;padding:0}
.testimonial-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:24px;margin:0}
.testimonial-quote-icon{font:700 40px/1 var(--font-d);color:var(--orange)}
.testimonial-text{color:var(--ink-2);font:400 15px/1.65 var(--font-b);margin:12px 0 18px}
.testimonial-author .author-name{font:600 14px/1.3 var(--font-b);color:var(--ink)}
.testimonial-author .author-role{font:400 13px/1.4 var(--font-b);color:var(--muted)}
@media(max-width:820px){.testimonials-grid{grid-template-columns:1fr}}

/* --- generic marketing page (page.blade.php / support_center) --- */
.page-hero{max-width:1120px;margin:0 auto;padding:148px 20px 56px}
.page-hero-inner{max-width:1120px;margin:0 auto}
.page-hero-grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}
.s-label{font:600 11px/1 var(--font-b);letter-spacing:.14em;text-transform:uppercase;color:var(--muted);margin-bottom:14px}
.hero-title{font:600 clamp(34px,5vw,52px)/1.05 var(--font-d);letter-spacing:-.02em;color:var(--ink);margin:0 0 16px}
.s-desc{color:var(--muted);font:400 16px/1.65 var(--font-b);margin:0 0 22px;max-width:560px}
.cta-row{display:flex;gap:12px;flex-wrap:wrap;margin-top:8px}
.btn-gold{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--gold);color:#18181b;padding:13px 22px;border-radius:999px;font:600 14px/1 var(--font-b);text-decoration:none;border:1px solid var(--gold)}
.btn-outline{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:#fff;border:1px solid var(--line);color:var(--ink);padding:13px 22px;border-radius:999px;font:600 14px/1 var(--font-b);text-decoration:none}
.hero-media img{width:100%;height:auto;border-radius:20px;display:block;box-shadow:0 20px 40px rgba(24,24,27,.10)}
.section-wrap{max-width:1120px;margin:0 auto;padding:56px 20px}
.s-title{font:600 clamp(26px,4vw,38px)/1.1 var(--font-d);letter-spacing:-.015em;color:var(--ink);margin:0 0 12px}
.s-title em{font-style:normal;color:var(--orange)}
.section-header{text-align:center;max-width:640px;margin:0 auto 32px}
.section-sub{font:600 11px/1 var(--font-b);letter-spacing:.14em;text-transform:uppercase;color:var(--muted);margin-bottom:12px}
.section-title{font:600 clamp(26px,4vw,38px)/1.1 var(--font-d);letter-spacing:-.015em;color:var(--ink);margin:0}
.feature-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:28px}
.feature-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:24px}
.feature-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.feature-pill{font:600 11px/1 var(--font-b);letter-spacing:.1em;text-transform:uppercase;color:var(--ink-2);background:var(--bg-soft);border:1px solid var(--line);border-radius:999px;padding:6px 10px}
.feature-title{font:600 17px/1.3 var(--font-d);color:var(--ink);margin:0 0 6px}
.feature-desc{color:var(--muted);font:400 14px/1.6 var(--font-b);margin:0}
.feature-more{color:var(--muted);font:400 13px/1.6 var(--font-b);margin-top:14px;padding-top:14px;border-top:1px solid var(--line)}
.media-split{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:stretch}
.media-card img{width:100%;height:100%;object-fit:cover;border-radius:18px;display:block}
.mini-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:28px}
.card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:24px}
.card-title{font:600 17px/1.3 var(--font-d);color:var(--ink);margin:0 0 6px}
.card-desc{color:var(--muted);font:400 14px/1.6 var(--font-b);margin:0}
@media(max-width:820px){.page-hero-grid,.media-split{grid-template-columns:1fr}.feature-grid{grid-template-columns:1fr 1fr}.grid-2,.mini-grid{grid-template-columns:1fr}}
@media(max-width:560px){.feature-grid{grid-template-columns:1fr}.page-hero{padding-top:128px}}

/* --- FAQ --- */
.faq-nav-tabs{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:0 0 28px}
.faq-tab-btn{padding:10px 18px;border:1px solid var(--line);border-radius:999px;background:#fff;color:var(--ink-2);font:600 13px/1 var(--font-b);cursor:pointer}
.faq-tab-btn.active{background:var(--ink);color:#fff;border-color:var(--ink)}
.faq-pane{display:none}
.faq-pane.active{display:block}

/* --- policy document card --- */
.subpage-doc-card{max-width:860px;margin:0 auto 56px;padding:48px;background:#fff;border:1px solid var(--line);border-radius:24px}
.subpage-doc-card h2{font:600 20px/1.3 var(--font-d);color:var(--ink);margin:32px 0 10px}
.subpage-doc-card h2:first-child{margin-top:0}
.subpage-doc-card h3{font:600 18px/1.3 var(--font-d);color:var(--ink);margin:24px 0 8px}
.subpage-doc-card h3:first-child{margin-top:0}
.subpage-doc-card p{color:var(--ink-2);font:400 15px/1.7 var(--font-b);margin:0 0 14px}
.subpage-doc-card a{color:var(--blue);font-weight:600}
@media(max-width:640px){.subpage-doc-card{padding:28px 20px}}

/* --- legacy blog details (blog_details.blade.php) --- */
.blog-details-section{padding-top:148px;padding-bottom:80px}
.blog-details-wrapper .blog-details__thumb img{width:100%;height:auto;border-radius:16px;display:block}
.blog-details__content .title{font:600 clamp(24px,4vw,34px)/1.15 var(--font-d);color:var(--ink);margin:0 0 14px}
.blog-details__content .date{color:var(--muted);font:400 13px/1.5 var(--font-b)}
.blog-details__desc{color:var(--ink-2);font:400 15px/1.7 var(--font-b)}
.blog-details__desc p{margin:0 0 14px}
.blog-details__share .social-share__title{font:600 15px/1.3 var(--font-d);color:var(--ink)}
.social-list{display:flex;gap:10px;list-style:none;margin:0;padding:0}
.social-list__link{display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#fff;border:1px solid var(--line);color:var(--ink);font:700 13px/1 var(--font-b);text-decoration:none}
.blog-sidebar__widget{background:#fff;border:1px solid var(--line);border-radius:18px;padding:22px}
.blog-sidebar__widget-title{font:600 17px/1.3 var(--font-d);color:var(--ink);margin:0 0 16px}
.blog-sidebar__widget-list{list-style:none;margin:0;padding:0;display:grid;gap:14px}
.blog-sidebar__widget-item{display:flex;gap:12px;align-items:flex-start}
.blog-sidebar__widget-item .thumb img{width:64px;height:64px;object-fit:cover;border-radius:10px;display:block}
.blog-sidebar__widget-item .title{font:600 14px/1.35 var(--font-b);margin:0 0 4px}
.blog-sidebar__widget-item .title a{color:var(--ink);text-decoration:none}
.blog-sidebar__widget-item .date{color:var(--muted);font:400 12px/1.4 var(--font-b)}
.fb-comments{max-width:100%}

/* --- footer legal links row --- */
.foot-legal{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;align-items:center;padding:18px 20px;border-top:1px solid var(--line)}
.foot-legal a{font:500 13px var(--font-b);color:var(--muted);text-decoration:none}
.foot-legal a:hover{color:var(--ink)}
.foot-legal span{color:var(--line)}

/* --- compat: old theme utilities (light meanings after conversion) --- */
.text--primary{color:var(--ink)}
.text--muted{color:var(--muted)}
.text--light{color:var(--ink-2)}
.text-white{color:var(--ink)}
.dark-mode,.dark-card{background:#fff !important;border-color:var(--line) !important}

/* --- Bootstrap subset (classes used by the legacy views) --- */
.container{width:100%;max-width:1120px;margin:0 auto;padding:0 20px}
.row{display:flex;flex-wrap:wrap;margin:0 -10px}
.row>*{padding:0 10px;min-width:0}
.col-12{flex:0 0 100%;max-width:100%}
.col-lg-8,.col-lg-4{flex:0 0 100%;max-width:100%}
@media(min-width:992px){.col-lg-8{flex:0 0 66.666667%;max-width:66.666667%}.col-lg-4{flex:0 0 33.333333%;max-width:33.333333%}}
.d-flex{display:flex}.d-inline-block{display:inline-block}
.gap-1{gap:4px}.gap-2{gap:8px}.gap-3{gap:16px}.gap-4{gap:24px}.gap-8{gap:32px} /* blades use Bootstrap gap-* but Bootstrap is not loaded on this layout; without these, flex buttons touch */
.flex-wrap{flex-wrap:wrap}
.justify-content-center{justify-content:center}.justify-content-between{justify-content:space-between}
.align-items-center{align-items:center}.align-self-center{align-self:center}
.mb-0{margin-bottom:0}.mb-2{margin-bottom:8px}.mb-3{margin-bottom:16px}.mb-4{margin-bottom:24px}
.mt-4{margin-top:24px}.mt-5{margin-top:48px}
.mt-lg-0{margin-top:48px}
@media(min-width:992px){.mt-lg-0{margin-top:0}}
.me-1{margin-right:4px}.me-2{margin-right:8px}.me-3{margin-right:16px}
@media(min-width:576px){.me-sm-3{margin-right:16px}}
.pb-3{padding-bottom:16px}.py-5{padding-top:48px;padding-bottom:48px}
.pt-120{padding-top:120px}.pb-120{padding-bottom:80px}
.text-center{text-align:center}.w-100{width:100%}.rounded{border-radius:12px}
.fw-bold{font-weight:700}.fs-1{font-size:2.5rem}.fs-5{font-size:1.25rem}
.text-decoration-none{text-decoration:none}.border-0{border:0}
.bg-light{background:var(--bg-soft)}.text-dark{color:var(--ink)}
.btn--primary{background:var(--ink);color:#fff}
.btn-outline--danger{background:transparent;border:1px solid var(--red);color:var(--red);border-radius:999px;padding:10px 18px}
.badge{display:inline-flex;align-items:center;padding:4px 10px;border-radius:999px;background:var(--bg-soft);border:1px solid var(--line);font:600 12px/1 var(--font-b);color:var(--ink-2)}
.form-control{display:block;width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:#fff;font:400 15px/1.5 var(--font-b);color:var(--ink)}
.form-control:focus{outline:2px solid var(--orange);outline-offset:0;border-color:var(--orange)}
.form-label{display:block;font:600 13px/1.4 var(--font-b);color:var(--ink-2);margin-bottom:6px}
textarea.form-control{resize:vertical;min-height:120px}


/* ============ Mistral page + form system — redesign 2026-11-10 ============
   One decision, one place: every redesigned subpage body uses ONLY these
   classes plus the homepage components already in this file (.btn, .sec,
   .sec-head, .wrap, .chip, .link-arrow). Per-view <style> blocks were
   deleted, not extended. Homepage (mistral_home.blade.php) is untouched. */
.pg-hero{background:var(--bg-soft);border-bottom:1px solid var(--line);padding:104px 16px 56px;text-align:center}
@media(min-width:1024px){.pg-hero{padding:144px 40px 72px}}
.pg-hero h1{font-size:2.5rem;line-height:3rem;max-width:900px;margin:0 auto}
@media(min-width:1024px){.pg-hero h1{font-size:3.5rem;line-height:3.75rem}}
.pg-hero h1 .accent{color:var(--orange)}
.pg-hero .lede{color:var(--ink-2);font-size:1rem;line-height:1.6;max-width:640px;margin:20px auto 0}
.pg-hero .cta-row{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:28px}
.pg-hero .hero-media{max-width:1000px;margin:40px auto 0;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff}
.pg-hero .hero-media img{width:100%;height:auto;display:block}
.card-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:900px){.card-grid{grid-template-columns:1fr 1fr}}
@media(max-width:560px){.card-grid{grid-template-columns:1fr}}
.m-card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:24px;min-width:0}
.m-card h3{font-size:1.25rem;line-height:1.5rem;margin:0 0 8px}
.m-card p{color:var(--muted);font-size:.95rem;line-height:1.6;margin:0}
.m-card .mk{width:44px;height:44px;border-radius:12px;background:var(--steel-950);color:#fff;display:grid;place-items:center;margin-bottom:16px;font-family:var(--font-d);font-weight:700;font-size:18px}
.field{margin-bottom:20px}
.field>label{display:block;font-family:var(--font-d);font-weight:600;font-size:.9rem;color:var(--ink);margin-bottom:8px}
.field .req{color:var(--red)}
.input,.textarea,.select{width:100%;min-height:48px;padding:12px 14px;border:1px solid var(--line-dark);border-radius:6px;background:#fff;color:var(--ink);font-family:var(--font-b);font-size:1rem;line-height:1.5;transition:border-color .2s,box-shadow .2s}
.textarea{min-height:120px;resize:vertical}
.input:focus,.textarea:focus,.select:focus{outline:none;border-color:var(--orange);box-shadow:0 0 0 3px rgba(255,130,4,.18)}
.input::placeholder,.textarea::placeholder{color:var(--muted)}
.input.is-invalid,.textarea.is-invalid,.select.is-invalid{border-color:var(--red)}
.input.is-invalid:focus,.textarea.is-invalid:focus,.select.is-invalid:focus{box-shadow:0 0 0 3px rgba(229,19,0,.15)}
.field-err{color:var(--red);font-size:.85rem;line-height:1.4;margin-top:6px}
.field-hint{color:var(--muted);font-size:.85rem;line-height:1.4;margin-top:6px}
.check{display:flex;gap:10px;align-items:flex-start;font-size:.95rem;color:var(--ink-2)}
.check input{width:20px;height:20px;flex:none;margin-top:2px;accent-color:var(--steel-950)}
.alert{border:1px solid var(--line-dark);border-radius:6px;padding:14px 16px;font-size:.95rem;line-height:1.5;margin-bottom:20px}
.alert-success{background:#eef7f1;border-color:#bfe3cf;color:var(--green-deep)}
.alert-error{background:#fdecea;border-color:#f5c6c0;color:var(--red-dark)}
.alert-info{background:#eef4fd;border-color:#c3d9f7;color:#144a8a}
.prose{max-width:720px;margin:0 auto}
.prose h2{margin:40px 0 12px}
.prose h3{margin:32px 0 10px}
.prose p,.prose li{color:var(--ink-2);line-height:1.7}
.prose ul,.prose ol{padding-left:24px}
.prose a{color:var(--ink);text-underline-offset:3px}
.tbl{width:100%;border-collapse:collapse;font-size:.95rem}
.tbl th,.tbl td{text-align:left;padding:12px;border-bottom:1px solid var(--line);vertical-align:top}
.tbl th{font-family:var(--font-d);font-weight:600;font-size:.85rem;color:var(--muted)}
.tbl td b{font-family:var(--font-d)}
.tbl tr:last-child td{border-bottom:none}
.m-tag{display:inline-flex;align-items:center;padding:4px 10px;border:1px solid var(--line-dark);border-radius:999px;background:#fff;font-family:var(--font-m);font-size:11px;letter-spacing:.08em;color:var(--ink-2);text-transform:uppercase}
.m-steps{list-style:none;margin:0;padding:0;display:grid;gap:12px;counter-reset:step}
.m-steps li{counter-increment:step;display:flex;gap:14px;background:#fff;border:1px solid var(--line);border-radius:12px;padding:18px 20px;align-items:flex-start}
.m-steps li::before{content:counter(step);flex:none;width:32px;height:32px;border-radius:50%;background:var(--steel-950);color:#fff;display:grid;place-items:center;font-family:var(--font-d);font-weight:700;font-size:14px}
.back-link{display:inline-flex;align-items:center;gap:8px;font-family:var(--font-d);font-weight:600;font-size:.95rem;text-decoration:none;color:var(--ink-2)}
.back-link:hover{color:var(--ink)}
.empty{text-align:center;padding:64px 16px;color:var(--muted)}
.empty h3{color:var(--ink);margin-bottom:8px}
.auth-wrap{max-width:480px;margin:0 auto;padding:104px 16px 64px}
.auth-card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:32px}
@media(max-width:560px){.auth-card{padding:24px}}
.auth-card h1{font-size:1.75rem;line-height:2.25rem;text-align:center}
.auth-card .auth-sub{text-align:center;color:var(--muted);font-size:.95rem;line-height:1.6;margin:12px 0 28px}
.auth-links{display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:.9rem;margin-top:4px}
.auth-links a{color:var(--ink-2);text-decoration:none}
.auth-links a:hover{color:var(--ink)}
.auth-alt{text-align:center;color:var(--muted);font-size:.9rem;margin:24px 0 0}
.auth-alt a{color:var(--ink);text-underline-offset:3px}
.btn-block{width:100%}
:focus-visible{outline:2px solid var(--orange);outline-offset:2px}
@media (prefers-reduced-motion: reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
/* ============ end Mistral page + form system ============ */

    @endverbatim
    </style>
    @stack('style-lib')
    @stack('style')
</head>
<body>
@if(app(\App\Services\VendorContext::class)->isVendorSite())
    @include('theme::partials.vendor_header')
@else
<header class="site" id="siteHeader">
  <nav class="nav" aria-label="Main">
    <a class="logo" href="/" aria-label="PixelGo HMS home">
      <img class="logo-mark" src="data:image/svg+xml,%3Csvg%20xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg'%20viewBox%3D'0%200%2064%2064'%3E%3Crect%20width%3D'64'%20height%3D'64'%20rx%3D'14'%20fill%3D'%23101013'%2F%3E%3Crect%20x%3D'16'%20y%3D'8'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'24'%20y%3D'8'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'32'%20y%3D'8'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'40'%20y%3D'8'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'8'%20y%3D'16'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'16'%20y%3D'16'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'24'%20y%3D'16'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'32'%20y%3D'16'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'40'%20y%3D'16'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'48'%20y%3D'16'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'8'%20y%3D'24'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'16'%20y%3D'24'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ffaf01'%2F%3E%3Crect%20x%3D'24'%20y%3D'24'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'32'%20y%3D'24'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'40'%20y%3D'24'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ffaf01'%2F%3E%3Crect%20x%3D'48'%20y%3D'24'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'8'%20y%3D'32'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'16'%20y%3D'32'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'24'%20y%3D'32'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'32'%20y%3D'32'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'40'%20y%3D'32'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'48'%20y%3D'32'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'8'%20y%3D'40'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'16'%20y%3D'40'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ffaf01'%2F%3E%3Crect%20x%3D'24'%20y%3D'40'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'32'%20y%3D'40'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'40'%20y%3D'40'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ffaf01'%2F%3E%3Crect%20x%3D'48'%20y%3D'40'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'8'%20y%3D'48'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'16'%20y%3D'48'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'40'%20y%3D'48'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3Crect%20x%3D'48'%20y%3D'48'%20width%3D'8'%20height%3D'8'%20fill%3D'%23ff8204'%2F%3E%3C%2Fsvg%3E" alt="" width="27" height="27" aria-hidden="true">
      <span class="logo-txt">PixelGo<small>HMS</small></span>
    </a>
    <div class="nav-links">
      <a href="/#decide">Platform</a>
      <a href="/#worlds">Modules</a>
      <a href="/blog">Blog</a>
      <a href="/faq">FAQ</a>
      <a href="/contact">Contact</a>
    </div>
    <div class="nav-right">
      <a class="nav-touch" href="/faq">FAQ</a>
      <a class="nav-cta" href="/#demo"><span class="cta-long">Book a demo</span><span class="cta-short">Demo</span> <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      <button class="burger" id="burger" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
        <span class="pixmark" aria-hidden="true"><i style="background:var(--yellow)"></i><i style="background:var(--orange)"></i><i style="background:var(--red)"></i><i style="background:var(--orange)"></i><i style="background:var(--red)"></i><i style="background:var(--orange-deep)"></i><i style="background:var(--red)"></i><i style="background:var(--orange-deep)"></i><i style="background:#c4001d"></i></span>
      </button>
    </div>
  </nav>
  <div class="nav-center" aria-hidden="true"><span>MENU</span></div>
  <div class="mobile-menu" id="mobileMenu">
    <nav class="mm-rows" aria-label="Mobile">
    <a href="/#decide">Platform <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
    <a href="/#worlds">Modules <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
    <a href="/blog">Blog <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
    <a href="/faq">FAQ</a>
    <a href="/contact">Contact</a>
    <a href="/vendor">Vendor Login</a>
    </nav>
    <div class="mm-ctas">
      <a class="btn" href="/#demo">Book a demo <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
      <a class="btn btn-ghost" href="/register-your-business">Register your business <svg class="px-chev" width="18" height="18" viewBox="0 0 30 30" fill="none" aria-hidden="true"><path d="M12.9995 25H8.99951V21H12.9995V25Z" fill="currentColor"/><path d="M16.9995 21H12.9995V17H16.9995V21Z" fill="currentColor"/><path d="M20.9995 17H16.9995V13H20.9995V17Z" fill="currentColor"/><path d="M16.9995 13H12.9995V9H16.9995V13Z" fill="currentColor"/><path d="M12.9995 9H8.99951V5H12.9995V9Z" fill="currentColor"/></svg></a>
    </div>
  </div>
</header>
@endif

    <main class="main-wrapper">
        @yield('content')
    </main>

@if(app(\App\Services\VendorContext::class)->isVendorSite())
    @include('theme::partials.vendor_footer')
@else
<!-- ================= FOOTER ================= -->
<footer>
  <div class="foot-grid">
    <div class="foot-col foot-brand">
      <a class="logo" href="/" style="padding:0;border:none">
        <span class="pixmark" aria-hidden="true"><i style="background:var(--yellow)"></i><i style="background:var(--orange)"></i><i style="background:var(--red)"></i><i style="background:var(--orange)"></i><i style="background:var(--red)"></i><i style="background:var(--orange-deep)"></i><i style="background:var(--red)"></i><i style="background:var(--orange-deep)"></i><i style="background:#c4001d"></i></span>
        <span class="logo-txt">PixelGo<small>HMS</small></span>
      </a>
      <p>The all-in-one operating system for hotels &amp; resorts, room bookings, POS and automated billing in one unified platform.</p>
      <div class="foot-badges"><span>DPDP Act 2023 Compliant</span><span>Pan-India</span><span>Cloud Sync</span></div>
      <div class="foot-lang" id="footLang">
        <span>Language</span>
        <button type="button" class="active">English</button>
        <button type="button">हिन्दी</button>
        <button type="button">मराठी</button>
      </div>
    </div>
    <div class="foot-col">
      <h4>Build with us</h4>
      <ul>
        <li><a href="/#worlds">Business Modules</a></li>
        <li><a href="/solutions/hotels">Hotel Management</a></li>
        <li><a href="/solutions/restaurant">Restaurant POS</a></li>
        <li><a href="/solutions/resort">Resort Management</a></li>
        <li><a href="/solutions/bar">Bar System</a></li>
      </ul>
    </div>
    <div class="foot-col">
      <h4>Dive deeper</h4>
      <ul>
        <li><a href="/mobile-app">Staff &amp; Vendor App</a></li>
        <li><a href="/analytics-dashboard">Analytics Dashboard</a></li>
        <li><a href="/blog">Blog &amp; Tech Notes</a></li>
        <li><a href="/solutions/banquet-hall-lawn">Banquet &amp; Events</a></li>
        <li><a href="/faq">FAQ</a></li>
      </ul>
    </div>
    <div class="foot-col">
      <h4>Company</h4>
      <ul>
        <li><a href="/about">About PixelGo</a></li>
        <li><a href="/mission">Our Mission</a></li>
        <li><a href="/careers">Careers</a></li>
        <li><a href="/partner-program">Partner Program</a></li>
        <li><a href="/support-center">Support Center</a></li>
        <li><a href="/register-your-business">Register Now</a></li>
        <li><a href="/reseller/register">Become a Reseller</a></li>
        <li><a href="/vendor">Vendor Login</a></li>
      </ul>
    </div>
  </div>
  <div class="foot-legal">
    <a href="/policy/privacy-policy">Privacy Policy</a><span>·</span>
    <a href="/policy/terms-of-service">Terms of Service</a><span>·</span>
    <a href="/policy/refund-and-cancellation-policy">Refund Policy</a><span>·</span>
    <a href="/policy/disclaimer">Disclaimer</a><span>·</span>
    <a href="/cookie-policy">Cookie Policy</a><span>·</span>
    <a href="/privacy/my-data">My Data (DPDP)</a>
  </div>
  <div class="foot-mark">
    <span class="copy">PixelGo HMS © 2026 · Hotels · Restaurants · Bars · Resorts · Banquets: one dashboard.</span>
    <div class="big-word" role="button" tabindex="0" aria-label="PixelGo">
      <span class="px-letter" style="grid-template-columns:repeat(3,var(--cell))"><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i><i></i><i style="background:var(--ink)"></i><i></i><i></i></span>
      <span class="px-letter" style="grid-template-columns:repeat(1,var(--cell))"><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i></span>
      <span class="px-letter" style="grid-template-columns:repeat(5,var(--cell))"><i style="background:var(--ink)"></i><i></i><i></i><i></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i></i><i></i><i style="background:var(--ink)"></i><i></i><i></i><i></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i></i><i></i><i style="background:var(--ink)"></i></span>
      <span class="px-letter" style="grid-template-columns:repeat(4,var(--cell))"><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i></i><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i></i><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i></span>
      <span class="px-letter" style="grid-template-columns:repeat(1,var(--cell))"><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i></span>
      <span class="px-letter" style="grid-template-columns:repeat(4,var(--cell))"><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i></i><i></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i></span>
      <span class="px-letter" style="grid-template-columns:repeat(4,var(--cell))"><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i></i><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i><i></i><i style="background:var(--ink)"></i><i></i><i style="background:var(--ink)"></i><i style="background:var(--ink)"></i><i></i></span>
    </div>
  </div>
  <div class="stripes" aria-hidden="true">
    <i style="background:var(--yellow)"></i>
    <i style="background:var(--orange)"></i>
    <i style="background:var(--orange-deep)"></i>
    <i style="background:var(--red)"></i>
    <i style="background:#c4001d"></i>
  </div>
</footer>
@endif

    <script>
    @verbatim
(function(){
"use strict";
var $=function(s,c){return (c||document).querySelector(s)};
var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
/* Mobile menu — Mistral mechanics: panel slides in from the right (.35s,
   power3.out open / power3.in close), header centre swaps to MENU, grid
   icon morphs to a pixel X, body scroll locks. */
var burger=$("#burger"),mMenu=$("#mobileMenu"),siteHeader=$("#siteHeader");
function setMenu(o){if(!mMenu)return;mMenu.classList.toggle("open",o);if(siteHeader)siteHeader.classList.toggle("menu-open",o);if(burger)burger.setAttribute("aria-expanded",o);document.body.style.overflow=o?"hidden":"";}
if(burger&&mMenu){
  burger.addEventListener("click",function(){setMenu(!mMenu.classList.contains("open"))});
  $$("#mobileMenu a").forEach(function(a){a.addEventListener("click",function(){setMenu(false)})});
  document.addEventListener("keydown",function(e){if(e.key==="Escape"){setMenu(false)}});
}
/* Reveal on scroll (one-shot) */
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}})},{threshold:.1,rootMargin:"0px 0px -5% 0px"});
$$(".rv").forEach(function(el){io.observe(el)});
setTimeout(function(){var vh=window.innerHeight;$$(".rv:not(.in)").forEach(function(el){var r=el.getBoundingClientRect();if(r.top<vh*1.4&&r.bottom>-vh*.4)el.classList.add("in")})},2400);
/* Footer language switcher */
$$("#footLang button").forEach(function(b){
  b.addEventListener("click",function(){
    $$("#footLang button").forEach(function(x){x.classList.remove("active")});
    b.classList.add("active");
  });
});
/* Footer: mark the current page's link active (orange) */
$$(".foot-col ul a").forEach(function(a){
  var h=a.getAttribute("href")||"";
  if(h===location.pathname||(location.pathname==="/"&&h.indexOf("/#")===0))a.classList.add("active");
});
/* Footer wordmark: tap/click pixel-wave, left to right, Mistral orange */
var bw=$(".big-word");
if(bw){
  function wave(){
    if(window.matchMedia("(prefers-reduced-motion: reduce)").matches)return;
    var cols=0;
    $$(".px-letter",bw).forEach(function(L){
      var m=(L.getAttribute("style")||"").match(/repeat\((\d+)/);
      var w=m?+m[1]:1;
      Array.prototype.forEach.call(L.children,function(c,i){
        if(!c.getAttribute("style"))return;
        c.classList.add("lit");
        c.style.setProperty("--d",((cols+i%w)*26)+"ms");
      });
      cols+=w;
    });
    bw.classList.remove("waving");void bw.offsetWidth;bw.classList.add("waving");
    clearTimeout(bw._wt);bw._wt=setTimeout(function(){bw.classList.remove("waving")},cols*26+800);
  }
  bw.addEventListener("click",wave);
  bw.addEventListener("keydown",function(e){if(e.key==="Enter"||e.key===" "){e.preventDefault();wave()}});
}
})();
    @endverbatim
    </script>
    @stack('script-lib')
    @stack('script')
</body>
</html>
