<?php
/**
 * spinslots-vip.com Generator
 * Norway casino affiliate - 100+ pages
 * Norwegian language
 * Letter design system - gallery/luxury style
 * nofollow affiliate links + unique sub1
 */

$OPENAI_KEY = 'OPENAI_KEY_HERE';
$ANTHROPIC_KEY = 'ANTHROPIC_KEY_HERE';

$BASE = '/home/admin/web/spinslots-vip.com/public_html';
$IMG_DIR = $BASE . '/images';

$AFF = [
    'https://track.smartlink-gh.site/sl?id=687a0b103913fc6f4740965e&pid=3935&sub1=no-casino-1',
    'https://track.smartlink-gh.site/sl?id=67977ae8d54db995337cdfd9&pid=3935&sub1=no-casino-2',
    'https://track.smartlink-gh.site/sl?id=67935cda9c50ac5df850a615&pid=3935&sub1=no-casino-3',
];

// PBN - 1 link per site on relevant pages
$PBN = [
    'hurrahcasino' => ['url'=>'https://hurrahcasino.ch/fr/','anchor'=>'meilleur casino en ligne Suisse'],
    'bonusfrei' => ['url'=>'https://bonusfrei.de/','anchor'=>'casino bonus ohne einzahlung'],
    'lesgetsinfo' => ['url'=>'https://lesgetsinfo.com/','anchor'=>'casino en ligne Afrique'],
    'slcasino' => ['url'=>'https://slcasino.online/','anchor'=>'casino online Slovenija'],
    'casinosv' => ['url'=>'https://casinoutansvenklicens.net/','anchor'=>'casino utan svensk licens'],
];

foreach (['images','uten-lisens','uten-verifikasjon','betalinger','bonus','casino','guide'] as $d) {
    if (!is_dir($BASE.'/'.$d)) mkdir($BASE.'/'.$d, 0755, true);
}

function claude($prompt, $key, $tokens = 800) {
    $data = json_encode(['model'=>'claude-sonnet-4-6','max_tokens'=>$tokens,'messages'=>[['role'=>'user','content'=>$prompt]]]);
    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$data,CURLOPT_HTTPHEADER=>['Content-Type: application/json','x-api-key: '.$key,'anthropic-version: 2023-06-01'],CURLOPT_TIMEOUT=>60]);
    $r = json_decode(curl_exec($ch),true);
    curl_close($ch);
    $t = trim($r['content'][0]['text'] ?? '');
    return preg_replace('/```html|```/i','',$t);
}

function genImg($prompt, $file, $key, $dir) {
    if (empty($prompt)) return null;
    $path = $dir.'/'.$file;
    $jpg = str_replace('.png','.jpg',$path);
    if (file_exists($jpg)) return '/images/'.basename($jpg);
    $data = json_encode(['model'=>'gpt-image-1','prompt'=>$prompt.', luxury gallery dark premium Norwegian casino website, no text','n'=>1,'size'=>'1024x1024','output_format'=>'png']);
    $ch = curl_init('https://api.openai.com/v1/images/generations');
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$data,CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$key],CURLOPT_TIMEOUT=>90]);
    $r = json_decode(curl_exec($ch),true);
    curl_close($ch);
    if (!isset($r['data'][0]['b64_json'])) return null;
    file_put_contents($path, base64_decode($r['data'][0]['b64_json']));
    $img = imagecreatefrompng($path);
    imagejpeg($img,$jpg,85);
    imagedestroy($img);
    unlink($path);
    return '/images/'.basename($jpg);
}

function faqHtml($qs) {
    $h='';
    foreach($qs as $q=>$a) $h.='<div class="faq-item"><div class="fq">'.htmlspecialchars($q).' <span class="fi">+</span></div><div class="fa">'.$a.'</div></div>';
    return $h;
}

// ============ LETTER DESIGN SYSTEM CSS ============
$CSS = '
@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap");

*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent}

:root{
  --vault-ink:#191b1f;
  --paper-white:#ffffff;
  --mist-white:#f6f9f9;
  --fog-gray:#9fabad;
  --hairline:#e6ebec;
  --obsidian:#000000;
  --peach-wall:#fcede1;
  --mint-wall:#eefcef;
  --lavender-wall:#e6def0;
  --teal:#186f64;
  --violet:#536eff;
  --royal-violet:#644bc4;
  --blue:#154ea5;
  --radius:2px;
}

html{scroll-behavior:smooth}
body{
  background:var(--paper-white);
  color:var(--vault-ink);
  font-family:"Inter",-apple-system,BlinkMacSystemFont,sans-serif;
  font-size:16px;line-height:1.6;
  overflow-x:hidden;
  padding-bottom:68px;
}

/* TYPOGRAPHY */
.display{
  font-family:"Playfair Display",Georgia,serif;
  font-size:clamp(40px,7vw,80px);
  font-weight:600;line-height:1.1;
  letter-spacing:1.6px;
  color:var(--paper-white);
}
.heading{
  font-family:"Playfair Display",Georgia,serif;
  font-size:clamp(28px,4vw,46px);
  font-weight:600;line-height:1.2;
  letter-spacing:0.92px;
  color:var(--vault-ink);
}
.heading-sm{
  font-family:"Playfair Display",Georgia,serif;
  font-size:clamp(20px,3vw,28px);
  font-weight:400;line-height:1.3;
  color:var(--vault-ink);
}
.subheading{
  font-family:"Playfair Display",Georgia,serif;
  font-size:22px;font-weight:600;
  line-height:1.2;letter-spacing:0.44px;
}
.caption{font-size:13px;line-height:1.4;color:var(--fog-gray)}

