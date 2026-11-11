
(function(){
"use strict";
var $=function(s,c){return (c||document).querySelector(s)};
var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
var fmt=function(n){return "₹"+Math.round(n).toLocaleString("en-IN")};

/* Mobile menu */
var burger=$("#burger"),mMenu=$("#mobileMenu");
burger.addEventListener("click",function(){var o=mMenu.classList.toggle("open");burger.setAttribute("aria-expanded",o)});
$$("#mobileMenu a").forEach(function(a){a.addEventListener("click",function(){mMenu.classList.remove("open");burger.setAttribute("aria-expanded","false")})});

/* City marquee (duplicated track, CSS animation) */
var CITIES=[["Nagpur","HOTELS"],["Indore","HOTELS & RESORTS"],["Raipur","MULTI-OUTLET"],["Bhopal","RESTAURANTS"],["Jaipur","RESORTS"],["Lucknow","BANQUETS"],["Patna","HOTELS"],["Surat","BARS & LOUNGES"]];
var cells=CITIES.map(function(c){return "<div class='mq-cell'><span class='inner'>"+c[0]+"<small>"+c[1]+"</small></span></div>"}).join("");
$("#cityMarquee").innerHTML="<div class='marquee-track'>"+cells+"</div><div class='marquee-track' aria-hidden='true'>"+cells+"</div>";

/* Reveal on scroll — one-shot, transform/opacity only */
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}})},{threshold:.1,rootMargin:"0px 0px -5% 0px"});
$$(".rv").forEach(function(el){io.observe(el)});
setTimeout(function(){var vh=window.innerHeight;$$(".rv:not(.in)").forEach(function(el){var r=el.getBoundingClientRect();if(r.top<vh*1.4&&r.bottom>-vh*.4)el.classList.add("in")})},2400);

/* Counters */
var ioC=new IntersectionObserver(function(es){es.forEach(function(e){
  if(!e.isIntersecting)return; ioC.unobserve(e.target);
  var end=+e.target.getAttribute("data-count"),t0=null;
  function tick(ts){if(!t0)t0=ts;var p=Math.min((ts-t0)/1100,1);e.target.textContent=Math.round(end*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(tick);else e.target.textContent=end}
  requestAnimationFrame(tick);
})},{threshold:.5});
$$("[data-count]").forEach(function(el){ioC.observe(el)});

/* Decide: scrollspy + click-to-scroll */
var navBtns=$$("#decideNav button");
function setNav(id){navBtns.forEach(function(b){b.classList.toggle("active",b.getAttribute("data-target")===id)})}
navBtns.forEach(function(b){b.addEventListener("click",function(){var t=document.getElementById(b.getAttribute("data-target"));if(t)t.scrollIntoView({behavior:"smooth",block:"start"})})});
var ioS=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting)setNav(e.target.id)})},{rootMargin:"-30% 0px -55% 0px"});
$$(".decide-panels .panel").forEach(function(p){ioS.observe(p)});

/* Folio sync demo */
var MENU=[["Paneer Tikka + Butter Naan (Rest.)",640],["Bar — Lounge order",850],["Room service — Club Sandwich",320],["Minibar charge",180],["Restaurant — Dal Tadka Set",540],["Bar — Mocktail ×2",360]];
/* --- PixelGo HMS: folio base from the real daily rate injected by Blade (window.PG_RATES); falls back to the artifact demo rate 1121 --- */
var folioBase=Math.round(2*(window.PG_RATES&&+window.PG_RATES.daily||1121)*1.12),folioExtra=0,mi=0,kot=18,busy=false;
function renderFolio(){$("#folioTotal").textContent=fmt(folioBase+folioExtra);$("#kotCount").textContent=kot}
$("#fireOrder").addEventListener("click",function(){
  if(busy)return;busy=true;
  var steps=$$(".flow-step");
  steps.forEach(function(s){s.classList.remove("on")});
  steps.forEach(function(s,i){setTimeout(function(){s.classList.add("on")},i*380)});
  setTimeout(function(){
    var item=MENU[mi%MENU.length];mi++;kot++;
    var line=document.createElement("div");line.className="folio-line added";
    line.innerHTML="<span></span><span></span>";
    line.children[0].textContent=item[0];line.children[1].textContent=fmt(item[1]);
    $("#folioLines").appendChild(line);
    folioExtra+=item[1];renderFolio();busy=false;
  },1250);
});
$("#resetFolio").addEventListener("click",function(){
  folioExtra=0;kot=18;mi=0;
  $$("#folioLines .added").forEach(function(l){l.remove()});
  $$(".flow-step").forEach(function(s){s.classList.remove("on")});
  renderFolio();
});

