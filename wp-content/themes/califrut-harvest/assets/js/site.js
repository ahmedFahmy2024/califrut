/* Behaviour for the server-rendered sections. Every page reads correctly without it. */
(function(){
const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const still=matchMedia('(prefers-reduced-motion:reduce)').matches;

/* mobile menu */
const b=$('[data-menu]'),n=$('#nav');
if(b&&n){const set=o=>{n.classList.toggle('open',o);b.setAttribute('aria-expanded',o);b.textContent=o?'Close':'Menu'};
 b.onclick=()=>set(!n.classList.contains('open'));n.addEventListener('click',e=>e.target.closest('a')&&set(false));
 addEventListener('keydown',e=>{if(e.key==='Escape'&&n.classList.contains('open')){set(false);b.focus()}})}

/* keep the current fruit in view in the product page bar */
const here=$('.rail a[aria-current]');
if(here){const r=here.parentNode;r.scrollLeft+=here.getBoundingClientRect().left-(innerWidth-here.offsetWidth)/2}

/* fruit stage */
$$('[data-stage]').forEach(st=>{
 const L=JSON.parse($('script',st).textContent),big=$('.big',st),shot=$('.shot',st),rail=$('.rail',st),stg=$('.stg',st);
 const fit=()=>{big.style.fontSize='100px';const r=document.createRange();r.selectNodeContents(big);
  const w=r.getBoundingClientRect().width,m=innerWidth<=960;big.style.fontSize=Math.min(100*(m?stg.clientWidth-56:stg.clientWidth*.62)/w,m?110:240)+'px'};
 rail.onclick=e=>{const t=e.target.closest('button');if(!t)return;const f=L.find(x=>x.id===t.dataset.id);
  st.style.setProperty('--bg',f.bg);st.style.setProperty('--k',f.k);big.textContent=f.name;shot.src=f.img;shot.alt=f.full;
  shot.classList.remove('drop');void shot.offsetWidth;shot.classList.add('drop');
  $('.ln',st).textContent=f.line;$('.hv',st).textContent=f.harvest;$('.vr',st).textContent=f.varieties;
  const q=$('.sb .btn',st);q.textContent=f.more;q.href=f.url;
  [...rail.children].forEach(x=>x.setAttribute('aria-pressed',x===t));fit();
  rail.scrollTo({left:t.offsetLeft-rail.clientWidth/2+56,behavior:still?'auto':'smooth'})};
 fit();addEventListener('resize',fit);document.fonts.ready.then(fit)});

/* catalogue search */
$$('[data-catalogue]').forEach(cat=>{const plain=t=>t.toLowerCase().normalize('NFD').replace(/\p{M}/gu,'');
 $('.srch',cat).oninput=e=>{const q=plain(e.target.value.trim());let k=0;$$('article',cat).forEach(a=>{const ok=a.dataset.s.includes(q);a.hidden=!ok;k+=ok});$('.ask',cat).hidden=!!q;$('.none',cat).hidden=k>0}});

/* harvest calendar */
$$('[data-calendar]').forEach(cal=>{const N=['January','February','March','April','May','June','July','August','September','October','November','December'];
 const join=a=>a.length<2?a.join(''):a.slice(0,-1).join(', ')+' and '+a.at(-1);
 const month=m=>{$$('td',cal).forEach(t=>t.classList.toggle('now',+t.dataset.m===m));$$('button',cal).forEach(x=>x.setAttribute('aria-pressed',+x.dataset.m===m));
  const on=$$('tbody tr',cal).filter(r=>{const ok=!!$(`td[data-m="${m}"] i`,r);r.classList.toggle('off',!ok);return ok}).map(r=>r.dataset.name);
  $('.key p',cal).textContent=on.length?`${N[m-1]} harvest: ${join(on)}.`:`No harvest listed for ${N[m-1]}.`};
 cal.onclick=e=>{const x=e.target.closest('button');x&&month(+x.dataset.m)};month(new Date().getMonth()+1)});

/* browse by cut */
$$('[data-bycut]').forEach(bc=>{const T=$$('[role=tab]',bc),P=$$('[role=tabpanel]',bc);
 const cut=i=>{T.forEach((x,j)=>{x.setAttribute('aria-selected',i===j);x.tabIndex=i===j?0:-1});P.forEach((x,j)=>x.hidden=i!==j)};
 const bar=$('.tabs',bc);bar.onclick=e=>{const i=T.indexOf(e.target.closest('button'));i>=0&&cut(i)};
 bar.onkeydown=e=>{const d={ArrowRight:1,ArrowLeft:-1}[e.key];if(!d)return;const i=(T.indexOf(document.activeElement)+d+T.length)%T.length;cut(i);T[i].focus()}});

/* hero: separate pieces that move away from the pointer */
const F=$('.pieces');
if(F){const h=F.parentNode,dir=F.dataset.dir;
 const K=[['strawberry-half-b',1],['fig-a',1],['mango-finger-b',.6],['apricot-half-a',.95],['aril-a',.4],['peach-half-b',1.1],['strawberry-b',.8],['fig-half-b',.95],['guava-slice',1],['apricot-a',.95],['aril-b',.4],['strawberry-half-a',.9],['peach-slice',1],['fig-half-a',1],['strawberry-a',.85],['mango-finger-a',.6],['apricot-half-b',.9],['fig-b',1]];
 let P=[],mx=-1e4,my=-1e4,raf,t0;const rnd=(i,s)=>{const x=Math.sin(i*127.1+s*311.7)*43758.5;return x-Math.floor(x)};
 const slots=()=>{const W=h.clientWidth,H=h.clientHeight,m=W<=960,c=m?4:8,r=m?7:5,o=[],q0=h.getBoundingClientRect();
  const T=[...$('.txt',h).children].map(e=>{const R=document.createRange();R.selectNodeContents(e);const q=R.getBoundingClientRect();return{l:q.left-q0.left,r:q.right-q0.left,t:q.top-q0.top,b:q.bottom-q0.top}}),s=Math.min(W/c,H/r)*.92,g=s*.5;
  for(let j=0;j<r;j++)for(let i=0;i<c;i++){const x=(i+.5+(j%2?.2:-.2))*W/c,y=(j+.5)*H/r;if(T.some(q=>x+g>q.l&&x-g<q.r&&y+g>q.t&&y-g<q.b)||(m&&x<150&&y<90))continue;o.push([x,y])}
  return{o,s,W,H}};
 const draw=(p,t)=>{p.e.style.transform=`translate(${p.x}px,${p.y+(still?0:Math.sin(t/1700+p.ph)*5)}px) translate(-50%,-50%) rotate(${p.r}deg)`};
 const build=()=>{const S=slots();F.innerHTML='';P=S.o.map(([x,y],i)=>{const k=K[i%K.length],e=new Image;e.src=dir+k[0]+'.webp';e.alt='';e.draggable=false;e.style.width=S.s*k[1]*.92+'px';F.append(e);
  const hr=rnd(i,2)*60-30,q=still?1:.62,p={e,hx:x,hy:y,hr,x:S.W/2+(x-S.W/2)*q,y:S.H/2+(y-S.H/2)*q,vx:0,vy:0,r:still?hr:hr+90*(rnd(i,3)-.5),vr:0,ph:rnd(i,4)*6.3};draw(p,0);return p})};
 const tick=t=>{t0??=t;if(t-t0>250)for(const p of P){let ax=(p.hx-p.x)*.028,ay=(p.hy-p.y)*.028;const dx=p.x-mx,dy=p.y-my,d=Math.hypot(dx,dy)||1;
   if(d<180){const f=(1-d/180)*3.2;ax+=dx/d*f;ay+=dy/d*f;p.vr+=dx/d*f*.12}
   p.vx=(p.vx+ax)*.84;p.vy=(p.vy+ay)*.84;p.vr=(p.vr+(p.hr-p.r)*.02)*.86;p.x+=p.vx;p.y+=p.vy;p.r+=p.vr}
  P.forEach(p=>draw(p,t));raf=requestAnimationFrame(tick)};
 document.fonts.ready.then(()=>{build();if(still)return;
  h.addEventListener('pointermove',e=>{const q=h.getBoundingClientRect();mx=e.clientX-q.left;my=e.clientY-q.top});h.addEventListener('pointerleave',()=>mx=my=-1e4);
  new IntersectionObserver(([e])=>{cancelAnimationFrame(raf);if(e.isIntersecting)raf=requestAnimationFrame(tick)}).observe(h)});
 let lw=innerWidth;addEventListener('resize',()=>{if(innerWidth!==lw){lw=innerWidth;build()}})}
})();
