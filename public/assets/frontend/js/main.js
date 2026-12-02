/* DeshBarta – main.js (vanilla, no deps) */
(function(){
const BASE=document.currentScript.src.replace(/js\/main\.js.*$/,'');
window.DB_PLACEHOLDER=BASE+'images/placeholder.svg';
const $=(s,c=document)=>c.querySelector(s),$$=(s,c=document)=>[...c.querySelectorAll(s)];
const store={get:k=>{try{return localStorage.getItem(k)}catch(e){return null}},set:(k,v)=>{try{localStorage.setItem(k,v)}catch(e){}}};
// Theme
const root=document.documentElement;
if(store.get('theme')==='dark'||(!store.get('theme')&&matchMedia('(prefers-color-scheme: dark)').matches))root.classList.add('dark');
$$('[data-theme-toggle]').forEach(b=>b.onclick=()=>{root.classList.toggle('dark');store.set('theme',root.classList.contains('dark')?'dark':'light')});
// Font size
let fs=parseFloat(store.get('fs')||1);root.style.setProperty('--fs',fs);
$$('[data-fs]').forEach(b=>b.onclick=()=>{fs=b.dataset.fs==='+'?Math.min(fs+.05,1.25):b.dataset.fs==='-'?Math.max(fs-.05,.9):1;root.style.setProperty('--fs',fs);store.set('fs',fs)});
// Dates
const d=new Date();
$$('[data-date-en]').forEach(e=>e.textContent=d.toLocaleDateString('en-GB',{weekday:'long',day:'numeric',month:'long',year:'numeric'}));
$$('[data-date-bn]').forEach(e=>e.textContent=d.toLocaleDateString('bn-BD',{day:'numeric',month:'long',year:'numeric'}));
$$('[data-year]').forEach(e=>e.textContent=d.getFullYear());
// Mobile drawer
const dr=$('#drawer');
$$('[data-drawer-open]').forEach(b=>b.onclick=()=>{dr.classList.remove('hidden');document.body.style.overflow='hidden'});
$$('[data-drawer-close]').forEach(b=>b.onclick=()=>{dr.classList.add('hidden');document.body.style.overflow=''});
// Search overlay
const so=$('#searchOverlay');
$$('[data-search-open]').forEach(b=>b.onclick=()=>{so.classList.remove('hidden');$('input',so).focus()});
$$('[data-search-close]').forEach(b=>b.onclick=()=>so.classList.add('hidden'));
document.addEventListener('keydown',e=>{if(e.key==='Escape'){so&&so.classList.add('hidden');dr&&dr.classList.add('hidden');document.body.style.overflow=''}if(e.key==='/'&&!/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)){e.preventDefault();so&&so.classList.remove('hidden');so&&$('input',so).focus()}});
// Tabs
$$('[data-tabs]').forEach(g=>{const bs=$$('[role=tab]',g);bs.forEach(b=>b.onclick=()=>{bs.forEach(x=>{x.setAttribute('aria-selected',x===b);$('#'+x.getAttribute('aria-controls')).classList.toggle('hidden',x!==b)})})});
// Sticky header shadow + back to top + reading progress
const hdr=$('#mainNav'),btt=$('#backTop'),pg=$('#progress'),art=$('#article');
addEventListener('scroll',()=>{const y=scrollY;hdr&&hdr.classList.toggle('shadow-md',y>120);btt&&btt.classList.toggle('hidden',y<600);
 if(pg&&art){const r=art.getBoundingClientRect();pg.style.transform=`scaleX(${Math.min(1,Math.max(0,-r.top/(r.height-innerHeight)))})`}},{passive:true});
btt&&(btt.onclick=()=>scrollTo({top:0}));
// Image fallback
$$('img').forEach(i=>i.addEventListener('error',()=>{i.src=window.DB_PLACEHOLDER},{once:true}));
// Slider (photo gallery)
$$('[data-slider]').forEach(s=>{const sl=$$('[data-slide]',s),dots=$$('[data-dot]',s);let i=0;const go=n=>{i=(n+sl.length)%sl.length;sl.forEach((x,k)=>x.classList.toggle('hidden',k!==i));dots.forEach((x,k)=>x.classList.toggle('bg-white',k===i))};
 $('[data-prev]',s).onclick=()=>go(i-1);$('[data-next]',s).onclick=()=>go(i+1);dots.forEach((x,k)=>x.onclick=()=>go(k));setInterval(()=>go(i+1),6000);go(0)});
// Prayer times – city offsets (minutes from Dhaka)
const PT={fajr:'5:03 AM',dhuhr:'11:50 AM',asr:'3:35 PM',maghrib:'5:15 PM',isha:'6:33 PM',sahri:'4:57 AM',iftar:'5:15 PM'};
const OFF={Dhaka:0,Chattogram:-5,Sylhet:-7,Rajshahi:7,Khulna:3,Barishal:-1,Rangpur:5,Mymensingh:-2};
const shift=(t,m)=>{let[h,rest]=t.split(':');let[mi,ap]=rest.split(' ');h=+h%12+(ap==='PM'?12:0);let tot=h*60+ +mi+m;h=Math.floor(tot/60)%24;mi=tot%60;return`${h%12||12}:${String(mi).padStart(2,'0')} ${h<12?'AM':'PM'}`};
const ps=$('#prayerCity');
function renderPrayer(){if(!ps)return;const o=OFF[ps.value]||0;$$('[data-pt]').forEach(e=>e.textContent=shift(PT[e.dataset.pt],o));
 const now=new Date(),mins=now.getHours()*60+now.getMinutes();let next=null;
 $$('[data-prow]').forEach(r=>{r.classList.remove('is-next');const t=$('[data-pt]',r).textContent;let[h,rest]=t.split(':');let[mi,ap]=rest.split(' ');const m=(+h%12+(ap==='PM'?12:0))*60+ +mi;if(next===null&&m>mins)next=r});
 (next||$('[data-prow]')).classList.add('is-next')}
ps&&(ps.onchange=renderPrayer);renderPrayer();
// Poll
$$('[data-poll]').forEach(p=>$('form',p).onsubmit=e=>{e.preventDefault();$('form',p).classList.add('hidden');$('[data-poll-result]',p).classList.remove('hidden')});
// Newsletter
$$('[data-newsletter]').forEach(f=>f.onsubmit=e=>{e.preventDefault();f.innerHTML='<p class="text-emerald-600 font-semibold">✓ Thanks! Please check your inbox to confirm.</p>'});
// Copy link
$$('[data-copy]').forEach(b=>b.onclick=()=>{navigator.clipboard&&navigator.clipboard.writeText(location.href);b.textContent='Copied!';setTimeout(()=>b.textContent='Copy link',1500)});
// Area news district
const DIST={Dhaka:['Dhaka','Gazipur','Narayanganj','Tangail','Faridpur'],Chattogram:["Chattogram","Cox's Bazar",'Cumilla','Feni','Noakhali'],Rajshahi:['Rajshahi','Bogura','Pabna','Naogaon'],Khulna:['Khulna','Jashore','Kushtia','Satkhira'],Barishal:['Barishal','Patuakhali','Bhola'],Sylhet:['Sylhet','Moulvibazar','Habiganj','Sunamganj'],Rangpur:['Rangpur','Dinajpur','Kurigram'],Mymensingh:['Mymensingh','Jamalpur','Netrokona']};
const dv=$('#division'),ds=$('#district');dv&&(dv.onchange=()=>{ds.innerHTML='<option>Select District</option>'+(DIST[dv.value]||[]).map(x=>`<option>${x}</option>`).join('')});
// Lazy reveal
if('IntersectionObserver'in window){const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.remove('opacity-0','translate-y-3');io.unobserve(e.target)}}),{rootMargin:'0px 0px -40px'});$$('[data-reveal]').forEach(x=>{x.classList.add('opacity-0','translate-y-3','transition','duration-500');io.observe(x)})}
})();