/* Booking engine */
var RATES={
 daily:{title:"Daily stay — Room 201",sub:"Deluxe King · auto-GST invoice · guest portal access included",unit:"Nights",rate:1121,per:"/ night",min:1,max:30,start:2,note:"Checkout invoice is generated automatically — room, restaurant, bar and room service on one clean bill."},
 hourly:{title:"Hourly stay — Room 201",sub:"Transit stay · grace buffer included · readiness tracked live",unit:"Hours",rate:349,per:"/ hour",min:2,max:12,start:4,note:"Grace buffer applies automatically, and housekeeping gets a readiness alert the moment the block ends."},
 monthly:{title:"Monthly stay — Service Apartment",sub:"Long-stay · auto-rent cycle · monthly invoice generation",unit:"Months",rate:21000,per:"/ month",min:1,max:12,start:1,note:"Rent cycles and monthly invoices generate themselves — no manual billing run at month-end."}
};
/* --- PixelGo HMS: real room-type rates from the DB, injected by Blade via window.PG_RATES (room_types.daily/hourly/monthly_price); artifact demo values are the fallback --- */
if(window.PG_RATES){
  RATES.daily.rate=+window.PG_RATES.daily||RATES.daily.rate;
  RATES.hourly.rate=+window.PG_RATES.hourly||RATES.hourly.rate;
  RATES.monthly.rate=+window.PG_RATES.monthly||RATES.monthly.rate;
  if(window.PG_RATES.roomName){RATES.daily.sub=window.PG_RATES.roomName+" · auto-GST invoice · guest portal access included";}
}
var curMode="daily",curUnits=2;
function renderRate(){
  var r=RATES[curMode];
  $("#rateTitle").textContent=r.title;$("#rateSub").textContent=r.sub;
  $("#unitLabel").textContent=r.unit;$("#unitVal").textContent=curUnits;
  $("#baseRate").textContent=fmt(r.rate)+" "+r.per;
  var sub=r.rate*curUnits,gst=Math.round(sub*0.12);
  $("#subLabel").textContent=curUnits+" "+r.unit.toLowerCase()+" × "+fmt(r.rate);
  $("#subAmt").textContent=fmt(sub);$("#gstAmt").textContent=fmt(gst);$("#grandAmt").textContent=fmt(sub+gst);
  $("#rateNote").textContent=r.note;
}
$$("#modeTabs .mode-card").forEach(function(card){
  card.addEventListener("click",function(){
    $$("#modeTabs .mode-card").forEach(function(c){c.classList.remove("active")});
    card.classList.add("active");curMode=card.getAttribute("data-mode");curUnits=RATES[curMode].start;renderRate();
  });
});
$("#unitMinus").addEventListener("click",function(){curUnits=Math.max(RATES[curMode].min,curUnits-1);renderRate()});
$("#unitPlus").addEventListener("click",function(){curUnits=Math.min(RATES[curMode].max,curUnits+1);renderRate()});
renderRate();

