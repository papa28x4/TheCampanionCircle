<!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>The Companion Circle | Elderly Companionship in Coventry</title>
<meta name="description" content="Friendly companionship, home visits, telephone befriending and social activities for older people across Coventry. Bringing friendship, care and connection.">
<link rel="canonical" href="https://www.thecompanioncircle.org.uk/">
<meta name="theme-color" content="#16324F">

<!-- Open Graph / social -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="The Companion Circle">
<meta property="og:locale" content="en_GB">
<meta property="og:title" content="The Companion Circle | Elderly Companionship in Coventry">
<meta property="og:description" content="Friendly companionship, home visits, telephone befriending and social activities for older people across Coventry.">
<meta property="og:url" content="https://www.thecompanioncircle.org.uk/">
<meta property="og:image" content="https://www.thecompanioncircle.org.uk/assets/og-image.jpg">
<meta property="og:image:alt" content="Two people sharing a cup of tea and a conversation">
<meta name="twitter:card" content="summary_large_image">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Leaflet — interactive map on the Contact page -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

<style>
/* ============================================================
   THE COMPANION CIRCLE — DESIGN SYSTEM
   ============================================================ */
:root{
  --navy:#16324F;
  --navy-deep:#0E2338;
  --sage:#4A6B52;
  --sage-soft:#DCE7D8;
  --sage-mid:#A8C0A0;
  --cream:#FBF7EF;
  --cream-2:#F3EDE0;
  --gold:#6E5520;
  --gold-bright:#C9A227;
  --ink:#26262A;
  --muted:#4A4A52;
  --line:#E4DAC6;
  --white:#fff;
  --radius:18px;
  --radius-sm:12px;
  --shadow:0 10px 30px rgba(22,50,79,.09);
  --shadow-lg:0 18px 46px rgba(22,50,79,.14);
  --maxw:1180px;
  --whatsapp:#25D366;
  --whatsapp-dark:#128C7E;
}

*,*::before,*::after{box-sizing:border-box}

html{scroll-behavior:smooth}

@media (prefers-reduced-motion: reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{
    animation-duration:.001ms !important;
    animation-iteration-count:1 !important;
    transition-duration:.001ms !important;
    scroll-behavior:auto !important;
  }
}

body{
  margin:0;
  font-family:"Source Sans 3",system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
  font-size:1.125rem;           /* 18px base — accessibility requirement */
  line-height:1.7;
  color:var(--ink);
  background:var(--cream);
  -webkit-font-smoothing:antialiased;
}

h1,h2,h3,h4{
  font-family:"Lora",Georgia,"Times New Roman",serif;
  color:var(--navy);
  line-height:1.22;
  margin:0 0 .55em;
  font-weight:600;
  letter-spacing:-.01em;
}
h1{font-size:clamp(2rem,1.4rem + 2.6vw,3.1rem)}
h2{font-size:clamp(1.6rem,1.2rem + 1.5vw,2.25rem)}
h3{font-size:clamp(1.2rem,1.1rem + .4vw,1.4rem)}
h4{font-size:1.1rem}

p{margin:0 0 1.1em;max-width:70ch}
ul,ol{margin:0 0 1.2em;padding-left:1.4em}
li:last-child{margin-bottom:0}


a{color:var(--navy);text-decoration-thickness:2px;text-underline-offset:3px}
a:hover{color:var(--sage)}
a:focus-visible,
button:focus-visible,
input:focus-visible,
select:focus-visible,
textarea:focus-visible,
summary:focus-visible{
  outline:3px solid var(--gold-bright);
  outline-offset:3px;
  border-radius:8px;
  box-shadow:0 0 0 6px rgba(255,255,255,.55);
}

img,svg{max-width:100%}
img{height:auto;display:block}

.sr-only{
  position:absolute;width:1px;height:1px;padding:0;margin:-1px;
  overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0;
}