/* ===== AJAX Live Search =====
   Expects JSON: {data:[{title,excerpt,category,image,url,author,time}]}
   Laravel: set data-endpoint="{{ route('search.ajax') }}" and return the same shape filtered by ?q=&cat=
   (static demo filters client-side). */
(function(){
const $=s=>document.querySelector(s);
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const hl=(t,q)=>{t=esc(t);if(!q)return t;const r=new RegExp('('+q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&').split(/\s+/).filter(Boolean).join('|')+')','gi');return t.replace(r,'<mark class="bg-amber-200/70 dark:bg-amber-400/30 text-inherit rounded px-0.5">$1</mark>')};
const store={get(){try{return JSON.parse(localStorage.getItem('recentSearch')||'[]')}catch(e){return[]}},set(v){try{localStorage.setItem('recentSearch',JSON.stringify(v))}catch(e){}}};
let cache=null;
async function fetchResults(endpoint,q,cat,signal){
  const isStatic=/\.json$/.test(endpoint);
  if(isStatic){if(!cache){const r=await fetch(endpoint,{signal});cache=(await r.json()).data}
    const words=q.toLowerCase().split(/\s+/).filter(Boolean);
    return cache.filter(x=>(cat==='All'||x.category===cat)&&words.every(w=>(x.title+' '+x.excerpt+' '+x.category).toLowerCase().includes(w)))}
  const r=await fetch(`${endpoint}?q=${encodeURIComponent(q)}&cat=${encodeURIComponent(cat)}`,{signal,headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}});
  return (await r.json()).data||[];
}
const cardHTML=(x,q,big)=>`<a href="${esc(x.url)}" data-result class="group flex gap-3 sm:gap-4 p-2.5 sm:p-3 rounded-xl border line hover:border-[var(--brand)] hover:shadow-md transition outline-none focus:border-[var(--brand)] aria-selected:border-[var(--brand)] aria-selected:bg-black/[.03] dark:aria-selected:bg-white/5" style="background:var(--card)">
 <div class="img-wrap shrink-0 ${big?'w-32 sm:w-44':'w-24 sm:w-32'} aspect-[4/3] !rounded-lg"><img loading="lazy" src="${esc(x.image)}" alt="" onerror="this.onerror=null;this.src=window.DB_PLACEHOLDER"></div>
 <div class="min-w-0 flex-1 flex flex-col">
  <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider brand">${esc(x.category)}</span>
  <h3 class="headline font-bold text-sm sm:text-base mt-0.5 clamp-2">${hl(x.title,q)}</h3>
  <p class="hidden sm:block text-[13px] muted mt-1 clamp-2">${hl(x.excerpt,q)}</p>
  <p class="mt-auto pt-1.5 text-[11px] muted flex flex-wrap gap-x-2"><span>${esc(x.author)}</span><span>·</span><span>${esc(x.time)}</span></p>
 </div></a>`;
const skel=n=>Array.from({length:n},()=>`<div class="flex gap-4 p-3 rounded-xl border line"><div class="skel w-28 sm:w-32 aspect-[4/3] rounded-lg"></div><div class="flex-1 space-y-2 py-1"><div class="skel h-3 w-16 rounded"></div><div class="skel h-4 w-full rounded"></div><div class="skel h-4 w-2/3 rounded"></div></div></div>`).join('');
const empty=q=>`<div class="text-center py-12"><div class="text-5xl mb-3">🔍</div><p class="font-semibold">No results for “${esc(q)}”</p><p class="text-sm muted mt-1">Try different keywords or check spelling.</p></div>`;

/* Overlay */
const form=$('#searchForm'),input=$('#searchInput');
if(form){
 const list=$('#searchList'),idle=$('#searchIdle'),spin=$('#searchSpin'),all=$('#searchAll'),ov=$('#searchOverlay');
 let cat='All',ctrl,timer,sel=-1;
 const setFilter=c=>{cat=c;document.querySelectorAll('.sf-btn').forEach(b=>{const on=b.dataset.filter===c;b.classList.toggle('bg-brand',on);b.classList.toggle('text-white',on);b.classList.toggle('!border-transparent',on)})};
 setFilter('All');
 const renderRecent=()=>{const r=store.get();$('#recentWrap').classList.toggle('hidden',!r.length);$('#recentList').innerHTML=r.map(t=>`<button type="button" data-q="${esc(t)}" class="px-3 py-1.5 rounded-full border line text-sm hover:border-[var(--brand)]">🕘 ${esc(t)}</button>`).join('')};
 const saveRecent=q=>{if(q.length<2)return;store.set([q,...store.get().filter(x=>x!==q)].slice(0,6))};
 async function run(){
  const q=input.value.trim();all.href=form.getAttribute('action')+'?q='+encodeURIComponent(q);sel=-1;
  if(q.length<2){list.innerHTML='';idle.classList.remove('hidden');renderRecent();return}
  idle.classList.add('hidden');list.innerHTML=skel(3);spin.classList.remove('hidden');
  ctrl&&ctrl.abort();ctrl=new AbortController();
  try{const res=await fetchResults(form.dataset.endpoint,q,cat,ctrl.signal);
   list.innerHTML=res.length?`<p class="text-xs muted -mb-1">${res.length} result${res.length>1?'s':''} for “<b class="text-[var(--ink)]">${esc(q)}</b>”</p>`+res.slice(0,8).map(x=>cardHTML(x,q)).join(''):empty(q);
  }catch(e){if(e.name!=='AbortError')list.innerHTML='<p class="text-center py-10 text-rose-600 text-sm">Something went wrong. Please try again.</p>'}
  spin.classList.add('hidden');
 }
 input.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(run,250)});
 document.querySelectorAll('.sf-btn').forEach(b=>b.onclick=()=>{setFilter(b.dataset.filter);run();input.focus()});
 ov.addEventListener('click',e=>{const t=e.target.closest('[data-q]');if(t){input.value=t.dataset.q;run();input.focus()}if(e.target.closest('[data-result]'))saveRecent(input.value.trim())});
 $('#clearRecent').onclick=()=>{store.set([]);renderRecent()};
 form.addEventListener('submit',()=>saveRecent(input.value.trim()));
 input.addEventListener('keydown',e=>{const items=[...list.querySelectorAll('[data-result]')];if(!items.length)return;
  if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();sel=(sel+(e.key==='ArrowDown'?1:-1)+items.length)%items.length;items.forEach((x,i)=>x.setAttribute('aria-selected',i===sel));items[sel].scrollIntoView({block:'nearest'})}
  if(e.key==='Enter'&&sel>-1){e.preventDefault();saveRecent(input.value.trim());location.href=items[sel].href}});
 document.querySelectorAll('[data-search-open]').forEach(b=>b.addEventListener('click',()=>{renderRecent();document.body.style.overflow='hidden';setTimeout(()=>input.focus(),30)}));
 document.querySelectorAll('[data-search-close]').forEach(b=>b.addEventListener('click',()=>{document.body.style.overflow=''}));
 renderRecent();
}

/* Search results page */
const pf=$('#pageSearch');
if(pf){const qi=$('#pageQ'),out=$('#pageResults'),cnt=$('#pageCount');let t;
 const go=async()=>{const q=qi.value.trim();history.replaceState(null,'','?q='+encodeURIComponent(q));if(!q){cnt.textContent='Type to search';out.innerHTML='';return}
  out.innerHTML=skel(4);const r=await fetchResults(pf.dataset.endpoint,q,'All');cnt.innerHTML=`About <b>${r.length}</b> results for “${esc(q)}”`;out.innerHTML=r.length?r.map(x=>cardHTML(x,q,true)).join(''):empty(q)};
 qi.value=new URLSearchParams(location.search).get('q')||'';pf.onsubmit=e=>{e.preventDefault();go()};qi.oninput=()=>{clearTimeout(t);t=setTimeout(go,300)};go();}
})();