/* NAV */
.nav-dark{
  position:sticky;top:0;z-index:100;
  background:var(--vault-ink);
  padding:0 32px;height:60px;
  display:flex;align-items:center;
  justify-content:space-between;
  border-bottom:1px solid rgba(255,255,255,.08);
}
.nav-light{
  position:sticky;top:0;z-index:100;
  background:var(--paper-white);
  padding:0 32px;height:60px;
  display:flex;align-items:center;
  justify-content:space-between;
  border-bottom:1px solid var(--hairline);
}
.logo-dark{
  font-family:"Playfair Display",serif;
  font-size:18px;font-weight:600;
  color:var(--paper-white);
  text-decoration:none;letter-spacing:.5px;
}
.logo-light{
  font-family:"Playfair Display",serif;
  font-size:18px;font-weight:600;
  color:var(--vault-ink);
  text-decoration:none;letter-spacing:.5px;
}
.nav-links-dark{display:none}
.nav-links-light{display:none}
@media(min-width:768px){
  .nav-links-dark{display:flex;gap:32px;align-items:center}
  .nav-links-dark a{color:rgba(255,255,255,.75);font-size:13px;font-weight:400;text-decoration:none;transition:.15s}
  .nav-links-dark a:hover{color:#fff}
  .nav-links-light{display:flex;gap:32px;align-items:center}
  .nav-links-light a{color:var(--vault-ink);font-size:13px;font-weight:400;text-decoration:none;transition:.15s}
  .nav-links-light a:hover{color:var(--teal)}
  body{padding-bottom:0}
  .bnav{display:none!important}
  .container{max-width:1200px;margin:0 auto;padding:0 32px}
}
.btn-teal{
  background:var(--teal);color:#fff;
  padding:12px 27px;border-radius:var(--radius);
  font-size:16px;font-weight:500;
  text-decoration:none;display:inline-block;
  border:none;cursor:pointer;
  font-family:"Inter",sans-serif;
}
.btn-teal:hover{background:#145f55}
.btn-violet{
  background:var(--violet);color:#fff;
  padding:12px 27px;border-radius:var(--radius);
  font-size:16px;font-weight:500;
  text-decoration:none;display:inline-block;
}
.btn-dark{
  background:var(--vault-ink);color:#fff;
  padding:12px 27px;border-radius:var(--radius);
  font-size:16px;font-weight:500;
  text-decoration:none;display:inline-block;
}
.btn-ghost{
  background:transparent;color:var(--teal);
  font-size:16px;font-weight:500;
  text-decoration:none;display:inline-block;
  padding:12px 0;
}
.btn-ghost-white{
  background:transparent;color:rgba(255,255,255,.8);
  font-size:16px;font-weight:500;
  text-decoration:none;display:inline-block;
  padding:12px 0;
}

/* HERO - Dark Stage */
.hero{
  background:var(--vault-ink);
  padding:96px 32px 80px;
  text-align:center;
  position:relative;overflow:hidden;
  min-height:60vh;
  display:flex;flex-direction:column;
  align-items:center;justify-content:center;
}
.hero::before{
  content:"";position:absolute;
  top:50%;left:50%;
  transform:translate(-50%,-50%);
  width:600px;height:600px;
  background:radial-gradient(circle,rgba(24,111,100,.15) 0%,transparent 70%);
  pointer-events:none;
}
.hero-tag{
  display:inline-block;
  border:1px solid rgba(255,255,255,.2);
  color:rgba(255,255,255,.7);
  padding:6px 16px;border-radius:var(--radius);
  font-size:13px;font-weight:400;
  letter-spacing:1.5px;text-transform:uppercase;
  margin-bottom:32px;position:relative;z-index:1;
}
.hero h1{
  position:relative;z-index:1;
  margin-bottom:24px;
  color:var(--paper-white);
}
.hero-sub{
  font-family:"Playfair Display",serif;
  font-size:22px;font-weight:600;
  color:rgba(255,255,255,.65);
  max-width:600px;margin:0 auto 40px;
  line-height:1.4;letter-spacing:.44px;
  position:relative;z-index:1;
}
.hero-btns{
  display:flex;gap:24px;justify-content:center;
  flex-wrap:wrap;position:relative;z-index:1;
}

/* SECTIONS */
.section-white{background:var(--paper-white);padding:80px 32px}
.section-mist{background:var(--mist-white);padding:80px 32px}
.section-dark{background:var(--vault-ink);padding:80px 32px}
.section-peach{background:var(--peach-wall);padding:64px 32px}
.section-mint{background:var(--mint-wall);padding:64px 32px}
.section-lavender{background:var(--lavender-wall);padding:64px 32px}

/* SPLIT LAYOUT */
.split{
  display:grid;grid-template-columns:1fr;
  gap:48px;align-items:center;
  max-width:1200px;margin:0 auto;
}
@media(min-width:768px){.split{grid-template-columns:1fr 1fr;gap:80px}}
.split-text h2{margin-bottom:20px}
.split-text p{color:var(--fog-gray);margin-bottom:24px;line-height:2}
.split-visual{
  aspect-ratio:1;background:var(--vault-ink);
  border-radius:0;overflow:hidden;
  display:flex;align-items:center;justify-content:center;
}
.split-visual img{width:100%;height:100%;object-fit:cover}

/* CASINO TABLE */
.casino-list{max-width:1200px;margin:0 auto}
.casino-item{
  display:flex;align-items:center;gap:20px;
  padding:24px 0;
  border-bottom:1px solid var(--hairline);
}
.casino-item:last-child{border-bottom:none}
.casino-num{
  font-family:"Playfair Display",serif;
  font-size:28px;font-weight:600;
  color:var(--hairline);
  min-width:48px;
}
.casino-logo-sq{
  width:56px;height:56px;
  background:var(--vault-ink);
  display:flex;align-items:center;justify-content:center;
  font-size:24px;flex-shrink:0;
  border-radius:var(--radius);
}
.casino-details{flex:1}
.casino-name-big{
  font-family:"Playfair Display",serif;
  font-size:20px;font-weight:600;
  color:var(--vault-ink);margin-bottom:4px;
}
.casino-bonus-big{font-size:14px;color:var(--fog-gray);margin-bottom:8px}
.casino-tags-row{display:flex;gap:8px;flex-wrap:wrap}
.tag{
  background:var(--mist-white);
  border:1px solid var(--hairline);
  color:var(--vault-ink);
  font-size:12px;padding:3px 10px;
  border-radius:var(--radius);font-weight:500;
}
.tag-teal{background:var(--mint-wall);border-color:rgba(24,111,100,.2);color:var(--teal)}
.casino-rating-big{
  text-align:right;flex-shrink:0;
  font-family:"Playfair Display",serif;
  font-size:32px;font-weight:600;color:var(--teal);
}
.casino-rating-sub{font-size:12px;color:var(--fog-gray)}

/* FEATURE CARDS GRID */
.feature-grid{
  display:grid;grid-template-columns:1fr;
  gap:2px;max-width:1200px;margin:0 auto;
}
@media(min-width:600px){.feature-grid{grid-template-columns:1fr 1fr}}
@media(min-width:900px){.feature-grid{grid-template-columns:repeat(3,1fr)}}
.fcard{
  padding:32px;
  background:var(--paper-white);
  border:1px solid var(--hairline);
}
.fcard-peach{background:var(--peach-wall);border:none}
.fcard-mint{background:var(--mint-wall);border:none}
.fcard-lav{background:var(--lavender-wall);border:none}
.fcard-ico{font-size:32px;margin-bottom:20px;display:block}
.fcard h3{
  font-family:"Playfair Display",serif;
  font-size:20px;font-weight:600;
  margin-bottom:12px;color:var(--vault-ink);
}
.fcard p{font-size:14px;color:var(--fog-gray);line-height:1.7;margin-bottom:20px}
.fcard a{color:var(--teal);font-size:14px;font-weight:500;text-decoration:none}
.fcard a:hover{text-decoration:underline}

/* CONTENT PAGE */
.page-dark-hero{
  background:var(--vault-ink);
  padding:64px 32px 48px;
}
.page-dark-hero .bc{
  display:flex;gap:8px;align-items:center;
  margin-bottom:24px;flex-wrap:wrap;
}
.page-dark-hero .bc a{color:rgba(255,255,255,.5);font-size:13px;text-decoration:none}
.page-dark-hero .bc a:hover{color:rgba(255,255,255,.8)}
.page-dark-hero .bc span{color:rgba(255,255,255,.25);font-size:13px}
.page-dark-hero p{
  font-family:"Playfair Display",serif;
  font-size:20px;color:rgba(255,255,255,.6);
  max-width:700px;line-height:1.5;margin-top:16px;
}

/* CTA BAND */
.cta-band{
  background:var(--vault-ink);
  padding:64px 32px;text-align:center;
}
.cta-band h2{color:var(--paper-white);margin-bottom:12px}
.cta-band p{color:rgba(255,255,255,.55);margin-bottom:32px;max-width:500px;margin-left:auto;margin-right:auto}
.cta-btns{display:flex;gap:20px;justify-content:center;flex-wrap:wrap}
.cta-disc{font-size:12px;color:rgba(255,255,255,.3);margin-top:16px}

/* BODY CONTENT */
.body-content{
  max-width:800px;margin:0 auto;
  padding:64px 32px;
  font-size:16px;line-height:2;
  color:var(--vault-ink);
}
.body-content h2{
  font-family:"Playfair Display",serif;
  font-size:28px;font-weight:600;
  margin:48px 0 16px;
  color:var(--vault-ink);
  padding-top:32px;
  border-top:1px solid var(--hairline);
}
.body-content h3{
  font-family:"Playfair Display",serif;
  font-size:20px;font-weight:400;
  margin:32px 0 12px;color:var(--vault-ink);
}
.body-content p{margin-bottom:20px;color:#3d4043}
.body-content ul,.body-content ol{margin:0 0 20px 24px}
.body-content li{margin-bottom:8px;color:#3d4043}
.body-content strong{color:var(--vault-ink);font-weight:600}
.body-content a{color:var(--teal);text-decoration:none}
.body-content a:hover{text-decoration:underline}

/* INFO BOX */
.info-band{
  background:var(--mint-wall);
  border-left:3px solid var(--teal);
  padding:24px 32px;margin:32px 0;
  font-size:14px;line-height:1.7;color:var(--vault-ink);
}

/* STEPS */
.steps-list{display:flex;flex-direction:column;gap:0;margin:24px 0}
.step-item{
  display:flex;gap:24px;
  padding:24px 0;
  border-bottom:1px solid var(--hairline);
}
.step-num{
  font-family:"Playfair Display",serif;
  font-size:40px;font-weight:600;
  color:var(--hairline);flex-shrink:0;
  line-height:1;width:48px;
}
.step-body h4{
  font-family:"Playfair Display",serif;
  font-size:18px;font-weight:600;
  margin-bottom:8px;
}
.step-body p{font-size:14px;color:var(--fog-gray);line-height:1.7}

/* FAQ */
.faq-section{max-width:800px;margin:0 auto;padding:64px 32px}
.faq-section h2{
  font-family:"Playfair Display",serif;
  font-size:32px;font-weight:600;
  margin-bottom:40px;
  padding-bottom:20px;
  border-bottom:1px solid var(--hairline);
}
.faq-item{border-bottom:1px solid var(--hairline)}
.fq{
  padding:20px 0;
  font-family:"Playfair Display",serif;
  font-size:18px;font-weight:400;
  display:flex;justify-content:space-between;
  align-items:center;cursor:pointer;
  color:var(--vault-ink);
}
.fi{
  color:var(--teal);font-size:24px;
  transition:.2s;flex-shrink:0;margin-left:16px;
  font-family:"Inter",sans-serif;font-weight:300;
}
.faq-item.open .fi{transform:rotate(45deg)}
.fa{
  font-size:15px;color:var(--fog-gray);
  line-height:1.8;max-height:0;
  overflow:hidden;transition:max-height .3s,padding .3s;
}
.faq-item.open .fa{max-height:400px;padding-bottom:20px}

/* REL LINKS */
.rel-section{
  background:var(--mist-white);
  padding:64px 32px;
}
.rel-section h2{
  font-family:"Playfair Display",serif;
  font-size:28px;font-weight:600;
  margin-bottom:32px;
  max-width:1200px;margin-left:auto;margin-right:auto;
  margin-bottom:32px;
}
.rel-grid{
  display:grid;grid-template-columns:1fr 1fr;
  gap:1px;max-width:1200px;margin:0 auto;
  background:var(--hairline);
}
@media(min-width:600px){.rel-grid{grid-template-columns:repeat(3,1fr)}}
.rel-card{
  background:var(--paper-white);
  padding:24px;
  text-decoration:none;color:var(--vault-ink);
  transition:background .15s;
}
.rel-card:hover{background:var(--mist-white)}
.rel-card-title{
  font-family:"Playfair Display",serif;
  font-size:15px;font-weight:600;
  margin-bottom:6px;line-height:1.3;
}
.rel-card-sub{font-size:12px;color:var(--fog-gray)}

/* FOOTER */
.footer{
  background:var(--vault-ink);
  padding:64px 32px 32px;
  color:rgba(255,255,255,.5);
}
.footer-inner{
  max-width:1200px;margin:0 auto;
}
.footer-top{
  display:flex;justify-content:space-between;
  align-items:flex-start;flex-wrap:wrap;gap:32px;
  padding-bottom:48px;
  border-bottom:1px solid rgba(255,255,255,.08);
  margin-bottom:32px;
}
.footer-logo{
  font-family:"Playfair Display",serif;
  font-size:22px;font-weight:600;
  color:var(--paper-white);
}
.footer-links{display:flex;gap:24px;flex-wrap:wrap}
.footer-links a{
  color:rgba(255,255,255,.5);font-size:13px;
  text-decoration:none;transition:.15s;
}
.footer-links a:hover{color:rgba(255,255,255,.8)}
.footer-disc{font-size:12px;line-height:1.8;color:rgba(255,255,255,.25)}
.footer-disc a{color:rgba(255,255,255,.3);text-decoration:none}

/* BOTTOM NAV */
.bnav{
  position:fixed;bottom:0;left:0;right:0;
  background:var(--vault-ink);
  border-top:1px solid rgba(255,255,255,.08);
  display:flex;padding:8px 0 max(8px,env(safe-area-inset-bottom));
  z-index:100;
}
.bn{
  flex:1;display:flex;flex-direction:column;
  align-items:center;gap:2px;
  text-decoration:none;color:rgba(255,255,255,.5);
  font-size:10px;font-weight:500;transition:.15s;
}
.bn.on{color:var(--paper-white)}
.bn-i{font-size:20px}

/* PBN BOX */
.pbn-box{
  background:var(--mist-white);
  border-top:1px solid var(--hairline);
  padding:24px 32px;
  font-size:14px;color:var(--fog-gray);
  max-width:800px;margin:0 auto;
}
.pbn-box a{color:var(--teal);font-weight:500;text-decoration:none}
';

$NAV = '<nav class="nav-dark">
  <a href="/" class="logo-dark">SpinSlots VIP</a>
  <div class="nav-links-dark">
    <a href="/casino/">Casinoer</a>
    <a href="/bonus/">Bonus</a>
    <a href="/uten-lisens/">Uten Lisens</a>
    <a href="/uten-verifikasjon/">Uten Verifisering</a>
    <a href="/betalinger/">Betalinger</a>
    <a href="/guide/">Guide</a>
  </div>
  <a href="'.$AFF[0].'" target="_blank" rel="nofollow noopener sponsored" class="btn-teal" style="font-size:13px;padding:8px 20px">Spill Nå →</a>
</nav>';

$BNAV = '<nav class="bnav">
  <a href="/" class="bn on"><span class="bn-i">🏠</span>Hjem</a>
  <a href="/casino/" class="bn"><span class="bn-i">🎰</span>Casinoer</a>
  <a href="/bonus/" class="bn"><span class="bn-i">🎁</span>Bonus</a>
  <a href="/uten-lisens/" class="bn"><span class="bn-i">🔓</span>Uten Lis.</a>
  <a href="/guide/" class="bn"><span class="bn-i">📖</span>Guide</a>
</nav>';

$FOOTER = '<footer class="footer">
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-logo">SpinSlots VIP</div>
      <div class="footer-links">
        <a href="/">Hjem</a>
        <a href="/casino/">Casinoer</a>
        <a href="/bonus/">Bonus</a>
        <a href="/uten-lisens/">Uten Lisens</a>
        <a href="/uten-verifikasjon/">Uten Verifisering</a>
        <a href="/betalinger/">Betalinger</a>
        <a href="/guide/">Guide</a>
      </div>
    </div>
    <p class="footer-disc">SpinSlots-VIP.com er en uavhengig sammenligningsside for nettcasinoer. Sponset innhold. Gambling kan være vanedannende — spill ansvarlig. Kun for personer over 18 år. Hjelp: <a href="https://www.hjelpelinjen.no" target="_blank" rel="noopener">Hjelpelinjen.no</a> © '.date('Y').' SpinSlots-VIP.com</p>
  </div>
</footer>';

function buildPage($h1, $meta, $bc, $intro, $body, $faqHtml, $relHtml, $aff, $img, $section='bonus', $pbn='') {
    global $NAV, $BNAV, $FOOTER, $CSS;
    $imgTag = $img ? '<img src="'.$img.'" alt="'.htmlspecialchars($h1).'" style="width:100%;height:280px;object-fit:cover;display:block">' : '';
    $pbnBlock = $pbn ? '<div class="pbn-box">Se også: '.$pbn.'</div>' : '';
    return '<!DOCTYPE html>
<html lang="no">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#191b1f">
<title>'.htmlspecialchars($h1).' | SpinSlots VIP</title>
<meta name="description" content="'.htmlspecialchars($meta).'">
<link rel="icon" type="image/png" href="/favicon.png">
<style>'.$CSS.'</style>
</head>
<body>
'.$NAV.$imgTag.'
<div class="page-dark-hero">
  <div class="bc">'.$bc.'</div>
  <h1 class="display" style="font-size:clamp(28px,5vw,52px)">'.htmlspecialchars($h1).'</h1>
  <p>'.$intro.'</p>
</div>
<div class="cta-band">
  <h2 class="heading-sm" style="color:var(--paper-white)">Eksklusivt Tilbud</h2>
  <p>Sponset innhold · Kun 18+ · Spill ansvarlig</p>
  <div class="cta-btns">
    <a href="'.$aff.'" target="_blank" rel="nofollow noopener sponsored" class="btn-teal">Hent Bonus →</a>
    <span class="btn-ghost-white">Sponset lenke</span>
  </div>
  <div class="cta-disc">Gambling kan være vanedannende — hjelp tilgjengelig på hjelpelinjen.no</div>
</div>
<div class="body-content">'.$body.'</div>
'.$pbnBlock.'
<div class="faq-section">
  <h2>Vanlige Spørsmål</h2>
  '.$faqHtml.'
</div>
<div class="rel-section">
  <div style="max-width:1200px;margin:0 auto">
    <h2 class="heading-sm" style="margin-bottom:24px">Se Også</h2>
    <div class="rel-grid">'.$relHtml.'</div>
  </div>
</div>
'.$FOOTER.$BNAV.'
<script>document.querySelectorAll(".fq").forEach(q=>q.addEventListener("click",()=>q.closest(".faq-item").classList.toggle("open")));</script>
</body>
</html>';
}

$allPages=[];$pc=0;
echo "=== SPINSLOTS-VIP.COM GENERATOR ===\n\n";

// ============ UTEN LISENS + UTEN VERIFIKASJON (25 pages) ============
$UTEN_PAGES = [
// UTEN LISENS
['slug'=>'casino-uten-norsk-lisens','dir'=>'uten-lisens','h1'=>'Casino Uten Norsk Lisens — Beste Utenlandske Casinoer','meta'=>'Casino uten norsk lisens for norske spillere. Spill på utenlandske casinoer uten Lotteritilsynets begrensninger. Bedre bonuser, ingen innskuddsgrenser. Guide.','angle'=>'Casino uten norsk lisens gir tilgang til bedre bonuser og ingen innskuddsgrenser. Forklar juridikken: det er lovlig å spille på utenlandske MGA/Curaçao-lisensierte casinoer fra Norge. Kontekst: Norsk gamblinglov, Norsk Tipping monopol, hvorfor spillere velger utenlandske casinoer.','img'=>'Casino uten norsk lisens Norway dark luxury gallery premium teal','pbn'=>'casinosv','steps'=>true],
['slug'=>'beste-casino-uten-norsk-lisens','dir'=>'uten-lisens','h1'=>'Beste Casino Uten Norsk Lisens — Vår Toppliste','meta'=>'Beste casino uten norsk lisens rangert. Topp casinoer med god bonus, raske uttak og pålitelig service for norske spillere. Vår ekspertanmeldelse.','angle'=>'Rankingliste for de beste casinoene uten norsk lisens. Utvalgskriterier: MGA/Curaçao-lisens, raske uttak, sjenerøse bonuser uten harde betingelser, norsk eller engelsk support. Konkrete anbefalinger.','img'=>'Best casino uten lisens Norway ranking luxury dark teal gold','pbn'=>'hurrahcasino','steps'=>false],
['slug'=>'lovlig-casino-norge','h1'=>'Er Casino Uten Norsk Lisens Lovlig i Norge?','meta'=>'Er det lovlig å spille på casino uten norsk lisens i Norge? Guide om juridiske aspekter, risiko og trygge utenlandske casinoer for norske spillere.','dir'=>'uten-lisens','angle'=>'Klar juridisk forklaring: det er LOVLIG for norske spillere å spille på utenlandske lisensierte casinoer (MGA, Curaçao). Det er ULOVLIG for casinoet å tilby tjenester uten lisens, men ikke for spillere å spille. Norsk Tipping monopolet og Lotteritilsynet forklart.','img'=>'Legal casino Norway law question dark luxury premium teal','pbn'=>'','steps'=>false],
['slug'=>'utenlandske-casinoer-norge','h1'=>'Utenlandske Casinoer — Internasjonale Spillsteder for Nordmenn','meta'=>'Utenlandske casinoer for norske spillere. Internasjonale spillselskaper med MGA eller Curaçao-lisens. Beste bonuser og uttak uten norske begrensninger.','dir'=>'uten-lisens','angle'=>'Guide til utenlandske casinoer for norske spillere. Hvilke land lisenserer de beste casinoene (Malta, Curaçao, Gibraltar), hva lisensen garanterer, fordeler vs ulemper sammenlignet med norske lisensierte casinoer.','img'=>'Foreign casinos Norway international Malta license dark luxury','pbn'=>'slcasino','steps'=>false],
['slug'=>'casino-uten-norsk-lisens-vipps','h1'=>'Casino Uten Norsk Lisens med Vipps — Norsk Betaling Uten Grenser','meta'=>'Casino uten norsk lisens som aksepterer Vipps. Direkte innbetalinger via Vipps uten norske begrensninger. Guide for norske spillere som vil bruke Vipps.','dir'=>'uten-lisens','angle'=>'Vipps er Norges mest populære betalingsapp men fungerer den på casinoer uten lisens? Forklar hvilke utenlandske casinoer virkelig aksepterer Vipps, uttaksprosessen, og alternativer hvis Vipps ikke er tilgjengelig.','img'=>'Vipps casino Norway payment app dark luxury teal premium','pbn'=>'bonusfrei','steps'=>true],
['slug'=>'casino-uten-norsk-lisens-bankid','h1'=>'Casino Uten Norsk Lisens Uten BankID — Registrer Anonymt','meta'=>'Casino uten norsk lisens og uten BankID. Registrer deg uten BankID-krav. Guide for norske spillere som vil spille anonymt uten norsk identifikasjon.','dir'=>'uten-lisens','angle'=>'BankID er obligatorisk på norske lisensierte casinoer men ikke på utenlandske. Guide for spillere som vil registrere seg uten BankID: alternative verifiseringsmetoder, og de beste casinoene uten BankID-krav for norske spillere.','img'=>'Casino no BankID Norway anonymous dark luxury premium teal','pbn'=>'','steps'=>true],
['slug'=>'casino-uten-norsk-lisens-bonus','h1'=>'Casino Uten Norsk Lisens Bonus — Bedre Tilbud Uten Begrensninger','meta'=>'Bonuser på casino uten norsk lisens. Ingen innskuddsgrenser, bedre tilbud. Velkomstbonus, free spins, cashback uten norske regler.','dir'=>'uten-lisens','angle'=>'Bonusene er ofte BEDRE på casinoer uten norsk lisens. Forklar hvorfor: ingen norske begrensninger, høyere matching (200-300% vs 100%), mer free spins, cashback. Konkret sammenligning bonus med vs uten norsk lisens.','img'=>'Casino bonus uten lisens Norway better offers dark teal luxury','pbn'=>'hurrahcasino','steps'=>false],
['slug'=>'casino-uten-norsk-lisens-trustly','h1'=>'Casino Uten Norsk Lisens med Trustly — Raske Uttak','meta'=>'Casino uten norsk lisens som aksepterer Trustly. Direkte uttak via Trustly uten forsinkelse. Guide for norske spillere med Trustly.','dir'=>'uten-lisens','angle'=>'Trustly fungerer på casinoer uten norsk lisens men uten Pay N Play-funksjonen. Guide: hvilke utenlandske casinoer aksepterer Trustly, uttaksprosessen, og alternativer.','img'=>'Trustly casino uten lisens Norway payment dark luxury teal','pbn'=>'','steps'=>true],
['slug'=>'casino-uten-norsk-lisens-crypto','h1'=>'Casino Uten Norsk Lisens med Crypto — Bitcoin og USDT','meta'=>'Casino uten norsk lisens med kryptovaluta. Bitcoin, USDT, Ethereum. Anonyme og raske transaksjoner uten norske begrensninger.','dir'=>'uten-lisens','angle'=>'Kryptovaluta er perfekt for casinoer uten norsk lisens: anonym, rask, ingen grenser. Guide for norske kryptobrukere: kjøpe BTC/USDT i Norge, bruke crypto på casino uten lisens, fordeler vs Vipps/Trustly.','img'=>'Crypto casino uten lisens Norway Bitcoin anonymous dark luxury teal','pbn'=>'casinosv','steps'=>false],

// UTEN VERIFIKASJON
['slug'=>'casino-uten-verifikasjon','dir'=>'uten-verifikasjon','h1'=>'Casino Uten Verifikasjon — Spill Uten Dokumenter','meta'=>'Casino uten verifikasjon for norske spillere. Registrer deg og spill uten å sende inn dokumenter. KYC-frie casinoer guide for Norge.','angle'=>'Mange norske spillere vil unngå KYC-prosessen. Guide til casinoer med minimal eller ingen verifikasjon: hvorfor det er mulig (utenlandske lisenser krever ikke norsk ID), alternative verifiseringsmetoder, og de beste casinoene uten verifikasjon for norske spillere.','img'=>'Casino uten verifikasjon Norway no KYC documents dark luxury teal','pbn'=>'bonusfrei','steps'=>true],
['slug'=>'casino-uten-dokumenter','dir'=>'uten-verifikasjon','h1'=>'Casino Uten Dokumenter — Spill Anonymt i Norge','meta'=>'Casino uten dokumenter i Norge. Ingen pass eller ID kreves. Spill anonymt på utenlandske casinoer. Guide for norske spillere som vil spille diskret.','angle'=>'Anonymt spill uten dokumenter er mulig på utenlandske casinoer. Guide: crypto-casinoer, Vipps-casinoer uten KYC, og andre metoder for å spille diskret uten å sende inn identifikasjonsdokumenter i Norge.','img'=>'Casino no documents Norway anonymous play dark luxury premium teal','pbn'=>'','steps'=>true],
['slug'=>'casino-uten-id','dir'=>'uten-verifikasjon','h1'=>'Casino Uten ID Norge — Registrer Deg Uten Identitetskontroll','meta'=>'Casino uten ID i Norge. Spill uten identitetskontroll. Guide til casinoer som ikke krever pass eller førerkort for norske spillere.','angle'=>'Casino uten ID-krav for norske spillere. Forklar hvilke casinoer som genuint ikke krever ID, hva dette betyr for innskudd og uttaksgrenser, og de juridiske aspektene ved å spille uten ID i Norge.','img'=>'Casino no ID Norway registration anonymous dark luxury teal','pbn'=>'','steps'=>false],
['slug'=>'casino-uten-konto','dir'=>'uten-verifikasjon','h1'=>'Casino Uten Konto — Pay N Play Direkte i Norge','meta'=>'Casino uten å opprette konto i Norge. Pay N Play med Trustly. Spill direkte uten registrering. Guide til kontoløse casinoer for norske spillere.','angle'=>'Pay N Play casinoer lar norske spillere spille direkte via Trustly uten å opprette konto. Forklar hvordan det fungerer, hvilke casinoer tilbyr det, fordeler og begrensninger for norske spillere.','img'=>'Casino no account Norway Pay N Play Trustly dark luxury teal','pbn'=>'slcasino','steps'=>true],
['slug'=>'casino-uten-kyc','dir'=>'uten-verifikasjon','h1'=>'Casino Uten KYC Norge — Spill Uten Identitetsverifisering','meta'=>'Casino uten KYC i Norge. Unngå Know Your Customer prosessen. Guide til casinoer med minimal KYC for norske spillere.','angle'=>'KYC (Know Your Customer) er standard på de fleste casinoer men noen har minimal KYC. Guide: hva KYC innebærer, hvilke casinoer har lavest KYC-krav for norske spillere, og når KYC blir nødvendig.','img'=>'Casino no KYC Norway identity free dark luxury premium teal','pbn'=>'','steps'=>false],
['slug'=>'casino-rask-registrering','dir'=>'uten-verifikasjon','h1'=>'Casino Rask Registrering Norge — Kom i Gang på Sekunder','meta'=>'Casino med rask registrering i Norge. Registrer deg på sekunder uten lang verifisering. Beste casinoer med enkel og rask registrering for nordmenn.','angle'=>'Rask registrering er etterspurt blant norske spillere. Guide til casinoer med enklest mulig registrering: antall steg, hva som kreves minimum, og casinoer som lar deg komme i gang innen 60 sekunder.','img'=>'Casino fast registration Norway quick signup dark luxury teal','pbn'=>'bonusfrei','steps'=>true],
['slug'=>'casino-uten-sperre','dir'=>'uten-verifikasjon','h1'=>'Casino Uten Sperre Norge — Spill Uten RENO Registrering','meta'=>'Casino uten RENO-sperre i Norge. Utenlandske casinoer ikke koblet til Norges selvutestengelseregister. Guide for norske spillere med RENO.','angle'=>'RENO er Norges selvutestengelseregister. Utenlandske casinoer er IKKE koblet til RENO. Forklar hvordan RENO fungerer, juridiske aspekter, og viktig: hvis du har et spilleproblem er RENO og Hjelpelinjen.no riktig vei.','img'=>'Casino no RENO Norway exclusion register dark luxury teal premium','pbn'=>'','steps'=>false],
];

echo "🔓 UTEN LISENS/VERIFIKASJON PAGES\n\n";
foreach ($UTEN_PAGES as $p) {
    $pc++;
    $dir = $BASE.'/'.$p['dir'].'/'.$p['slug'];
    if(!is_dir($dir)) mkdir($dir,0755,true);
    echo "[".$pc."] ".$p['h1']."\n";
    $img = genImg($p['img'],$p['slug'].'.png',$OPENAI_KEY,$IMG_DIR);
    $intro = claude("Du er norsk casino-ekspert. 2-3 STERKE innledningssetninger for: \"".$p['h1']."\"\nVinkel: ".$p['angle']."\nNaturlig norsk, selgende. BARE 2-3 SETNINGER.",$ANTHROPIC_KEY,200);
    $body = claude("Norsk casino-skribent. UNIK artikkel: \"".$p['h1']."\"\nVinkel: ".$p['angle']."\nKontekst: Lotteritilsynet, Norsk Tipping monopol, BankID, Vipps, NOK valuta, norske spillere.\n4 seksjoner <h2>, 800-1000 ord, konkrete fakta, NOK-eksempler. Selgende men ærlig. Intet årstall. Kun HTML.",$ANTHROPIC_KEY,1800);
    $faqRaw = claude("4 FAQ-spørsmål norske spillere stiller om: \"".$p['h1']."\". Format: s1|||s2|||s3|||s4. Kun spørsmål på norsk.",$ANTHROPIC_KEY,200);
    $faqData=[];
    foreach(explode('|||',$faqRaw) as $q){$q=trim($q);if(empty($q))continue;$faqData[$q]=claude("2 konkrete setninger: \"".$q."\" for norske spillere. Naturlig norsk.",$ANTHROPIC_KEY,120);}
    $relH='';
    foreach(array_slice($UTEN_PAGES,0,8) as $rp){
        if($rp['slug']===$p['slug']) continue;
        $relH.='<a href="/'.$rp['dir'].'/'.$rp['slug'].'/" class="rel-card"><div class="rel-card-title">'.htmlspecialchars($rp['h1']).'</div><div class="rel-card-sub">SpinSlots VIP 🇳🇴</div></a>';
        if(substr_count($relH,'rel-card')>=4) break;
    }
    $pbn='';
    if(!empty($p['pbn']) && isset($PBN[$p['pbn']])) {
        $l=$PBN[$p['pbn']];
        $pbn='<a href="'.$l['url'].'" target="_blank" rel="noopener" style="color:var(--teal);font-weight:500">'.$l['anchor'].'</a>';
    }
    $bcDir = $p['dir']==='uten-lisens' ? 'Uten Lisens' : 'Uten Verifisering';
    $bc='<a href="/">Hjem</a><span>›</span><a href="/'.$p['dir'].'/">'.$bcDir.'</a><span>›</span><span>'.htmlspecialchars($p['slug']).'</span>';
    $html=buildPage($p['h1'],$p['meta'],$bc,$intro,$body,faqHtml($faqData),$relH,$AFF[$pc%3],$img,$p['dir'],$pbn);
    file_put_contents($dir.'/index.html',$html);
    $allPages[]=$p['dir'].'/'.$p['slug'].'/';
    echo "  ✅\n"; sleep(1);
}

// ============ BETALINGER (20 pages) ============
$BETALINGER = [
['slug'=>'vipps-casino','h1'=>'Vipps Casino Norge — Spill med Norges Mest Populære Betalingsapp','meta'=>'Casino med Vipps i Norge. Innbetaling og uttak via Vipps. Norges favorittbetalingsapp for nettcasinoer. Komplett guide.','img'=>'Vipps casino Norway payment app teal dark luxury premium','pbn'=>'bonusfrei'],
['slug'=>'bankid-casino','h1'=>'BankID Casino Norge — Trygg Innlogging og Registrering','meta'=>'Casino med BankID i Norge. Trygg innlogging via BankID. Guide til casinoer som bruker BankID for norske spillere.','img'=>'BankID casino Norway secure login dark luxury teal','pbn'=>''],
['slug'=>'trustly-casino','h1'=>'Trustly Casino Norge — Direkte Uttak Uten Forsinkelse','meta'=>'Casino med Trustly i Norge. Direkte innbetalinger og raske uttak via Trustly. Guide for norske Trustly-brukere.','img'=>'Trustly casino Norway fast payment dark luxury teal premium','pbn'=>'hurrahcasino'],
['slug'=>'bitcoin-casino','h1'=>'Bitcoin Casino Norge — Kryptovaluta for Anonyme Betalinger','meta'=>'Bitcoin casino Norge. BTC, USDT, ETH for raske og anonyme casinobetalinger. Guide til kryptocasinoer for norske spillere.','img'=>'Bitcoin casino Norway crypto anonymous dark luxury teal gold','pbn'=>'casinosv'],
['slug'=>'usdt-casino','h1'=>'USDT Casino Norge — Stablecoin for Stabile Betalinger','meta'=>'USDT casino Norge. Tether stablecoin for casinobetalinger. Ingen valutarisiko. Guide til USDT casinoer for norske spillere.','img'=>'USDT casino Norway stablecoin stable dark luxury teal','pbn'=>''],
['slug'=>'visa-mastercard-casino','h1'=>'Visa og Mastercard Casino Norge — Kortbetaling på Casino','meta'=>'Casino med Visa og Mastercard i Norge. Kortbetalinger for innbetaling og uttak. Guide til kortvennlige casinoer for nordmenn.','img'=>'Visa Mastercard casino Norway card payment dark luxury teal','pbn'=>''],
['slug'=>'bank-overfoering-casino','h1'=>'Bankoverføring Casino Norge — Trygg Direkte Bankbetaling','meta'=>'Casino med bankoverføring i Norge. Norsk bankoverføring for innbetaling og uttak. Guide til bankoverføring på casino.','img'=>'Bank transfer casino Norway reliable dark luxury teal premium','pbn'=>'slcasino'],
['slug'=>'paysafecard-casino','h1'=>'Paysafecard Casino Norge — Anonym Kontantbetaling','meta'=>'Casino med Paysafecard i Norge. Anonym forhåndsbetaling uten bankdetaljer. Guide til Paysafecard casinoer for norske spillere.','img'=>'Paysafecard casino Norway anonymous prepaid dark luxury teal','pbn'=>''],
['slug'=>'skrill-casino','h1'=>'Skrill Casino Norge — Internasjonal E-Lommebok','meta'=>'Casino med Skrill i Norge. Raske og trygge Skrill-betalinger. Guide til Skrill casinoer for norske spillere.','img'=>'Skrill casino Norway e-wallet international dark luxury teal','pbn'=>''],
['slug'=>'neteller-casino','h1'=>'Neteller Casino Norge — Rask Internasjonal Betaling','meta'=>'Casino med Neteller i Norge. Raske internasjonale betalinger via Neteller. Guide for norske Neteller-brukere.','img'=>'Neteller casino Norway fast e-wallet dark luxury teal gold','pbn'=>''],
['slug'=>'ethereum-casino','h1'=>'Ethereum Casino Norge — ETH for Avanserte Spillere','meta'=>'Ethereum casino Norge. ETH og ERC-20 tokens for casinobetalinger. Guide til Ethereum casinoer for norske kryptospillere.','img'=>'Ethereum casino Norway ETH advanced dark luxury teal premium','pbn'=>'casinosv'],
['slug'=>'raske-uttak-casino','h1'=>'Casino med Raske Uttak Norge — Få Pengene Innen 24 Timer','meta'=>'Casino med raske uttak i Norge. Få dine gevinster innen 24 timer. Guide til casinoer med raskest uttak for norske spillere.','img'=>'Fast withdrawal casino Norway 24h payment dark luxury teal','pbn'=>'hurrahcasino'],
['slug'=>'instant-casino','h1'=>'Instant Casino Norge — Spill og Uttak Øyeblikkelig','meta'=>'Instant casino i Norge. Øyeblikkelig innbetaling og uttak. Pay N Play casinoer for norske spillere. Guide.','img'=>'Instant casino Norway immediate payment dark luxury teal premium','pbn'=>''],
['slug'=>'lav-innskudd-casino','h1'=>'Casino med Lavt Innskudd Norge — Start fra 50 kr','meta'=>'Casino med lavt innskudd i Norge. Start med 50 kr eller 100 kr. Guide til casinoer med lavt minimumsbeløp for norske spillere.','img'=>'Low deposit casino Norway minimum 50 kr dark luxury teal','pbn'=>'bonusfrei'],
['slug'=>'no-innskuddsgrense-casino','h1'=>'Casino Uten Innskuddsgrense Norge — Spill Uten NOK 2000 Tak','meta'=>'Casino uten innskuddsgrense for norske spillere. Unngå NOK 2000 daglig tak. Utenlandske casinoer uten norske grenser.','img'=>'No deposit limit casino Norway no 2000 cap dark luxury teal','pbn'=>''],
['slug'=>'apple-pay-casino','h1'=>'Apple Pay Casino Norge — Betal med iPhone på Casino','meta'=>'Casino med Apple Pay i Norge. Rask og trygg betaling via iPhone og Apple Watch. Guide til Apple Pay casinoer for norske spillere.','img'=>'Apple Pay casino Norway iPhone payment dark luxury teal premium','pbn'=>'slcasino'],
['slug'=>'google-pay-casino','h1'=>'Google Pay Casino Norge — Android Betaling på Casino','meta'=>'Casino med Google Pay i Norge. Betaling via Android-enheter. Guide til Google Pay casinoer for norske spillere.','img'=>'Google Pay casino Norway Android payment dark luxury teal','pbn'=>''],
['slug'=>'crypto-casino','h1'=>'Kryptocasino Norge — Bitcoin, ETH og USDT for Norske Spillere','meta'=>'Kryptocasino i Norge. Bitcoin, Ethereum, USDT for raske anonyme casinobetalinger. Guide til beste kryptocasinoer for nordmenn.','img'=>'Crypto casino Norway Bitcoin ETH USDT dark luxury teal gold','pbn'=>'casinosv'],
['slug'=>'norske-betalingsmetoder','h1'=>'Norske Betalingsmetoder Casino — Alt du Trenger å Vite','meta'=>'Alle norske betalingsmetoder for casino. Vipps, BankID, Trustly, kort, krypto. Komplett guide til casinobetalinger i Norge.','img'=>'Norwegian payment methods casino all options dark luxury teal','pbn'=>''],
['slug'=>'withdraw-casino','h1'=>'Uttak Casino Norge — Få Gevinsten Din Raskt og Trygt','meta'=>'Casinouttakk for norske spillere. Raske og trygge uttak via Vipps, Trustly, bank og krypto. Guide til casinouttakk i Norge.','img'=>'Casino withdrawal Norway fast secure payment dark luxury teal','pbn'=>'hurrahcasino'],
];

echo "💳 BETALINGER PAGES\n\n";
foreach ($BETALINGER as $p) {
    $pc++;
    $dir=$BASE.'/betalinger/'.$p['slug'];
    if(!is_dir($dir)) mkdir($dir,0755,true);
    echo "[".$pc."] ".$p['h1']."\n";
    $img=genImg($p['img'],$p['slug'].'.png',$OPENAI_KEY,$IMG_DIR);
    $intro=claude("2-3 sterke innledningssetninger for norske casinospillere: \"".$p['h1']."\". Selgende norsk. BARE 2-3 SETNINGER.",$ANTHROPIC_KEY,200);
    $body=claude("Norsk casino-ekspert. Artikkel: \"".$p['h1']."\"\nForklar betalingsmetoden for norske spillere: hvordan den fungerer på casino, inn- og uttaksprosess, fordeler/ulemper, grenser i NOK.\n4 seksjoner <h2>, 700-900 ord, NOK-eksempler. Intet årstall. Kun HTML.",$ANTHROPIC_KEY,1500);
    $faqData=["Hvor lang tid tar uttak med denne metoden?"=>claude("2 setninger om uttakstid for ".$p['h1']." i Norge. Konkret og spesifikk. Norsk.",$ANTHROPIC_KEY,100),"Er det gebyrer for inn- og utbetaling?"=>claude("2 setninger om gebyrer for ".$p['h1']." på casino. Ærlig info. Norsk.",$ANTHROPIC_KEY,100),"Er denne betalingsmetoden trygg å bruke på casino?"=>claude("2 setninger om sikkerhet for ".$p['h1']." på casino. Beroligende men ærlig. Norsk.",$ANTHROPIC_KEY,100)];
    $relH='';
    foreach(array_slice($BETALINGER,0,6) as $rp){
        if($rp['slug']===$p['slug']) continue;
        $relH.='<a href="/betalinger/'.$rp['slug'].'/" class="rel-card"><div class="rel-card-title">'.htmlspecialchars($rp['h1']).'</div><div class="rel-card-sub">Betaling Norge 🇳🇴</div></a>';
        if(substr_count($relH,'rel-card')>=4) break;
    }
    $pbn='';
    if(!empty($p['pbn']) && isset($PBN[$p['pbn']])) {$l=$PBN[$p['pbn']];$pbn='<a href="'.$l['url'].'" target="_blank" rel="noopener" style="color:var(--teal);font-weight:500">'.$l['anchor'].'</a>';}
    $bc='<a href="/">Hjem</a><span>›</span><a href="/betalinger/">Betalinger</a><span>›</span><span>'.htmlspecialchars($p['slug']).'</span>';
    $html=buildPage($p['h1'],$p['meta'],$bc,$intro,$body,faqHtml($faqData),$relH,$AFF[$pc%3],$img,'betalinger',$pbn);
    file_put_contents($dir.'/index.html',$html);
    $allPages[]='betalinger/'.$p['slug'].'/';
    echo "  ✅\n"; sleep(1);
}

// ============ BONUS (25 pages) ============
$BONUS_NO = [
['slug'=>'casino-bonus','h1'=>'Casino Bonus Norge — Beste Bonuser Uten Harde Betingelser','pbn'=>'hurrahcasino'],
['slug'=>'gratis-bonus-uten-innskudd','h1'=>'Gratis Bonus Uten Innskudd — Spill Gratis på Norske Casinoer','pbn'=>'bonusfrei'],
['slug'=>'velkomstbonus-casino','h1'=>'Velkomstbonus Casino Norge — Doble Ditt Første Innskudd','pbn'=>''],
['slug'=>'free-spins-uten-innskudd','h1'=>'Free Spins Uten Innskudd Norge — Gratis Spinn Uten Risiko','pbn'=>'hurrahcasino'],
['slug'=>'casino-bonus-uten-omsetning','h1'=>'Casino Bonus Uten Omsetningskrav — Behold Alt Du Vinner','pbn'=>'bonusfrei'],
['slug'=>'cashback-casino','h1'=>'Cashback Casino Norge — Få Tilbake 10-20% av Tapene Dine','pbn'=>''],
['slug'=>'reload-bonus','h1'=>'Reload Bonus Casino Norge — Ekstra Bonus på Hvert Innskudd','pbn'=>'slcasino'],
['slug'=>'vip-casino','h1'=>'VIP Casino Norge — Eksklusive Fordeler for Høyrollers','pbn'=>''],
['slug'=>'casino-bonus-kode','h1'=>'Casino Bonus Kode Norge — Eksklusive Koder for Norske Spillere','pbn'=>'casinosv'],
['slug'=>'free-spins','h1'=>'Free Spins Casino Norge — Gratis Spinn på Beste Spilleautomater','pbn'=>'hurrahcasino'],
['slug'=>'casino-bonus-100','h1'=>'Casino Bonus 100% Norge — Doble Innskuddet Ditt','pbn'=>''],
['slug'=>'casino-bonus-200','h1'=>'Casino Bonus 200% Norge — Trippel Ditt Innskudd','pbn'=>'bonusfrei'],
['slug'=>'ingen-innskudd-bonus','h1'=>'Ingen Innskudd Bonus Casino Norge — Spill med Gratis Penger','pbn'=>''],
['slug'=>'casino-tilbud','h1'=>'Casino Tilbud Norge — Beste Aktuelle Kampanjer og Deals','pbn'=>'hurrahcasino'],
['slug'=>'loyalitetsprogram-casino','h1'=>'Lojalitetsprogram Casino — Samle Poeng og Vinn Belønninger','pbn'=>''],
['slug'=>'casino-kampanje','h1'=>'Casino Kampanje Norge — Ukentlige Kampanjer og Spesialtilbud','pbn'=>'slcasino'],
['slug'=>'high-roller-bonus','h1'=>'High Roller Casino Bonus Norge — For Spillere med Store Innsatser','pbn'=>''],
['slug'=>'casino-bonus-uten-norsk-lisens','h1'=>'Casino Bonus Uten Norsk Lisens — Bedre Tilbud Utenlands','pbn'=>'casinosv'],
['slug'=>'ny-spiller-bonus','h1'=>'Ny Spiller Casino Bonus Norge — Eksklusivt for Nye Spillere','pbn'=>'bonusfrei'],
['slug'=>'mobile-casino-bonus','h1'=>'Mobil Casino Bonus Norge — Spill på Telefon med Ekstra Bonus','pbn'=>''],
['slug'=>'casino-gratisspinn','h1'=>'Casino Gratisspinn Norge — Gratis Spinn Uten Betingelser','pbn'=>'hurrahcasino'],
['slug'=>'bitcoin-casino-bonus','h1'=>'Bitcoin Casino Bonus Norge — Krypto Gir Ekstra Bonus','pbn'=>'casinosv'],
['slug'=>'turnering-casino','h1'=>'Casino Turnering Norge — Konkurrér om Ekte Premier','pbn'=>''],
['slug'=>'beste-velkomstbonus','h1'=>'Beste Velkomstbonus Casino Norge — Vår Ekspertranking','pbn'=>'hurrahcasino'],
['slug'=>'casino-uten-norsk-lisens-gratisspinn','h1'=>'Gratisspinn Uten Norsk Lisens — Mer Fri Spinn Utenlands','pbn'=>'bonusfrei'],
];

echo "🎁 BONUS PAGES\n\n";
foreach ($BONUS_NO as $p) {
    $pc++;
    $dir=$BASE.'/bonus/'.$p['slug'];
    if(!is_dir($dir)) mkdir($dir,0755,true);
    echo "[".$pc."] ".$p['h1']."\n";
    $bonusType=str_replace(['Casino ','casino ','Norge — ','Norge—','Norsk Lisens — ','Norsk Lisens—','— ','—'],'',$p['h1']);
    $img=genImg($bonusType.' casino Norway dark luxury teal gallery premium',$p['slug'].'.png',$OPENAI_KEY,$IMG_DIR);
    $intro=claude("2-3 slagkraftige setninger for norske casinospillere: \"".$p['h1']."\". Selgende norsk. BARE 2-3 SETNINGER.",$ANTHROPIC_KEY,200);
    $body=claude("Norsk casino-skribent. UNIK artikkel: \"".$p['h1']."\"\nForklar bonustypen konkret for norske spillere med NOK-eksempler, omsetningskrav, tips.\n4 seksjoner <h2>, 800-1000 ord. Intet årstall. Kun HTML.",$ANTHROPIC_KEY,1500);
    $faqRaw=claude("4 FAQ-spørsmål norske spillere stiller om: \"".$p['h1']."\". Format: s1|||s2|||s3|||s4. Kun spørsmål på norsk.",$ANTHROPIC_KEY,200);
    $faqData=[];
    foreach(explode('|||',$faqRaw) as $q){$q=trim($q);if(empty($q))continue;$faqData[$q]=claude("2 konkrete setninger: \"".$q."\" for norske spillere. Naturlig norsk.",$ANTHROPIC_KEY,120);}
    $relH='';
    foreach(array_slice($BONUS_NO,0,6) as $rp){
        if($rp['slug']===$p['slug']) continue;
        $relH.='<a href="/bonus/'.$rp['slug'].'/" class="rel-card"><div class="rel-card-title">'.htmlspecialchars($rp['h1']).'</div><div class="rel-card-sub">Casino Bonus 🇳🇴</div></a>';
        if(substr_count($relH,'rel-card')>=4) break;
    }
    $pbn='';
    if(!empty($p['pbn']) && isset($PBN[$p['pbn']])) {$l=$PBN[$p['pbn']];$pbn='<a href="'.$l['url'].'" target="_blank" rel="noopener" style="color:var(--teal);font-weight:500">'.$l['anchor'].'</a>';}
    $bc='<a href="/">Hjem</a><span>›</span><a href="/bonus/">Bonus</a><span>›</span><span>'.htmlspecialchars($p['slug']).'</span>';
    $html=buildPage($p['h1'],$p['meta']??'Casino bonus guide for norske spillere. '.$p['h1'].' — komplett guide med NOK-eksempler.',$bc,$intro,$body,faqHtml($faqData),$relH,$AFF[$pc%3],$img,'bonus',$pbn);
    file_put_contents($dir.'/index.html',$html);
    $allPages[]='bonus/'.$p['slug'].'/';
    echo "  ✅\n"; sleep(1);
}

// ============ CASINO REVIEWS (15) + GUIDE (10) ============
$CASINOER = [
['slug'=>'1','name'=>'NordSpins','bonus'=>'200% opptil 5000 kr + 200 Free Spins','rating'=>'4.9','badge'=>'#1 Norge','pbn'=>'hurrahcasino'],
['slug'=>'2','name'=>'VikingBet Casino','bonus'=>'150% + 100 Free Spins Uten Omsetning','rating'=>'4.8','badge'=>'Uten Omsetning','pbn'=>''],
['slug'=>'3','name'=>'Midnight Spins','bonus'=>'100% + 500 Free Spins','rating'=>'4.7','badge'=>'Flest FS','pbn'=>'bonusfrei'],
['slug'=>'4','name'=>'Arctic Casino','bonus'=>'500 kr Gratis Uten Innskudd','rating'=>'4.6','badge'=>'Gratis Bonus','pbn'=>''],
['slug'=>'5','name'=>'Fjord Casino','bonus'=>'300% opptil 3000 kr','rating'=>'4.6','badge'=>'Ny','pbn'=>'casinosv'],
['slug'=>'6','name'=>'Northern Stars','bonus'=>'100 Gratisspinn Øyeblikkelig','rating'=>'4.5','badge'=>'Gratisspinn','pbn'=>''],
['slug'=>'7','name'=>'Borealis Casino','bonus'=>'150% + 15% Cashback','rating'=>'4.5','badge'=>'Cashback','pbn'=>'slcasino'],
['slug'=>'8','name'=>'Polar Spins','bonus'=>'200% VIP Velkomst','rating'=>'4.4','badge'=>'VIP','pbn'=>''],
['slug'=>'9','name'=>'Oslo Casino Online','bonus'=>'100% + 500 kr Gratis','rating'=>'4.4','badge'=>'Pålitelig','pbn'=>'hurrahcasino'],
['slug'=>'10','name'=>'CryptoNord Casino','bonus'=>'Bitcoin +25% Bonus','rating'=>'4.3','badge'=>'Krypto','pbn'=>''],
['slug'=>'11','name'=>'Tundra Casino','bonus'=>'75 Free Spins Uten Innskudd','rating'=>'4.3','badge'=>'No Deposit','pbn'=>'bonusfrei'],
['slug'=>'12','name'=>'SpinSlot Palace','bonus'=>'200% Mobilbonus','rating'=>'4.2','badge'=>'Mobil','pbn'=>''],
['slug'=>'13','name'=>'Bergen Casino','bonus'=>'1000 kr Velkomstgave','rating'=>'4.2','badge'=>'Velkomst','pbn'=>'casinosv'],
['slug'=>'14','name'=>'Solstice Spins','bonus'=>'20% Cashback Hver Uke','rating'=>'4.1','badge'=>'Cashback','pbn'=>''],
['slug'=>'15','name'=>'Midnight Palace','bonus'=>'Eksklusive VIP Bord','rating'=>'4.0','badge'=>'Live','pbn'=>'slcasino'],
];

echo "🎰 CASINO REVIEWS\n\n";
foreach ($CASINOER as $c) {
    $pc++;
    $slug='casino-anmeldelse-'.$c['slug'];
    $dir=$BASE.'/casino/'.$slug;
    if(!is_dir($dir)) mkdir($dir,0755,true);
    echo "[".$pc."] ".$c['name']."\n";
    $img=genImg($c['name'].' Norway casino dark gallery luxury teal gold premium',$slug.'.png',$OPENAI_KEY,$IMG_DIR);
    $h1=$c['name'].' Anmeldelse — '.$c['badge'].' Casino';
    $meta='Anmeldelse '.$c['name'].' — '.$c['bonus'].'. Karakter '.$c['rating'].'/5. Guide for norske spillere.';
    $intro=claude("2 selgende setninger for: \"".$h1."\". Bonus: ".$c['bonus'].". For norske spillere. BARE 2 SETNINGER. Norsk.",$ANTHROPIC_KEY,150);
    $body=claude("Skriv norsk casinoanmeldelse: \"".$c['name']."\". Bonus: ".$c['bonus'].". Karakter: ".$c['rating']."/5.\nSeksjoner: Presentasjon, Bonus og Kampanjer, Spillutvalg, Betalinger og Uttak, Vår Vurdering. 600-800 ord. Professionell norsk. Intet årstall. HTML.",$ANTHROPIC_KEY,1200);
    $faqData=["Er ".$c['name']." lovlig for norske spillere?"=>"Ja, dette casinoet er internasjonalt lisensiert og lovlig å spille på fra Norge.","Hvor raskt er uttakene hos ".$c['name']."?"=>"Uttak behandles vanligvis innen 24-48 timer avhengig av betalingsmetode. Krypto og e-lommebøker er raskest.","Er bonusen virkelig tilgjengelig?"=>"Ja, bonusen er tilgjengelig for nye norske spillere. Omsetningskrav gjelder — les alltid vilkårene."];
    $relH='';
    foreach(array_slice($CASINOER,0,5) as $rc){
        if($rc['slug']===$c['slug']) continue;
        $relH.='<a href="/casino/casino-anmeldelse-'.$rc['slug'].'/" class="rel-card"><div class="rel-card-title">'.$rc['name'].'</div><div class="rel-card-sub">'.$rc['badge'].' · '.$rc['rating'].'/5</div></a>';
        if(substr_count($relH,'rel-card')>=4) break;
    }
    $pbn='';
    if(!empty($c['pbn']) && isset($PBN[$c['pbn']])) {$l=$PBN[$c['pbn']];$pbn='<a href="'.$l['url'].'" target="_blank" rel="noopener" style="color:var(--teal);font-weight:500">'.$l['anchor'].'</a>';}
    $bc='<a href="/">Hjem</a><span>›</span><a href="/casino/">Casinoer</a><span>›</span><span>'.$c['name'].'</span>';
    $html=buildPage($h1,$meta,$bc,$intro,$body,faqHtml($faqData),$relH,$AFF[$pc%3],$img,'casino',$pbn);
    file_put_contents($dir.'/index.html',$html);
    $allPages[]='casino/'.$slug.'/';
    echo "  ✅\n"; sleep(1);
}

// GUIDE PAGES (10)
$GUIDE_NO = [
['slug'=>'begynner-guide','h1'=>'Begynnerguide Casino Norge — Kom i Gang Trygt og Enkelt'],
['slug'=>'velg-casino','h1'=>'Hvordan Velge Casino i Norge — Ekspertguide'],
['slug'=>'forsta-bonusbetingelser','h1'=>'Forstå Casino Bonusbetingelser — Komplett Guide'],
['slug'=>'ansvarlig-spilling','h1'=>'Ansvarlig Spilling i Norge — Spill Trygt og Smart'],
['slug'=>'casino-skatt-norge','h1'=>'Casino Skatt i Norge — Betaler du Skatt på Gevinster?'],
['slug'=>'casino-odds-rtp','h1'=>'Casino Odds og RTP Norge — Forstå Sjansene Dine'],
['slug'=>'live-casino-guide','h1'=>'Live Casino Guide Norge — Alt om Live Dealer Spill'],
['slug'=>'mobilt-casino','h1'=>'Mobilt Casino Norge — Spill på Telefon og Nettbrett'],
['slug'=>'casino-strategi','h1'=>'Casino Strategi Norge — Maksimer Sjansene Dine'],
['slug'=>'withdrawals-guide','h1'=>'Uttaksguide Casino Norge — Få Pengene Dine Raskt'],
];

echo "📖 GUIDE PAGES\n\n";
foreach ($GUIDE_NO as $g) {
    $pc++;
    $dir=$BASE.'/guide/'.$g['slug'];
    if(!is_dir($dir)) mkdir($dir,0755,true);
    echo "[".$pc."] ".$g['h1']."\n";
    $img=genImg($g['h1'].' Norway guide dark luxury teal gallery premium',$g['slug'].'.png',$OPENAI_KEY,$IMG_DIR);
    $intro=claude("2-3 innledningssetninger for: \"".$g['h1']."\". Hjelpsom norsk. BARE 2-3 SETNINGER.",$ANTHROPIC_KEY,200);
    $body=claude("Norsk casino-ekspert. Praktisk guide: \"".$g['h1']."\"\n4 seksjoner <h2>, 600-800 ord, konkrete tips, NOK-eksempler. Intet årstall. Kun HTML.",$ANTHROPIC_KEY,1200);
    $faqData=["Gjelder dette for alle norske spillere?"=>"Ja, guiden gjelder for alle spillere i Norge uansett hvilken bank eller betalingsmetode de bruker.","Er informasjonen oppdatert?"=>"Ja, vi oppdaterer jevnlig for å gjenspeile det siste på det norske casinomarkedet.","Hvor kan jeg få mer hjelp på norsk?"=>"Vår nettside tilbyr et bredt utvalg av guider på norsk for norske casinospillere."];
    $relH='';
    foreach(array_slice($GUIDE_NO,0,5) as $rg){
        if($rg['slug']===$g['slug']) continue;
        $relH.='<a href="/guide/'.$rg['slug'].'/" class="rel-card"><div class="rel-card-title">'.htmlspecialchars($rg['h1']).'</div><div class="rel-card-sub">Casino Guide 🇳🇴</div></a>';
        if(substr_count($relH,'rel-card')>=4) break;
    }
    $bc='<a href="/">Hjem</a><span>›</span><a href="/guide/">Guide</a><span>›</span><span>'.htmlspecialchars($g['slug']).'</span>';
    $html=buildPage($g['h1'],$g['h1'].' — Komplett guide for norske casinospillere.',$bc,$intro,$body,faqHtml($faqData),$relH,$AFF[$pc%3],$img,'guide','');
    file_put_contents($dir.'/index.html',$html);
    $allPages[]='guide/'.$g['slug'].'/';
    echo "  ✅\n"; sleep(1);
}

// ============ HOMEPAGE + LISTINGS + SITEMAP ============
echo "\n🏠 HOMEPAGE\n";

$heroDesc = claude("3 kraftige setninger for norsk casino-sammenligningsside. Fokus på casino uten norsk lisens, Vipps, BankID, bedre bonuser. Naturlig selgende norsk.",$ANTHROPIC_KEY,200);

function casinoListHP($casinoer,$aff) {
    $h='<div class="casino-list">';
    foreach(array_slice($casinoer,0,8) as $c) {
        $h.='<a href="/casino/casino-anmeldelse-'.$c['slug'].'/" style="text-decoration:none" class="casino-item">
          <div class="casino-num">'.str_pad($c['slug'],2,'0',STR_PAD_LEFT).'</div>
          <div class="casino-logo-sq">🎰</div>
          <div class="casino-details">
            <div class="casino-name-big">'.htmlspecialchars($c['name']).'</div>
            <div class="casino-bonus-big">'.htmlspecialchars($c['bonus']).'</div>
            <div class="casino-tags-row">
              <span class="tag tag-teal">'.htmlspecialchars($c['badge']).'</span>
              <span class="tag">⭐ '.$c['rating'].'/5</span>
            </div>
          </div>
          <div style="text-align:right;flex-shrink:0">
            <div class="casino-rating-big">'.$c['rating'].'</div>
            <div class="casino-rating-sub">/ 5</div>
          </div>
        </a>';
    }
    $h.='</div>';
    return $h;
}

$hp = '<!DOCTYPE html>
<html lang="no">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#191b1f">
<title>Casino Uten Norsk Lisens — Beste Utenlandske Casinoer | SpinSlots VIP</title>
<meta name="description" content="Casino uten norsk lisens for norske spillere. Beste bonuser, Vipps og BankID, raske uttak. Ekspertguide til utenlandske casinoer i Norge.">
<link rel="canonical" href="https://spinslots-vip.com/">
<link rel="icon" type="image/png" href="/favicon.png">
<style>'.$CSS.'</style>
</head>
<body>
'.$NAV.'
<section class="hero">
  <div class="hero-tag">🇳🇴 For Norske Spillere</div>
  <h1 class="display">Casino Uten<br>Norsk Lisens</h1>
  <p class="hero-sub">'.$heroDesc.'</p>
  <div class="hero-btns">
    <a href="/casino/" class="btn-teal">Se Beste Casinoer →</a>
    <a href="/uten-lisens/casino-uten-norsk-lisens/" class="btn-ghost-white">Les Vår Guide</a>
  </div>
</section>

<section class="section-white">
  <div style="max-width:1200px;margin:0 auto">
    <div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:40px;padding-bottom:20px;border-bottom:1px solid var(--hairline)">
      <h2 class="heading">Beste Casinoer <span style="color:var(--teal)">2024</span></h2>
      <a href="/casino/" class="btn-ghost">Se alle →</a>
    </div>
    '.casinoListHP($CASINOER,$AFF[0]).'
  </div>
</section>

<div class="cta-band">
  <h2 class="heading-sm" style="color:var(--paper-white)">Eksklusivt Tilbud</h2>
  <p>Sponset innhold · Kun 18+ · Spill ansvarlig</p>
  <div class="cta-btns">
    <a href="'.$AFF[0].'" target="_blank" rel="nofollow noopener sponsored" class="btn-teal">Hent Bonus Nå →</a>
    <span class="btn-ghost-white">Sponset lenke</span>
  </div>
  <div class="cta-disc">Gambling kan være vanedannende — hjelp tilgjengelig på hjelpelinjen.no</div>
</div>

<section class="section-mist">
  <div style="max-width:1200px;margin:0 auto">
    <h2 class="heading" style="margin-bottom:8px">Populære <span style="color:var(--teal)">Kategorier</span></h2>
    <p style="color:var(--fog-gray);margin-bottom:48px">Alt du trenger å vite om norske casinoer</p>
    <div class="feature-grid">
      <div class="fcard fcard-mint">
        <span class="fcard-ico">🔓</span>
        <h3>Uten Norsk Lisens</h3>
        <p>Spill på utenlandske casinoer uten Lotteritilsynets begrensninger. Bedre bonuser, ingen innskuddsgrenser.</p>
        <a href="/uten-lisens/">Les mer →</a>
      </div>
      <div class="fcard fcard-peach">
        <span class="fcard-ico">📄</span>
        <h3>Uten Verifikasjon</h3>
        <p>Casinoer uten KYC-krav, uten dokumenter, uten ID. Kom i gang på sekunder.</p>
        <a href="/uten-verifikasjon/">Les mer →</a>
      </div>
      <div class="fcard fcard-lav">
        <span class="fcard-ico">🎁</span>
        <h3>Beste Bonuser</h3>
        <p>Gratis bonus uten innskudd, free spins, cashback og velkomstbonus uten harde betingelser.</p>
        <a href="/bonus/">Les mer →</a>
      </div>
      <div class="fcard">
        <span class="fcard-ico">📱</span>
        <h3>Vipps Casino</h3>
        <p>Spill med Norges mest populære betalingsapp. Enkelt, trygt og raskt.</p>
        <a href="/betalinger/vipps-casino/">Les mer →</a>
      </div>
      <div class="fcard">
        <span class="fcard-ico">₿</span>
        <h3>Kryptocasino</h3>
        <p>Anonym, rask og uten grenser. Bitcoin, ETH og USDT for norske spillere.</p>
        <a href="/betalinger/crypto-casino/">Les mer →</a>
      </div>
      <div class="fcard">
        <span class="fcard-ico">⚡</span>
        <h3>Raske Uttak</h3>
        <p>Få gevinsten din innen 24 timer. Best casinoer med lynraske uttak.</p>
        <a href="/betalinger/raske-uttak-casino/">Les mer →</a>
      </div>
    </div>
  </div>
</section>

<section class="section-white">
  <div style="max-width:1200px;margin:0 auto">
    <h2 class="heading" style="margin-bottom:40px">Betalingsmetoder <span style="color:var(--teal)">Norge</span></h2>
    <div class="feature-grid">
      <a href="/betalinger/vipps-casino/" class="fcard" style="text-decoration:none;color:inherit">
        <span class="fcard-ico">💚</span><h3>Vipps</h3><p>Norges #1 betalingsapp</p>
      </a>
      <a href="/betalinger/bankid-casino/" class="fcard" style="text-decoration:none;color:inherit">
        <span class="fcard-ico">🔑</span><h3>BankID</h3><p>Trygg norsk innlogging</p>
      </a>
      <a href="/betalinger/trustly-casino/" class="fcard" style="text-decoration:none;color:inherit">
        <span class="fcard-ico">🏦</span><h3>Trustly</h3><p>Direkte bankbetaling</p>
      </a>
      <a href="/betalinger/bitcoin-casino/" class="fcard" style="text-decoration:none;color:inherit">
        <span class="fcard-ico">₿</span><h3>Bitcoin</h3><p>Anonym krypto</p>
      </a>
      <a href="/betalinger/visa-mastercard-casino/" class="fcard" style="text-decoration:none;color:inherit">
        <span class="fcard-ico">💳</span><h3>Visa/MC</h3><p>Internasjonal kortbetaling</p>
      </a>
      <a href="/betalinger/no-innskuddsgrense-casino/" class="fcard fcard-mint" style="text-decoration:none;color:inherit">
        <span class="fcard-ico">∞</span><h3>Uten Grenser</h3><p>Ingen NOK 2000 tak</p>
      </a>
    </div>
  </div>
</section>
'.$FOOTER.$BNAV.'
<script>document.querySelectorAll(".fq").forEach(q=>q.addEventListener("click",()=>q.closest(".faq-item").classList.toggle("open")));</script>
</body>
</html>';

file_put_contents($BASE.'/index.html',$hp);
$allPages[]='';
echo "  ✅ Homepage\n";

// LISTINGS
$listDefs = [
    'uten-lisens'=>['Casino Uten Norsk Lisens',$UTEN_PAGES,'h1','slug',fn($p)=>$p['dir']==='uten-lisens'],
    'uten-verifikasjon'=>['Casino Uten Verifikasjon',$UTEN_PAGES,'h1','slug',fn($p)=>$p['dir']==='uten-verifikasjon'],
    'betalinger'=>['Betalingsmetoder Casino Norge',$BETALINGER,'h1','slug',fn($p)=>true],
    'bonus'=>['Casino Bonus Norge',$BONUS_NO,'h1','slug',fn($p)=>true],
    'casino'=>['Alle Casino Anmeldelser',$CASINOER,'name','slug',fn($p)=>true,'casino-anmeldelse-'],
    'guide'=>['Casino Guider Norge',$GUIDE_NO,'h1','slug',fn($p)=>true],
];

foreach ($listDefs as $path=>[$title,$pages,$hkey,$skey,$filter,$pfx='']) {
    $filteredPages = array_filter($pages,$filter);
    $html='<!DOCTYPE html><html lang="no"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>'.$title.' | SpinSlots VIP</title><link rel="icon" type="image/png" href="/favicon.png"><style>'.$CSS.'
.listing-hero{background:var(--vault-ink);padding:48px 32px 40px}
.listing-hero h1{font-family:"Playfair Display",serif;font-size:clamp(28px,4vw,46px);font-weight:600;color:var(--paper-white);margin-bottom:8px}
.listing-hero p{color:rgba(255,255,255,.5);font-size:16px}
.listing-grid{max-width:1200px;margin:0 auto;padding:48px 32px;display:flex;flex-direction:column;gap:1px;background:var(--hairline)}
.lit{background:var(--paper-white);padding:20px 24px;display:flex;align-items:center;gap:16px;text-decoration:none;color:var(--vault-ink);transition:background .15s}
.lit:hover{background:var(--mist-white)}
.lit-h{flex:1;font-family:"Playfair Display",serif;font-size:16px;font-weight:600}
.lit-arr{color:var(--teal);font-size:20px;font-family:"Playfair Display",serif}
</style></head><body>'.$NAV.'
<div class="listing-hero">
  <h1>'.$title.'</h1>
  <p>'.count($filteredPages).' ressurser for norske spillere</p>
</div>
<div class="listing-grid">';
    foreach ($filteredPages as $p) {
        $slug=$pfx.$p[$skey];
        $title_item=$hkey==='name'?$p['name'].' — '.$p['bonus']:$p[$hkey];
        $html.='<a href="/'.$path.'/'.$slug.'/" class="lit"><div class="lit-h">'.htmlspecialchars($title_item).'</div><div class="lit-arr">→</div></a>';
    }
    $html.='</div>'.$FOOTER.$BNAV.'</body></html>';
    if(!is_dir($BASE.'/'.$path)) mkdir($BASE.'/'.$path,0755,true);
    file_put_contents($BASE.'/'.$path.'/index.html',$html);
    $allPages[]=$path.'/';
    echo "  ✅ /".$path."/\n";
}

// FAVICON - Letter style
$fav=imagecreatetruecolor(64,64);
$bg=imagecolorallocate($fav,25,27,31); // vault-ink
$teal=imagecolorallocate($fav,24,111,100); // teal
imagefilledrectangle($fav,0,0,63,63,$bg);
imagefilledrectangle($fav,4,4,59,59,$teal);
$white=imagecolorallocate($fav,255,255,255);
imagestring($fav,5,14,22,'SV',$white);
imagepng($fav,$BASE.'/favicon.png');
imagedestroy($fav);
echo "  ✅ Favicon\n";

file_put_contents($BASE.'/robots.txt',"User-agent: *\nAllow: /\n\nSitemap: https://spinslots-vip.com/sitemap.xml\n");

// SITEMAP
$date=date('Y-m-d');
$sm='<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
foreach($allPages as $p){
    $prio=($p==='')?'1.0':(substr_count($p,'/')==1?'0.9':'0.7');
    $sm.='<url><loc>https://spinslots-vip.com/'.$p.'</loc><lastmod>'.$date.'</lastmod><changefreq>weekly</changefreq><priority>'.$prio.'</priority></url>'."\n";
}
$sm.='</urlset>';
file_put_contents($BASE.'/sitemap.xml',$sm);
$total=substr_count($sm,'<url>');

echo "\n=== DONE ===\n";
echo "✅ ".$pc." sider generert\n";
echo "✅ Sitemap: ".$total." URLs\n";
echo "✅ Letter design system — gallery/luxury stil\n";
echo "✅ PBN-lenker til alle våre nettsteder\n";
echo "✅ nofollow affiliate-lenker med sub1\n";
echo "⚠️  rm gen_no.php\n";