.skip-link{
  position:absolute;left:16px;top:-100px;z-index:200;
  background:var(--navy);color:#fff;padding:14px 22px;border-radius:0 0 12px 12px;
  font-weight:700;text-decoration:none;transition:top .15s ease;
}
.skip-link:focus{top:0;color:#fff}

.wrap{max-width:var(--maxw);margin-inline:auto;padding:0 24px}
.section{padding:76px 0}
.section-sm{padding:52px 0}
.band-white{background:var(--white)}
.band-cream2{background:var(--cream-2)}
.band-sage{background:var(--sage-soft)}
.band-navy{background:var(--navy);color:var(--cream)}
.band-navy h2,.band-navy h3,.band-navy h4{color:#fff}
.band-navy p,.band-navy li{color:#EDE6D8}
.band-navy a{color:#fff}

.eyebrow{
  text-transform:uppercase;letter-spacing:.13em;font-size:.82rem;
  font-weight:700;color:var(--gold);margin:0 0 .6rem;
}
.lead{font-size:1.15rem;color:var(--muted);max-width:64ch}
.section-head{max-width:72ch;margin-bottom:40px}

/* ---------- Buttons ---------- */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:.6rem;
  min-height:54px;padding:14px 28px;border-radius:999px;
  font-family:inherit;font-size:1.0625rem;font-weight:700;line-height:1.2;
  text-decoration:none;border:2px solid transparent;cursor:pointer;
  transition:background-color .16s ease,color .16s ease,border-color .16s ease,transform .16s ease;
}
.btn:hover{transform:translateY(-1px)}
.btn-primary{background:var(--navy);color:#fff}
.btn-primary:hover{background:var(--navy-deep);color:#fff}
.btn-secondary{background:var(--sage);color:#fff}
.btn-secondary:hover{background:#3D5A44;color:#fff}
.btn-outline{background:transparent;color:var(--navy);border-color:var(--navy)}
.btn-outline:hover{background:var(--navy);color:#fff}
.btn-ghost-light{background:transparent;color:#fff;border-color:rgba(255,255,255,.7)}
.btn-ghost-light:hover{background:#fff;color:var(--navy)}
.btn-sm{min-height:46px;padding:10px 20px;font-size:1rem}
.btn-row{display:flex;flex-wrap:wrap;gap:16px;margin-top:8px}

/* WhatsApp button style */
.btn-whatsapp{
  background:var(--whatsapp);
  color:#fff;
  border-color:var(--whatsapp);
}
.btn-whatsapp:hover{
  background:var(--whatsapp-dark);
  border-color:var(--whatsapp-dark);
  color:#fff;
}
.btn-whatsapp svg{
  width:22px;
  height:22px;
  flex:none;
}

/* ---------- Cards & grids ---------- */
.card{
  background:var(--white);border-radius:var(--radius);padding:30px;
  box-shadow:var(--shadow);border:1px solid var(--line);
}
.auto-grid{display:grid;gap:24px;grid-template-columns:repeat(auto-fit,minmax(275px,1fr))}
.auto-grid-sm{display:grid;gap:20px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}
.split{display:grid;gap:52px;grid-template-columns:1fr 1fr;align-items:center}
.split-wide{grid-template-columns:1.1fr .9fr}
@media (max-width:900px){
  .split{grid-template-columns:1fr;gap:36px}
  .section{padding:56px 0}
}

.card h3{margin-bottom:.35em}
.card p:last-child{margin-bottom:0}
.card .icon{
  width:56px;height:56px;border-radius:16px;background:var(--sage-soft);
  display:grid;place-items:center;color:var(--navy);margin-bottom:18px;
}
.card .icon svg{width:28px;height:28px}
.card-link{display:inline-flex;align-items:center;gap:.45rem;font-weight:700;text-decoration:none;margin-top:16px;min-height:44px}
.card-link:hover{text-decoration:underline}

/* ---------- Header ---------- */
.site-header{
  position:sticky;top:0;z-index:100;
  background:rgba(251,247,239,.97);
  backdrop-filter:blur(8px);
  border-bottom:1px solid var(--line);
}
.header-inner{display:flex;align-items:center;gap:18px;padding:12px 0;min-height:78px}
.brand{
  display:flex;align-items:center;gap:12px;text-decoration:none;color:var(--navy);
  font-family:"Lora",Georgia,serif;font-weight:700;font-size:1.16rem;line-height:1.12;
  flex:none;
}
.brand:hover{color:var(--navy)}
.brand svg{flex:none}
.brand small{
  display:block;font-family:"Source Sans 3",sans-serif;font-size:.76rem;
  font-weight:700;color:var(--sage);letter-spacing:.04em;text-transform:uppercase;margin-top:2px;
}
.main-nav{margin-left:auto}
.main-nav ul{display:flex;align-items:center;gap:2px;list-style:none;margin:0;padding:0}
.main-nav a{
  display:block;padding:11px 13px;border-radius:11px;text-decoration:none;
  font-weight:600;font-size:1rem;color:var(--navy);white-space:nowrap;
}
.main-nav a:hover{background:var(--sage-soft);color:var(--navy)}
.main-nav a[aria-current="page"]{background:var(--navy);color:#fff}
.header-actions{display:flex;align-items:center;gap:14px;flex:none}
.phone-link{
  display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:1.05rem;
  color:var(--navy);text-decoration:none;white-space:nowrap;min-height:44px;
}
.phone-link svg{width:20px;height:20px;color:var(--sage)}
.phone-link:hover{text-decoration:underline}
.nav-toggle{
  display:none;align-items:center;gap:8px;background:var(--white);border:2px solid var(--navy);
  color:var(--navy);border-radius:12px;padding:10px 14px;font:inherit;font-weight:700;
  cursor:pointer;min-height:48px;
}
@media (max-width:1160px){
  .header-actions .btn{display:none}
}
@media (max-width:1080px){
  .nav-toggle{display:inline-flex;margin-left:auto;order:3}
  .header-actions{order:4}
  .main-nav{
    position:absolute;top:100%;left:0;right:0;margin:0;
    background:var(--cream);border-bottom:1px solid var(--line);
    box-shadow:var(--shadow-lg);padding:14px 24px 22px;display:none;
  }
  .site-header.nav-open .main-nav{display:block}
  .main-nav ul{flex-direction:column;align-items:stretch;gap:4px}
  .main-nav a{padding:15px 14px;font-size:1.0625rem}
  .header-inner{flex-wrap:wrap}
}
@media (max-width:560px){
  .phone-link span.label{display:none}
  .brand{font-size:1rem}
}

/* ---------- Pages (router) ---------- */
.page{display:none}
.page.is-active{display:block}
#main:focus{outline:none}

/* ---------- Hero ---------- */
.hero{background:linear-gradient(180deg,var(--cream) 0%,var(--cream-2) 100%);padding:52px 0 64px;overflow:hidden}
.hero-grid{display:grid;grid-template-columns:1.02fr .98fr;gap:56px;align-items:center}
@media (max-width:960px){.hero-grid{grid-template-columns:1fr;gap:36px}}
.hero h1{margin-bottom:.45em}
.hero .lead{font-size:1.2rem;margin-bottom:1.6em}
.hero-art{width:100%;height:auto;border-radius:26px;box-shadow:var(--shadow-lg);display:block}
.hero-trust{
  display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:26px;
  font-size:.98rem;color:var(--muted);font-weight:600;
}
.hero-trust span{display:inline-flex;align-items:center;gap:8px}
.hero-trust svg{width:20px;height:20px;color:var(--sage);flex:none}

/* ---------- Photo placeholders ---------- */
.ph{
  margin:0;border-radius:var(--radius);
  background:linear-gradient(135deg,var(--sage-soft) 0%,#EFE4D2 100%);
  border:2px dashed #C9BFA8;
  min-height:260px;padding:28px;display:grid;place-content:center;gap:14px;text-align:center;
}
.ph svg{width:44px;height:44px;color:var(--sage);margin-inline:auto}
.ph figcaption{font-size:.95rem;color:var(--muted);max-width:36ch;margin:0 auto;line-height:1.55}
.ph strong{display:block;color:var(--navy);font-size:.98rem;margin-bottom:4px}

/* ---------- Steps ---------- */
.steps{counter-reset:step;display:grid;gap:22px;grid-template-columns:repeat(auto-fit,minmax(235px,1fr));list-style:none;padding:0;margin:0}
.steps li{
  counter-increment:step;background:var(--white);border:1px solid var(--line);
  border-radius:var(--radius);padding:28px 26px 26px;box-shadow:var(--shadow);position:relative;margin:0;
}
.steps li::before{
  content:counter(step);display:grid;place-items:center;
  width:46px;height:46px;border-radius:50%;background:var(--navy);color:#fff;
  font-family:"Lora",serif;font-size:1.25rem;font-weight:700;margin-bottom:16px;
}
.steps h3{font-size:1.16rem;margin-bottom:.4em}
.steps p{font-size:1rem;margin:0;color:var(--muted)}

/* ---------- Feature list ---------- */
.feature-list{list-style:none;padding:0;margin:0;display:grid;gap:20px}
.feature-list li{display:flex;gap:16px;align-items:flex-start;margin:0}
.feature-list .tick{
  flex:none;width:32px;height:32px;border-radius:50%;background:var(--sage);
  color:#fff;display:grid;place-items:center;margin-top:2px;
}
.feature-list .tick svg{width:17px;height:17px}
.feature-list strong{display:block;color:var(--navy);font-size:1.05rem}
.feature-list p{margin:.15em 0 0;font-size:1rem;color:var(--muted)}

/* ---------- Testimonials ---------- */
.quote{position:relative}
.quote blockquote{margin:0 0 16px;font-size:1.08rem;font-style:italic;color:var(--ink)}
.quote cite{font-style:normal;font-weight:700;color:var(--navy);font-size:.98rem;display:block}
.badge-sample{
  display:inline-block;background:#F6E7C8;color:#5C4712;border:1px solid #D9C08A;
  font-size:.78rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;
  padding:4px 10px;border-radius:999px;margin-bottom:14px;
}

/* ---------- Activity cards ---------- */
.event{display:grid;gap:14px}
.event .event-meta{display:grid;gap:8px;font-size:.98rem;color:var(--muted);margin:0}
.event .event-meta div{display:flex;gap:10px;align-items:flex-start}
.event .event-meta svg{width:19px;height:19px;flex:none;color:var(--sage);margin-top:3px}
.event .event-meta dt{font-weight:700;color:var(--navy);min-width:96px}
.event .event-meta dd{margin:0}

/* ---------- Forms ---------- */
.form-wrap{max-width:760px}
.form-grid{display:grid;gap:22px;grid-template-columns:1fr 1fr}
.form-grid .full{grid-column:1/-1}
@media (max-width:700px){.form-grid{grid-template-columns:1fr}}
.field{display:flex;flex-direction:column;gap:8px}
.field > label,.field > legend{
  font-weight:700;color:var(--navy);font-size:1rem;padding:0;
}
.req{font-weight:600;color:var(--muted);font-size:.9rem}
.hint{font-size:.92rem;color:var(--muted);margin:0}
input[type=text],input[type=email],input[type=tel],input[type=date],input[type=time],select,textarea{
  font:inherit;font-size:1.0625rem;color:var(--ink);
  background:var(--white);border:2px solid #B9AF9B;border-radius:var(--radius-sm);
  padding:13px 15px;min-height:54px;width:100%;
}
textarea{min-height:130px;resize:vertical;line-height:1.6}
select{appearance:none;background-image:url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%2316324F' stroke-width='2.5' stroke-linecap='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 14px center;padding-right:46px}
input[aria-invalid="true"],select[aria-invalid="true"],textarea[aria-invalid="true"]{
  border-color:#A32020;background:#FFF6F5;
}
.error{color:#8E1B1B;font-size:.95rem;font-weight:700;margin:0;display:flex;gap:8px;align-items:flex-start}
.error::before{content:"!";display:grid;place-items:center;flex:none;width:20px;height:20px;
  background:#8E1B1B;color:#fff;border-radius:50%;font-size:.8rem;line-height:1;margin-top:2px}
fieldset{border:0;padding:0;margin:0}
.radio-group{display:grid;gap:12px}
.radio-group label{
  display:flex;gap:12px;align-items:center;font-weight:600;color:var(--ink);
  background:var(--white);border:2px solid #B9AF9B;border-radius:var(--radius-sm);
  padding:14px 16px;min-height:56px;cursor:pointer;
}
.radio-group label:hover{border-color:var(--sage)}
.radio-group input{width:22px;height:22px;accent-color:var(--sage);flex:none;margin:0}
.checkbox-field{display:flex;gap:14px;align-items:flex-start}
.checkbox-field input{width:26px;height:26px;accent-color:var(--sage);flex:none;margin-top:2px}
.checkbox-field label{font-size:1rem;font-weight:500;color:var(--ink)}
.hp{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}
.form-status{
  background:#FBE9E7;border-left:6px solid #8E1B1B;padding:16px 20px;border-radius:10px;
  color:#6E1414;font-weight:600;margin:0 0 22px;
}
.form-success{
  background:#EAF2E6;border:2px solid var(--sage);border-radius:var(--radius);
  padding:32px;box-shadow:var(--shadow);
}
.form-success h3{color:var(--sage);margin-top:0}
.form-success:focus{outline:none}

/* ---------- Details / accordions ---------- */
details.acc{
  background:var(--white);border:1px solid var(--line);border-radius:var(--radius-sm);
  padding:0;margin-bottom:14px;box-shadow:0 4px 14px rgba(22,50,79,.05);
}
details.acc summary{
  cursor:pointer;padding:20px 56px 20px 22px;font-weight:700;color:var(--navy);
  font-size:1.06rem;position:relative;list-style:none;min-height:60px;display:flex;align-items:center;
}
details.acc summary::-webkit-details-marker{display:none}
details.acc summary::after{
  content:"";position:absolute;right:22px;top:50%;width:12px;height:12px;
  border-right:3px solid var(--sage);border-bottom:3px solid var(--sage);
  transform:translateY(-70%) rotate(45deg);transition:transform .18s ease;
}
details.acc[open] summary::after{transform:translateY(-30%) rotate(-135deg)}
details.acc .acc-body{padding:0 22px 24px;border-top:1px solid var(--line);padding-top:20px}
details.acc .acc-body p:last-child{margin-bottom:0}
details.acc .acc-body ul{margin-bottom:0}

/* ---------- Policy prose ---------- */
.prose{max-width:78ch}
.prose h2{margin-top:1.8em}
.prose h2:first-child{margin-top:0}
.prose h3{margin-top:1.5em}
.prose ul li{margin-bottom:.55em}
.notice{
  background:#F6E7C8;border-left:6px solid var(--gold-bright);
  padding:18px 22px;border-radius:10px;margin:0 0 32px;font-size:.98rem;color:#4A3A10;
}
.notice p{margin:0}
.notice strong{color:#3A2D0B}

/* ---------- Footer ---------- */
.site-footer{background:var(--navy-deep);color:#D9D2C4;padding:66px 0 30px;margin-top:0}
.site-footer a{color:#EFE6D4;text-decoration:none}
.site-footer a:hover{color:#fff;text-decoration:underline}
.footer-grid{display:grid;gap:40px;grid-template-columns:1.4fr 1fr 1fr 1fr}
@media (max-width:900px){.footer-grid{grid-template-columns:1fr 1fr}}
@media (max-width:560px){.footer-grid{grid-template-columns:1fr}}
.site-footer h3{color:#fff;font-size:1rem;letter-spacing:.06em;text-transform:uppercase;margin:0 0 16px;font-family:"Source Sans 3",sans-serif;font-weight:700}
.site-footer ul{list-style:none;padding:0;margin:0}
.site-footer li{margin-bottom:11px;font-size:1rem}
.footer-brand{display:flex;align-items:center;gap:12px;margin-bottom:18px;font-family:"Lora",serif;font-weight:700;font-size:1.15rem;color:#fff}
.footer-contact p{margin:0 0 10px;font-size:1rem}
.footer-contact a{font-weight:700}
.footer-bottom{
  border-top:1px solid rgba(255,255,255,.16);margin-top:44px;padding-top:24px;
  display:flex;flex-wrap:wrap;gap:14px 30px;justify-content:space-between;
  font-size:.9rem;color:#B8B0A1;
}
.footer-bottom p{margin:0;max-width:none}

/* ---------- Admin demo ---------- */
.admin-demo{background:#FFFDF7;border:2px dashed #C9BFA8;border-radius:var(--radius);padding:26px;margin-top:34px}
.admin-demo h3{margin-top:0}
.admin-list{list-style:none;padding:0;margin:22px 0 0}
.admin-list li{
  display:flex;gap:14px;justify-content:space-between;align-items:center;
  background:var(--white);border:1px solid var(--line);border-radius:10px;
  padding:14px 16px;margin-bottom:10px;font-size:1rem;
}
.admin-list strong{color:var(--navy);display:block}
.admin-list button{
  background:#8E1B1B;color:#fff;border:0;border-radius:8px;padding:9px 14px;
  font:inherit;font-size:.92rem;font-weight:700;cursor:pointer;min-height:44px;flex:none;
}
.admin-list button:hover{background:#6E1414}

/* ---------- Misc ---------- */
.pill-list{list-style:none;padding:0;margin:0;display:flex;flex-wrap:wrap;gap:10px}
.pill-list li{
  background:var(--white);border:1px solid var(--line);border-radius:999px;
  padding:8px 16px;font-size:.95rem;font-weight:600;color:var(--navy);margin:0;
}
.divider{height:1px;background:var(--line);border:0;margin:44px 0}
.area-card{background:var(--white);border:1px solid var(--line);border-radius:var(--radius);padding:30px;box-shadow:var(--shadow)}
.area-card h2{font-size:1.45rem;margin-bottom:.3em}
.area-card .postcode{
  display:inline-block;background:var(--sage-soft);color:var(--sage);
  font-size:.85rem;font-weight:700;letter-spacing:.05em;padding:3px 10px;border-radius:6px;margin-bottom:14px;
}

/* ---------- Floating WhatsApp button ---------- */
.whatsapp-float{
  position:fixed;
  right:24px;
  bottom:24px;
  z-index:150;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  width:64px;
  height:64px;
  border-radius:50%;
  background:var(--whatsapp);
  color:#fff;
  box-shadow:0 8px 24px rgba(0,0,0,.22);
  text-decoration:none;
  transition:background-color .15s ease, transform .15s ease, box-shadow .15s ease;
}
.whatsapp-float:hover{
  background:var(--whatsapp-dark);
  color:#fff;
  transform:translateY(-2px);
  box-shadow:0 12px 30px rgba(0,0,0,.28);
}
.whatsapp-float:focus-visible{
  outline:3px solid var(--gold-bright);
  outline-offset:4px;
  box-shadow:0 0 0 8px rgba(255,255,255,.6);
}
.whatsapp-float svg{
  width:32px;
  height:32px;
  display:block;
}
.whatsapp-float .tooltip{
  position:absolute;
  right:100%;
  margin-right:14px;
  background:var(--navy);
  color:#fff;
  font-family:"Source Sans 3",sans-serif;
  font-size:.95rem;
  font-weight:600;
  padding:10px 16px;
  border-radius:10px;
  white-space:nowrap;
  opacity:0;
  pointer-events:none;
  transform:translateX(6px);
  transition:opacity .15s ease, transform .15s ease;
  box-shadow:var(--shadow);
}
.whatsapp-float:hover .tooltip,
.whatsapp-float:focus-visible .tooltip{
  opacity:1;
  transform:translateX(0);
}
@media (max-width:600px){
  .whatsapp-float{
    right:16px;
    bottom:16px;
    width:58px;
    height:58px;
  }
  .whatsapp-float svg{width:28px;height:28px}
  .whatsapp-float .tooltip{display:none}
}
@media (prefers-reduced-motion: reduce){
  .whatsapp-float,
  .whatsapp-float .tooltip{
    transition:none;
  }
  .whatsapp-float:hover{
    transform:none;
  }
}

/* ============================================================
   INTERACTIVE MAP — CONTACT PAGE
   ============================================================ */
.map-block{margin-top:34px}
.map-block h2{margin-top:0}
.map-shell{
  position:relative;
  border-radius:var(--radius);
  overflow:hidden;
  border:1px solid #CFC4AE;
  box-shadow:var(--shadow);
  background:#E7EDE3;
}
.coventry-map{
  width:100%;
  height:clamp(320px,46vw,420px);
  background:#E7EDE3;
}
.coventry-map:focus-visible{
  outline:3px solid var(--gold-bright);
  outline-offset:-3px;
  border-radius:0;
  box-shadow:none;
}
.map-fallback{
  margin:0;
  padding:26px 24px;
  font-size:1rem;
  color:var(--muted);
  max-width:none;
}
.map-caption{
  margin:14px 0 0;
  font-size:1rem;
  font-weight:700;
  color:var(--navy);
  max-width:none;
}
.map-hint{
  margin:8px 0 0;
  font-size:.95rem;
  color:var(--muted);
  max-width:none;
}
.map-block .btn-row{margin-top:18px}

/* Custom map marker */
.tcc-marker{background:none;border:0}
.tcc-marker-pin{
  width:46px;height:46px;
  border-radius:50%;
  background:var(--navy);
  border:3px solid #fff;
  box-shadow:0 6px 18px rgba(22,50,79,.38);
  display:grid;place-items:center;
  color:#F7EFD9;
}
.tcc-marker-pin svg{width:22px;height:22px;display:block}
.tcc-marker-tip{
  width:0;height:0;
  margin:-3px auto 0;
  border-left:9px solid transparent;
  border-right:9px solid transparent;
  border-top:13px solid var(--navy);
  filter:drop-shadow(0 3px 2px rgba(0,0,0,.16));
}

/* Leaflet theming */
.leaflet-container{
  font-family:"Source Sans 3",system-ui,sans-serif;
  font-size:1rem;
  line-height:1.55;
}
.leaflet-popup-content{font-size:1rem;line-height:1.55;margin:14px 18px}
.leaflet-popup-content strong{color:var(--navy);display:block;margin-bottom:4px;font-size:1.05rem}
.leaflet-popup-content a{font-weight:700}
.leaflet-tooltip.tcc-label{
  background:var(--navy);
  color:#fff;
  border:0;
  border-radius:10px;
  font-family:"Source Sans 3",system-ui,sans-serif;
  font-weight:700;
  font-size:.95rem;
  line-height:1.35;
  padding:8px 12px;
  box-shadow:var(--shadow);
  white-space:normal;
  max-width:210px;
  text-align:center;
}
.leaflet-tooltip.tcc-label::before{border-top-color:var(--navy)}
.leaflet-control-attribution{font-size:.78rem}

noscript .noscript-note{background:#F6E7C8;padding:16px 20px;border-radius:10px;margin:16px}
</style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://www.thecompanioncircle.org.uk/#organisation",
      "name": "The Companion Circle",
      "alternateName": "Coventry Companions",
      "url": "https://www.thecompanioncircle.org.uk/",
      "description": "A Coventry-based companionship organisation connecting older people with friendly companions, social activities and community support.",
      "areaServed": { "@type": "City", "name": "Coventry" },
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Coventry",
        "addressRegion": "West Midlands",
        "addressCountry": "GB"
      },
      "telephone": "+44-24-7600-0000",
      "email": "enquiries@thecompanioncircle.co.uk",
      "knowsLanguage": "en-GB"
    },
    {
      "@type": "WebSite",
      "@id": "https://www.thecompanioncircle.org.uk/#website",
      "url": "https://www.thecompanioncircle.org.uk/",
      "name": "The Companion Circle",
      "publisher": { "@id": "https://www.thecompanioncircle.org.uk/#organisation" },
      "inLanguage": "en-GB"
    },
    {
      "@type": "WebPage",
      "@id": "https://www.thecompanioncircle.org.uk/#webpage",
      "url": "https://www.thecompanioncircle.org.uk/",
      "name": "The Companion Circle | Elderly Companionship in Coventry",
      "isPartOf": { "@id": "https://www.thecompanioncircle.org.uk/#website" },
      "about": { "@id": "https://www.thecompanioncircle.org.uk/#organisation" },
      "description": "Friendly companionship, home visits, telephone befriending and social activities for older people across Coventry.",
      "inLanguage": "en-GB"
    }
  ]
}
</script>
</head>

<body>
<a class="skip-link" href="#main">Skip to main content</a>

<!-- ============================ HEADER ============================ -->
<header class="site-header" id="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="#/home" data-nav="home">
      <svg width="50" height="50" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
    <!-- navy disc -->
    <circle cx="32" cy="32" r="31" fill="#16324F"/>

    <!-- two interlocking rings -->
    <circle cx="25.6" cy="26" r="9.4" fill="none" stroke="#C9A227" stroke-width="2.3"/>
    <circle cx="38.4" cy="26" r="9.4" fill="none" stroke="#A8C0A0" stroke-width="2.3"/>

    <!-- heart lock at the crossing point -->
    <path d="M32 38
             C32 38 27 35 27 31.6
             C27 29.7 28.4 28.3 30.1 28.3
             C31.2 28.3 32 29 32 29
             C32 29 32.8 28.3 33.9 28.3
             C35.6 28.3 37 29.7 37 31.6
             C37 35 32 38 32 38 Z"
          fill="#FBF7EF" stroke="#16324F" stroke-width="0.9" stroke-linejoin="round"/>

    <!-- TTC signature -->
    <text x="32.9" y="51.5"
          text-anchor="middle"
          font-family="Lora, Georgia, 'Times New Roman', serif"
          font-size="9"
          font-weight="600"
          letter-spacing="1.6"
          fill="#FBF7EF">TTC</text>
  </svg>
      <span>
        The Companion Circle
        <small>Companionship in Coventry</small>
      </span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" id="nav-toggle">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
        <path d="M4 7h16M4 12h16M4 17h16"/>
      </svg>
      Menu
    </button>

    <nav class="main-nav" id="primary-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#/home" data-nav="home">Home</a></li>
        <li><a href="#/about" data-nav="about">About</a></li>
        <li><a href="#/services" data-nav="services">Services</a></li>
        <li><a href="#/activities" data-nav="activities">Activities</a></li>
        <!-- <li><a href="#/volunteer" data-nav="volunteer">Volunteers</a></li>
        <li><a href="#/coventry" data-nav="coventry">Community</a></li>
        <li><a href="#/blog" data-nav="blog">Blog</a></li> -->
        <li><a href="#/contact" data-nav="contact">Contact</a></li>
      </ul>
    </nav>

    <div class="header-actions">
      <a class="phone-link" href="tel:+442476000000">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M6.5 3h3l1.5 4.5-2 1.5a12 12 0 0 0 6 6l1.5-2L21 14.5v3a2.5 2.5 0 0 1-2.7 2.5A17.5 17.5 0 0 1 3.5 5.7 2.5 2.5 0 0 1 6.5 3z"/>
        </svg>
        <span class="label">024 7600 0000</span>
        <span class="sr-only">Call The Companion Circle</span>
      </a>
      <a class="btn btn-primary btn-sm" href="#/contact">Request Companionship</a>
    </div>
  </div>
</header>

<div id="route-announcer" class="sr-only" aria-live="polite"></div>

<main id="main" tabindex="-1">

<!-- ============================================================
     A. HOME
     ============================================================ -->
<section class="page" id="page-home" data-name="Home"
  data-title="The Companion Circle | Elderly Companionship in Coventry"
  data-desc="Friendly companionship, home visits, telephone befriending and social activities for older people across Coventry. Bringing friendship, care and connection."
  data-path="">

  <!-- HERO -->
  <div class="hero">
    <div class="wrap hero-grid">
      <div>
        <p class="eyebrow">Coventry &amp; surrounding areas</p>
        <h1>Friendship Makes Life Better. Let's Make It Happen in Coventry.</h1>
        <p class="lead">Helping older people enjoy meaningful companionship, friendly conversations and a stronger connection to their local community.</p>
        <div class="btn-row">
          <a class="btn btn-primary" href="#/contact">Find a Companion</a>
          <a class="btn btn-outline" href="#/families">Arrange Support for a Loved One</a>
        </div>
        <div class="hero-trust">
          <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            Companions checked and trained
          </span>
          <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-4.4-7-9a4 4 0 0 1 7-2.7A4 4 0 0 1 19 12c0 4.6-7 9-7 9z"/></svg>
            Friendship, not personal care
          </span>
          <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            Flexible visiting times
          </span>
        </div>
      </div>

      <div>
        <!-- Replace this illustration with an authentic photograph:
             alt text example: "Two older people sitting together at a table, smiling
             and talking over a cup of tea in a bright living room." -->
        <svg class="hero-art" viewBox="0 0 640 520" role="img" aria-labelledby="heroArtTitle heroArtDesc">
          <title id="heroArtTitle">Illustration of two people sharing a cup of tea and a conversation</title>
          <desc id="heroArtDesc">A warm, sunlit room with two people seated at a table with mugs of tea, a plant and a cat nearby.</desc>
          <rect width="640" height="520" rx="30" fill="#EFE4D2"/>
          <!-- window -->
          <rect x="382" y="52" width="198" height="152" rx="14" fill="#CFE0CB"/>
          <path d="M481 52v152M382 128h198" stroke="#FBF7EF" stroke-width="9"/>
          <circle cx="430" cy="90" r="17" fill="#E9C46A"/>
          <!-- plant -->
          <path d="M98 336c-16-48 4-88 34-102 10 34 4 76-16 102z" fill="#6E8F6E"/>
          <path d="M114 340c26-40 64-50 92-42-16 32-54 50-84 54z" fill="#7FA37F"/>
          <path d="M80 340h86l-11 80H90z" fill="#B98A5E"/>
          <!-- rug -->
          <ellipse cx="320" cy="472" rx="252" ry="38" fill="#E6D6B8"/>
          <!-- table -->
          <ellipse cx="330" cy="430" rx="204" ry="44" fill="#D8C09B"/>
          <ellipse cx="330" cy="420" rx="204" ry="44" fill="#EBD9BB"/>
          <!-- left figure -->
          <path d="M196 418c0-64 26-98 62-98s62 34 62 98z" fill="#4A6B52"/>
          <circle cx="258" cy="288" r="44" fill="#E8C4A2"/>
          <path d="M214 280c0-27 20-46 44-46s44 19 44 46c-14-11-28-15-44-15s-30 4-44 15z" fill="#D8D3CA"/>
          <path d="M214 280c1 15 5 23 10 27-11-2-15-13-10-27z" fill="#D8D3CA"/>
          <path d="M306 280c-1 15-5 23-10 27 11-2 15-13 10-27z" fill="#D8D3CA"/>
          <!-- right figure -->
          <path d="M338 418c0-60 24-94 58-94s58 34 58 94z" fill="#16324F"/>
          <circle cx="396" cy="290" r="42" fill="#8D5A3B"/>
          <path d="M354 284c0-25 19-43 42-43s42 18 42 43c-12-11-26-15-42-15s-30 4-42 15z" fill="#2E2A28"/>
          <!-- arms -->
          <path d="M212 358q38 26 74 34" stroke="#E8C4A2" stroke-width="21" fill="none" stroke-linecap="round"/>
          <path d="M440 354q-24 24-44 40" stroke="#8D5A3B" stroke-width="21" fill="none" stroke-linecap="round"/>
          <!-- mugs -->
          <rect x="284" y="384" width="46" height="36" rx="9" fill="#FBF7EF"/>
          <path d="M330 393h9a10 10 0 0 1 0 20h-9" fill="none" stroke="#FBF7EF" stroke-width="6"/>
          <rect x="362" y="390" width="42" height="30" rx="9" fill="#C9A227"/>
          <!-- steam -->
          <path d="M300 372c-6-8 6-12 0-20M318 372c-6-8 6-12 0-20M378 378c-5-7 5-10 0-17" stroke="#C4B79E" stroke-width="4" fill="none" stroke-linecap="round"/>
          <!-- cat -->
          <ellipse cx="516" cy="440" rx="36" ry="19" fill="#C08B5C"/>
          <circle cx="548" cy="424" r="15" fill="#C08B5C"/>
          <path d="M538 414l-3-12 11 6zM556 414l4-12-11 6z" fill="#C08B5C"/>
          <path d="M488 442c-14-6-20-20-16-30" stroke="#C08B5C" stroke-width="8" fill="none" stroke-linecap="round"/>
        </svg>
        <p class="sr-only">Photograph placeholder: replace with an authentic image of an older person enjoying a conversation with a companion.</p>
      </div>
    </div>
  </div>

  <!-- WELCOME -->
  <div class="section band-white">
    <div class="wrap split">
      <div>
        <p class="eyebrow">Welcome</p>
        <h2>A friendly face, a good conversation, and a reason to look forward to the week.</h2>
        <p>Loneliness among older people is common, and it is often quiet. A chat over a cup of tea, a walk to the shops, or someone to sit alongside at a community group can make an ordinary week feel very different.</p>
        <p>The Companion Circle connects older people in Coventry with friendly, reliable companions who share their interests and respect their independence. We are a companionship organisation — not a care agency and not a medical service. We focus on friendship, conversation, shared hobbies and getting out and about.</p>
        <p>Whether you are looking for company for yourself, or trying to arrange support for a parent or relative, we will listen carefully and take things at your pace.</p>
        <a class="btn btn-primary" href="#/about">More about who we are</a>
      </div>
      <figure class="ph">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m3 17 5-4 4 3 3-2 6 4"/>
        </svg>
        <figcaption>
          <strong>Photograph placeholder</strong>
          Authentic image needed: an older person and a companion laughing together at a kitchen table. Show diversity of age, ethnicity and mobility.
        </figcaption>
      </figure>
    </div>
  </div>

  <!-- SERVICES -->
  <div class="section">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">Our services</p>
        <h2>Companionship shaped around the person</h2>
        <p class="lead">Every arrangement is different. These are the kinds of companionship our members ask for most often — mix and match whatever suits.</p>
      </div>

      <div class="auto-grid">
        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20.5S4 16 4 10.6A4.6 4.6 0 0 1 12 7a4.6 4.6 0 0 1 8 3.6c0 5.4-8 9.9-8 9.9z"/></svg></div>
          <h3>One-to-one companionship</h3>
          <p>A regular visit from the same friendly person, built around conversation and shared interests.</p>
          <a class="card-link" href="#/contact">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg></div>
          <h3>Friendly home visits</h3>
          <p>Company at home — a chat, a cup of tea, a shared crossword or simply someone to be with.</p>
          <a class="card-link" href="#/contact">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.5 3h3l1.5 4.5-2 1.5a12 12 0 0 0 6 6l1.5-2L21 14.5v3a2.5 2.5 0 0 1-2.7 2.5A17.5 17.5 0 0 1 3.5 5.7 2.5 2.5 0 0 1 6.5 3z"/></svg></div>
          <h3>Telephone companionship</h3>
          <p>A friendly call at an agreed time each week — ideal for people who prefer company from home.</p>
          <a class="card-link" href="#/contact">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg></div>
          <h3>Social activities</h3>
          <p>Small, welcoming groups — coffee mornings, games afternoons, music and crafts.</p>
          <a class="card-link" href="#/activities">See activities <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20c0-5 3-8 8-8s8 3 8 8"/><circle cx="12" cy="7" r="4"/></svg></div>
          <h3>Accompanied walks and outings</h3>
          <p>A stroll in the park, a trip to a garden centre or a visit to a favourite place, together.</p>
          <a class="card-link" href="#/contact">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h14l-1.4 11a2 2 0 0 1-2 1.8H8.4a2 2 0 0 1-2-1.8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg></div>
          <h3>Shopping companionship</h3>
          <p>Company for the weekly shop, a browse around the market or help carrying bags home.</p>
          <a class="card-link" href="#/contact">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 11h6M9 15h4"/></svg></div>
          <h3>Appointment accompaniment</h3>
          <p>Someone to travel with you and keep you company at a GP, hospital or dentist appointment.</p>
          <a class="card-link" href="#/contact">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="3"/><circle cx="9" cy="9" r="1.2" fill="currentColor"/><circle cx="15" cy="9" r="1.2" fill="currentColor"/><circle cx="9" cy="15" r="1.2" fill="currentColor"/><circle cx="15" cy="15" r="1.2" fill="currentColor"/></svg></div>
          <h3>Hobbies, games and conversation</h3>
          <p>Card games, jigsaws, knitting, gardening, music, local history — whatever you enjoy.</p>
          <a class="card-link" href="#/contact">Enquire about this <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </div>
  </div>

  <!-- WHY CHOOSE US -->
  <div class="section band-sage">
    <div class="wrap split">
      <div>
        <p class="eyebrow">Why choose us</p>
        <h2>Warmth, reliability and respect — every visit</h2>
        <p class="lead">Companionship only works when it feels safe, consistent and genuinely friendly. These are the commitments we build everything around.</p>
        <a class="btn btn-primary" href="#/safeguarding">Read our safeguarding approach</a>
      </div>
      <ul class="feature-list">
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Respect and dignity</strong><p>We support independence and choice. We never take over, and we never talk down.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Friendly, reliable companions</strong><p>Consistency matters. You will get to know the same person, at the same time, each week.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Personalised matching</strong><p>We match on interests, personality, location and the kind of company you enjoy.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>A safeguarding commitment</strong><p>Recruitment checks, references, DBS where appropriate, training and clear reporting routes.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Rooted in Coventry</strong><p>We know the city, its neighbourhoods and the groups and places that bring people together.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Flexible arrangements</strong><p>Weekly, fortnightly or occasional. Longer visits, short calls or a day out — your choice.</p></div>
        </li>
      </ul>
    </div>
  </div>

  <!-- HOW IT WORKS -->
  <div class="section band-white">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">How it works</p>
        <h2>Four simple steps to getting started</h2>
        <p class="lead">No complicated forms, no pressure. Most people start with a phone call.</p>
      </div>
      <ol class="steps">
        <li><h3>Get in touch</h3><p>Call us or fill in the short enquiry form. You can ask a relative or friend to do this with you.</p></li>
        <li><h3>Tell us about your needs and interests</h3><p>We'll ask what you enjoy, when you'd like company and anything that would help us get the match right.</p></li>
        <li><h3>We assess suitability and arrange an introduction</h3><p>We check that companionship is the right kind of support, then suggest a companion and arrange a first meeting.</p></li>
        <li><h3>Begin enjoying meaningful companionship</h3><p>If everyone is happy, we agree a regular pattern and keep checking in as things settle.</p></li>
      </ol>
      <div class="btn-row" style="margin-top:36px">
        <a class="btn btn-primary" href="#/contact">Start with an enquiry</a>
        <a class="btn btn-outline" href="#/faqs">Read common questions</a>
      </div>
    </div>
  </div>

  <!-- ACTIVITIES PREVIEW -->
  <div class="section band-cream2">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">Activities</p>
        <h2>Come along and meet people nearby</h2>
        <p class="lead">Small, friendly gatherings across Coventry. Everything is designed to be easy to join, with no pressure to stay the whole time.</p>
      </div>

      <div class="auto-grid">
        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Coffee Morning</h3>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Accessible community venue, Earlsdon</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Time</dt><dd>Mid-morning, 90 minutes</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12h16M12 4v16"/></svg><dt>Access</dt><dd>Step-free, hearing loop, quiet corner</dd></div>
          </dl>
          <p class="hint">This is a template listing. Real events, dates and venues will be published once confirmed by the organiser.</p>
          <a class="card-link" href="#/contact">Register your interest <span aria-hidden="true">→</span></a>
        </article>

        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Gentle Walking Group</h3>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>War Memorial Park area (meeting point TBC)</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Time</dt><dd>Weekday mornings, 45 minutes</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12h16M12 4v16"/></svg><dt>Access</dt><dd>Flat paths, benches, slower pace</dd></div>
          </dl>
          <p class="hint">This is a template listing. Real events, dates and venues will be published once confirmed by the organiser.</p>
          <a class="card-link" href="#/contact">Register your interest <span aria-hidden="true">→</span></a>
        </article>

        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Games &amp; Company Afternoon</h3>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Community room, Tile Hill</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Time</dt><dd>Afternoons, 2 hours</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12h16M12 4v16"/></svg><dt>Access</dt><dd>Step-free, large-print boards available</dd></div>
          </dl>
          <p class="hint">This is a template listing. Real events, dates and venues will be published once confirmed by the organiser.</p>
          <a class="card-link" href="#/contact">Register your interest <span aria-hidden="true">→</span></a>
        </article>
      </div>

      <div class="btn-row" style="margin-top:34px">
        <a class="btn btn-secondary" href="#/activities">See all activities</a>
      </div>
    </div>
  </div>

  <!-- FAMILY SUPPORT -->
  <div class="section band-white">
    <div class="wrap split">
      <div>
        <p class="eyebrow">For families and carers</p>
        <h2>Worried about a parent who lives alone?</h2>
        <p>Many of our enquiries come from adult children who live far away, or who simply cannot be there as often as they would like. You can enquire on behalf of a relative — we will always ask for their consent before we make contact, unless there are safeguarding concerns.</p>
        <p>We will talk through what your relative enjoys, what a good week looks like for them, and whether companionship is the right fit. If they need regulated personal care or nursing support, we will say so honestly and help point you towards appropriate services.</p>
        <div class="btn-row">
          <a class="btn btn-primary" href="#/families">Support for a loved one</a>
          <a class="btn btn-outline" href="#/contact">Talk to our team</a>
        </div>
      </div>
      <figure class="ph">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>
        </svg>
        <figcaption>
          <strong>Photograph placeholder</strong>
          Authentic image needed: an adult daughter sitting with her father, both relaxed and smiling.
        </figcaption>
      </figure>
    </div>
  </div>

  <!-- VOLUNTEER -->
  <div class="section band-navy">
    <div class="wrap split">
      <div>
        <p class="eyebrow" style="color:#E4C978">Volunteer with us</p>
        <h2>Could you spare an hour a week?</h2>
        <p>Our companions are ordinary people who are good at listening. If you can offer regular, reliable company — and you enjoy a proper conversation — you could make a real difference to someone's week.</p>
        <p>You do not need care experience. You will need references, an appropriate DBS check and to complete our safeguarding training before you are matched.</p>
        <div class="btn-row">
          <a class="btn btn-secondary" href="#/volunteer">Become a volunteer</a>
          <a class="btn btn-ghost-light" href="#/contact">Ask us a question</a>
        </div>
      </div>
      <ul class="feature-list">
        <li><span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><div><strong style="color:#fff">Choose your hours</strong><p style="color:#EDE6D8">An hour a week or a few hours a month — we work around you.</p></div></li>
        <li><span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><div><strong style="color:#fff">Local and supported</strong><p style="color:#EDE6D8">A named coordinator, clear boundaries and someone to call if you are unsure.</p></div></li>
        <li><span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><div><strong style="color:#fff">Real training</strong><p style="color:#EDE6D8">Safeguarding, boundaries, listening skills and dementia awareness basics.</p></div></li>
      </ul>
    </div>
  </div>

  <!-- TESTIMONIALS -->
  <div class="section">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">Testimonials</p>
        <h2>What people tell us</h2>
        <p class="lead">The quotes below are clearly labelled placeholders. We only publish genuine feedback where we have written permission, and we never invent reviews.</p>
      </div>
      <div class="auto-grid">
        <article class="card quote">
          <span class="badge-sample">Placeholder content</span>
          <blockquote>"I look forward to Tuesdays now. We do the crossword and put the world to rights. It's the highlight of my week."</blockquote>
          <cite>Sample quote — member, Earlsdon</cite>
        </article>
        <article class="card quote">
          <span class="badge-sample">Placeholder content</span>
          <blockquote>"Knowing someone is checking in on Mum, and that she's actually enjoying it, has taken a weight off my shoulders."</blockquote>
          <cite>Sample quote — family member, Binley</cite>
        </article>
        <article class="card quote">
          <span class="badge-sample">Placeholder content</span>
          <blockquote>"I wanted to do something useful after retiring. The training was thorough and I never feel on my own."</blockquote>
          <cite>Sample quote — volunteer, Foleshill</cite>
        </article>
      </div>
      <div class="btn-row" style="margin-top:34px">
        <a class="btn btn-outline" href="#/testimonials">Read more about our feedback</a>
      </div>
    </div>
  </div>

  <!-- FINAL CTA -->
  <div class="section band-sage">
    <div class="wrap" style="text-align:center">
      <h2 style="max-width:24ch;margin-inline:auto">Everyone Deserves Friendship and Connection.</h2>
      <p class="lead" style="margin-inline:auto">Get in touch today. There is no obligation and no pressure — just a friendly conversation about what might help.</p>
      <div class="btn-row" style="justify-content:center">
        <a class="btn btn-primary" href="#/contact">Request Companionship</a>
        <a class="btn btn-outline" href="tel:+442476000000">Speak to Our Team</a>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     B. ABOUT US
     ============================================================ -->
<section class="page" id="page-about" data-name="About us"
  data-title="About Us | The Companion Circle, Coventry"
  data-desc="Meet The Companion Circle — a Coventry-based companionship organisation built on friendship, dignity and community. Learn our values and how we work."
  data-path="about/">
  <div class="wrap section">
    <p class="eyebrow">About us</p>
    <h1>Friendship, dignity and a proper cup of tea</h1>
    <p class="lead">The Companion Circle is a working brand name for a Coventry-based companionship organisation. We exist to reduce loneliness and social isolation among older people by connecting them with friendly companions, social activities and community opportunities.</p>

    <div class="split" style="margin-top:48px">
      <div>
        <h2>Why we exist</h2>
        <p>Retirement, bereavement, reduced mobility and grown-up children moving away can all shrink a person's world. It often happens gradually, and it is easy to hide.</p>
        <p>We believe companionship is not a luxury or an add-on. Regular, friendly contact is part of what makes life feel worth looking forward to. Our role is simple: to find the right person, introduce them carefully, and then get out of the way and let a genuine friendship form.</p>

        <h2 style="margin-top:1.6em">What we are — and what we are not</h2>
        <p>We provide <strong>companionship</strong>: conversation, shared interests, company at home, accompanied outings and help getting to social activities.</p>
        <p>We are <strong>not</strong> a regulated care provider. We do not provide personal care, nursing, medication administration, moving and handling, or medical advice. If you or your relative need that kind of support, we will be honest about it and help you find the right service.</p>
      </div>
      <figure class="ph">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/>
        </svg>
        <figcaption>
          <strong>Photograph placeholder</strong>
          Authentic image needed: a companion and an older person walking together outdoors, both engaged and at ease.
        </figcaption>
      </figure>
    </div>

    <hr class="divider">

    <h2>Our values</h2>
    <div class="auto-grid" style="margin-top:26px">
      <article class="card"><h3>Respect and dignity</h3><p>We support people to make their own choices, at their own pace. We never patronise and we never take over.</p></article>
      <article class="card"><h3>Friendship first</h3><p>This is a relationship, not a task list. We match on interests and personality, not just postcode.</p></article>
      <article class="card"><h3>Reliability</h3><p>If we say we will call on Tuesday, we call on Tuesday. Consistency is what builds trust.</p></article>
      <article class="card"><h3>Community</h3><p>We work with the groups, venues and people already doing good things across Coventry.</p></article>
      <article class="card"><h3>Safety</h3><p>Rigorous recruitment, clear boundaries, safeguarding training and a straightforward way to raise a concern.</p></article>
      <article class="card"><h3>Independence</h3><p>We are there to widen someone's world, not to make them dependent on us.</p></article>
    </div>

    <hr class="divider">

    <div class="split">
      <div>
        <h2>Our companions</h2>
        <p>Every companion goes through an application process, provides references, completes an appropriate DBS check and finishes our safeguarding and boundaries training before being introduced to a member.</p>
        <p>We match people carefully — shared interests, a similar sense of humour, practical considerations such as travel and availability. If a match is not right, we will change it. Nobody has to explain themselves or apologise.</p>
        <a class="btn btn-outline" href="#/safeguarding">Our safeguarding commitment</a>
      </div>
      <div>
        <h2>Working locally</h2>
        <p>We focus on Coventry and the neighbourhoods where our members live. That local focus means shorter journeys, familiar faces and better connections to community groups.</p>
        <div class="btn-row"><a class="btn btn-primary" href="#/coventry">Our community in Coventry</a></div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     C. OUR SERVICES
     ============================================================ -->
<section class="page" id="page-services" data-name="Our services"
  data-title="Our Services | Companionship for Older People in Coventry"
  data-desc="One-to-one companionship, home visits, telephone befriending, accompanied outings and social activities for older people across Coventry."
  data-path="services/">
  <div class="wrap section">
    <p class="eyebrow">Our services</p>
    <h1>Companionship services in Coventry</h1>
    <p class="lead">Flexible, friendly support built around what a person actually wants. Mix and change arrangements as life changes — there is no rigid package.</p>

    <div class="auto-grid" style="margin-top:44px">
      <article class="card">
        <h3>One-to-one companionship</h3>
        <p>A regular visit from the same companion, at the same time each week or fortnight. Conversation, shared hobbies, a walk, a puzzle, or simply someone to sit with.</p>
        <p><strong>Suits:</strong> people who spend a lot of time alone and would value a familiar face.</p>
        <a class="card-link" href="#/individual-companionship">More detail <span aria-hidden="true">→</span></a>
      </article>
      <article class="card">
        <h3>Friendly home visits</h3>
        <p>Company in your own home. A cup of tea, a chat, looking through photographs, listening to the radio together.</p>
        <p><strong>Suits:</strong> people who prefer not to go out, or who find travel difficult.</p>
        <a class="card-link" href="#/contact">Enquire <span aria-hidden="true">→</span></a>
      </article>
      <article class="card">
        <h3>Telephone companionship</h3>
        <p>A friendly phone call at an agreed time. Usually weekly, around 20–30 minutes, with the same person each time.</p>
        <p><strong>Suits:</strong> people who are housebound, live at a distance, or simply prefer the phone.</p>
        <a class="card-link" href="#/contact">Enquire <span aria-hidden="true">→</span></a>
      </article>
      <article class="card">
        <h3>Social activities</h3>
        <p>Small group gatherings — coffee mornings, games, crafts, music, lunches and gentle walks. See the activities page for what is coming up.</p>
        <p><strong>Suits:</strong> people who would like to meet others locally.</p>
        <a class="card-link" href="#/activities">See activities <span aria-hidden="true">→</span></a>
      </article>
      <article class="card">
        <h3>Accompanied walks and outings</h3>
        <p>A stroll, a garden centre, a museum, a favourite café or a place with happy memories. We travel with you and stay with you.</p>
        <p><strong>Suits:</strong> people who want to get out more but would rather not go alone.</p>
        <a class="card-link" href="#/contact">Enquire <span aria-hidden="true">→</span></a>
      </article>
      <article class="card">
        <h3>Shopping companionship</h3>
        <p>Company for the weekly shop or a browse around the market, plus help carrying bags home.</p>
        <p><strong>Suits:</strong> people who find shopping tiring or lonely.</p>
        <a class="card-link" href="#/contact">Enquire <span aria-hidden="true">→</span></a>
      </article>
      <article class="card">
        <h3>Appointment accompaniment</h3>
        <p>Someone to travel with you and wait with you at a GP, hospital, dentist or optician appointment.</p>
        <p><strong>Note:</strong> we do not provide medical advice, interpret clinical information or make decisions on your behalf.</p>
        <a class="card-link" href="#/contact">Enquire <span aria-hidden="true">→</span></a>
      </article>
      <article class="card">
        <h3>Hobbies, games and conversation</h3>
        <p>Card games, jigsaws, knitting, gardening, music, local history, cooking together — or a good natter about nothing in particular.</p>
        <p><strong>Suits:</strong> anyone who wants company with a purpose.</p>
        <a class="card-link" href="#/contact">Enquire <span aria-hidden="true">→</span></a>
      </article>
    </div>

    <div class="notice" style="margin-top:48px">
      <p><strong>Important:</strong> The Companion Circle provides companionship only. We do not provide regulated personal care, nursing care, medication support or medical services, and we are not registered with the Care Quality Commission. If you need regulated care, please speak to Coventry City Council's adult social care team or your GP, and we will happily point you in the right direction.</p>
    </div>

    <h2>What does it cost?</h2>
    <p>Charges depend on the type and length of companionship, how often it happens and travel. We will always explain any costs clearly and in writing before anything begins, and there is never a charge for an initial conversation.</p>
    <p>If cost is a worry, please still get in touch — we would rather have the conversation than have someone miss out.</p>

    <div class="btn-row" style="margin-top:30px">
      <a class="btn btn-primary" href="#/contact">Request companionship</a>
      <a class="btn btn-outline" href="#/faqs">Frequently asked questions</a>
    </div>
  </div>
</section>

<!-- ============================================================
     D. INDIVIDUAL COMPANIONSHIP
     ============================================================ -->
<section class="page" id="page-individual-companionship" data-name="Individual companionship"
  data-title="Individual Companionship | One-to-One Friendship in Coventry"
  data-desc="What one-to-one companionship looks like, how we match companions, and what happens on a typical visit. Coventry-based, companionship only."
  data-path="individual-companionship/">
  <div class="wrap section">
    <p class="eyebrow">Individual companionship</p>
    <h1>One-to-one companionship, at your pace</h1>
    <p class="lead">For many people, the best part of the week is a familiar knock at the door and someone who already knows how they take their tea.</p>

    <div class="split" style="margin-top:48px">
      <div>
        <h2>What it involves</h2>
        <p>You are matched with one companion who visits at an agreed time — usually weekly or fortnightly, for an hour or two. The visit is yours to shape. Some people want conversation and nothing else. Others want to get out, play cards, cook, garden or work through a pile of old photographs.</p>
        <p>There is no checklist to get through and no report to write. It is company.</p>

        <h2 style="margin-top:1.6em">A typical visit</h2>
        <ul>
          <li>A cup of tea and a catch-up about the week</li>
          <li>Something shared — a crossword, a walk, a game, a bit of gardening</li>
          <li>Practical companionship if it helps: a short trip to the shops, posting a letter, a lift to a group</li>
          <li>A check that everything is okay at home, and a note to us if something is not</li>
        </ul>
        <p>Companions do not provide personal care, administer medication, do housework or handle money. They are there for company.</p>
      </div>
      <figure class="ph">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M12 20.5S4 16 4 10.6A4.6 4.6 0 0 1 12 7a4.6 4.6 0 0 1 8 3.6c0 5.4-8 9.9-8 9.9z"/>
        </svg>
        <figcaption>
          <strong>Photograph placeholder</strong>
          Authentic image needed: two people playing cards or doing a jigsaw together, both concentrating and enjoying it.
        </figcaption>
      </figure>
    </div>

    <hr class="divider">

    <h2>How we match people</h2>
    <div class="auto-grid-sm" style="margin-top:26px">
      <div class="card"><h3>Interests</h3><p>Shared hobbies, background, humour or outlook. The best matches usually have something to talk about from the first minute.</p></div>
      <div class="card"><h3>Personality</h3><p>Quiet and steady, or chatty and lively. We listen to what kind of company feels comfortable.</p></div>
      <div class="card"><h3>Practicalities</h3><p>Location, travel, availability and mobility, so visits actually happen reliably.</p></div>
      <div class="card"><h3>Boundaries</h3><p>Clear expectations on both sides about what companionship includes — and what it does not.</p></div>
    </div>

    <h2 style="margin-top:1.8em">If it is not quite right</h2>
    <p>Tell us. A match that does not click is not a failure — it is just a match that did not click. We will arrange a different introduction without any awkwardness, and you will not be asked to justify yourself.</p>

    <div class="btn-row" style="margin-top:30px">
      <a class="btn btn-primary" href="#/contact">Enquire about one-to-one companionship</a>
      <a class="btn btn-outline" href="#/services">See all services</a>
    </div>
  </div>
</section>

<!-- ============================================================
     E. ACTIVITIES AND EVENTS
     ============================================================ -->
<section class="page" id="page-activities" data-name="Activities and events"
  data-title="Activities and Events for Older People in Coventry"
  data-desc="Coffee mornings, walking groups, arts and crafts, board games and community lunches for older people across Coventry. Accessibility information included."
  data-path="activities/">
  <div class="wrap section">
    <p class="eyebrow">Activities and events</p>
    <h1>Things to do, people to meet</h1>
    <p class="lead">Small, welcoming gatherings across Coventry. No membership, no pressure to stay the whole time, and always someone to sit with if you arrive on your own.</p>

    <div class="notice" style="margin-top:34px">
      <p><strong>Please note:</strong> the listings on this page are <strong>sample templates</strong>. We only publish events, dates, venues and costs once they have been confirmed with the organiser. Live listings will appear here as they are added.</p>
    </div>

    <h2>Types of activity</h2>
    <ul class="pill-list" style="margin-bottom:44px">
      <li>Coffee mornings</li>
      <li>Walking groups</li>
      <li>Arts and crafts</li>
      <li>Board games</li>
      <li>Music and social gatherings</li>
      <li>Community lunches</li>
      <li>Educational activities</li>
    </ul>

    <div class="auto-grid">
      <article class="card event">
        <span class="badge-sample">Sample listing</span>
        <h3>Coffee Morning — Earlsdon</h3>
        <p>A relaxed mid-morning get-together with tea, coffee and biscuits. Come for ten minutes or stay for two hours.</p>
        <dl class="event-meta">
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date/time</dt><dd>To be confirmed</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Accessible community venue, Earlsdon (to be confirmed)</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Access</dt><dd>Step-free entrance, accessible toilet, hearing loop</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg><dt>Cost</dt><dd>To be confirmed</dd></div>
        </dl>
        <a class="card-link" href="#/contact">Register your interest <span aria-hidden="true">→</span></a>
      </article>

      <article class="card event">
        <span class="badge-sample">Sample listing</span>
        <h3>Gentle Walking Group</h3>
        <p>A slow, flat walk with plenty of benches and a café stop at the end. Suitable for people using walking aids.</p>
        <dl class="event-meta">
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date/time</dt><dd>To be confirmed</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Park meeting point (to be confirmed)</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Access</dt><dd>Flat paths, benches, slower pace, no steps</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg><dt>Cost</dt><dd>To be confirmed</dd></div>
        </dl>
        <a class="card-link" href="#/contact">Register your interest <span aria-hidden="true">→</span></a>
      </article>

      <article class="card event">
        <span class="badge-sample">Sample listing</span>
        <h3>Arts, Crafts and Company</h3>
        <p>Bring whatever you are making, or try something new. Materials provided. No experience needed.</p>
        <dl class="event-meta">
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date/time</dt><dd>To be confirmed</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Community room, Tile Hill (to be confirmed)</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Access</dt><dd>Step-free, adjustable tables, good lighting</dd></div>
          <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg><dt>Cost</dt><dd>To be confirmed</dd></div>
        </dl>
        <a class="card-link" href="#/contact">Register your interest <span aria-hidden="true">→</span></a>
      </article>
    </div>

    <h2 style="margin-top:56px">How booking works</h2>
    <p>You can register interest by phone, through the enquiry form, or by asking a family member to do it for you. We will confirm the details in writing and tell you exactly where to meet, who will be there and what it will cost. If you need transport or a companion to go with you, say so — we will do what we can.</p>

    <!-- ADMIN DEMO -->
    <details class="admin-demo" style="margin-top:40px">
      <summary style="cursor:pointer;font-weight:700;color:var(--navy);font-size:1.05rem">Staff demo: manage event listings (illustration only)</summary>
      <p class="hint" style="margin-top:16px">This is a front-end demonstration of the administrator interface. In production it would be protected by staff sign-in, role-based permissions, an audit trail and a secure database. Nothing entered here is saved or published.</p>
      <form id="admin-form" class="form-grid" style="margin-top:18px">
        <div class="field"><label for="a-title">Activity name</label><input id="a-title" name="title" type="text" required></div>
        <div class="field"><label for="a-date">Date and time</label><input id="a-date" name="date" type="text" placeholder="e.g. Tuesday 14 January, 10:30am" required></div>
        <div class="field"><label for="a-venue">Venue</label><input id="a-venue" name="venue" type="text" required></div>
        <div class="field"><label for="a-access">Accessibility information</label><input id="a-access" name="access" type="text"></div>
        <div class="field full"><button class="btn btn-secondary" type="submit">Add event listing</button></div>
      </form>
      <ul class="admin-list" id="admin-list" aria-live="polite"></ul>
    </details>
  </div>
</section>

<!-- ============================================================
     F. FOR FAMILIES AND CARERS
     ============================================================ -->
<section class="page" id="page-families" data-name="For families and carers"
  data-title="For Families and Carers | Companionship for a Relative in Coventry"
  data-desc="How to arrange companionship for an elderly parent or relative in Coventry, including consent, what we ask, safeguarding and what to expect."
  data-path="families/">
  <div class="wrap section">
    <p class="eyebrow">For families and carers</p>
    <h1>Arranging companionship for someone you care about</h1>
    <p class="lead">You can enquire on behalf of a parent, relative or friend. We will always work with their consent and involve them in the decisions.</p>

    <div class="split" style="margin-top:48px">
      <div>
        <h2>Starting the conversation</h2>
        <p>Many older people are reluctant to admit they are lonely, and some will say they are perfectly fine when they are not. It often helps to frame companionship as something ordinary rather than something medical: company for a hobby, a regular outing, or someone to go to a group with.</p>
        <p>You do not need to have everything worked out before you contact us. Tell us what you have noticed and what you are worried about, and we will talk through the options.</p>

        <h2 style="margin-top:1.6em">Consent matters</h2>
        <p>We will not make contact with your relative without their agreement. If they have capacity to make their own decisions, the decision is theirs — even if you disagree with it.</p>
        <p>Where someone lacks capacity, we will work sensitively with whoever holds legal authority (for example a lasting power of attorney for health and welfare) and follow best-interest principles. If you are unsure, we can talk it through.</p>
      </div>
      <div>
        <h2>What we will ask you</h2>
        <ul>
          <li>What your relative enjoys and what a good week looks like</li>
          <li>Any mobility, sensory or communication needs we should plan for</li>
          <li>Whether they would prefer visits at home, telephone calls, or getting out</li>
          <li>The best days and times, and the best way to make first contact</li>
          <li>Anything that has not worked before, and why</li>
        </ul>
        <p>Please do not send detailed medical information through the general enquiry form. If there is something important we need to know, we will arrange a private conversation.</p>
        <a class="btn btn-outline" href="#/contact">Make an enquiry</a>
      </div>
    </div>

    <hr class="divider">

    <h2>What happens next</h2>
    <ol class="steps" style="margin-top:26px">
      <li><h3>We talk</h3><p>A short phone call to understand the situation. No charge, no commitment.</p></li>
      <li><h3>We meet</h3><p>Where possible, we meet your relative — with you present if they would like that.</p></li>
      <li><h3>We match</h3><p>We suggest a companion and arrange a low-pressure first introduction.</p></li>
      <li><h3>We check in</h3><p>After a few weeks we ask how it is going, and adjust if needed.</p></li>
    </ol>

    <h2 style="margin-top:1.8em">Keeping everyone safe</h2>
    <p>All companions are recruited through an application process with references, an appropriate DBS check and safeguarding training. Visits are agreed in advance, and there is a named coordinator you can contact if anything feels wrong.</p>
    <p>Our safeguarding policy explains what we do if we have a concern about someone's wellbeing, including when we would need to involve adult social care or the emergency services.</p>
    <div class="btn-row">
      <a class="btn btn-primary" href="#/safeguarding">Read our safeguarding policy</a>
      <a class="btn btn-outline" href="#/faqs">Common questions</a>
    </div>
  </div>
</section>

<!-- ============================================================
     G. BECOME A VOLUNTEER
     ============================================================ -->
<section class="page" id="page-volunteer" data-name="Become a volunteer"
  data-title="Become a Volunteer | Befriending in Coventry"
  data-desc="Volunteer as a companion for older people in Coventry. Flexible hours, full training, references and DBS checks. Apply online."
  data-path="volunteer/">
  <div class="wrap section">
    <p class="eyebrow">Become a volunteer</p>
    <h1>Become a companion in Coventry</h1>
    <p class="lead">Give an hour a week and you could change how someone's whole week feels. In return, you get training, support and a genuine reason to feel good about Tuesday afternoons.</p>

    <div class="split" style="margin-top:48px">
      <div>
        <h2>What volunteers do</h2>
        <ul>
          <li>Visit someone at home for a chat and a shared activity</li>
          <li>Make a regular telephone call to someone who is housebound</li>
          <li>Accompany someone on a short walk, to the shops or to an appointment</li>
          <li>Help at a coffee morning or social group</li>
          <li>Share a skill — knitting, cards, gardening, music, local history</li>
        </ul>

        <h2 style="margin-top:1.6em">What we ask of you</h2>
        <ul>
          <li>Reliability — turning up when you said you would matters enormously</li>
          <li>A warm, respectful manner and good listening skills</li>
          <li>Two references</li>
          <li>An appropriate DBS check</li>
          <li>Completion of our safeguarding and boundaries training</li>
          <li>Agreement to follow our policies on confidentiality and boundaries</li>
        </ul>
        <p>You do not need previous care experience, and you do not need any qualifications. You will not be providing personal care or medical support.</p>
      </div>
      <figure class="ph">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/>
        </svg>
        <figcaption>
          <strong>Photograph placeholder</strong>
          Authentic image needed: a volunteer and an older person chatting while walking together.
        </figcaption>
      </figure>
    </div>

    <hr class="divider">

    <h2>Volunteer interest form</h2>
    <p class="lead" style="margin-bottom:30px">Tell us a little about yourself. We will get back to you within a few working days to arrange an informal chat.</p>

    <div class="form-wrap">
      <div class="form-success" id="vol-success" hidden tabindex="-1" role="status">
        <h3>Thank you — we have your details</h3>
        <p>One of our coordinators will be in touch within a few working days to arrange an informal chat. There is no obligation at this stage.</p>
        <p class="hint">(Demo note: connect this form to your secure backend, CRM or form service to receive real submissions.)</p>
        <a class="btn btn-outline" href="#/home">Back to the homepage</a>
      </div>

      <form class="form-grid" data-form novalidate>
        <p class="form-status full" role="alert" hidden></p>

        <div class="field full">
          <label for="v-name">Full name <span class="req">(required)</span></label>
          <input id="v-name" name="name" type="text" autocomplete="name" required aria-describedby="v-name-err">
          <p class="error" id="v-name-err" hidden>Please enter your full name.</p>
        </div>

        <div class="field">
          <label for="v-email">Email address <span class="req">(required)</span></label>
          <input id="v-email" name="email" type="email" autocomplete="email" required aria-describedby="v-email-err">
          <p class="error" id="v-email-err" hidden>Please enter a valid email address.</p>
        </div>

        <div class="field">
          <label for="v-phone">Telephone number <span class="req">(required)</span></label>
          <input id="v-phone" name="phone" type="tel" autocomplete="tel" required aria-describedby="v-phone-err">
          <p class="error" id="v-phone-err" hidden>Please enter a phone number we can reach you on.</p>
        </div>

        <div class="field">
          <label for="v-location">General location <span class="req">(required)</span></label>
          <input id="v-location" name="location" type="text" placeholder="e.g. Earlsdon, CV5" autocomplete="address-level2" required aria-describedby="v-location-err">
          <p class="error" id="v-location-err" hidden>Please tell us the area you live in.</p>
        </div>

        <div class="field">
          <label for="v-availability">Availability</label>
          <input id="v-availability" name="availability" type="text" placeholder="e.g. weekday mornings, 1–2 hours">
        </div>

        <div class="field full">
          <label for="v-interests">Interests and hobbies</label>
          <textarea id="v-interests" name="interests" placeholder="What do you enjoy? Cards, gardening, music, cooking, local history, walking…"></textarea>
        </div>

        <div class="field full">
          <label for="v-experience">Relevant experience (optional)</label>
          <textarea id="v-experience" name="experience" placeholder="Any volunteering, community or befriending experience — it is fine if you have none."></textarea>
        </div>

        <div class="field full">
          <label for="v-role">Preferred volunteering role</label>
          <select id="v-role" name="role">
            <option value="">Please choose (optional)</option>
            <option>Home visiting companion</option>
            <option>Telephone companion</option>
            <option>Accompanied outings</option>
            <option>Help at social activities</option>
            <option>Flexible / happy to help wherever needed</option>
          </select>
        </div>

        <div class="checkbox-field full">
          <input id="v-consent" name="consent" type="checkbox" required aria-describedby="v-consent-err">
          <label for="v-consent">I understand that an application, references, identity checks, appropriate DBS checks and safeguarding training may be required before any volunteering placement. I have read the <a href="#/privacy">privacy policy</a>.</label>
        </div>
        <p class="error full" id="v-consent-err" hidden>Please confirm that you understand the checks and training required.</p>

        <div class="hp" aria-hidden="true">
          <label for="v-website">Leave this field empty</label>
          <input id="v-website" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>

        <div class="full">
          <button class="btn btn-primary" type="submit">Send my volunteer application</button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- ============================================================
     H. OUR COMMUNITY IN COVENTRY
     ============================================================ -->
<section class="page" id="page-coventry" data-name="Our community in Coventry"
  data-title="Our Community in Coventry | Areas We Serve"
  data-desc="Companionship across Coventry — City Centre, Earlsdon, Foleshill, Tile Hill, Cheylesmore, Walsgrave and Binley. Local, friendly support near you."
  data-path="coventry/">
  <div class="wrap section">
    <p class="eyebrow">Our community in Coventry</p>
    <h1>Companionship across Coventry</h1>
    <p class="lead">Coventry is a city of distinct neighbourhoods, each with its own high street, its own groups and its own rhythm. We work where our members live.</p>

    <p style="margin-top:26px">Below is an overview of the areas we cover. Each has its own page with genuinely local information — the sorts of places people meet, how to get around, and how companionship works in that part of the city.</p>

    <div class="auto-grid" style="margin-top:44px">
      <article class="area-card">
        <h2>Coventry City Centre</h2>
        <span class="postcode">CV1</span>
        <p>The city centre is well served by buses and has a compact, walkable core, which makes it a practical meeting point for people travelling in from different neighbourhoods. The covered market, the central library and the cathedral quarter are all familiar landmarks, and there are regular buses from most suburbs.</p>
        <p>Companionship in the centre often involves meeting for a coffee, a wander around the shops, or company at a museum or cathedral visit. For people living in flats or sheltered housing, home visits and telephone calls are popular too.</p>
        <p><strong>Good to know:</strong> pedestrianised areas can be busy on Saturdays. We usually suggest weekday mornings for people who prefer a calmer pace.</p>
        <a class="card-link" href="#/contact">Enquire about companionship in CV1 <span aria-hidden="true">→</span></a>
      </article>

      <article class="area-card">
        <h2>Earlsdon</h2>
        <span class="postcode">CV5</span>
        <p>Earlsdon has a strong village feel, with a busy high street of independent shops, cafés and pubs. It is a popular area for older residents, and there is a good spread of community venues within walking distance of the main road.</p>
        <p>Many of our Earlsdon members enjoy a short walk to a café, a browse around the shops, or company at a local group. The area's flat, pavemented streets suit people using walking sticks or frames.</p>
        <p><strong>Good to know:</strong> parking near the high street can be tight, so companions often walk or use the bus rather than drive.</p>
        <a class="card-link" href="#/contact">Enquire about companionship in CV5 <span aria-hidden="true">→</span></a>
      </article>

      <article class="area-card">
        <h2>Foleshill</h2>
        <span class="postcode">CV6</span>
        <p>Foleshill is one of the most diverse parts of Coventry, with a long high street, a wide range of shops and a strong sense of community. Many residents have deep roots in the area and value company that reflects their culture and language.</p>
        <p>We take matching seriously here: shared language, shared food, shared faith or shared history can make a real difference to how quickly a friendship settles. Companionship might mean a walk along the Foleshill Road, a visit to a local community centre, or a chat at home.</p>
        <p><strong>Good to know:</strong> tell us if a particular language or cultural understanding would help, and we will do our best to match accordingly.</p>
        <a class="card-link" href="#/contact">Enquire about companionship in CV6 <span aria-hidden="true">→</span></a>
      </article>

      <article class="area-card">
        <h2>Tile Hill</h2>
        <span class="postcode">CV4</span>
        <p>Tile Hill is a well-established residential area with good bus links into the city and a range of local shops and community spaces. Many older residents have lived in the area for decades and have family nearby, but still spend much of the week alone.</p>
        <p>Home visits and telephone companionship are especially popular here, alongside accompanied trips to the shops or to a local group. The area's green spaces make short walks a good option when the weather allows.</p>
        <p><strong>Good to know:</strong> if getting to the city centre is difficult, we can build companionship around what is within a short walk or bus ride.</p>
        <a class="card-link" href="#/contact">Enquire about companionship in CV4 <span aria-hidden="true">→</span></a>
      </article>

      <article class="area-card">
        <h2>Cheylesmore</h2>
        <span class="postcode">CV3</span>
        <p>Cheylesmore sits close to the city centre and the memorial park, with a mix of housing and a friendly local shopping area. It is a practical base for people who want to stay active but prefer not to travel far.</p>
        <p>A typical companionship arrangement here might be a weekly walk, a coffee and a crossword, or company on a bus into town. For people who have recently stopped driving, accompanied outings can help rebuild confidence.</p>
        <p><strong>Good to know:</strong> the park is a lovely place for a gentle stroll, and there are benches at regular intervals.</p>
        <a class="card-link" href="#/contact">Enquire about companionship in CV3 <span aria-hidden="true">→</span></a>
      </article>

      <article class="area-card">
        <h2>Walsgrave</h2>
        <span class="postcode">CV2</span>
        <p>Walsgrave is home to the university hospital and a large residential community, with good bus connections and a range of local amenities. Many residents here are managing health appointments alongside everyday life.</p>
        <p>Appointment accompaniment is particularly useful in this area, as is telephone companionship for people who are recuperating at home. Home visits and short local outings are also popular.</p>
        <p><strong>Good to know:</strong> hospital appointments can be tiring and unpredictable. We plan travel with plenty of time and never rush.</p>
        <a class="card-link" href="#/contact">Enquire about companionship in CV2 <span aria-hidden="true">→</span></a>
      </article>

      <article class="area-card">
        <h2>Binley</h2>
        <span class="postcode">CV3</span>
        <p>Binley combines older residential streets with newer developments and good access to the eastern side of the city. It is a quieter area where people often know their neighbours — but that does not mean nobody is lonely.</p>
        <p>Companionship in Binley often centres on home visits, shared hobbies and accompanied trips to local shops or garden centres. Several residents have told us they would like company for a regular walk.</p>
        <p><strong>Good to know:</strong> if you are unsure whether your postcode counts as Binley or Cheylesmore, just ask — we will work it out.</p>
        <a class="card-link" href="#/contact">Enquire about companionship in CV3 <span aria-hidden="true">→</span></a>
      </article>
    </div>

    <div class="notice" style="margin-top:44px">
      <p><strong>Note on this demo:</strong> in production, each area above would be published as its own page with a unique URL (for example <code>/coventry/earlsdon/</code>), a unique title, meta description and local content, and internal links between neighbouring areas. We never publish thin or duplicated location pages.</p>
    </div>
  </div>
</section>

<!-- ============================================================
     I. TESTIMONIALS
     ============================================================ -->
<section class="page" id="page-testimonials" data-name="Testimonials"
  data-title="Testimonials | The Companion Circle, Coventry"
  data-desc="Feedback from members, families and volunteers. We only publish genuine testimonials with written permission."
  data-path="testimonials/">
  <div class="wrap section">
    <p class="eyebrow">Testimonials</p>
    <h1>What people tell us</h1>
    <p class="lead">We only publish feedback that is genuine and given with written permission. Everything currently shown on this page is clearly labelled placeholder content, included so the design can be reviewed before real feedback is collected.</p>

    <div class="notice" style="margin-top:30px">
      <p><strong>Please do not treat these quotes as real reviews.</strong> They are sample text for layout purposes only. No ratings, review counts or accreditations have been invented anywhere on this site.</p>
    </div>

    <div class="auto-grid" style="margin-top:36px">
      <article class="card quote">
        <span class="badge-sample">Placeholder content</span>
        <blockquote>"I look forward to Tuesdays now. We do the crossword and put the world to rights. It's the highlight of my week."</blockquote>
        <cite>Sample quote — member, Earlsdon</cite>
      </article>
      <article class="card quote">
        <span class="badge-sample">Placeholder content</span>
        <blockquote>"Knowing someone is checking in on Mum, and that she's actually enjoying it, has taken a weight off my shoulders."</blockquote>
        <cite>Sample quote — family member, Binley</cite>
      </article>
      <article class="card quote">
        <span class="badge-sample">Placeholder content</span>
        <blockquote>"I wanted to do something useful after retiring. The training was thorough and I never feel on my own."</blockquote>
        <cite>Sample quote — volunteer, Foleshill</cite>
      </article>
      <article class="card quote">
        <span class="badge-sample">Placeholder content</span>
        <blockquote>"Dad was adamant he didn't need anyone. Now he asks me what time his friend is coming."</blockquote>
        <cite>Sample quote — family member, Walsgrave</cite>
      </article>
    </div>

    <hr class="divider">

    <h2>How we collect feedback</h2>
    <p>We ask members, families and volunteers for feedback after the first few weeks and then periodically afterwards. It can be given by phone, in writing or through a short form. We ask separately whether it can be published, and we offer the option of anonymity.</p>
    <p>We never edit a quote to change its meaning, and we never publish feedback about a named person without their explicit agreement.</p>

    <div class="btn-row" style="margin-top:30px">
      <a class="btn btn-primary" href="#/contact">Share your experience</a>
      <a class="btn btn-outline" href="#/safeguarding">Our safeguarding policy</a>
    </div>
  </div>
</section>

<!-- ============================================================
     J. BLOG AND RESOURCES
     ============================================================ -->
<section class="page" id="page-blog" data-name="Blog and resources"
  data-title="Blog and Resources | Companionship Advice for Coventry Families"
  data-desc="Practical articles on loneliness, companionship, activities and volunteering for older people in Coventry. Written for families and carers."
  data-path="blog/">
  <div class="wrap section">
    <p class="eyebrow">Blog and resources</p>
    <h1>Practical reading for families and carers</h1>
    <p class="lead">Straightforward, useful articles about loneliness, companionship and getting out and about in Coventry. No jargon, no scaremongering, no medical claims.</p>

    <div style="margin-top:44px">

      <details class="acc">
        <summary>How to Help an Elderly Parent Who Lives Alone in Coventry</summary>
        <div class="acc-body">
          <p>If a parent lives alone, the worry tends to arrive quietly: a missed call, a fridge that looks emptier than it should, a comment about not having spoken to anyone for a few days.</p>
          <p>Start with small, regular contact. A short phone call at the same time each week is often easier to accept than a long, concerned visit. Where possible, build in something to look forward to — a weekly trip out, a shared meal, a friend who pops in.</p>
          <p>Look at what is already nearby. Libraries, community centres, places of worship, lunch clubs and walking groups all exist across Coventry, and many are free or low cost. Transport is usually the sticking point, so it is worth checking bus routes and community transport options.</p>
          <p>If loneliness is affecting mood or appetite, speak to their GP. And if you are arranging support, be honest about what you can and cannot do — then look for help with the rest.</p>
          <p><a href="#/contact">Talk to us about companionship</a> or read more about <a href="#/families">arranging support for a loved one</a>.</p>
        </div>
      </details>

      <details class="acc">
        <summary>Five Ways to Reduce Loneliness in Older People</summary>
        <div class="acc-body">
          <p><strong>1. Make contact predictable.</strong> A regular Tuesday call is worth more than three spontaneous ones that never happen.</p>
          <p><strong>2. Share an activity, not just a conversation.</strong> Doing something together — cooking, a puzzle, a walk — takes the pressure off finding things to say.</p>
          <p><strong>3. Help with the practical barrier.</strong> Often the real obstacle is transport, stairs, hearing aids or confidence, not unwillingness.</p>
          <p><strong>4. Connect to a group, not just to you.</strong> A local group gives someone a social life that does not depend on one person.</p>
          <p><strong>5. Consider telephone companionship.</strong> For people who are housebound or hard to reach, a friendly weekly call can be a genuine lifeline.</p>
          <p><a href="#/services">See the companionship we offer</a> or <a href="#/contact">get in touch</a>.</p>
        </div>
      </details>

      <details class="acc">
        <summary>Benefits of Companionship for Elderly People</summary>
        <div class="acc-body">
          <p>Companionship is not a treatment, and we do not make medical claims about it. But many people tell us that regular company gives their week a shape and gives them something to look forward to.</p>
          <p>Commonly mentioned benefits include: a lift in mood, a reason to get dressed and go out, more confidence about leaving the house, and someone to notice when something is not right.</p>
          <p>For families, companionship can provide reassurance without taking over. It is not a replacement for family contact or for professional care — it sits alongside both.</p>
          <p>If you are worried about someone's mental health, please speak to their GP. Companionship and clinical support are different things, and both can matter.</p>
          <p><a href="#/individual-companionship">Read about one-to-one companionship</a>.</p>
        </div>
      </details>

      <details class="acc">
        <summary>Activities for Older People in Coventry</summary>
        <div class="acc-body">
          <p>Coventry has a good range of low-cost and free activities, though finding them can take a bit of digging.</p>
          <ul>
            <li><strong>Libraries</strong> — reading groups, coffee mornings, IT help and warm spaces.</li>
            <li><strong>Community centres</strong> — lunch clubs, keep-fit, craft groups and social afternoons.</li>
            <li><strong>Places of worship</strong> — many run drop-ins and friendship groups open to all.</li>
            <li><strong>Parks</strong> — War Memorial Park and Coombe Country Park are popular for gentle walks.</li>
            <li><strong>National organisations</strong> — Age UK and similar charities publish local activity listings.</li>
          </ul>
          <p>If getting there is the problem, ask about community transport or see whether a companion could go with you.</p>
          <p><a href="#/activities">See our activities page</a>.</p>
        </div>
      </details>

      <details class="acc">
        <summary>How to Find a Befriending Service in Coventry</summary>
        <div class="acc-body">
          <p>Befriending services vary a great deal. Some are volunteer-led and free; others are paid companionship services. Some focus on telephone calls, others on visits or groups.</p>
          <p>Useful starting points include your GP surgery (many have a social prescribing link worker), Coventry City Council's adult social care information, local charities, and national organisations such as Age UK.</p>
          <p>Questions worth asking any service:</p>
          <ul>
            <li>How are befrienders recruited, referenced and checked?</li>
            <li>What safeguarding training do they receive?</li>
            <li>Is there a named person I can contact if something goes wrong?</li>
            <li>What happens if the match is not right?</li>
            <li>Are there costs, and what exactly do they cover?</li>
          </ul>
          <p><a href="#/safeguarding">Read about our own safeguarding approach</a>.</p>
        </div>
      </details>

      <details class="acc">
        <summary>Why Friendship and Social Interaction Matter as We Age</summary>
        <div class="acc-body">
          <p>Friendship is not a nice-to-have. It is how most of us stay connected to the world, to our own history and to a sense of being known.</p>
          <p>As people age, the circles that once provided that connection can shrink: colleagues retire, friends move or die, health limits travel, and adult children have their own busy lives. The result is often a quiet, dignified loneliness that nobody likes to admit to.</p>
          <p>Friendship also does practical work. Friends notice things. They encourage a visit to the GP, they spot a change in appetite, they make sure someone gets out of the house. That is not a clinical intervention — it is just what people do for each other.</p>
          <p><a href="#/about">Learn about our approach</a>.</p>
        </div>
      </details>

      <details class="acc">
        <summary>How to Choose a Companion for an Elderly Relative</summary>
        <div class="acc-body">
          <p>Choosing a companion is closer to choosing a friend than choosing a service, but there are still practical things to check.</p>
          <ul>
            <li><strong>Ask about recruitment.</strong> References, DBS checks and training should be standard, not optional.</li>
            <li><strong>Ask about boundaries.</strong> What will the companion do, and what will they not do? Get this in writing.</li>
            <li><strong>Ask about matching.</strong> How do they decide who visits whom?</li>
            <li><strong>Ask what happens if it does not work.</strong> A good organisation will change the match without fuss.</li>
            <li><strong>Meet them first.</strong> A short, low-pressure introduction tells you a great deal.</li>
          </ul>
          <p>Trust your instincts. If a visit feels wrong, say so early.</p>
          <p><a href="#/contact">Speak to our team</a>.</p>
        </div>
      </details>

      <details class="acc">
        <summary>Volunteering Opportunities Supporting Older People in Coventry</summary>
        <div class="acc-body">
          <p>Volunteering with older people can take many forms: home visiting, telephone befriending, helping at a lunch club, driving, gardening, or sharing a skill.</p>
          <p>Most organisations ask for a small amount of regular time rather than a big one-off commitment. Training is usually provided, and DBS checks are common where volunteers have one-to-one contact.</p>
          <p>Good questions to ask before starting:</p>
          <ul>
            <li>What support will I have, and who do I contact if I am worried?</li>
            <li>What training is provided, and is it paid for?</li>
            <li>What expenses can I claim?</li>
            <li>What are the boundaries of the role?</li>
          </ul>
          <p><a href="#/volunteer">Apply to volunteer with us</a>.</p>
        </div>
      </details>

    </div>
  </div>
</section>

<!-- ============================================================
     K. FREQUENTLY ASKED QUESTIONS
     ============================================================ -->
<section class="page" id="page-faqs" data-name="Frequently asked questions"
  data-title="Frequently Asked Questions | The Companion Circle Coventry"
  data-desc="Answers to common questions about companionship, costs, matching, checks, safeguarding and volunteering in Coventry."
  data-path="faqs/">
  <div class="wrap section">
    <p class="eyebrow">Frequently asked questions</p>
    <h1>Your questions, answered</h1>
    <p class="lead">If your question is not here, please call us. We would rather answer it directly than have you guess.</p>

    <div style="margin-top:44px">
      <details class="acc">
        <summary>What is companionship, and how is it different from care?</summary>
        <div class="acc-body"><p>Companionship is company: conversation, shared interests, outings and social contact. Care involves support with personal needs such as washing, dressing, medication or mobility — and is regulated. We provide companionship only. If you need regulated care, we will say so and help you find the right service.</p></div>
      </details>

      <details class="acc">
        <summary>Do you provide personal care or medical support?</summary>
        <div class="acc-body"><p>No. Our companions do not provide personal care, administer medication, carry out moving and handling, or give medical advice. We are not registered with the Care Quality Commission and we do not describe ourselves as a care provider.</p></div>
      </details>

      <details class="acc">
        <summary>How much does companionship cost?</summary>
        <div class="acc-body"><p>Charges depend on the type and length of visits, how often they happen and travel. We will always explain costs clearly and in writing before anything starts. There is no charge for an initial conversation, and we will never ask you to commit on the first call.</p></div>
      </details>

      <details class="acc">
        <summary>How do you match people with companions?</summary>
        <div class="acc-body"><p>We look at interests, personality, location, availability and any practical needs such as mobility or language. We then suggest a companion and arrange a low-pressure first meeting. If it does not feel right, we will suggest someone else.</p></div>
      </details>

      <details class="acc">
        <summary>Are your companions checked?</summary>
        <div class="acc-body"><p>Yes. Every companion completes an application, provides references, undergoes an appropriate DBS check and completes safeguarding and boundaries training before being introduced to a member.</p></div>
      </details>

      <details class="acc">
        <summary>Can I arrange companionship for a relative?</summary>
        <div class="acc-body"><p>Yes, and many of our enquiries come from adult children. We will always seek your relative's consent before making contact, unless there are safeguarding concerns. See our <a href="#/families">families and carers page</a>.</p></div>
      </details>

      <details class="acc">
        <summary>My relative has dementia. Can they still have a companion?</summary>
        <div class="acc-body"><p>Often, yes. It depends on the person, their stage of dementia and what kind of support they need. We will talk it through honestly and will not take on an arrangement we cannot do well. We do not provide dementia nursing or personal care.</p></div>
      </details>

      <details class="acc">
        <summary>Where do you operate?</summary>
        <div class="acc-body"><p>We focus on Coventry and its surrounding neighbourhoods. See <a href="#/coventry">our community page</a> for the areas we currently cover. If you are just outside, ask us — we will be honest about whether we can help.</p></div>
      </details>

      <details class="acc">
        <summary>Can we meet the companion before starting?</summary>
        <div class="acc-body"><p>Yes. We always arrange an introduction before any regular arrangement begins. It is a chance for both sides to ask questions and see how the conversation flows.</p></div>
      </details>

      <details class="acc">
        <summary>What if the companion is not a good fit?</summary>
        <div class="acc-body"><p>Tell us and we will arrange a different introduction. You do not need to explain or apologise. Getting the match right matters more than getting it right first time.</p></div>
      </details>

      <details class="acc">
        <summary>Do you offer telephone companionship?</summary>
        <div class="acc-body"><p>Yes. Telephone companionship is a regular call at an agreed time, usually weekly and around 20–30 minutes, with the same person each time. It suits people who are housebound or prefer not to have visitors.</p></div>
      </details>

      <details class="acc">
        <summary>How do I make a complaint or raise a concern?</summary>
        <div class="acc-body"><p>Call us or email us and ask to speak to the coordinator. We will acknowledge your concern promptly, investigate it and tell you the outcome. Our <a href="#/safeguarding">safeguarding policy</a> sets out how concerns about someone's safety are handled, including when we would involve adult social care or the emergency services.</p></div>
      </details>
    </div>

    <div class="btn-row" style="margin-top:40px">
      <a class="btn btn-primary" href="#/contact">Ask us something else</a>
      <a class="btn btn-outline" href="#/volunteer">Become a volunteer</a>
    </div>
  </div>
</section>

<!-- ============================================================
     L. CONTACT US
     ============================================================ -->
<section class="page" id="page-contact" data-name="Contact us"
  data-title="Contact Us | Request Companionship in Coventry"
  data-desc="Request companionship for yourself or a relative in Coventry. Call 024 7600 0000, chat on WhatsApp, or use our short, accessible enquiry form."
  data-path="contact/">
  <div class="wrap section">
    <p class="eyebrow">Contact us</p>
    <h1>Request companionship</h1>
    <p class="lead">Tell us a little about what you are looking for and we will get back to you within a few working days. There is no obligation and no charge for the first conversation.</p>

    <div class="split" style="margin-top:44px;align-items:start">
      <div>
        <h2>Speak to a person</h2>
        <p>Some things are easier to say out loud. If you would rather talk than type, please call us or send a WhatsApp message.</p>
        <p style="font-size:1.35rem;font-weight:700;margin-bottom:.3em">
          <a href="tel:+442476000000">024 7600 0000</a>
        </p>
        <p class="hint">Monday to Friday, 9am–5pm. If we miss you, we will call back.</p>

        <div class="btn-row" style="margin:18px 0 24px">
          <a class="btn btn-whatsapp"
             href="https://wa.me/442476000000?text=Hello%20The%20Companion%20Circle%2C%20I%20would%20like%20to%20enquire%20about%20companionship."
             target="_blank" rel="noopener noreferrer"
             aria-label="Chat with us on WhatsApp (opens in a new tab)">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.13h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.36c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.19 8.19 0 0 1 2.42 5.83c0 4.54-3.7 8.24-8.25 8.24zm4.52-6.17c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.17-.47-.29z"/>
            </svg>
            Chat on WhatsApp
          </a>
        </div>
        <p class="hint"><strong>WhatsApp is not for emergencies.</strong> If someone is in immediate danger, call 999. For urgent mental health support, contact NHS 111. The Companion Circle is not an emergency service. WhatsApp messages are answered during office hours.</p>

        <p>Email: <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a></p>
        <p>We are based in Coventry and visit across the city. Full postal address to be confirmed.</p>

        <div class="notice" style="margin-top:24px">
          <p><strong>If someone is in immediate danger, call 999.</strong> For urgent mental health support, contact NHS 111. The Companion Circle is not an emergency service.</p>
        </div>

        <!-- ============================================================
             INTERACTIVE MAP — FIND US IN COVENTRY
             Placed below the contact details and above the enquiry form.
             No invented office address is displayed.
             ============================================================ -->
        <section class="map-block" aria-labelledby="map-heading">
          <h2 id="map-heading">Find Us in Coventry</h2>
          <p>The Companion Circle supports older people and their families across Coventry. Explore the map to see the area we serve.</p>

          <div class="map-shell">
            <div id="coventry-map"
                 class="coventry-map"
                 role="region"
                 aria-label="Interactive map centred on Coventry city centre, showing the area served by The Companion Circle">
              <p class="map-fallback">
                The interactive map needs JavaScript. You can still
                <a href="https://www.openstreetmap.org/?mlat=52.4081&amp;mlon=-1.5106#map=12/52.4081/-1.5106" target="_blank" rel="noopener noreferrer">view Coventry on OpenStreetMap</a>
                or use the directions link below.
              </p>
            </div>
          </div>

          <p class="map-caption">Supporting older people and families across Coventry.</p>
          <p class="map-hint">The shaded circle shows the approximate part of Coventry we serve. Use the <strong>+</strong> and <strong>−</strong> buttons to zoom and drag to move around; keyboard users can focus the map and use the arrow keys. Select the marker for details and directions.</p>

          <div class="btn-row">
            <a class="btn btn-outline"
               href="https://www.google.com/maps/dir/?api=1&amp;destination=52.4081%2C-1.5106"
               target="_blank" rel="noopener noreferrer">
              Get directions on Google Maps
              <span class="sr-only">(opens in a new tab)</span>
            </a>
          </div>

          <p class="map-hint">No public office address is shown because none has been confirmed. Companionship visits and meetings are arranged individually across the city — please contact us by phone, WhatsApp or email.</p>
        </section>

        <h2 style="margin-top:2em">Prefer to write?</h2>
        <p>Use the form and we will reply by your preferred method. You can ask a family member or friend to complete it with you.</p>
      </div>

      <div class="form-wrap">
        <div class="form-success" id="enq-success" hidden tabindex="-1" role="status">
          <h3>Thank you — your enquiry is with us</h3>
          <p>One of our coordinators will be in touch within a few working days using the contact method you chose.</p>
          <p>If you would like to speak to someone sooner, please call <a href="tel:+442476000000">024 7600 0000</a> or <a href="https://wa.me/442476000000?text=Hello%20The%20Companion%20Circle%2C%20I%20would%20like%20to%20enquire%20about%20companionship." target="_blank" rel="noopener noreferrer">message us on WhatsApp</a>.</p>
          <p class="hint">(Demo note: connect this form to your secure backend, CRM or form service. Do not store personal data in the browser.)</p>
        </div>

        <form class="form-grid" data-form novalidate>
          <p class="form-status full" role="alert" hidden></p>

          <div class="field full">
            <label for="e-name">Your name <span class="req">(required)</span></label>
            <input id="e-name" name="name" type="text" autocomplete="name" required aria-describedby="e-name-err">
            <p class="error" id="e-name-err" hidden>Please enter your name.</p>
          </div>

          <div class="field">
            <label for="e-phone">Contact telephone number <span class="req">(required)</span></label>
            <input id="e-phone" name="phone" type="tel" autocomplete="tel" required aria-describedby="e-phone-err">
            <p class="error" id="e-phone-err" hidden>Please enter a telephone number we can reach you on.</p>
          </div>

          <div class="field">
            <label for="e-email">Email address <span class="req">(optional)</span></label>
            <input id="e-email" name="email" type="email" autocomplete="email" aria-describedby="e-email-err">
            <p class="error" id="e-email-err" hidden>Please check the email address and try again.</p>
          </div>

          <fieldset class="full">
            <legend class="req" style="font-weight:700;color:var(--navy);margin-bottom:10px">Who is this enquiry for? <span class="req">(required)</span></legend>
            <div class="radio-group">
              <label><input type="radio" name="subject" value="myself" required> For myself</label>
              <label><input type="radio" name="subject" value="relative" required> For a relative or friend</label>
            </div>
          </fieldset>

          <div class="field">
            <label for="e-area">General area or postcode</label>
            <input id="e-area" name="area" type="text" placeholder="e.g. Earlsdon, CV5" autocomplete="address-level2">
          </div>

          <div class="field">
            <label for="e-type">Preferred companionship type</label>
            <select id="e-type" name="type">
              <option value="">Please choose (optional)</option>
              <option>One-to-one companionship</option>
              <option>Friendly home visits</option>
              <option>Telephone companionship</option>
              <option>Social activities</option>
              <option>Accompanied walks and outings</option>
              <option>Shopping companionship</option>
              <option>Appointment accompaniment</option>
              <option>Hobbies, games and conversation</option>
              <option>Not sure yet</option>
            </select>
          </div>

          <div class="field">
            <label for="e-method">Preferred contact method</label>
            <select id="e-method" name="method">
              <option>Telephone</option>
              <option>Email</option>
              <option>WhatsApp</option>
              <option>Either is fine</option>
            </select>
          </div>

          <div class="field">
            <label for="e-times">Preferred days and times</label>
            <input id="e-times" name="times" type="text" placeholder="e.g. Tuesday and Thursday mornings">
          </div>

          <div class="field full">
            <label for="e-notes">Anything else we should know? <span class="req">(optional)</span></label>
            <textarea id="e-notes" name="notes" placeholder="Interests, hobbies, what you are hoping for. Please do not include detailed medical information."></textarea>
          </div>

          <div class="checkbox-field full">
            <input id="e-consent" name="consent" type="checkbox" required aria-describedby="e-consent-err">
            <label for="e-consent">I agree that The Companion Circle may contact me about this enquiry, and I have read the <a href="#/privacy">privacy policy</a>. <span class="req">(required)</span></label>
          </div>
          <p class="error full" id="e-consent-err" hidden>Please confirm you are happy for us to contact you.</p>

          <div class="hp" aria-hidden="true">
            <label for="e-website">Leave this field empty</label>
            <input id="e-website" name="website" type="text" tabindex="-1" autocomplete="off">
          </div>

          <div class="full">
            <button class="btn btn-primary" type="submit">Send my enquiry</button>
            <p class="hint" style="margin-top:12px">We only collect what we need to respond. Please do not send medical or sensitive information through this form.</p>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     M. PRIVACY POLICY
     ============================================================ -->
<section class="page" id="page-privacy" data-name="Privacy policy"
  data-title="Privacy Policy | The Companion Circle Coventry"
  data-desc="How The Companion Circle collects, uses and protects personal information, and your rights under UK data protection law."
  data-path="privacy/">
  <div class="wrap section prose">
    <p class="eyebrow">Legal</p>
    <h1>Privacy policy</h1>
    <div class="notice"><p><strong>Template notice:</strong> this policy is a starting point. It should be reviewed and adapted by a qualified data protection adviser before publication, and must reflect the organisation's actual processing activities.</p></div>
    <p>This policy explains what personal information The Companion Circle collects, why we collect it, how we look after it and what rights you have. We are the data controller for the information described here.</p>

    <h2>What we collect</h2>
    <ul>
      <li><strong>Enquiry information:</strong> name, telephone number, email address, whether the enquiry is for you or a relative, general area or postcode, preferred companionship type and contact method, preferred days and times, and any optional notes you choose to provide.</li>
      <li><strong>Volunteer information:</strong> name, email, telephone, location, availability, interests, relevant experience and preferred role.</li>
      <li><strong>Service records:</strong> where companionship goes ahead, we keep limited records of arrangements, contact and any concerns raised.</li>
      <li><strong>Technical information:</strong> basic, aggregated information about how the website is used, if analytics are enabled (see our <a href="#/cookies">cookie policy</a>).</li>
    </ul>

    <h2>What we do not collect through the website</h2>
    <p>We do not ask for detailed medical information, health records, financial details or other sensitive personal data through the general enquiry or volunteer forms. If we need to discuss something sensitive, we will do it privately and only where there is a clear reason.</p>

    <h2>Why we use your information</h2>
    <ul>
      <li>To respond to your enquiry and arrange companionship</li>
      <li>To assess volunteer applications and carry out checks</li>
      <li>To keep people safe, including safeguarding and welfare concerns</li>
      <li>To meet our legal and regulatory obligations</li>
      <li>To improve our services, using aggregated information where possible</li>
    </ul>

    <h2>Our lawful bases</h2>
    <p>Depending on the activity, we rely on <strong>consent</strong> (for example, to contact you about an enquiry), <strong>legitimate interests</strong> (running and improving our service safely), <strong>contract</strong> (where we have agreed to provide companionship) and <strong>legal obligation</strong> (for example, safeguarding or accounting records).</p>

    <h2>How long we keep it</h2>
    <p>We keep enquiry information only as long as needed to deal with the enquiry and any resulting arrangement. Volunteer records are kept for the duration of volunteering plus a reasonable period afterwards. Safeguarding records may be kept longer where necessary. We review retention regularly.</p>

    <h2>Who we share it with</h2>
    <p>We do not sell personal information. We may share limited information with:</p>
    <ul>
      <li>Companions or volunteers, only as needed for an arrangement</li>
      <li>Trusted service providers who support our systems, under contract</li>
      <li>Statutory agencies, where there is a safeguarding or legal duty to do so</li>
    </ul>

    <h2>Your rights</h2>
    <p>You have the right to access your personal information, ask for it to be corrected, ask for it to be deleted, restrict or object to certain processing, and receive a portable copy of information you provided. Where processing is based on consent, you can withdraw it at any time.</p>
    <p>To exercise any of these rights, contact us at <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a>. If you are unhappy with our response, you can complain to the Information Commissioner's Office (ICO) at <a href="https://ico.org.uk" rel="noopener">ico.org.uk</a>.</p>

    <h2>Security</h2>
    <p>We use appropriate technical and organisational measures to protect personal information, including restricted access, secure storage and staff training. No system is completely secure, but we take our responsibilities seriously.</p>

    <h2>Contact</h2>
    <p>For any privacy question, please contact us at <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a> or call <a href="tel:+442476000000">024 7600 0000</a>.</p>
  </div>
</section>

<!-- ============================================================
     N. COOKIE POLICY
     ============================================================ -->
<section class="page" id="page-cookies" data-name="Cookie policy"
  data-title="Cookie Policy | The Companion Circle Coventry"
  data-desc="How this website uses cookies and similar technologies, and how you can manage them."
  data-path="cookies/">
  <div class="wrap section prose">
    <p class="eyebrow">Legal</p>
    <h1>Cookie policy</h1>
    <div class="notice"><p><strong>Template notice:</strong> review this policy with a data protection adviser before publishing, and update it to match the cookies actually used on the live site.</p></div>

    <h2>What cookies are</h2>
    <p>Cookies are small files stored on your device when you visit a website. They can help a site work properly, remember your preferences, or understand how people use it.</p>

    <h2>Cookies we use</h2>
    <p>This website is designed to work with <strong>essential cookies only</strong>. These are necessary for basic functions such as remembering your cookie choice or keeping a form session secure. They do not track you across other websites.</p>
    <p>If analytics are added in future, they will only be set with your consent, and this page will be updated to list them clearly.</p>

    <h2>Third-party content</h2>
    <p>If we embed third-party content such as maps or videos, those providers may set their own cookies. Where possible, we use privacy-enhanced versions that do not set cookies until you interact with them.</p>

    <h2>Managing cookies</h2>
    <p>You can control cookies through your browser settings. Most browsers let you block cookies, delete existing ones, or be alerted when a cookie is set. Blocking essential cookies may affect how parts of this site work.</p>
    <ul>
      <li>Chrome: Settings → Privacy and security → Cookies</li>
      <li>Safari: Settings → Privacy → Manage Website Data</li>
      <li>Edge: Settings → Cookies and site permissions</li>
      <li>Firefox: Settings → Privacy &amp; Security</li>
    </ul>

    <h2>More information</h2>
    <p>For independent advice about cookies and online privacy, see the Information Commissioner's Office at <a href="https://ico.org.uk" rel="noopener">ico.org.uk</a>.</p>
    <p>Questions? Email <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a>.</p>
  </div>
</section>

<!-- ============================================================
     O. SAFEGUARDING POLICY
     ============================================================ -->
<section class="page" id="page-safeguarding" data-name="Safeguarding policy"
  data-title="Safeguarding Policy | The Companion Circle Coventry"
  data-desc="Our safeguarding commitment: safe recruitment, DBS checks, training, confidentiality, consent, complaints and how to report a concern."
  data-path="safeguarding/">
  <div class="wrap section prose">
    <p class="eyebrow">Trust and safety</p>
    <h1>Safeguarding policy</h1>
    <p>The Companion Circle is committed to the safety and wellbeing of every older person we support, and to protecting them from abuse, neglect and harm. Safeguarding is everyone's responsibility.</p>

    <h2>Our safeguarding commitment</h2>
    <ul>
      <li>We take all concerns seriously, however small they seem.</li>
      <li>We listen to the person concerned and respect their wishes wherever possible.</li>
      <li>We act promptly and record what we do.</li>
      <li>We work with adult social care and other agencies where the law requires or the risk justifies it.</li>
    </ul>

    <h2>Safer recruitment</h2>
    <p>Everyone who applies to be a companion completes an application form, provides references, and undergoes identity checks. An appropriate Disclosure and Barring Service (DBS) check is carried out before any placement. We do not place a volunteer until all checks are satisfactory.</p>

    <h2>Training and supervision</h2>
    <p>Companions complete safeguarding training covering recognising concerns, boundaries, confidentiality and how to report. Each companion has a named coordinator they can contact with any worry, however minor.</p>

    <h2>Boundaries</h2>
    <p>Companions provide company only. They do not provide personal care, administer medication, handle money, or make decisions on someone's behalf. Clear boundaries protect both the member and the companion.</p>

    <h2>Confidentiality and consent</h2>
    <p>We keep personal information confidential and share it only where necessary for safety, with the person's consent where they have capacity to give it. If someone lacks capacity, we act in their best interests and involve those with legal authority where appropriate.</p>

    <h2>Reporting a concern</h2>
    <p>If you are worried about the safety or wellbeing of a member, please contact us immediately:</p>
    <ul>
      <li>Call <a href="tel:+442476000000">024 7600 0000</a> and ask for the safeguarding lead</li>
      <li>Email <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a> with "Safeguarding" in the subject line</li>
    </ul>
    <p>If someone is in immediate danger, call <strong>999</strong>. For urgent concerns about an adult at risk, contact Coventry City Council's adult social care team.</p>

    <h2>Complaints</h2>
    <p>We welcome complaints — they help us improve. Contact the coordinator in the first instance. We will acknowledge your complaint promptly, investigate it fairly and tell you the outcome. If you remain unhappy, you can ask for the matter to be escalated.</p>

    <h2>What we are not</h2>
    <p>The Companion Circle provides companionship, not regulated personal care or nursing. We are not registered with the Care Quality Commission and we do not describe ourselves as a care provider. Where someone needs regulated care, we will say so and help them find appropriate support.</p>

    <div class="notice" style="margin-top:36px"><p><strong>Template notice:</strong> this policy is a starting point and should be reviewed against current statutory guidance, including Working Together to Safeguard Children and the Care Act 2014, and adopted by the organisation's trustees or directors.</p></div>
  </div>
</section>

<!-- ============================================================
     P. ACCESSIBILITY STATEMENT
     ============================================================ -->
<section class="page" id="page-accessibility" data-name="Accessibility statement"
  data-title="Accessibility Statement | The Companion Circle Coventry"
  data-desc="Our commitment to accessible web design, targeting WCAG 2.2 AA, and how to tell us if something is difficult to use."
  data-path="accessibility/">
  <div class="wrap section prose">
    <p class="eyebrow">Accessibility</p>
    <h1>Accessibility statement</h1>
    <p>We want this website to be usable by everyone, including people with visual, hearing, motor or cognitive impairments, and people who are not confident with technology.</p>

    <h2>Our target</h2>
    <p>We aim to meet the Web Content Accessibility Guidelines (WCAG) version 2.2 at Level AA. This is an ongoing commitment rather than a one-off achievement.</p>

    <h2>What we have done</h2>
    <ul>
      <li>Used a minimum body text size of 18px with generous line spacing</li>
      <li>Chosen colour combinations with strong contrast</li>
      <li>Made every interactive element reachable and usable by keyboard</li>
      <li>Provided clearly visible focus indicators</li>
      <li>Written meaningful HTML headings and landmarks for screen readers</li>
      <li>Labelled every form field and provided clear, plain-English error messages</li>
      <li>Used large buttons and touch targets of at least 44 by 44 pixels</li>
      <li>Included descriptive alternative text for images, or marked decorative images as decorative</li>
      <li>Respected the operating system's "reduce motion" setting</li>
      <li>Made the layout fully responsive, from small phones to large screens</li>
      <li>Kept the telephone number visible in the header on every page</li>
      <li>Avoided flashing content, autoplay media and complicated menus</li>
    </ul>

    <h2>Known limitations</h2>
    <ul>
      <li>Photography is currently represented by placeholders; alt text will be written for every real image before publication.</li>
      <li>The interactive map on the Contact page uses OpenStreetMap tiles. A text alternative and a directions link are provided alongside it.</li>
      <li>Some third-party embedded content (such as maps) may not fully meet our accessibility standards. We provide equivalent contact information in text form.</li>
      <li>This demonstration site uses JavaScript for page navigation. The production site publishes each page at its own permanent URL.</li>
    </ul>

    <h2>Adjusting your device</h2>
    <p>You can zoom the page using Ctrl and + (or Cmd and + on a Mac). Your browser's settings can also increase text size, change colours and enable high-contrast modes. If you use a screen reader, all content should be announced in a logical order.</p>

    <h2>Tell us if something is difficult</h2>
    <p>If you find any part of this website hard to use, please tell us. We will do our best to fix it and to give you the information you need in another way.</p>
    <p>Email <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a> or call <a href="tel:+442476000000">024 7600 0000</a>.</p>

    <h2>Enforcement</h2>
    <p>If you are not satisfied with our response, you can contact the Equality Advisory and Support Service (EASS) for advice about your rights under the Equality Act 2010.</p>

    <p class="hint" style="margin-top:34px">This statement was prepared for a demonstration website and should be reviewed alongside a formal accessibility audit before launch.</p>
  </div>
</section>

<!-- ============================================================
     Q. TERMS AND CONDITIONS
     ============================================================ -->
<section class="page" id="page-terms" data-name="Terms and conditions"
  data-title="Terms and Conditions | The Companion Circle Coventry"
  data-desc="Terms governing use of The Companion Circle website and the basis on which companionship enquiries are made."
  data-path="terms/">
  <div class="wrap section prose">
    <p class="eyebrow">Legal</p>
    <h1>Terms and conditions</h1>
    <div class="notice"><p><strong>Template notice:</strong> these terms are a starting point only and should be reviewed by a qualified legal adviser before publication.</p></div>

    <h2>Use of this website</h2>
    <p>By using this website you agree to these terms. The website is provided for general information about The Companion Circle and our companionship services in Coventry.</p>

    <h2>No professional advice</h2>
    <p>Nothing on this website constitutes medical, legal, financial or social care advice. If you need regulated care or medical support, please contact your GP or Coventry City Council's adult social care team. In an emergency, call 999.</p>

    <h2>Enquiries are not a contract</h2>
    <p>Submitting an enquiry or volunteer application does not create a contract between you and The Companion Circle. Any companionship arrangement is subject to a separate discussion, suitability assessment and written agreement.</p>

    <h2>Accuracy of information</h2>
    <p>We take care to keep information accurate and up to date, but we do not guarantee that everything on this website is complete or current. Event listings, where shown, are only published once confirmed. The map is provided for general orientation and does not represent a precise service boundary.</p>

    <h2>Acceptable use</h2>
    <p>You must not misuse this website, attempt to gain unauthorised access to any part of it, submit false information, or use it to harass or harm another person.</p>

    <h2>Intellectual property</h2>
    <p>Unless otherwise stated, the text, design and graphics on this website belong to The Companion Circle. You may view and print pages for personal, non-commercial use. You may not reproduce content without permission. Map tiles are provided by OpenStreetMap contributors under their own licence.</p>

    <h2>Third-party links</h2>
    <p>We may link to other organisations' websites for convenience. We are not responsible for the content or practices of those sites.</p>

    <h2>Limitation of liability</h2>
    <p>To the extent permitted by law, we are not liable for any loss arising from use of this website or reliance on its general information. Nothing in these terms limits liability for death or personal injury caused by negligence, or for fraud.</p>

    <h2>Governing law</h2>
    <p>These terms are governed by the law of England and Wales, and any disputes will be subject to the exclusive jurisdiction of the courts of England and Wales.</p>

    <h2>Contact</h2>
    <p>Questions about these terms? Email <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a> or call <a href="tel:+442476000000">024 7600 0000</a>.</p>
  </div>
</section>

</main>

<!-- ============================ FOOTER ============================ -->
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div style="margin-top: -17px;">
        <div class="footer-brand">
          <svg width="50" height="50" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
            <!-- navy disc -->
            <circle cx="32" cy="32" r="31" fill="#16324F"/>

            <!-- two interlocking rings -->
            <circle cx="25.6" cy="26" r="9.4" fill="none" stroke="#C9A227" stroke-width="2.3"/>
            <circle cx="38.4" cy="26" r="9.4" fill="none" stroke="#A8C0A0" stroke-width="2.3"/>

            <!-- heart lock at the crossing point -->
            <path d="M32 38
                    C32 38 27 35 27 31.6
                    C27 29.7 28.4 28.3 30.1 28.3
                    C31.2 28.3 32 29 32 29
                    C32 29 32.8 28.3 33.9 28.3
                    C35.6 28.3 37 29.7 37 31.6
                    C37 35 32 38 32 38 Z"
                  fill="#FBF7EF" stroke="#16324F" stroke-width="0.9" stroke-linejoin="round"/>

            <!-- TTC signature -->
            <text x="32.9" y="51.5"
                  text-anchor="middle"
                  font-family="Lora, Georgia, 'Times New Roman', serif"
                  font-size="9"
                  font-weight="600"
                  letter-spacing="1.6"
                  fill="#FBF7EF">TTC</text>
          </svg>
          The Companion Circle
        </div>
        <p style="font-size:1rem;max-width:34ch">Bringing friendship, care and connection to older people across Coventry.</p>
        <div class="footer-contact" style="margin-top:20px">
          <p><a href="tel:+442476000000">024 7600 0000</a></p>
          <p>
            <a href="https://wa.me/442476000000?text=Hello%20The%20Companion%20Circle%2C%20I%20would%20like%20to%20enquire%20about%20companionship."
               target="_blank" rel="noopener noreferrer"
               aria-label="Chat on WhatsApp (opens in a new tab)">
              WhatsApp: 024 7600 0000
            </a>
          </p>
          <p><a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a></p>
          <p>Monday to Friday, 9am–5pm</p>
        </div>
      </div>

      <div>
        <h3>Explore</h3>
        <ul>
          <li><a href="#/home">Home</a></li>
          <li><a href="#/about">About us</a></li>
          <li><a href="#/services">Our services</a></li>
          <li><a href="#/individual-companionship">Individual companionship</a></li>
          <li><a href="#/activities">Activities and events</a></li>
          <!-- <li><a href="#/coventry">Our community in Coventry</a></li> -->
          <!-- <li><a href="#/blog">Blog and resources</a></li> -->
          <li><a href="#/faqs">Frequently asked questions</a></li>
        </ul>
      </div>

      <div>
        <h3>Get involved</h3>
        <ul>
          <!-- <li><a href="#/volunteer">Become a volunteer</a></li> -->
          <li><a href="#/families">For families and carers</a></li>
          <li><a href="#/testimonials">Testimonials</a></li>
          <li><a href="#/contact">Contact us</a></li>
          <li><a href="#/contact">Request companionship</a></li>
        </ul>
      </div>

      <div>
        <h3>Policies</h3>
        <ul>
          <li><a href="#/privacy">Privacy policy</a></li>
          <li><a href="#/cookies">Cookie policy</a></li>
          <li><a href="#/safeguarding">Safeguarding policy</a></li>
          <li><a href="#/accessibility">Accessibility statement</a></li>
          <li><a href="#/terms">Terms and conditions</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>© <span id="year">2025</span> The Companion Circle.</p>
      <p>Companionship only. Not a regulated care provider and not registered with the CQC.</p>
    </div>
  </div>
</footer>

<!-- ============================ FLOATING WHATSAPP BUTTON ============================ -->
<a class="whatsapp-float"
   href="https://wa.me/442476000000?text=Hello%20The%20Companion%20Circle%2C%20I%20would%20like%20to%20enquire%20about%20companionship."
   target="_blank" rel="noopener noreferrer"
   aria-label="Chat with us on WhatsApp (opens in a new tab)">
  <span class="tooltip" aria-hidden="true">Chat on WhatsApp</span>
  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.13h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.36c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.19 8.19 0 0 1 2.42 5.83c0 4.54-3.7 8.24-8.25 8.24zm4.52-6.17c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.17-.47-.29z"/>
  </svg>
</a>

<noscript>
  <div class="noscript-note">
    <p><strong>JavaScript is switched off.</strong> All pages are shown one after another below. In production, each page has its own permanent web address.</p>
    <style>.page{display:block !important}</style>
  </div>
</noscript>

<!-- Leaflet JS (loaded before the site script so the map can initialise) -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<script>
(function () {
  "use strict";

  /* ============================================================
     ROUTER
     ============================================================ */
  var BASE = "https://www.thecompanioncircle.org.uk/";
  var pages = Array.prototype.slice.call(document.querySelectorAll(".page"));
  var navLinks = Array.prototype.slice.call(document.querySelectorAll("[data-nav]"));
  var titleEl = document.querySelector("title");
  var descEl = document.querySelector('meta[name="description"]');
  var canonEl = document.querySelector('link[rel="canonical"]');
  var announcer = document.getElementById("route-announcer");
  var main = document.getElementById("main");

  var slugs = pages.map(function (p) { return p.id.replace("page-", ""); });

  function slugFromHash() {
    var h = window.location.hash.replace(/^#\/?/, "").replace(/\/+$/, "");
    return h || "home";
  }

  function render() {
    var slug = slugFromHash();
    if (slugs.indexOf(slug) === -1) { slug = "home"; }

    var target = document.getElementById("page-" + slug);
    if (!target) { return; }

    pages.forEach(function (p) {
      p.classList.toggle("is-active", p === target);
    });

    document.title = target.getAttribute("data-title") || "The Companion Circle";
    if (descEl) { descEl.setAttribute("content", target.getAttribute("data-desc") || ""); }
    if (canonEl) { canonEl.setAttribute("href", BASE + (target.getAttribute("data-path") || "")); }

    navLinks.forEach(function (link) {
      if (link.getAttribute("data-nav") === slug) {
        link.setAttribute("aria-current", "page");
      } else {
        link.removeAttribute("aria-current");
      }
    });

    if (announcer) {
      announcer.textContent = "Page loaded: " + (target.getAttribute("data-name") || slug);
    }

    main.focus({ preventScroll: true });
    window.scrollTo(0, 0);

    closeMobileNav();

    /* Map is only built once the Contact page is visible, so it sizes correctly */
    if (slug === "contact") { initContactMap(); }
  }

  window.addEventListener("hashchange", render);

  /* Skip link — move focus without breaking the router */
  var skip = document.querySelector(".skip-link");
  if (skip) {
    skip.addEventListener("click", function (e) {
      e.preventDefault();
      main.focus();
      main.scrollIntoView();
    });
  }

  /* ============================================================
     MOBILE NAVIGATION
     ============================================================ */
  var header = document.getElementById("site-header");
  var navToggle = document.getElementById("nav-toggle");

  function closeMobileNav() {
    header.classList.remove("nav-open");
    if (navToggle) { navToggle.setAttribute("aria-expanded", "false"); }
  }

  if (navToggle) {
    navToggle.addEventListener("click", function () {
      var open = header.classList.toggle("nav-open");
      navToggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { closeMobileNav(); }
  });

  document.addEventListener("click", function (e) {
    if (!header.contains(e.target)) { closeMobileNav(); }
  });

  /* ============================================================
     FORM HANDLING
     ============================================================ */
  function isValidEmail(v) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
  }
  function isValidPhone(v) {
    return (v.replace(/[^\d]/g, "").length >= 10);
  }

  function enhanceForm(form) {
    var started = Date.now();
    var status = form.querySelector(".form-status");
    var wrap = form.closest(".form-wrap");
    var success = wrap ? wrap.querySelector(".form-success") : null;

    form.addEventListener("submit", function (e) {
      e.preventDefault();

      /* Honeypot */
      var hp = form.querySelector('input[name="website"]');
      if (hp && hp.value.trim() !== "") { return; }

      /* Naive timing check (bots submit instantly) */
      if (Date.now() - started < 1500) { return; }

      var firstInvalid = null;
      var fields = form.querySelectorAll("input, select, textarea");

      Array.prototype.forEach.call(fields, function (f) {
        if (f.name === "website" || f.type === "submit" || f.type === "button") { return; }
        if (f.type === "radio") { return; }

        var field = f.closest(".field");
        var err = field ? field.querySelector(".error") : null;
        var bad = false;

        if (f.required) {
          if (f.type === "checkbox") { bad = !f.checked; }
          else { bad = !f.value.trim(); }
        }
        if (!bad && f.type === "email" && f.value.trim()) { bad = !isValidEmail(f.value.trim()); }
        if (!bad && f.type === "tel" && f.value.trim()) { bad = !isValidPhone(f.value.trim()); }

        if (bad) {
          f.setAttribute("aria-invalid", "true");
          if (err) { err.hidden = false; }
          if (!firstInvalid) { firstInvalid = f; }
        } else {
          f.removeAttribute("aria-invalid");
          if (err) { err.hidden = true; }
        }
      });

      /* Radio groups */
      var radios = form.querySelectorAll('input[type="radio"][required]');
      if (radios.length) {
        var groups = {};
        Array.prototype.forEach.call(radios, function (r) {
          groups[r.name] = groups[r.name] || false;
          if (r.checked) { groups[r.name] = true; }
        });
        Object.keys(groups).forEach(function (name) {
          if (!groups[name]) {
            var first = form.querySelector('input[name="' + name + '"]');
            if (first && !firstInvalid) { firstInvalid = first; }
            var group = first ? first.closest("fieldset") : null;
            if (group) { group.setAttribute("aria-invalid", "true"); }
          } else {
            var g = form.querySelector('input[name="' + name + '"]');
            if (g) {
              var fs = g.closest("fieldset");
              if (fs) { fs.removeAttribute("aria-invalid"); }
            }
          }
        });
      }

      if (firstInvalid) {
        if (status) {
          status.textContent = "Please check the highlighted fields and try again.";
          status.hidden = false;
        }
        firstInvalid.focus();
        return;
      }

      if (status) { status.hidden = true; }

      /* SUCCESS — in production, POST to your secure backend here. */
      form.hidden = true;
      if (success) {
        success.hidden = false;
        success.focus();
      }
    });
  }

  Array.prototype.forEach.call(document.querySelectorAll("form[data-form]"), enhanceForm);

  /* ============================================================
     INTERACTIVE MAP — CONTACT PAGE
     Leaflet + OpenStreetMap. No API key, no invented office address.
     ============================================================ */
  var contactMap = null;

  function initContactMap() {
    var el = document.getElementById("coventry-map");
    if (!el) { return; }

    /* If already built, just re-measure (the page may have been hidden) */
    if (contactMap) {
      window.setTimeout(function () { contactMap.invalidateSize(); }, 0);
      return;
    }

    /* If Leaflet failed to load, leave the accessible fallback text in place */
    if (typeof window.L === "undefined") { return; }

    var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var centre = [52.4081, -1.5106]; /* Coventry city centre */

    el.innerHTML = "";

    contactMap = window.L.map(el, {
      center: centre,
      zoom: 12,
      minZoom: 9,
      maxZoom: 17,
      scrollWheelZoom: false,     /* avoids trapping page scroll */
      zoomAnimation: !reduced,
      fadeAnimation: !reduced,
      markerZoomAnimation: !reduced,
      keyboard: true
    });

    window.L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
    }).addTo(contactMap);

    /* Approximate area served — illustrative only, not a boundary */
    window.L.circle(centre, {
      radius: 6500,
      color: "#4A6B52",
      weight: 2,
      opacity: 0.55,
      fillColor: "#4A6B52",
      fillOpacity: 0.07,
      interactive: false
    }).addTo(contactMap);

    var pin = window.L.divIcon({
      className: "tcc-marker",
      html:
        '<span class="tcc-marker-pin">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' +
            '<path d="M12 20.5S4 16 4 10.6A4.6 4.6 0 0 1 12 7a4.6 4.6 0 0 1 8 3.6c0 5.4-8 9.9-8 9.9z"/>' +
          '</svg>' +
        '</span>' +
        '<span class="tcc-marker-tip"></span>',
      iconSize: [46, 61],
      iconAnchor: [23, 59],
      popupAnchor: [0, -56],
      tooltipAnchor: [0, -52]
    });

    var marker = window.L.marker(centre, {
      icon: pin,
      title: "The Companion Circle – Coventry, UK",
      alt: "The Companion Circle – Coventry, UK",
      keyboard: true
    }).addTo(contactMap);

    marker.bindTooltip("The Companion Circle – Coventry, UK", {
      permanent: true,
      direction: "top",
      className: "tcc-label",
      offset: [0, -6]
    });

    marker.bindPopup(
      '<strong>The Companion Circle – Coventry, UK</strong>' +
      'Supporting older people and families across Coventry.' +
      '<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=52.4081%2C-1.5106" target="_blank" rel="noopener noreferrer">Get directions on Google Maps</a>'
    );
  }

  /* ============================================================
     ADMIN DEMO — event listing management (front-end only)
     ============================================================ */
  var adminForm = document.getElementById("admin-form");
  var adminList = document.getElementById("admin-list");
  var demoEvents = [
    { title: "Coffee Morning", date: "To be confirmed", venue: "Community venue, Earlsdon", access: "Step-free, hearing loop" },
    { title: "Gentle Walking Group", date: "To be confirmed", venue: "Park meeting point", access: "Flat paths, benches" }
  ];

  function renderAdminList() {
    if (!adminList) { return; }
    adminList.innerHTML = "";
    demoEvents.forEach(function (ev, i) {
      var li = document.createElement("li");
      var div = document.createElement("div");
      var strong = document.createElement("strong");
      strong.textContent = ev.title;
      var meta = document.createElement("span");
      meta.textContent = ev.date + " · " + ev.venue + (ev.access ? " · " + ev.access : "");
      meta.style.fontSize = ".92rem";
      meta.style.color = "#4A4A52";
      div.appendChild(strong);
      div.appendChild(meta);

      var btn = document.createElement("button");
      btn.type = "button";
      btn.textContent = "Remove";
      btn.setAttribute("aria-label", "Remove " + ev.title);
      btn.addEventListener("click", function () {
        demoEvents.splice(i, 1);
        renderAdminList();
      });

      li.appendChild(div);
      li.appendChild(btn);
      adminList.appendChild(li);
    });
  }

  if (adminForm) {
    renderAdminList();
    adminForm.addEventListener("submit", function (e) {
      e.preventDefault();
      var t = document.getElementById("a-title");
      var d = document.getElementById("a-date");
      var v = document.getElementById("a-venue");
      var a = document.getElementById("a-access");
      if (!t.value.trim() || !d.value.trim() || !v.value.trim()) { return; }
      demoEvents.unshift({
        title: t.value.trim(),
        date: d.value.trim(),
        venue: v.value.trim(),
        access: a.value.trim()
      });
      adminForm.reset();
      renderAdminList();
      t.focus();
    });
  }

  /* ============================================================
     FOOTER YEAR
     ============================================================ */
  var yearEl = document.getElementById("year");
  if (yearEl) { yearEl.textContent = new Date().getFullYear(); }

  /* ============================================================
     INIT
     ============================================================ */
  if (!window.location.hash) {
    window.location.replace("#/home");
  }
  render();
})();
</script>
</body>
</html>