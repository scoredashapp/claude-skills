<?php
/**
 * Digital Wedding Invitation  –  single-file (PHP + CSS + JS)
 *
 * Usage:
 *   index.php?YOUR_INVITATION_KEY
 *   index.php?code=YOUR_INVITATION_KEY
 *
 * The key decides the data (API => JSON). Change key = change invitation.
 * Assets (put next to this file):  assets/cover.webp  assets/intro.mp4
 */

const API_URL = 'https://shagunshurwat.hemnity.in/api.php';

/* ---------- read invitation key + guest name ----------
 *  index.php?KEY            index.php?KEY/?Amit%20Kumar
 *  index.php?code=KEY&name=Amit
 */
function parse_req(): array {
    $qs = (string) ($_SERVER['QUERY_STRING'] ?? '');
    $code = ''; $guest = '';
    if (isset($_GET['code'])) $code = (string) $_GET['code'];
    elseif (preg_match('/^[\/?&]*([A-Za-z0-9]{8,64})/', $qs, $m)) $code = $m[1];
    foreach (['name', 'to', 'guest'] as $k) if (isset($_GET[$k]) && is_string($_GET[$k])) { $guest = $_GET[$k]; break; }
    if ($guest === '' && $code !== '' && preg_match('/^[\/?&]*' . preg_quote($code, '/') . '[\/?&=]*([^&]*)/', $qs, $m)) {
        $guest = urldecode($m[1]);
        if (preg_match('/^(?:name|to|guest)=(.*)$/i', $guest, $mm)) $guest = $mm[1];
    }
    $guest = trim(preg_replace('/\s+/', ' ', strip_tags(str_replace(['+', '_'], ' ', $guest))));
    $guest = mb_substr($guest, 0, 40);
    return [preg_replace('/[^A-Za-z0-9]/', '', $code), $guest];
}
function get_code(): string { return parse_req()[0]; }