/* Staff app phone */
var STREAMS={
 hotel:[["var(--green)","Room 204 checked in","Daily stay · Folio #8402","4m"],["var(--orange-deep)","Housekeeping — Room 112","Marked ready for check-in","9m"],["var(--blue)","KYC verified — Room 201","ID scanned at front desk","12m"]],
 restaurant:[["var(--red)","KOT fired — Table 04","2× Butter Naan, 1× Paneer Tikka","1m"],["var(--green)","Order posted to Room 201","Folio sync · ₹640","3m"],["var(--orange-deep)","KOT fired — Table 09","Dal Tadka set · Ready to serve","6m"]],
 bar:[["var(--orange)","Bar bill posted — Lounge","Charged to Room 201 · ₹850","2m"],["var(--blue)","Variant updated — Whisky 60ml","Indian bar catalogue","8m"],["var(--red)","Liquor stock alert","2 SKUs below threshold","15m"]]
};
var PSTATS={hotel:["OCCUPANCY","88% · 22/25","TODAY'S POS","₹14,850"],restaurant:["LIVE TABLES","9 of 12 seated","TODAY'S POS","₹9,640"],bar:["LOUNGE COVERS","26 guests","TODAY'S POS","₹6,210"]};
function setOutlet(o){
  $$("#outletSwitch button").forEach(function(b){b.classList.toggle("active",b.getAttribute("data-outlet")===o)});
  var p=PSTATS[o];
  $("#ps1Label").textContent=p[0];$("#ps1").textContent=p[1];$("#ps2Label").textContent=p[2];$("#ps2").textContent=p[3];
  $("#streamList").innerHTML=STREAMS[o].map(function(s){return "<div class='stream-item'><span class='ic' style='background:"+s[0]+"'><svg width='15' height='15' viewBox='0 0 24 24' fill='none' stroke='#fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'><path d='M13 2 4.5 13.5H11L9.5 22 19 10h-6.5L13 2z'/></svg></span><span><b>"+s[1]+"</b><span>"+s[2]+"</span></span><time>"+s[3]+"</time></div>"}).join("");
}
$$("#outletSwitch button").forEach(function(b){b.addEventListener("click",function(){setOutlet(b.getAttribute("data-outlet"))})});
setOutlet("hotel");
$$("#appFeats .app-feat").forEach(function(f){
  f.addEventListener("click",function(){
    $$("#appFeats .app-feat").forEach(function(x){x.classList.remove("active")});f.classList.add("active");
    var i=+f.getAttribute("data-app");
    if(i===2)setOutlet("restaurant");else if(i===3)setOutlet("bar");else setOutlet("hotel");
  });
});

/* Architecture layers */
var LAYERS=[
 {t:"Isolated vendor workspaces",d:"Hotel A's staff can never see Hotel B's data. Isolation is enforced at the platform's first layer — not bolted on later.",f:["100% data isolation between vendors","Separate staff, inventory & analytics per property","No shared credentials, ever","Scales from one hotel to a full group"]},
 {t:"Modules configured per property",d:"Each property switches on only the worlds it runs — a rooms-only hotel never wades through bar menus.",f:["PMS, POS, Bar, Resort & Banquet modules","Per-outlet menus, taxes & billing rules","One master dashboard across outlets","Real-time sync between every module"]},
 {t:"Role-based staff access",d:"Reception, waiters and housekeeping each see exactly their duties — nothing more, nothing sensitive.",f:["Limited, duty-matched permissions","Instant check-in & ID scan at the desk","KOT firing without billing access","Housekeeping task updates in real time"]}
];
function setLayer(i){
  $$("#layers .layer").forEach(function(l,j){l.classList.toggle("active",j===i)});
  $("#archTitle").textContent=LAYERS[i].t;$("#archDesc").textContent=LAYERS[i].d;
  $("#archList").innerHTML=LAYERS[i].f.map(function(x){return "<li>"+x+"</li>"}).join("");
}
$$("#layers .layer").forEach(function(l){l.addEventListener("click",function(){setLayer(+l.getAttribute("data-layer"))})});
setLayer(0);

