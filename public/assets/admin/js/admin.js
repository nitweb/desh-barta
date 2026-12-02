/* DeshBarta Admin – admin.js (vanilla, no deps) */
(function(){
const $=(s,c=document)=>c.querySelector(s),$$=(s,c=document)=>[...c.querySelectorAll(s)];
const st={get:k=>{try{return localStorage.getItem(k)}catch(e){return null}},set:(k,v)=>{try{localStorage.setItem(k,v)}catch(e){}}};
const root=document.documentElement;
// theme
$$('[data-theme-toggle]').forEach(b=>b.onclick=()=>{root.classList.toggle('dark');st.set('admin-theme',root.classList.contains('dark')?'dark':'light')});
// sidebar (mobile drawer + desktop collapse)
const sb=$('#sidebar'),ov=$('#sideOverlay');
$$('[data-side-open]').forEach(b=>b.onclick=()=>{sb.classList.remove('-translate-x-full');ov.classList.remove('hidden')});
$$('[data-side-close]').forEach(b=>b.onclick=()=>{sb.classList.add('-translate-x-full');ov.classList.add('hidden')});
// active nav
const clean=p=>p.replace(/\/+$/,'');
$$('#sidebar a.nav').forEach(a=>{if(clean(a.pathname)===clean(location.pathname))a.classList.add('active')});
// dropdowns
$$('[data-dd]').forEach(b=>{const m=$('#'+b.dataset.dd);b.onclick=e=>{e.stopPropagation();$$('[data-dd-menu]').forEach(x=>x!==m&&x.classList.add('hidden'));m.classList.toggle('hidden')}});
document.addEventListener('click',()=>$$('[data-dd-menu]').forEach(x=>x.classList.add('hidden')));
// tabs
$$('[data-tabs]').forEach(g=>{const bs=$$('[role=tab]',g);bs.forEach(b=>b.onclick=()=>bs.forEach(x=>{x.setAttribute('aria-selected',x===b);const p=$('#'+x.getAttribute('aria-controls'));p&&p.classList.toggle('hidden',x!==b)}))});
// ===== SweetAlert2 helpers (assets/js/vendor/sweetalert2.min.js) =====
const hasSwal=()=>typeof Swal!=='undefined';
const swalBase={buttonsStyling:false,reverseButtons:true,customClass:{popup:'db-swal',confirmButton:'btn btn-primary mx-1',cancelButton:'btn btn-ghost mx-1',denyButton:'btn btn-ghost mx-1'}};
window.toast=(msg,type='success')=>{if(type==='ok')type='success';
 if(hasSwal())return Swal.fire({toast:true,position:'top-end',icon:type,title:msg,showConfirmButton:false,timer:2600,timerProgressBar:true,customClass:{popup:'db-swal db-toast'}});
 const t=document.createElement('div');t.className='toast fixed top-20 right-5 z-[80] card rounded-xl shadow-xl px-4 py-3 text-sm';t.textContent=msg;document.body.appendChild(t);setTimeout(()=>t.remove(),2600)};
window.confirmAction=(opts={})=>{
 if(!hasSwal())return Promise.resolve(confirm(opts.text||'Are you sure?'));
 return Swal.fire({...swalBase,icon:opts.icon||'warning',title:opts.title||'Are you sure?',text:opts.text||"You won't be able to revert this!",showCancelButton:true,confirmButtonText:opts.ok||'Yes, delete it',cancelButtonText:'Cancel',focusCancel:true,showLoaderOnConfirm:true,
  preConfirm:()=>new Promise(r=>setTimeout(r,450))/* Laravel: return fetch(url,{method:'DELETE',headers:{'X-CSRF-TOKEN':token}}) */}).then(r=>r.isConfirmed)};
$$('form[data-demo]').forEach(f=>f.addEventListener('submit',e=>{e.preventDefault();toast(f.dataset.demo||'Saved successfully')}));
$$('[data-toast]').forEach(b=>b.addEventListener('click',()=>toast(b.dataset.toast)));
// modal
$$('[data-modal]').forEach(b=>b.onclick=()=>$('#'+b.dataset.modal).classList.remove('hidden'));
$$('[data-modal-close]').forEach(b=>b.onclick=()=>b.closest('[data-modal-root]').classList.add('hidden'));
// delete / confirm (SweetAlert2) — data-confirm="text" [data-ok="Restore"] [data-redirect="list.html"]
document.addEventListener('click',async e=>{const b=e.target.closest('[data-confirm]');if(!b)return;e.preventDefault();e.stopPropagation();
 const isDel=!b.dataset.ok;const ok=await confirmAction({title:isDel?'Delete this item?':'Are you sure?',text:b.dataset.confirm,ok:b.dataset.ok?('Yes, '+b.dataset.ok.toLowerCase()):'Yes, delete it',icon:isDel?'warning':'question'});
 if(!ok)return;
 if(b.dataset.redirect){if(hasSwal())await Swal.fire({...swalBase,icon:'success',title:'Deleted!',text:'Redirecting…',timer:1100,showConfirmButton:false});location.href=b.dataset.redirect;return}
 if(isDel){const r=b.closest('tr,[data-item],li,.flex.gap-2');if(r){r.style.transition='opacity .25s';r.style.opacity=0;setTimeout(()=>r.remove(),250)}toast('Deleted successfully')}else toast('Done')},true);
// bulk delete confirm
document.addEventListener('click',async e=>{const b=e.target.closest('#bulkBar button');if(!b)return;e.stopImmediatePropagation();const s=b.parentElement.querySelector('select').value;const n=document.getElementById('bulkCount').textContent;
 if(s==='Delete'){if(await confirmAction({title:`Delete ${n} items?`,text:'Selected items will be permanently deleted.'})){$$('tbody input[type=checkbox]:checked').forEach(c=>c.closest('tr').remove());$('#bulkBar').classList.add('hidden');toast(n+' items deleted')}}else toast('Bulk action applied')},true);
// role permissions select all
$$('[data-perm-all]').forEach(c=>c.onchange=()=>$$('[data-perm]').forEach(x=>x.checked=c.checked));
// logout confirm
$$('form[data-logout]').forEach(f=>f.addEventListener('submit',async e=>{if(!hasSwal())return;e.preventDefault();if(await confirmAction({title:'Log out?',text:'You will be returned to the sign-in screen.',ok:'Log out',icon:'question'}))f.submit()}));
// select all
$$('[data-check-all]').forEach(c=>c.onchange=()=>{const t=c.closest('table');$$('tbody input[type=checkbox]',t).forEach(x=>x.checked=c.checked);bulk(t)});
function bulk(t){const n=$$('tbody input[type=checkbox]:checked',t).length,bb=$('#bulkBar');if(bb){bb.classList.toggle('hidden',!n);$('#bulkCount').textContent=n}}
$$('table tbody input[type=checkbox]').forEach(c=>c.onchange=()=>bulk(c.closest('table')));
// table filter (client side)
$$('[data-table-search]').forEach(i=>i.oninput=()=>{const q=i.value.toLowerCase();$$('#'+i.dataset.tableSearch+' tbody tr').forEach(r=>r.classList.toggle('hidden',!r.textContent.toLowerCase().includes(q)))});
// slug + SEO preview
const title=$('#postTitle'),slug=$('#postSlug'),mt=$('#metaTitle'),md=$('#metaDesc');
const slugify=s=>s.toLowerCase().trim().replace(/[^\w\s-]/g,'').replace(/\s+/g,'-').replace(/-+/g,'-');
function seo(){if(!title)return;const t=(mt&&mt.value)||title.value||'Post title',d=(md&&md.value)||'Meta description will appear here…';
 $('#serpTitle')&&($('#serpTitle').textContent=t.slice(0,60));$('#serpUrl')&&($('#serpUrl').textContent='deshbarta.com › '+(slug.value||'post-slug'));$('#serpDesc')&&($('#serpDesc').textContent=d.slice(0,160));
 const cnt=(el,id,max)=>{const e=$('#'+id);if(!e||!el)return;const n=el.value.length;e.textContent=n+'/'+max;e.className='text-[11px] '+(n>max?'text-rose-600':n>max*.6?'text-emerald-600':'muted')};
 cnt(mt,'mtCount',60);cnt(md,'mdCount',160);cnt(title,'tCount',110);
 // score
 const kw=($('#focusKw')||{}).value||'',body=($('#editor')||{}).innerText||'';const checks=[[t.length>=30&&t.length<=60,'Meta title 30–60 chars'],[d.length>=120&&d.length<=160,'Meta description 120–160 chars'],[kw&&t.toLowerCase().includes(kw.toLowerCase()),'Focus keyword in title'],[kw&&body.toLowerCase().includes(kw.toLowerCase()),'Focus keyword in content'],[body.split(/\s+/).filter(Boolean).length>=300,'Content 300+ words'],[!!($('#featPreview')&&$('#featPreview').dataset.set),'Featured image set']];
 const ok=checks.filter(c=>c[0]).length,sc=$('#seoScore');if(sc){sc.textContent=Math.round(ok/checks.length*100);sc.parentElement.className='w-14 h-14 rounded-full grid place-items-center font-bold text-white '+(ok>=5?'bg-emerald-600':ok>=3?'bg-amber-500':'bg-rose-600');$('#seoChecks').innerHTML=checks.map(c=>`<li class="flex gap-2"><span class="${c[0]?'text-emerald-600':'text-rose-500'}">${c[0]?'●':'○'}</span>${c[1]}</li>`).join('')}
 const wc=$('#wordCount');if(wc){const w=body.split(/\s+/).filter(Boolean).length;wc.textContent=w+' words · '+Math.max(1,Math.ceil(w/200))+' min read'}}
if(title){let touched=false;slug.oninput=()=>{touched=true;seo()};title.oninput=()=>{if(!touched)slug.value=slugify(title.value);seo()};[mt,md,$('#focusKw')].forEach(e=>e&&(e.oninput=seo));$('#editor')&&$('#editor').addEventListener('input',seo);seo()}
// editor toolbar
$$('[data-cmd]').forEach(b=>b.onmousedown=e=>{e.preventDefault();const c=b.dataset.cmd;if(c==='createLink'){const u=prompt('URL');u&&document.execCommand(c,false,u)}else if(c==='insertImage'){const u=prompt('Image URL');u&&document.execCommand(c,false,u)}else document.execCommand(c,false,b.dataset.val||null);seo()});
// image upload preview + drag drop
$$('[data-upload]').forEach(z=>{const inp=$('input[type=file]',z),pv=$('#'+z.dataset.upload);
 const show=f=>{if(!f||!f.type.startsWith('image/'))return;const r=new FileReader();r.onload=()=>{pv.src=r.result;pv.classList.remove('hidden');pv.dataset.set=1;seo()};r.readAsDataURL(f)};
 inp.onchange=()=>show(inp.files[0]);z.ondragover=e=>{e.preventDefault();z.classList.add('over')};z.ondragleave=()=>z.classList.remove('over');z.ondrop=e=>{e.preventDefault();z.classList.remove('over');show(e.dataTransfer.files[0])}});
// tags input
$$('[data-tags]').forEach(w=>{const i=$('input',w),box=$('[data-tag-list]',w);const add=v=>{v=v.trim().replace(/,$/,'');if(!v)return;const s=document.createElement('span');s.className='badge bg-brand-soft brand';s.innerHTML=`#${v} <button type="button" aria-label="Remove">×</button>`;s.querySelector('button').onclick=()=>s.remove();box.appendChild(s)};
 i.onkeydown=e=>{if(e.key==='Enter'||e.key===','){e.preventDefault();add(i.value);i.value=''}};(w.dataset.tags||'').split(',').forEach(add)});
// schedule toggle
const pubSel=$('#publishStatus');pubSel&&(pubSel.onchange=()=>$('#scheduleWrap').classList.toggle('hidden',pubSel.value!=='scheduled'));
// autosave indicator
const as=$('#autosave');if(as){setInterval(()=>{as.textContent='Draft autosaved at '+new Date().toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'})},20000)}
// global search shortcut
document.addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key==='k'){e.preventDefault();$('#globalSearch')&&$('#globalSearch').focus()}if(e.key==='Escape')$$('[data-modal-root]').forEach(m=>m.classList.add('hidden'))});
// media select
$$('[data-media]').forEach(m=>m.onclick=()=>{m.classList.toggle('ring-4');m.classList.toggle('ring-[var(--brand)]')});
// repeater (menus, exchange rates etc.)
$$('[data-add-row]').forEach(b=>b.onclick=()=>{const t=$('#'+b.dataset.addRow);const tpl=t.querySelector('[data-tpl]');const c=tpl.cloneNode(true);c.removeAttribute('data-tpl');c.classList.remove('hidden');$$('input',c).forEach(i=>i.value='');t.appendChild(c);c.querySelector('[data-confirm]')&&(c.querySelector('[data-confirm]').onclick=()=>c.remove())});
// sortable (simple drag)
$$('[data-sortable]').forEach(l=>{let drag;$$(':scope>[draggable]',l).forEach(it=>{it.ondragstart=()=>{drag=it;it.classList.add('opacity-50')};it.ondragend=()=>{it.classList.remove('opacity-50');toast('Order updated')};it.ondragover=e=>{e.preventDefault();const r=it.getBoundingClientRect();l.insertBefore(drag,e.clientY<r.top+r.height/2?it:it.nextSibling)}})});
// password toggle
$$('[data-pw]').forEach(b=>b.onclick=()=>{const i=$('#'+b.dataset.pw);i.type=i.type==='password'?'text':'password'});
})();