/* ---------- JSON proxy  (index.php?<key>&json=1) ---------- */
if (isset($_GET['json'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $code = get_code();
    if ($code === '') { http_response_code(400); echo '{"error":"Invitation key missing"}'; exit; }

    $url = API_URL . '?code=' . urlencode($code);
    $body = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; InviteViewer/1.0)',
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        if (PHP_VERSION_ID < 80000) curl_close($ch);
    }
    if ($body === false || $body === '') {
        $body = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 15, 'header' => "User-Agent: Mozilla/5.0 (compatible; InviteViewer/1.0)\r\nAccept: application/json\r\n"]]));
    }
    $j = $body ? json_decode($body, true) : null;
    if (!is_array($j) || empty($j['wedding'])) {
        http_response_code(404);
        echo '{"error":"Invitation not found"}';
        exit;
    }
    echo json_encode($j, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

[$code, $guest] = parse_req();
$self = htmlspecialchars(basename(__FILE__), ENT_QUOTES);
?><!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#f6d9c8">
<title>Wedding Invitation</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Tiro+Devanagari+Hindi&display=swap" rel="stylesheet">
<style>
:root{--ink:#5b1620;--ink-soft:#7a3a3f;--gold:#a8791c;--gold-2:#d4a537;--cream:#fbf1dc;--rose:#c2475a;--A:assets/a/}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html,body{height:100%;overflow:hidden;background:#2a1318;font-family:'Cormorant Garamond',Georgia,serif;color:var(--ink)}
body{position:fixed;inset:0}
img{-webkit-user-drag:none;user-select:none}
#app{position:absolute;top:0;bottom:0;left:50%;width:min(100vw,56.25vh);width:min(100vw,56.25dvh);transform:translateX(-50%);overflow:hidden;background:#000;box-shadow:0 0 80px rgba(0,0,0,.6)}
#bg{position:absolute;inset:0;background:url(assets/cover.webp) center/cover;filter:blur(28px) brightness(.85);transform:scale(1.15)}

/* ===== main scroller: page 1 (video) + page 2 (details) ===== */
#main{position:absolute;inset:0;overflow-y:hidden;overflow-x:hidden;-webkit-overflow-scrolling:touch;scrollbar-width:none}
#main::-webkit-scrollbar{display:none}
#main.on{overflow-y:auto}
#p1{position:relative;height:100%;width:100%;overflow:hidden;background:#000}
#blend{position:absolute;left:0;right:0;bottom:-1px;height:24%;z-index:11;pointer-events:none;opacity:0;transition:opacity 2s ease;background:linear-gradient(to bottom,rgba(251,241,220,0),rgba(251,241,220,.85) 70%,#fbf1dc)}
#blend.on{opacity:1}

/* ===== STAGE (video-sized) ===== */
#stage{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);container-type:size;overflow:hidden;background:#000}
#video{position:absolute;inset:0;width:100%;height:100%;object-fit:fill;display:block}

/* ===== cover + ripple ===== */
#cover{position:absolute;inset:0;z-index:50;background:#e9c9d0 url(assets/cover.webp) center/cover;cursor:pointer;overflow:hidden;transition:opacity 1.2s ease}
#gline{position:absolute;left:0;right:0;top:9%;text-align:center;color:#fff;padding:0 24px;pointer-events:none;text-shadow:0 2px 12px rgba(120,40,60,.85),0 0 22px rgba(255,200,150,.9)}
#gline small{display:block;font:700 11px 'Cinzel',serif;letter-spacing:.28em}
#gline b{display:block;font:700 30px/1.15 'Cinzel',serif;margin-top:6px;word-break:break-word}
.dear{font:700 20px 'Cinzel',serif;color:var(--ink);margin-bottom:4px;word-break:break-word}
#cover.gone{opacity:0;pointer-events:none}
.hint{position:absolute;width:0;height:0;pointer-events:none}
.hint i{position:absolute;left:0;top:0;width:90px;height:90px;margin:-45px 0 0 -45px;border-radius:50%;border:2px solid rgba(255,255,255,.95);
  box-shadow:0 0 18px rgba(255,214,140,.9),inset 0 0 14px rgba(255,214,140,.6);opacity:0;animation:hint 2.4s cubic-bezier(.2,.6,.3,1) infinite}
.hint i:nth-child(2){animation-delay:.8s}.hint i:nth-child(3){animation-delay:1.6s}
@keyframes hint{0%{transform:scale(.25);opacity:.95}100%{transform:scale(2.6);opacity:0}}
.hint b{position:absolute;left:0;top:0;width:16px;height:16px;margin:-8px 0 0 -8px;border-radius:50%;background:radial-gradient(circle,#fff 0,rgba(255,226,170,.9) 45%,transparent 70%);animation:beat 1.6s ease-in-out infinite}
@keyframes beat{50%{transform:scale(1.6)}}
.hint span{position:absolute;left:0;top:62px;transform:translateX(-50%);white-space:nowrap;font:700 13px 'Cinzel',serif;letter-spacing:.22em;color:#fff;text-shadow:0 1px 6px rgba(120,40,60,.8),0 0 14px rgba(255,200,150,.9);animation:fade 1.8s ease-in-out infinite}
@keyframes fade{50%{opacity:.45}}
.ripple{position:absolute;border-radius:50%;pointer-events:none;width:30px;height:30px;margin:-15px 0 0 -15px;border:3px solid rgba(255,255,255,.95);
  background:radial-gradient(circle,rgba(255,236,200,.55),rgba(255,236,200,0) 70%);box-shadow:0 0 30px rgba(255,214,140,.9);animation:rip 1.1s cubic-bezier(.15,.7,.3,1) forwards}
@keyframes rip{to{transform:scale(34);opacity:0;border-width:1px}}

/* ===== PAGE 1 card: only groom & bride details ===== */
#card{position:absolute;z-index:10;left:12%;right:12%;top:27.5%;bottom:21.5%;opacity:0;visibility:hidden;transition:opacity 1.3s ease;
  display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;font-size:3.7cqw;line-height:1.25}
#card.show{opacity:1;visibility:visible}
.shloka{font-family:'Tiro Devanagari Hindi',serif;color:var(--gold);font-size:4cqw}
.kicker{font-family:'Cinzel',serif;font-weight:500;letter-spacing:.28em;font-size:2.5cqw;color:var(--gold);text-transform:uppercase}
.c-name{font-family:'Cinzel',serif;font-weight:700;color:var(--ink);font-size:6.6cqw;line-height:1.1;margin:.7cqw 0}
.c-par{font-weight:600;font-size:3.5cqw;color:var(--ink-soft)}
.c-adr{font-style:italic;font-size:3.2cqw;color:var(--ink-soft);white-space:pre-line}
.c-weds{font:italic 600 5cqw 'Cormorant Garamond',serif;color:var(--gold);margin:2.2cqw 0;display:flex;align-items:center;gap:2cqw;width:80%}
.c-weds:before,.c-weds:after{content:'';flex:1;height:1px;background:linear-gradient(90deg,transparent,var(--gold-2),transparent)}
#down{position:absolute;z-index:12;left:50%;bottom:calc(3% + env(safe-area-inset-bottom));transform:translateX(-50%);display:none;text-align:center;color:var(--ink);
  font:700 11px 'Cinzel',serif;letter-spacing:.25em;pointer-events:none;transition:opacity .5s}
#down b{display:block;font-size:24px;line-height:14px;animation:bob 1.3s ease-in-out infinite}
@keyframes bob{50%{transform:translateY(6px)}}

/* ===== PAGE 2 ===== */
#p2{position:relative;width:100%}
.wrap{position:relative;margin:0 auto;padding:0 46px;min-height:100vh;overflow:hidden;
  background:radial-gradient(90% 30% at 50% 100%,#f6e3c0,transparent 70%),var(--cream);
  box-shadow:0 0 60px rgba(0,0,0,.35)}
.bd{position:absolute;top:0;bottom:0;width:42px;z-index:3;pointer-events:none;
  background:var(--A) url(assets/a/redstrip.webp) 0 0/12px auto repeat-y,url(assets/a/vine.webp) 12px 0/30px auto repeat-y}
.bd{background:url(assets/a/redstrip.webp) 0 0/11px auto repeat-y,url(assets/a/vine.webp) 11px 0/31px auto repeat-y}
.bd{-webkit-mask-image:linear-gradient(transparent 0,#000 150px);mask-image:linear-gradient(transparent 0,#000 150px)}
.bd.l{left:0}.bd.r{right:0;transform:scaleX(-1)}
.sec{padding:18px 0;text-align:center;position:relative}
.rv{opacity:0;transition:opacity .9s ease,transform 1s cubic-bezier(.2,.85,.25,1),clip-path 1.2s ease;will-change:transform,opacity}
.rv-up{transform:translateY(38px)}
.rv-pop{transform:scale(.7) rotate(-5deg)}
.rv-bloom{transform:scale(.3) rotate(-18deg)}
.rv-left{transform:translateX(-52px)}
.rv-right{transform:translateX(52px)}
.rv-draw{transform:scaleX(.25);clip-path:inset(0 50% 0 50%)}
.rv.in{opacity:1;transform:none;clip-path:inset(0 0 0 0)}
.hd{display:block;width:100%;height:auto;margin:6px auto}
.hd.s{width:82%}
.toran{display:block;width:104%;margin:0 -2% 0;max-width:none;height:auto}
.kick{font-family:'Cinzel',serif;font-weight:500;letter-spacing:.3em;font-size:11px;color:var(--gold);text-transform:uppercase;margin:6px 0}
.ttl{font-family:'Cinzel',serif;font-weight:700;color:var(--ink);font-size:20px;letter-spacing:.06em;line-height:1.2}
.names{font-family:'Cinzel',serif;font-weight:700;font-size:34px;line-height:1.1;color:var(--ink);margin:8px 0}
.names em{display:block;font:italic 600 24px 'Cormorant Garamond',serif;color:var(--gold);margin:3px 0}
.msg{font-style:italic;font-weight:600;font-size:19px;color:var(--ink-soft);margin:8px 0;line-height:1.3}
.when{font-weight:700;font-size:20px}.when small{display:block;font-size:17px;color:var(--ink-soft);font-weight:600}
.txt{font-size:17px;color:var(--ink-soft);line-height:1.3;font-weight:600;white-space:pre-line}
.ico{display:block;margin:0 auto}
/* frames */
.fr{position:relative;width:100%;margin:0 auto}
.fr .f{position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:2}
.fr .ph{position:absolute;object-fit:cover;z-index:1;cursor:zoom-in;background:#e8d3a8}
.fr-arch{aspect-ratio:191/246}.fr-arch .ph{left:14%;top:15%;width:72%;height:67%;border-radius:50% 50% 0 0/30% 30% 0 0}
.fr-circle{aspect-ratio:196/202}.fr-circle .ph{left:17%;top:16%;width:66%;height:68%;border-radius:50%}
.fr-rect{aspect-ratio:155/231}.fr-rect .ph{left:13%;top:12%;width:74%;height:76%}
.pair{display:grid;grid-template-columns:1fr 1fr;gap:6px}
.pair .lbl{font:500 10px 'Cinzel',serif;letter-spacing:.3em;color:var(--gold);text-transform:uppercase;margin-top:2px}
.pair h4{font-family:'Cinzel',serif;font-size:17px;color:var(--ink);margin:2px 0}
.pair p{font-size:14.5px;color:var(--ink-soft);line-height:1.2;font-weight:600;white-space:pre-line}
.cn{position:relative;padding:14px 4px}
.cn:before,.cn:after{content:'';position:absolute;width:56px;height:48px;background:url(assets/a/cornerl.webp) 0 0/contain no-repeat;top:0;left:0}
.cn:after{background-image:url(assets/a/cornerr.webp);background-position:100% 100%;top:auto;left:auto;right:0;bottom:0}
.cn.ft:before{transform:scaleX(-1);left:auto;right:0}
.cn.ft:after{transform:scaleX(-1);right:auto;left:0}
/* surprise box */
.bw{position:relative;width:58%;margin:6px auto 0;cursor:pointer;aspect-ratio:183/205}
.bw img{position:absolute;left:0;width:100%;transition:opacity .5s,transform .5s}
.bw .bc{bottom:0;animation:wob 2.6s ease-in-out infinite;transform-origin:50% 90%}
.bw .bo{bottom:0;opacity:0;transform:scale(.88)}
.bw .glow{position:absolute;left:50%;top:38%;width:170%;aspect-ratio:1;transform:translate(-50%,-50%) scale(.3);opacity:0;border-radius:50%;pointer-events:none;
  background:radial-gradient(circle,rgba(255,226,140,.95),rgba(255,190,80,.4) 40%,transparent 68%);transition:all .9s}
.bw.open .bc{opacity:0;animation:none;transform:scale(1.1)}
.bw.open .bo{opacity:1;transform:none}
.bw.open .glow{opacity:1;transform:translate(-50%,-50%) scale(1)}
.bw.shake .bc{animation:shk .5s linear}
.bw .tap{position:absolute;left:50%;bottom:44%;width:60px;height:60px;margin:0 0 -30px -30px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 14px #ffd36a,inset 0 0 10px #ffd36a;animation:hint 2s infinite;pointer-events:none;z-index:3}
.bw.open .tap{display:none}
@keyframes wob{0%,100%{transform:rotate(-2deg)}50%{transform:rotate(2deg) translateY(-3px)}}
@keyframes shk{0%,100%{transform:rotate(0)}15%{transform:rotate(-8deg)}35%{transform:rotate(8deg)}55%{transform:rotate(-6deg)}75%{transform:rotate(5deg)}}
.pet{position:absolute;left:50%;top:40%;width:34px;z-index:4;pointer-events:none;opacity:0;animation:pet 1.9s cubic-bezier(.2,.7,.3,1) forwards}
@keyframes pet{0%{opacity:1;transform:translate(0,0) scale(.3) rotate(0)}100%{opacity:0;transform:translate(var(--dx),var(--dy)) scale(1.1) rotate(var(--r))}}
.taptxt{font:700 11px 'Cinzel',serif;letter-spacing:.25em;color:var(--rose);margin-top:8px;animation:fade 1.8s infinite}
/* letter */
.letter{width:calc(100% + 22px);margin:0 -11px;overflow:hidden;max-height:0;opacity:0;transition:max-height 1.6s cubic-bezier(.3,.7,.2,1),opacity .6s}
.letter.on{opacity:1}
.lt,.lb{display:block;width:100%;height:auto}
.lm{margin:0 14.2%;background:url(assets/a/scroll_mid.webp) 0 0/100% 12px repeat-y;padding:4px 6px 2px}
.ev{padding:10px 0}
.ev+.ev{border-top:0}
.ev .row{display:flex;gap:8px;align-items:center;text-align:left}
.ev .row .fr{width:36%;flex:none}
.ev h4{font-family:'Cinzel',serif;font-size:18px;color:var(--ink)}
.ev .d{font-weight:700;font-size:15.5px;color:var(--ink);margin-top:2px}
.ev .v{font-size:14.5px;color:var(--ink-soft);line-height:1.2;font-weight:600;margin-top:2px}
.btn{display:inline-block;margin-top:8px;padding:7px 16px;border-radius:99px;border:none;cursor:pointer;text-decoration:none;font:700 11px 'Cinzel',serif;letter-spacing:.12em;color:#fff;
  background:linear-gradient(135deg,#b3283f,#7d1228);box-shadow:0 2px 8px rgba(125,18,40,.4)}
.btn.gold{background:linear-gradient(135deg,#c99a2c,#9a6d12)}
/* story */
.story{position:relative;text-align:left;margin-top:8px;padding-left:0}
.story .t{display:flex;gap:10px;align-items:center;margin-bottom:10px}
.story .t:nth-child(even){flex-direction:row-reverse;text-align:right}
.story .fr{width:42%;flex:none}
.story .tx{flex:1}
.story h5{font-family:'Cinzel',serif;font-size:15px}
.story time{font-size:13px;color:var(--gold);font-weight:700}
.story p{font-size:14.5px;color:var(--ink-soft);line-height:1.2;font-weight:600}
.gal{display:grid;grid-template-columns:1fr 1fr;gap:0 6px}
.gal .fr:first-child{grid-column:span 2;width:62%}
.rsvp{display:grid;gap:8px;margin-top:8px}
.rsvp input,.rsvp textarea{width:100%;font:600 17px 'Cormorant Garamond',serif;color:var(--ink);padding:8px 12px;border-radius:10px;border:1px solid rgba(168,121,28,.6);background:rgba(255,252,242,.95);outline:none}
.rsvp textarea{resize:none;height:62px}
.links{display:flex;flex-wrap:wrap;gap:7px;justify-content:center}.links .btn{margin:0}
.flank{display:flex;align-items:center;justify-content:center;gap:6px}
.flank img{width:15%;flex:none}.flank img.m{transform:scaleX(-1)}
.bells{width:34%;transform-origin:50% 0;animation:swing 3s ease-in-out infinite alternate}
@keyframes swing{from{transform:rotate(-7deg)}to{transform:rotate(7deg)}}
.diya{width:20%;animation:flame 1.6s ease-in-out infinite alternate;filter:drop-shadow(0 0 10px rgba(255,170,50,.9))}
@keyframes flame{from{filter:drop-shadow(0 0 6px rgba(255,170,50,.6)) brightness(.95)}to{filter:drop-shadow(0 0 16px rgba(255,200,70,1)) brightness(1.15)}}
.shd{display:flex;justify-content:space-between;align-items:center}
.shd img{width:24%}
.finale{margin:6px -46px 0;position:relative;line-height:0}
.finale img,.finale video{width:100%;display:block;-webkit-mask-image:linear-gradient(transparent 0,#000 14%);mask-image:linear-gradient(transparent 0,#000 14%)}
.finale .ftx{position:absolute;left:0;right:0;bottom:4%;line-height:1.3;text-align:center;color:#fff;text-shadow:0 2px 12px rgba(80,20,30,.9),0 0 20px rgba(0,0,0,.5)}
.finale .ftx b{font:700 20px 'Cinzel',serif;letter-spacing:.2em;display:block}
.finale .ftx span{font:italic 600 18px 'Cormorant Garamond',serif}

/* lanterns (fixed over page 2) */
#fx{position:absolute;top:0;left:0;width:100%;height:0;z-index:15;pointer-events:none;opacity:0;transition:opacity 1s}
body.p2 #fx{opacity:1}
.lant{position:absolute;top:-3px;transform-origin:50% 0}
.lant img{display:block;width:100%;transform-origin:50% 0;animation:swing 3.4s ease-in-out infinite alternate;filter:drop-shadow(0 4px 8px rgba(0,0,0,.35))}
.lant.a{left:6px;width:44px}.lant.b{right:6px;width:40px}.lant.b img{animation-duration:2.7s;animation-direction:alternate-reverse}

/* controls */
.ctl{position:absolute;z-index:60;border:none;cursor:pointer;color:#fff;font:700 11px 'Cinzel',serif;letter-spacing:.14em;background:rgba(60,15,25,.6);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);padding:8px 14px;border-radius:99px;border:1px solid rgba(255,255,255,.35)}
#skip{right:14px;top:14px;display:none}
#music{right:14px;bottom:18px;display:none;width:40px;height:40px;padding:0;font-size:18px;line-height:38px;text-align:center}
#lb{position:absolute;inset:0;z-index:100;background:rgba(20,6,10,.94);display:none;align-items:center;justify-content:center}
#lb.on{display:flex}
#lb img{max-width:96vw;max-height:84vh;border-radius:10px;box-shadow:0 8px 40px #000}
#lb button{position:absolute;top:14px;right:16px;background:none;border:none;color:#fff;font-size:34px;cursor:pointer}
#lb .nav{position:absolute;top:50%;font-size:40px;padding:10px;transform:translateY(-50%)}
#lb .nav.p{left:6px;right:auto}#lb .nav.n{right:6px}
#rain{position:absolute;inset:0;width:100%;height:100%;z-index:14;pointer-events:none}
.scr{position:relative;width:86%;margin:10px auto 4px;aspect-ratio:16/10;border-radius:14px;border:2px solid var(--gold-2);box-shadow:inset 0 0 0 4px #fff7e2,0 4px 16px rgba(120,70,20,.3);
  background:radial-gradient(#fff9ea,#f2dfb4);display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden;text-align:center;user-select:none}
.scr .dd{font:700 54px/1 'Cinzel',serif;color:var(--ink)}
.scr .mm{font:700 16px 'Cinzel',serif;letter-spacing:.2em;color:var(--gold);margin-top:4px}
.scr .dw{font:600 17px 'Cormorant Garamond',serif;color:var(--ink-soft);margin-top:4px}
.scr canvas{position:absolute;inset:0;width:100%;height:100%;touch-action:none;cursor:grab;transition:opacity 1s ease}
.scr canvas.done{opacity:0;pointer-events:none}
@media (prefers-reduced-motion:reduce){*{animation-duration:.01ms!important;animation-iteration-count:1!important}}
</style>
</head>
<body>
<div id="bg"></div>
<div id="app">
<div id="main">
  <!-- PAGE 1 : video + groom/bride details on last frame -->
  <section id="p1">
    <div id="stage">
      <video id="video" src="assets/intro.mp4" playsinline webkit-playsinline preload="auto"></video>
      <div id="card"></div>
    </div>
    <div id="blend"></div>
    <div id="down">SCROLL<b>⌄</b></div>
  </section>
  <!-- PAGE 2 : full invitation -->
  <section id="p2"><div class="wrap" id="wrap"><div class="bd l"></div><div class="bd r"></div><div id="content"></div></div></section>
</div>

<canvas id="rain"></canvas>
<!-- swaying lanterns -->
<div id="fx"><div class="lant a" id="la"><img src="assets/a/lantern1.webp" alt=""></div><div class="lant b" id="lb2"><img src="assets/a/lantern2.webp" alt=""></div></div>

<button class="ctl" id="skip">SKIP ▸▸</button>
<button class="ctl" id="music" title="Music">♫</button>

<!-- first screen: image with ripple, click to play -->
<div id="cover" role="button" aria-label="Open invitation">
  <div id="gline"></div>
  <div class="hint" id="hint"><i></i><i></i><i></i><b></b><span>TAP TO OPEN</span></div>
</div>

<div id="lb"><button id="lbx" aria-label="Close">×</button><button class="nav p" id="lbp">‹</button><img alt=""><button class="nav n" id="lbn">›</button></div>
<audio id="bgm" loop preload="none"></audio>
</div>

<script>
(function(){
'use strict';
var GUEST=<?= json_encode($guest, JSON_UNESCAPED_UNICODE) ?>, CODE=<?= json_encode($code) ?>, SELF=<?= json_encode(basename(__FILE__)) ?>, A='assets/a/';
var $=function(s){return document.querySelector(s)};
var main=$('#main'), stage=$('#stage'), video=$('#video'), cover=$('#cover'), hint=$('#hint'), card=$('#card'),
    content=$('#content'), skip=$('#skip'), musicBtn=$('#music'), bgm=$('#bgm'), down=$('#down');
var app=$('#app'), rain=$('#rain'), blend=$('#blend');
if(GUEST){$('#gline').innerHTML='<small>A SPECIAL INVITATION FOR</small><b>'+esc(GUEST)+'</b>'}
var DATA=null, started=false, revealed=false, musicOn=true;

/* ---------- layout: stage = video rect ---------- */
var VW=720,VH=1280,IW=941,IH=1672,SEAL={x:.55,y:.46};
function layout(){
  var W=app.clientWidth,H=app.clientHeight,s=Math.max(W/VW,H/VH);   // cover: full screen, no bars
  stage.style.width=(VW*s)+'px';stage.style.height=(VH*s)+'px';rsize();
  var k=Math.max(W/IW,H/IH),dx=(W-IW*k)/2,dy=(H-IH*k)/2;
  hint.style.left=(dx+SEAL.x*IW*k)+'px';hint.style.top=(dy+SEAL.y*IH*k)+'px';
}
addEventListener('resize',layout);

/* ---------- helpers ---------- */
setTimeout(layout,0);
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function url(u){u=String(u||'');return /^(https?:|mailto:|tel:)/i.test(u)?esc(u):''}
function fmtDate(d){if(!d)return'';var t=new Date(d+'T00:00:00');return isNaN(t)?esc(d):t.toLocaleDateString('en-IN',{weekday:'long',day:'numeric',month:'long',year:'numeric'})}
function fmtShort(d){if(!d)return'';var t=new Date(d+'T00:00:00');return isNaN(t)?esc(d):t.toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'})}
function fmtTime(t){if(!t)return'';var m=/^(\d{1,2}):(\d{2})/.exec(t);if(!m)return esc(t);var h=+m[1],ap=h>=12?'PM':'AM';h=h%12||12;return h+':'+m[2]+' '+ap}
function dt(d,t){return [fmtShort(d),fmtTime(t)].filter(Boolean).join(' • ')}
function waNum(n){var d=String(n||'').replace(/\D/g,'');if(d.length===11&&d[0]==='0')d='91'+d.slice(1);else if(d.length===10)d='91'+d;return d}
function as(n,cls,alt){return '<img src="'+A+n+'.webp" class="'+(cls||'')+'" alt="'+(alt||'')+'">'}
function frame(type,src){
  if(!url(src))return '';
  return '<div class="fr fr-'+type+'"><img class="ph" src="'+url(src)+'" loading="lazy" alt="" data-lb><img class="f" src="'+A+type+'.webp" alt=""></div>';
}
function hd(n,cls){return '<img class="hd '+(cls||'')+'" src="'+A+'hdiv'+n+'.webp" alt="">'}

/* ---------- PAGE 1 card: only groom & bride details ---------- */
function buildCard(w){
  var g=w.groom||{},b=w.bride||{};
  function blk(p,l,rel){return '<div class="kicker">'+l+'</div><div class="c-name">'+esc(p.name)+'</div>'+
    (p.father_name||p.mother_name?'<div class="c-par">'+rel+' '+esc([p.father_name,p.mother_name].filter(Boolean).join(' & '))+'</div>':'')+
    (p.address?'<div class="c-adr">'+esc(p.address)+'</div>':'')}
  card.innerHTML='<div class="shloka">॥ श्री गणेशाय नमः ॥</div>'+(GUEST?'<div class="kicker" style="margin-top:1cqw">Dear '+esc(GUEST)+'</div>':'')+
    '<div style="height:2cqw"></div>'+blk(g,'Groom','Son of')+'<div class="c-weds">weds</div>'+blk(b,'Bride','Daughter of');
}

/* ---------- PAGE 2 ---------- */
var boxOpened=false;
function scratchHTML(w){
  var t=w.date?new Date(w.date+'T00:00:00'):null,ok=t&&!isNaN(t);
  return '<section class="sec"><div class="kick">Save the Date</div><div class="msg" style="margin-top:0">Scratch the golden card to reveal the wedding date</div>'+
    '<div class="scr" id="scr"><div class="dd">'+(ok?t.getDate():'')+'</div><div class="mm">'+(ok?esc(t.toLocaleDateString('en-IN',{month:'long',year:'numeric'}).toUpperCase()):esc(w.date))+'</div>'+
    '<div class="dw">'+(ok?esc(t.toLocaleDateString('en-IN',{weekday:'long'})):'')+(w.time?' • '+fmtTime(w.time):'')+'</div><canvas id="scv"></canvas></div></section>'+hd(3);
}
function initScratch(){
  var box=$('#scr'),cv=$('#scv');if(!box||!cv)return;
  var c=cv.getContext('2d'),W=0,H=0,touched=false,done=false;
  function paint(){
  var d=Math.min(devicePixelRatio||1,2);W=box.clientWidth;H=box.clientHeight;if(!W)return;
  cv.width=W*d;cv.height=H*d;c.setTransform(d,0,0,d,0,0);c.globalCompositeOperation='source-over';
  var g=c.createLinearGradient(0,0,W,H);['#b98a2c','#f6e08f','#c9a13f','#fff1b0','#b58526','#efd27a','#a97a22'].forEach(function(col,i,a){g.addColorStop(i/(a.length-1),col)});
  c.fillStyle=g;c.fillRect(0,0,W,H);
  for(var i=0;i<260;i++){c.fillStyle='rgba(255,255,255,'+(Math.random()*.5)+')';c.fillRect(Math.random()*W,Math.random()*H,1+Math.random()*2,1+Math.random()*2)}
  for(i=0;i<160;i++){c.fillStyle='rgba(120,80,10,'+(Math.random()*.25)+')';c.fillRect(Math.random()*W,Math.random()*H,1+Math.random()*2,1+Math.random()*2)}
  c.strokeStyle='rgba(120,80,10,.55)';c.lineWidth=1.5;c.strokeRect(7,7,W-14,H-14);
  c.textAlign='center';c.fillStyle='#6b4608';c.font="700 15px Cinzel,serif";c.fillText('✦  SCRATCH HERE  ✦',W/2,H/2+5);
  c.font="600 13px 'Cormorant Garamond',serif";c.fillText('swipe with your finger',W/2,H/2+26);
  }
  paint();if(window.ResizeObserver)new ResizeObserver(function(){if(!touched&&!done&&box.clientWidth!==W)paint()}).observe(box);
  var down=false,lx=0,ly=0,n=0;
  function pos(e){var r=cv.getBoundingClientRect();return[e.clientX-r.left,e.clientY-r.top]}
  function scratch(e){
    touched=true;if(!W)return;var p=pos(e);c.globalCompositeOperation='destination-out';c.lineWidth=36;c.lineCap='round';c.lineJoin='round';
    c.beginPath();c.moveTo(lx,ly);c.lineTo(p[0],p[1]);c.stroke();lx=p[0];ly=p[1];
    if(++n%6===0)check();
  }
  function check(){
    if(done)return;var im=c.getImageData(0,0,cv.width,cv.height).data,t=0,cl=0;
    for(var i=3;i<im.length;i+=64){t++;if(im[i]<40)cl++}
    if(cl/t>.42){done=true;cv.classList.add('done');celebrate(box)}
  }
  cv.addEventListener('pointerdown',function(e){down=true;cv.setPointerCapture(e.pointerId);var p=pos(e);lx=p[0];ly=p[1];scratch(e);e.preventDefault()});
  cv.addEventListener('pointermove',function(e){if(down){scratch(e);e.preventDefault()}});
  ['pointerup','pointercancel'].forEach(function(ev){cv.addEventListener(ev,function(){down=false;check()})});
}
/* ---------- flower rain + fireworks (one canvas) ---------- */
var rx=rain.getContext('2d'),RW=0,RH=0,P=[],raining=false,looping=false,lastT=0,pimgs=['rose','lotus','hibiscus'].map(function(n){var i=new Image();i.src=A+n+'.webp';return i}),RAIN_N=20;
function rsize(){var d=Math.min(devicePixelRatio||1,2);RW=app.clientWidth;RH=app.clientHeight;rain.width=RW*d;rain.height=RH*d;rx.setTransform(d,0,0,d,0,0)}
function mkPetal(y){var s=13+Math.random()*17;return{k:'p',img:pimgs[(Math.random()*3)|0],x:Math.random()*RW,y:y,s:s,vy:40+Math.random()*55,vx:0,ph:Math.random()*6.28,sw:8+Math.random()*22,r:Math.random()*6.28,vr:(Math.random()-.5)*2.4,rain:1}}
function startRain(){if(raining)return;raining=true;for(var i=0;i<RAIN_N;i++)P.push(mkPetal(-Math.random()*RH));loop()}
function loop(){if(looping)return;looping=true;lastT=performance.now();requestAnimationFrame(rframe)}
function rframe(t){
  var dt=Math.min(.05,(t-lastT)/1000);lastT=t;rx.clearRect(0,0,RW,RH);
  for(var i=P.length-1;i>=0;i--){
    var p=P[i];
    if(p.k==='p'){
      p.ph+=dt*1.6;p.y+=p.vy*dt;p.x+=(p.vx+Math.sin(p.ph)*p.sw)*dt;p.r+=p.vr*dt;
      if(p.burst){p.vy+=140*dt;p.vx*=.985;p.life-=dt;if(p.life<=0||p.y>RH+40){P.splice(i,1);continue}}
      else if(p.y>RH+40){p.y=-30;p.x=Math.random()*RW}
      if(p.img.complete){rx.save();rx.globalAlpha=p.burst?Math.min(1,p.life*1.5):.92;rx.translate(p.x,p.y);rx.rotate(p.r);rx.scale(1,.55+.45*Math.abs(Math.cos(p.ph)));rx.drawImage(p.img,-p.s/2,-p.s/2,p.s,p.s*.85);rx.restore()}
    }else{ // spark
      p.vy+=130*dt;p.vx*=.985;p.vy*=.99;p.x+=p.vx*dt;p.y+=p.vy*dt;p.life-=dt;
      if(p.life<=0){P.splice(i,1);continue}
      rx.globalAlpha=Math.max(0,p.life/p.max);rx.strokeStyle=p.c;rx.lineWidth=2;rx.beginPath();rx.moveTo(p.x,p.y);rx.lineTo(p.x-p.vx*.04,p.y-p.vy*.04);rx.stroke();
      rx.fillStyle=p.c;rx.beginPath();rx.arc(p.x,p.y,1.8,0,6.3);rx.fill();rx.globalAlpha=1;
    }
  }
  if(P.length){requestAnimationFrame(rframe)}else looping=false;
}
function firework(x,y){
  var cols=['#ffd36a','#ff7a9a','#fff2b0','#ff5a4d','#ffb347','#ffffff'],col=cols[(Math.random()*cols.length)|0],n=46;
  for(var i=0;i<n;i++){var a=i/n*6.283+Math.random()*.2,v=90+Math.random()*150;
    P.push({k:'s',x:x,y:y,vx:Math.cos(a)*v,vy:Math.sin(a)*v,life:.9+Math.random()*.8,max:1.7,c:Math.random()<.3?'#fff4c4':col})}
  loop();
}
function shower(x,y){
  for(var i=0;i<34;i++){var p=mkPetal(y);p.rain=0;p.burst=1;p.x=x;p.life=2.6+Math.random()*1.4;var a=-Math.PI/2+(Math.random()-.5)*2.4,v=120+Math.random()*260;
    p.vx=Math.cos(a)*v;p.vy=Math.sin(a)*v;p.sw=6;p.s=14+Math.random()*18;P.push(p)}
  loop();
}
function celebrate(box){
  var a=app.getBoundingClientRect(),r=box.getBoundingClientRect(),cx=r.left-a.left+r.width/2,cy=r.top-a.top+r.height/2;
  shower(cx,cy);
  [[0,0],[250,-1],[500,1],[800,0],[1100,-1],[1400,1]].forEach(function(o,i){setTimeout(function(){
    firework(cx+(i%3-1)*r.width*.32+Math.random()*30,cy+(Math.random()-.6)*r.height*1.6)},o[0])});
}
function build(j){
  var w=j.wedding||{},g=w.groom||{},b=w.bride||{},c=w.contact||{},f=w.family||{},h='';
  document.title=(GUEST?GUEST+' – ':'')+(g.name&&b.name?g.name+' ❤ '+b.name+' – Wedding Invitation':(w.title||'Wedding Invitation'));
  buildCard(w);

  // header: toran + mandap + names
  h+=hd(4)+as('garland','toran')+
   '<section class="sec">'+as('branch','ico" style="width:46%;margin-bottom:-6px')+'<div class="kick">Wedding Invitation</div>'+(GUEST?'<div class="dear">Dear '+esc(GUEST)+',</div><div class="msg" style="margin:0 0 6px">you and your family are warmly invited to celebrate with us</div>':'')+
   as('mandap','ico" style="width:62%')+
   (g.name&&b.name?'<div class="names">'+esc(g.name)+'<em>&amp;</em>'+esc(b.name)+'</div>':'<div class="names">'+esc(w.title)+'</div>')+
   (w.invitation_message?'<div class="msg">“'+esc(w.invitation_message)+'”</div>':'')+
   as('lotus','ico" style="width:22%;margin:6px auto')+
   '</section>'+hd(1)+scratchHTML(w);

  // family (envelope)
  if(f.invited_by||f.special_invitation){
    h+='<section class="sec cn">'+as('envclosed','ico" style="width:58%')+'<div class="kick" style="margin-top:10px">With blessings of</div>'+
       (f.invited_by?'<div class="ttl">'+esc(f.invited_by)+'</div>':'')+(f.special_invitation?'<div class="msg">'+esc(f.special_invitation)+'</div>':'')+'</section>'+hd(2);
  }

  // couple – arch frame, groom & bride – circle frames
  if(w.couple_image){h+='<section class="sec"><div class="kick">The Couple</div><div style="width:68%;margin:0 auto">'+frame('arch',w.couple_image)+'</div></section>'}
  if(g.name||b.name){
    function pr(p,l,r){return '<div>'+frame('circle',p.image)+'<div class="lbl">'+l+'</div><h4>'+esc(p.name)+'</h4>'+
      (p.father_name||p.mother_name?'<p>'+r+' '+esc(p.father_name)+(p.mother_name?'\n&amp; '+esc(p.mother_name):'')+'</p>':'')+(p.address?'<p>'+esc(p.address)+'</p>':'')+'</div>'}
    h+='<section class="sec"><div class="pair">'+pr(g,'Groom','S/o')+pr(b,'Bride','D/o')+'</div></section>'+hd(3);
  }

  // surprise box -> wedding details letter
  var ce=w.celebrations||[];
  h+='<section class="sec"><div class="kick">A surprise for you</div><div class="ttl">Wedding Details</div>'+
     '<div class="bw" id="bw"><div class="glow"></div>'+as('boxclosed','bc','Open')+as('boxopen','bo','')+'<span class="tap"></span></div>'+
     '<div class="taptxt" id="taptxt">TAP THE BOX TO OPEN</div>'+
     '<div class="letter" id="letter">'+as('scroll_top','lt')+'<div class="lm">'+
       '<div class="shloka" style="font-size:18px">॥ शुभ विवाह ॥</div><div class="ttl" style="font-size:17px;margin:2px 0">'+esc((g.name&&b.name)?g.name+' & '+b.name:w.title)+'</div>'+
       '<div class="d" style="font-weight:700;font-size:15px">'+dt(w.date,w.time)+'</div>'+hd(4,'s')+
       ce.map(function(e){var map=e.google_map_url||c.google_map_url;
         return '<div class="ev"><div class="row">'+frame('rect',e.image)+'<div style="flex:1;text-align:'+(e.image?'left':'center')+'"><h4>'+esc(e.name)+'</h4><div class="d">'+dt(e.date,e.time)+'</div>'+
           '<div class="v">'+esc([e.venue,e.address].filter(Boolean).join(' — '))+'</div>'+
           (url(map)?'<a class="btn" target="_blank" rel="noopener" href="'+url(map)+'">📍 VIEW MAP</a>':'')+'</div></div></div>'}).join('')+
       (ce.length?'':'<div class="txt">Details coming soon</div>')+
     '</div>'+as('scroll_bot','lb')+'</div></section>'+hd(2);

  // love story
  var ls=w.love_story;
  if(ls&&(ls.title||(ls.timeline||[]).length)){
    h+='<section class="sec"><div class="kick">Our Love Story</div>'+as('rose','ico" style="width:18%;margin-bottom:2px')+
       (ls.title?'<div class="ttl">'+esc(ls.title)+'</div>':'')+(ls.description?'<div class="msg">'+esc(ls.description)+'</div>':'')+
       '<div class="story">'+(ls.timeline||[]).map(function(t){
         return '<div class="t">'+frame('rect',t.image)+'<div class="tx"><h5>'+esc(t.title)+'</h5><time>'+fmtShort(t.date)+'</time><p>'+esc(t.description)+'</p></div></div>'}).join('')+'</div></section>'+hd(1);
  }

  // gallery
  var gal=(w.gallery||[]).filter(Boolean);
  if(gal.length){
    h+='<section class="sec"><div class="kick">Gallery</div>'+as('hibiscus','ico" style="width:16%;margin-bottom:4px')+'<div class="gal">'+gal.map(function(u){return frame('rect',u)}).join('')+'</div></section>'+hd(3);
  }

  // RSVP
  var r=w.rsvp;
  if(r&&r.enabled){
    h+='<section class="sec cn ft">'+as('envopen','ico" style="width:46%')+'<div class="kick" style="margin-top:8px">'+esc(r.title||'Kindly RSVP')+'</div>'+
       (r.deadline?'<div class="msg">Please reply by '+fmtShort(r.deadline)+'</div>':'')+
       '<form class="rsvp" id="rsvp" autocomplete="off"><input name="n" placeholder="Your name" required maxlength="60" value="'+esc(GUEST)+'">'+
       (r.allow_guest_count?'<input name="g" type="number" min="1" max="50" placeholder="Number of guests">':'')+
       (r.allow_message?'<textarea name="m" placeholder="Your message" maxlength="300"></textarea>':'')+
       '<div><button class="btn" type="submit">SEND RSVP ✉</button></div></form></section>'+hd(2);
  }

  // blessings: trident + bells
  var bl=w.blessings;
  if(bl&&(bl.message||bl.title)){
    h+='<section class="sec">'+as('bells','bells ico')+'<div class="kick">'+esc(bl.title||'Blessings')+'</div>'+
       '<div class="flank">'+as('trident')+'<div class="shloka" style="font-size:25px;flex:1">'+esc(bl.message)+'</div>'+as('trident','m')+'</div>'+
       (bl.allow_guest_wishes?'<div class="msg">Send your wishes to the couple 💐</div>':'')+'</section>'+hd(3);
  }

  // contact + diya
  var L=[];
  if(c.phone)L.push(['📞 CALL','tel:'+c.phone.replace(/\s/g,'')]);
  if(c.whatsapp)L.push(['💬 WHATSAPP','https://wa.me/'+waNum(c.whatsapp)]);
  if(c.email)L.push(['✉ EMAIL','mailto:'+c.email]);
  if(c.google_map_url)L.push(['📍 MAP',c.google_map_url]);
  if(c.instagram)L.push(['INSTAGRAM',c.instagram]);
  if(c.facebook)L.push(['FACEBOOK',c.facebook]);
  if(c.youtube)L.push(['YOUTUBE',c.youtube]);
  if(L.length){
    h+='<section class="sec"><div class="shd">'+as('diya','diya')+'<div><div class="kick">Contact</div></div>'+as('diya','diya')+'</div><div class="links">'+
       L.map(function(x){return '<a class="btn gold" target="_blank" rel="noopener" href="'+url(x[1])+'">'+x[0]+'</a>'}).join('')+'</div></section>';
  }
  h+=hd(4);

  // finale image
  h+='<div class="finale"><video id="fv" src="assets/finale.mp4" poster="assets/finale.webp" autoplay muted loop playsinline webkit-playsinline preload="auto"></video><div class="ftx"><b>WE WAIT FOR YOU'+(GUEST?', '+esc(GUEST).toUpperCase():'')+'</b><span>'+esc(f.invited_by?'— '+f.invited_by:'')+'</span></div></div>';

  content.innerHTML=h;

  initScratch();
  var form=$('#rsvp');
  if(form)form.addEventListener('submit',function(e){
    e.preventDefault();var d=new FormData(form);
    var t='🙏 RSVP – '+(w.title||'Wedding')+'\nName: '+d.get('n')+(d.get('g')?'\nGuests: '+d.get('g'):'')+(d.get('m')?'\nMessage: '+d.get('m'):'');
    var n=waNum(c.whatsapp||c.phone);
    window.open(n?'https://wa.me/'+n+'?text='+encodeURIComponent(t):'mailto:'+(c.email||'')+'?subject=RSVP&body='+encodeURIComponent(t),'_blank');
  });

  // surprise box
  var bw=$('#bw'),letter=$('#letter');
  bw.addEventListener('click',function(){
    if(boxOpened)return;boxOpened=true;
    bw.classList.add('shake');
    setTimeout(function(){
      bw.classList.remove('shake');bw.classList.add('open');$('#taptxt').style.display='none';burst(bw);
      setTimeout(function(){letter.classList.add('on');letter.style.maxHeight=letter.scrollHeight+60+'px';
        setTimeout(function(){letter.style.maxHeight='none'},1800);
        setTimeout(function(){letter.scrollIntoView({behavior:'smooth',block:'center'})},500)},500);
    },520);
  });

  if(w.background_music){bgm.src=w.background_music;bgm.volume=.55}
}
function burst(el){
  var ims=['rose','lotus','hibiscus'];
  for(var i=0;i<16;i++){
    var p=document.createElement('img');p.className='pet';p.src=A+ims[i%3]+'.webp';
    var ang=Math.random()*Math.PI*2,d=70+Math.random()*120;
    p.style.setProperty('--dx',Math.cos(ang)*d+'px');p.style.setProperty('--dy',(Math.sin(ang)*d-50)+'px');p.style.setProperty('--r',(Math.random()*360-180)+'deg');
    p.style.width=(22+Math.random()*22)+'px';p.style.animationDelay=(Math.random()*.25)+'s';
    el.appendChild(p);(function(q){setTimeout(function(){q.remove()},2400)})(p);
  }
}

/* ---------- load data (immediately, while user sees cover) ---------- */
var dataReady=fetch(SELF+'?json=1&code='+encodeURIComponent(CODE),{cache:'no-store'})
  .then(function(r){return r.json().then(function(j){if(!r.ok||j.error)throw new Error(j.error||'Error');return j})})
  .then(function(j){DATA=j;build(j);return j})
  .catch(function(){
    card.innerHTML='<div class="c-name">'+esc(CODE?'Invitation not found':'Invitation key missing')+'</div><div class="c-par">Please check your invitation link.</div>';
    return null;
  });

/* ---------- 1) tap cover -> ripple -> video ---------- */
function ripple(x,y){var r=document.createElement('span');r.className='ripple';r.style.left=x+'px';r.style.top=y+'px';cover.appendChild(r);setTimeout(function(){r.remove()},1200)}
function start(ev){
  if(started)return;started=true;
  var cr=cover.getBoundingClientRect(),x=ev.clientX!=null?ev.clientX-cr.left:cr.width/2,y=ev.clientY!=null?ev.clientY-cr.top:cr.height/2;
  hint.style.display='none';ripple(x,y);setTimeout(function(){ripple(x,y)},180);setTimeout(function(){ripple(x,y)},360);
  try{if(bgm.src){var p=bgm.play();if(p&&p.then)p.then(function(){bgm.pause();bgm.currentTime=0}).catch(function(){})}}catch(e){}
  video.currentTime=0;var p=video.play();
  function go(){setTimeout(function(){cover.classList.add('gone');skip.style.display='block'},450);setTimeout(function(){cover.style.display='none'},1700)}
  if(p&&p.then)p.then(go).catch(function(){video.muted=true;video.play().then(go).catch(reveal)});else go();
}
cover.addEventListener('pointerdown',start);

/* ---------- 2) video ends -> groom/bride details; then scroll to page 2 ---------- */
function reveal(){
  if(revealed)return;revealed=true;
  skip.style.display='none';cover.classList.add('gone');setTimeout(function(){cover.style.display='none'},1000);
  try{video.pause();if(video.duration&&isFinite(video.duration)&&video.currentTime<video.duration-.2)video.currentTime=video.duration-.05}catch(e){}
  dataReady.then(function(){
    card.classList.add('show');blend.classList.add('on');startRain();
    setTimeout(function(){main.classList.add('on');down.style.display='block'},900);
    observe();
    if(DATA&&DATA.wedding&&DATA.wedding.background_music){musicBtn.style.display='block';playMusic()}
  });
}
video.addEventListener('ended',reveal);skip.addEventListener('click',reveal);

function observe(){
  var els=[];
  function tag(el,type,i){if(!el||el.classList.contains('rv'))return;el.classList.add('rv','rv-'+type);el.style.transitionDelay=Math.min(i||0,4)*110+'ms';els.push(el)}
  [].slice.call(content.children).forEach(function(c,i){
    if(c.classList.contains('sec')){
      [].slice.call(c.children).forEach(function(k,j){
        var cl=k.classList;
        if(cl.contains('letter')||cl.contains('bells')||cl.contains('taptxt')||k.tagName==='CANVAS')return;
        if(cl.contains('hd')){tag(k,'draw',j)}
        else if(cl.contains('pair')||cl.contains('gal')){[].slice.call(k.children).forEach(function(q,n){tag(q,'pop',n%2)})}
        else if(cl.contains('story')){[].slice.call(k.children).forEach(function(q,n){tag(q,n%2?'right':'left',0)})}
        else if(cl.contains('links')){[].slice.call(k.children).forEach(function(q,n){tag(q,'pop',n%3)})}
        else if(cl.contains('ico')||cl.contains('bw')||cl.contains('scr')||cl.contains('fr')){tag(k,cl.contains('ico')?'bloom':'pop',j)}
        else if(cl.contains('rsvp')){[].slice.call(k.children).forEach(function(q,n){tag(q,'up',n)})}
        else tag(k,'up',j);
      });
    }else if(c.classList.contains('hd')){tag(c,'draw',0)}
    else if(c.classList.contains('toran')){tag(c,'up',0)}
    else tag(c,'up',0);
  });
  if(!('IntersectionObserver' in window)){els.forEach(function(e){e.classList.add('in')});return}
  var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{root:main,threshold:.12,rootMargin:'0px 0px -6% 0px'});
  els.forEach(function(e){io.observe(e)});
}

/* ---------- lanterns sway with scroll ---------- */
main.addEventListener('scroll',function(){
  var t=main.scrollTop;document.body.classList.toggle('p2',t>app.clientHeight*.45);down.style.opacity=t>30?0:1;
},{passive:true});

/* ---------- finale video: seamless loop (file is pre-crossfaded), play only while visible ---------- */
(function(){var fv=null;
  function init(){fv=$('#fv');if(!fv||!('IntersectionObserver' in window))return;fv.muted=true;
    new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){var p=fv.play();if(p&&p.catch)p.catch(function(){})}else fv.pause()})},{root:main,threshold:.05}).observe(fv)}
  dataReady.then(init);
})();

/* ---------- music ---------- */
function playMusic(){if(!musicOn)return;bgm.volume=0;var p=bgm.play();if(p&&p.catch)p.catch(function(){});var v=0,t=setInterval(function(){v=Math.min(.55,v+.05);bgm.volume=v;if(v>=.55)clearInterval(t)},120)}
musicBtn.addEventListener('click',function(){musicOn=!musicOn;if(musicOn){playMusic();musicBtn.style.opacity=1}else{bgm.pause();musicBtn.style.opacity=.5}});

/* ---------- lightbox ---------- */
var lb=$('#lb'),lbi=lb.querySelector('img'),lbList=[],lbIdx=0;
function openLb(i){lbIdx=(i+lbList.length)%lbList.length;lbi.src=lbList[lbIdx];lb.classList.add('on')}
content.addEventListener('click',function(e){var t=e.target;if(!t.hasAttribute||!t.hasAttribute('data-lb'))return;
  lbList=[].slice.call(content.querySelectorAll('img[data-lb]')).map(function(i){return i.src});openLb(lbList.indexOf(t.src))});
$('#lbx').onclick=function(){lb.classList.remove('on')};
$('#lbp').onclick=function(e){e.stopPropagation();openLb(lbIdx-1)};
$('#lbn').onclick=function(e){e.stopPropagation();openLb(lbIdx+1)};
lb.addEventListener('click',function(e){if(e.target===lb)lb.classList.remove('on')});
addEventListener('keydown',function(e){if(!lb.classList.contains('on'))return;if(e.key==='Escape')lb.classList.remove('on');if(e.key==='ArrowLeft')openLb(lbIdx-1);if(e.key==='ArrowRight')openLb(lbIdx+1)});
})();
</script>
</body>
</html>