/* Five worlds */
var WORLDS=[
 ["01","var(--orange)","Hotel & Rooms","Full property management with triple booking engine, KYC, housekeeping and car parking.","panel-book"],
 ["02","var(--red)","Restaurant & Café","Full POS with KOT, live kitchen orders and room-charge sync — manual billing eliminated.","panel-sync"],
 ["03","var(--orange-deep)","Bar & Lounge","Liquor POS with category separation, variant sizes and a preloaded Indian bar catalogue.","panel-sync"],
 ["04","var(--yellow)","Resort & Amenities","Amenities and activities billed straight to the same folio as the room.","panel-platform"],
 ["05","var(--green)","Banquet & Events","Full BEO creation with venue management, packages and auto-generated event invoices.","panel-platform"]
];
$("#worldGrid").innerHTML=WORLDS.map(function(w){return "<button type='button' class='world' data-panel='"+w[4]+"'><span class='wnum'>"+w[0]+"</span><span class='wsq' style='background:"+w[1]+";display:block'></span><h3>"+w[2]+"</h3><p>"+w[3]+"</p></button>"}).join("");
$$("#worldGrid .world").forEach(function(b){b.addEventListener("click",function(){var t=document.getElementById(b.getAttribute("data-panel"));if(t)t.scrollIntoView({behavior:"smooth",block:"start"})})});

/* Leakage calculator */
function calcLeak(){
  var o=+$("#rOrders").value,v=+$("#rValue").value,l=+$("#rLeak").value;
  $("#oOrders").textContent=o;$("#oValue").textContent=fmt(v);$("#oLeak").textContent=l+"%";
  var monthly=o*v*(l/100)*30;
  $("#leakOut").textContent=fmt(monthly);
  $("#leakYear").textContent="That's "+fmt(monthly*12)+" a year walking out unbilled.";
}
["rOrders","rValue","rLeak"].forEach(function(id){$("#"+id).addEventListener("input",calcLeak)});
calcLeak();

/* Customers switcher */
var CUST=[
 {logo:"Case study · Raipur",big:"₹40,000 recovered in unbilled restaurant orders in the first 30 days.",color:"var(--red)",text:"\"We switched from eZee six months ago. The difference is night and day — our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone.\"",who:"Hotel GM",role:"45-room multi-outlet property · Raipur case study"},
 {logo:"The Grand Residency · Nagpur",big:"Hotel, restaurant and banquet hall — three systems replaced by one screen.",color:"var(--orange-deep)",text:"\"We run a hotel, a restaurant and a banquet hall. Before PixelGo we had three different systems. Now everything is one screen — banquet invoices, food orders, room bills, all in one place.\"",who:"Rajesh Sharma",role:"GM, The Grand Residency, Nagpur"},
 {logo:"Shiv Palace Hotels · Indore",big:"Hourly booking alone pays for the subscription, every single month.",color:"#c78f00",text:"\"The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer is something no other HMS in India offers natively.\"",who:"Pankaj Kumar",role:"Owner, Shiv Palace Hotels, Indore"}
];
var custIdx=0,custTimer=null,custStart=0,custDur=6000,custPaused=false;
function setCust(i){
  custIdx=i;
  $$("#custNav button").forEach(function(x,j){x.classList.toggle("active",j===i)});
  var c=CUST[i];
  $("#custLogo").textContent=c.logo;$("#custBig").textContent=c.big;
  $("#custQuote").style.background=c.color;
  $("#custText").textContent=c.text;$("#custWho").textContent=c.who;$("#custRole").textContent=c.role;
}
function custProgressTick(ts){
  if(custPaused){custStart=ts-((+($("#custProgress").getAttribute("data-p")||0))/100*custDur)}
  var p=Math.min((ts-custStart)/custDur,1);
  $("#custProgress").style.width=(p*100)+"%";
  $("#custProgress").setAttribute("data-p",p*100);
  if(p>=1){setCust((custIdx+1)%CUST.length);custStart=ts}
  custTimer=requestAnimationFrame(custProgressTick);
}
$$("#custNav button").forEach(function(b){
  b.addEventListener("click",function(){setCust(+b.getAttribute("data-cust"));custStart=performance.now()});
});
var custSec=$("#stories");
if(custSec){
  custSec.addEventListener("mouseenter",function(){custPaused=true});
  custSec.addEventListener("mouseleave",function(){custPaused=false});
  custStart=performance.now();
  custTimer=requestAnimationFrame(custProgressTick);
}

/* Hero rotating sentence — corner-wipe swap (Mistral hero-sentence-enter/leave) */
var SENTENCES=[
 "The front desk runs the rooms. PixelGo runs everything else.",
 "Every restaurant order lands on the room folio. Automatically.",
 "Daily, hourly and monthly stays — one calendar, one bill."
];
var sentEl=$("#heroSentence"),sentIdx=0;
if(sentEl&&!window.matchMedia("(prefers-reduced-motion: reduce)").matches){
  setInterval(function(){
    sentEl.classList.remove("enter");sentEl.classList.add("leave");
    setTimeout(function(){
      sentIdx=(sentIdx+1)%SENTENCES.length;
      sentEl.textContent=SENTENCES[sentIdx];
      sentEl.classList.remove("leave");sentEl.classList.add("enter");
    },300);
  },4200);
}

/* Strings — draggable chip cloud (desktop pointers, like Mistral md:cursor-grab) */
$$(".chip").forEach(function(chip,z){
  chip.style.animationDelay=(z*0.05)+"s";
  var sx=0,sy=0,dx=0,dy=0,dragging=false;
  chip.addEventListener("pointerdown",function(e){
    if(window.innerWidth<768)return;
    dragging=true;sx=e.clientX-dx;sy=e.clientY-dy;
    chip.classList.add("dragging");
    chip.setPointerCapture(e.pointerId);
  });
  chip.addEventListener("pointermove",function(e){
    if(!dragging)return;
    dx=e.clientX-sx;dy=e.clientY-sy;
    chip.style.transform="translate("+dx+"px,"+dy+"px)";
  });
  function endDrag(){dragging=false;chip.classList.remove("dragging")}
  chip.addEventListener("pointerup",endDrag);
  chip.addEventListener("pointercancel",endDrag);
});

/* Footer language switcher */
$$("#footLang button").forEach(function(b){
  b.addEventListener("click",function(){
    $$("#footLang button").forEach(function(x){x.classList.remove("active")});
    b.classList.add("active");
  });
});

/* FAQ */
$$(".faq-item").forEach(function(item){
  var q=$(".faq-q",item),a=$(".faq-a",item);
  q.addEventListener("click",function(){
    var open=item.classList.contains("open");
    $$(".faq-item").forEach(function(x){x.classList.remove("open");$(".faq-a",x).style.maxHeight=null});
    if(!open){item.classList.add("open");a.style.maxHeight=a.scrollHeight+"px"}
  });
});

/* Demo form */
$("#demoForm").addEventListener("submit",function(e){
  e.preventDefault();
  var name=$("#fName").value.trim(),phone=$("#fPhone").value.trim(),box=$("#demoSuccess");
  if(!name||!phone){box.className="demo-success show";box.style.background="#fdeceb";box.style.borderColor="#f2b8b0";box.innerHTML="<b>Almost there —</b> please add your name and phone / WhatsApp number so the team can reach you.";return}
  box.style.background="";box.style.borderColor="";box.className="demo-success show";
  var prop=$("#fProp").value.trim()||"your property",type=$("#fType").value,city=$("#fCity").value.trim(),need=$("#fNeed").value;
  var summary="Demo request — "+name+" · "+prop+" ("+type+(city?", "+city:"")+") · Biggest pain: "+need+" · Contact: "+phone;
  box.innerHTML="<b>Request ready, "+name.split(" ")[0]+".</b><br>"+summary+"<br><br><a class='btn btn-sm' href='mailto:hello@pixelgo.live?subject="+encodeURIComponent("PixelGo HMS Demo Request — "+prop)+"&body="+encodeURIComponent(summary)+"' style='background:var(--green);border-color:var(--green)'>Send it to the PixelGo team →</a>";
  box.scrollIntoView({behavior:"smooth",block:"nearest"});
});
})();
