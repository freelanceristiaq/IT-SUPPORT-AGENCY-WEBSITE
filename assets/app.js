if(window.gsap)gsap.config({nullTargetWarn:false});
try{
var $=function(i){return document.getElementById(i)};
if(window.gsap&&window.ScrollTrigger&&!matchMedia('(prefers-reduced-motion: reduce)').matches){gsap.registerPlugin(ScrollTrigger);
gsap.from('.in',{y:40,opacity:0,stagger:.14,duration:1.1,ease:'power3.out'});gsap.from('.p',{opacity:0,scale:.6,stagger:.25,delay:.4});gsap.to('.fl',{y:-14,duration:2,yoyo:true,repeat:-1,stagger:.5,ease:'sine.inOut'});
gsap.to('.scene',{rotateY:8,ease:'none',scrollTrigger:{trigger:'.hero',start:'top top',end:'bottom top',scrub:true}});
gsap.from('#fill',{scaleX:0,ease:'none',scrollTrigger:{trigger:'#migration',start:'top 70%',end:'bottom 80%',scrub:true}});
ScrollTrigger.sort();ScrollTrigger.refresh();
}
document.querySelectorAll('.s').forEach(function(c){c.onpointermove=function(e){var b=c.getBoundingClientRect();c.style.setProperty('--x',e.clientX-b.left+'px');c.style.setProperty('--y',e.clientY-b.top+'px')}});

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){if(!window.THREE)return;var cv=document.getElementById('globe'),R;
try{R=new THREE.WebGLRenderer({canvas:cv,alpha:true,antialias:false})}catch(e){return}
var sc=new THREE.Scene(),cam=new THREE.PerspectiveCamera(45,1,.1,50),G=new THREE.Group();sc.add(G);cam.position.z=3.6;
var rad=Math.PI/180,calm=matchMedia('(prefers-reduced-motion: reduce)').matches;
function V(a,o,r){a*=rad;o*=rad;return new THREE.Vector3(Math.cos(a)*Math.sin(o),Math.sin(a),Math.cos(a)*Math.cos(o)).multiplyScalar(r||1)}
function glow(o){o.blending=THREE.AdditiveBlending;o.transparent=true;o.depthWrite=false;return o}
var pts=[];for(var i=0;i<3200;i++){var y=1-i/1599.5,q=Math.sqrt(1-y*y),a=i*2.39996;pts.push(new THREE.Vector3(Math.cos(a)*q,y,Math.sin(a)*q))}
for(var j=0;j<700;j++){var v=new THREE.Vector3(Math.random()-.5,Math.random()-.5,Math.random()-.5).normalize();pts.push(v.multiplyScalar(.35+.6*Math.cbrt(Math.random())))}
G.add(new THREE.Points(new THREE.BufferGeometry().setFromPoints(pts),new THREE.PointsMaterial(glow({color:0x6f7dff,size:.012}))));
G.add(new THREE.Mesh(new THREE.SphereGeometry(.985,48,48),new THREE.MeshBasicMaterial({color:0x070b22,transparent:true,opacity:.4,depthWrite:false})));
G.add(new THREE.Mesh(new THREE.SphereGeometry(1.12,24,18),new THREE.MeshBasicMaterial(glow({color:0x7357ff,wireframe:true,opacity:.08}))));
var home=V(23.8,90.4),arcs=[];
function dot(p,c,s){var m=new THREE.Mesh(new THREE.SphereGeometry(s,12,12),new THREE.MeshBasicMaterial({color:c}));m.position.copy(p);G.add(m);return m}
dot(home,0xffffff,.028);
document.querySelectorAll('.stop').forEach(function(el){var end=V(+el.dataset.lat,+el.dataset.lon),p=[];
for(var i=0;i<=60;i++){var t=i/60,v=home.clone().lerp(end,t).normalize().multiplyScalar(1+Math.sin(Math.PI*t)*.38);p.push(v)}
var cur=new THREE.CatmullRomCurve3(p);G.add(new THREE.Mesh(new THREE.TubeGeometry(cur,60,.004,6),new THREE.MeshBasicMaterial(glow({color:0x06c6e8,opacity:.75}))));
dot(end,0x06c6e8,.022);arcs.push({c:cur,d:dot(end,0xffffff,.016)})});
var want={x:.35,y:-90*rad,s:1,px:.9},stops=[].slice.call(document.querySelectorAll('.stop'));
var pick=null,spots={home:[.35,-90,1,.9,.6],services:[.2,20,1.4,1.3,.3],migration:[.6,-20,1.3,1.2,.3],work:[-.2,80,1.3,-1.3,.3],about:[.4,-90,1.5,1.2,.35],contact:[.4,-90,1.2,1.1,.35]};
function aim(){var p=spots[document.body.dataset.page]||(document.body.dataset.page==='404'?spots.home:spots.contact),wide=innerWidth>850;want.x=p[0];want.y=p[1]*rad;want.s=p[2];want.px=wide?p[3]:0;cv.style.opacity=wide?p[4]:p[4]*.45;
if(pick&&document.body.dataset.page==='home'){want.x=+pick.dataset.lat*rad*.8;want.y=-pick.dataset.lon*rad;want.s=1.2}if(calm&&R)setTimeout(function(){frame(0)})}
stops.forEach(function(b){b.onclick=function(){pick=b;aim();if(innerWidth<851)scrollTo({top:0})}});addEventListener('pagechange',function(){pick=null;aim()});
function size(){R.setPixelRatio(Math.min(devicePixelRatio,1.25));R.setSize(innerWidth,innerHeight,false);cam.aspect=innerWidth/innerHeight;cam.updateProjectionMatrix();aim()}
addEventListener('resize',size);size();
var px=0,py=0;addEventListener('pointermove',function(e){px=(e.clientX/innerWidth-.5)*.25;py=(e.clientY/innerHeight-.5)*.18});
/* scroll morph: the globe breaks apart and re-forms as a flat route map */
var K=G.children,pos=K[0].geometry.attributes.position,extra=K.slice(3),morphed=0,flats=[],saved;
function flat(x,y,z){var r=Math.hypot(x,y,z);return [Math.atan2(x,z)*.62,Math.asin(y/r)*.62,(r-1)*.6]}
function blend(src,dst,m,time){for(var i=0;i<src.length;i+=3){var f=flat(src[i],src[i+1],src[i+2]),s=Math.sin(Math.PI*m),n=i*.7;
dst[i]=src[i]+(f[0]-src[i])*m+Math.sin(n+time*.0012)*.35*s;dst[i+1]=src[i+1]+(f[1]-src[i+1])*m+Math.cos(n*1.3+time*.001)*.35*s;dst[i+2]=src[i+2]+(f[2]-src[i+2])*m+Math.sin(n*2.1)*.6*s}}
var base=pos.array.slice();
extra.forEach(function(o){o.userData.p=o.position.clone();o.material.transparent=true;o.userData.a=o.material.opacity});
arcs.forEach(function(a){var A=flat.apply(null,a.c.getPoint(0).toArray()),B=flat.apply(null,a.c.getPoint(1).toArray());
var q=new THREE.QuadraticBezierCurve3(new THREE.Vector3(A[0],A[1],0),new THREE.Vector3((A[0]+B[0])/2,(A[1]+B[1])/2+.55,.1),new THREE.Vector3(B[0],B[1],0));
var l=new THREE.Line(new THREE.BufferGeometry().setFromPoints(q.getPoints(60)),new THREE.LineBasicMaterial(glow({color:0x06c6e8,opacity:0})));G.add(l);flats.push({q:q,l:l})});
[K[1],K[2]].forEach(function(o){o.material.transparent=true;o.userData.a=o.material.opacity});
function ease(v){v=Math.max(0,Math.min(1,v));return v*v*(3-2*v)}
var mm=0,tint=new THREE.Color(0x06e8d0);
function morph(time){var vh=innerHeight,y=scrollY,end=document.documentElement.scrollHeight-vh;
var want_m=(calm||window.i360orbit)?0:ease((y-((document.getElementById('orbit')||{}).offsetHeight||0)-vh*.35)/vh)*ease((end-y-vh*.4)/vh);mm+=(want_m-mm)*.12;var m=mm<.002?0:mm;
saved={rx:G.rotation.x,ry:G.rotation.y,x:G.position.x,s:G.scale.x};
if(m||morphed){blend(base,pos.array,m,time);pos.needsUpdate=true;morphed=m>0}
K[1].material.opacity=K[1].userData.a*(1-m);K[2].material.opacity=K[2].userData.a*(1-m);K[1].visible=m<.95;
extra.forEach(function(o){var t=o.geometry.type;if(t==='TubeGeometry')o.material.opacity=o.userData.a*Math.max(0,1-m*2);
else{var p=o.userData.p,f=flat(p.x,p.y,p.z);o.position.set(p.x+(f[0]-p.x)*m,p.y+(f[1]-p.y)*m,p.z+(f[2]-p.z)*m)}});
arcs.forEach(function(a,i){var u=calm?1:(time*.00025+i*.2)%1;a.d.position.copy(a.c.getPoint(u)).lerp(flats[i].q.getPoint(u),m);flats[i].l.material.opacity=Math.max(0,m*2-1)*.8});
var turn=Math.atan2(Math.sin(G.rotation.y),Math.cos(G.rotation.y));
var q=window.i360orbit||calm?0:ease((scrollY-((document.getElementById('orbit')||{}).offsetHeight||0)*.8)/innerHeight);K[0].material.color.setHex(0x6f7dff).lerp(tint,q);G.scale.setScalar(G.scale.x*(1+.22*Math.sin(Math.PI*q)));G.rotation.y=(turn+q*2.6)*(1-m);G.rotation.x*=1-m;G.position.x*=1-m;G.scale.setScalar(G.scale.x*(1-m)+Math.min(1.6,cam.aspect*.765)*m)}
function unmorph(){G.rotation.x=saved.rx;G.rotation.y=saved.ry;G.position.x=saved.x;G.scale.setScalar(saved.s)}
var last=0;function frame(t){if(!calm&&t&&(document.hidden||t-last<(window.i360orbit?15:32)))return requestAnimationFrame(frame);last=t||0;var k=calm?1:.09,dy=want.y+px-G.rotation.y;dy=Math.atan2(Math.sin(dy),Math.cos(dy));
G.rotation.y+=dy*k;G.rotation.x+=(want.x+py-G.rotation.x)*k;G.position.x+=(want.px-G.position.x)*k;G.scale.setScalar(G.scale.x+(want.s-G.scale.x)*k);
arcs.forEach(function(a,i){a.d.position.copy(a.c.getPoint(calm?1:((t||0)*.00025+i*.2)%1))});morph(t||0);if(window.i360orbit){G.position.x=0;G.scale.setScalar(innerWidth>850?.72:Math.min(.8,cam.aspect*1.3));G.rotation.y+=(window.i360p||0)*5;cv.style.opacity=.6;cv.dataset.o=1}else if(cv.dataset.o){delete cv.dataset.o;aim()}R.render(sc,cam);unmorph();if(!calm)requestAnimationFrame(frame)}
frame(0);})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){if(!window.gsap||!window.ScrollTrigger||matchMedia('(prefers-reduced-motion: reduce)').matches){document.getElementById('xfer').hidden=true;return}
var ctx,x=document.getElementById('xfer');
addEventListener('pagechange',function(){if(ctx)ctx.revert();ctx=gsap.context(function(){
var v='main section:not([hidden]) ';
/* thin progress line */
gsap.fromTo('#xfer',{scaleX:0},{scaleX:1,ease:'none',scrollTrigger:{start:0,end:'max',scrub:.3}});
/* pain cards recede as the next one arrives */
gsap.matchMedia().add('(min-width:851px)',function(){var c=gsap.utils.toArray('#pains:not([hidden]) .pain, #svcs:not([hidden]) .pain');c.forEach(function(e,i){if(c[i+1]&&c[i+1].parentNode===e.parentNode)gsap.to(e,{scale:.92,ease:'none',scrollTrigger:{trigger:c[i+1],start:'top 85%',end:'top 25%',scrub:true}})})});
/* one quiet reveal everywhere */
var items=gsap.utils.toArray(v+'h2,'+v+'.hc:not(#hsvc .hc),'+v+'.six>div,'+v+'.flow>div,'+v+'details');
items=items.filter(function(e){return !e.closest('#hsvc')});
gsap.set(items,{opacity:0,y:24});
ScrollTrigger.batch(items,{start:'top 90%',once:true,onEnter:function(b){gsap.to(b,{opacity:1,y:0,duration:.7,stagger:.08,ease:'power2.out',clearProps:'all'})}});
})});
})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){if(!window.gsap||!window.ScrollTrigger||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
var lenis=null;
var ctx,hd=document.querySelector('header');
addEventListener('scroll',function(){hd.classList.toggle('slim',scrollY>120)},{passive:true});
addEventListener('pagechange',function(){if(lenis){lenis.resize();lenis.scrollTo(0,{immediate:true,force:true})}if(ctx)ctx.revert();ctx=gsap.context(function(){
var v='main section:not([hidden]) ';
gsap.utils.toArray(v+'#hsvc .hc,'+v+'.bento .s').forEach(function(e,i){
gsap.from(e,{opacity:0,y:40,duration:.6,delay:(i%3)*.08,ease:'power2.out',scrollTrigger:{trigger:e,start:'top 92%',once:true}});
ScrollTrigger.create({trigger:e.parentNode,start:'top+='+e.offsetTop+' 65%',end:'top+='+(e.offsetTop+e.offsetHeight)+' 35%',toggleClass:{targets:e,className:'on'}})});
function scrub(el,from,to,start,end){gsap.fromTo(el,from,Object.assign(to,{ease:'none',scrollTrigger:{trigger:el,start:start||'top bottom',end:end||'bottom top',scrub:.8}}))}
gsap.utils.toArray(v+'.fix').forEach(function(e){scrub(e,{backgroundSize:'0% 2px'},{backgroundSize:'100% 2px'},'top 95%','top 60%')});
gsap.utils.toArray(v+'.pk>b').forEach(function(e){var end=+e.textContent.replace(/\D/g,''),o={n:0};gsap.to(o,{n:end,duration:1.2,ease:'power2.out',onUpdate:function(){e.textContent='US$'+Math.round(o.n)},scrollTrigger:{trigger:e,start:'top 90%',once:true}})});
})});
})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{
document.getElementById('yr').textContent=new Date().getFullYear();
}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var c=document.querySelectorAll('.case');if(!window.IntersectionObserver){c.forEach(function(e){e.classList.add('show')});return}
var o=new IntersectionObserver(function(a){a.forEach(function(x){x.target.classList.toggle('show',x.isIntersecting)})},{rootMargin:'0px 0px -25% 0px'});c.forEach(function(e){o.observe(e)})})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var $=function(i){return document.getElementById(i)},f=$('wz'),S=f.querySelectorAll('.st'),D=f.querySelectorAll('.dots i'),n=0;
function show(){S.forEach(function(s,i){s.hidden=i!==n});D.forEach(function(d,i){d.classList.toggle('on',i===n)});$('pv').hidden=!n;$('nx').textContent=n===2?'Prepare my brief':'Next';$('werr').textContent='';if(window.ScrollTrigger)ScrollTrigger.refresh()}
function next(){if(n===0&&!f.querySelector('[name=Service]:checked')){$('werr').textContent='Choose at least one service.';return}
var bad=[].find.call(S[n].querySelectorAll('input,textarea'),function(e){return !e.checkValidity()});if(bad){$('werr').textContent='Please complete the required fields with valid details.';bad.focus();return}
if(n<2){n++;show();$('contact').scrollIntoView();return}
var v={};new FormData(f).forEach(function(x,k){if(x)v[k]=v[k]?v[k]+', '+x:x});var t='Project brief for ISTIAQ-360\n'+Object.keys(v).map(function(k){return k+': '+v[k]}).join('\n');
$('brief').value=t;$('wa').href='https://wa.me/'+(f.getAttribute('data-wa')||'8801759297648')+'?text='+encodeURIComponent(t);f.hidden=true;$('done').hidden=false}
$('nx').onclick=next;$('pv').onclick=function(){n--;show()};f.onsubmit=function(e){e.preventDefault();next()};show()})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var b=document.getElementById('mb'),n=document.getElementById('nv');
function set(o){n.classList.toggle('open',o);b.setAttribute('aria-expanded',o);document.body.style.overflow=o?'hidden':''}
b.onclick=function(){set(!n.classList.contains('open'))};n.onclick=function(e){if(e.target.closest('a'))set(false)};
addEventListener('keydown',function(e){if(e.key==='Escape')set(false)});})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){if(!matchMedia('(hover: hover) and (pointer: fine)').matches)return;var c=document.createElement('div');c.id='cur';c.setAttribute('aria-hidden','true');document.body.appendChild(c);
addEventListener('pointermove',function(e){if(e.pointerType!=='mouse')return;document.documentElement.classList.add('hascur');c.style.transform='translate('+e.clientX+'px,'+e.clientY+'px)';var t=e.target.closest?e.target:null;c.style.opacity=t&&t.closest('input,textarea,select')?0:1;c.classList.toggle('big',!!(t&&t.closest('a,button,summary,label')))},{passive:true});
document.documentElement.addEventListener('pointerleave',function(){c.style.opacity=0})})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{
(function(){var o=document.getElementById('orbit');if(!o)return;function up(){var b=o.getBoundingClientRect();window.i360orbit=!o.hidden&&b.top<innerHeight*.35&&b.bottom>innerHeight*.75;window.i360p=Math.max(0,Math.min(1,-b.top/(b.height-innerHeight)))}addEventListener('scroll',up,{passive:true});addEventListener('pagechange',up);up()})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var pl=document.getElementById('pl'),pn=document.getElementById('pn'),calm=matchMedia('(prefers-reduced-motion: reduce)').matches,started=false;
function words(){if(calm||!window.IntersectionObserver)return;
var io=new IntersectionObserver(function(a){a.forEach(function(x){if(x.isIntersecting){x.target.classList.add(x.target.tagName==='SECTION'?'seen':'rise');io.unobserve(x.target)}})},{threshold:.15,rootMargin:'0px 0px -8% 0px'});
document.querySelectorAll('main h2').forEach(function(e){if(e.children.length||e.closest('.wz,.lost,.cta'))return;e.innerHTML=e.textContent.trim().split(/\s+/).map(function(w,i){return '<span class="wr"><span style="--i:'+i+'">'+w+'</span></span>'}).join(' ');io.observe(e)});
document.querySelectorAll('main section[data-p]:not(.hero):not(#orbit)').forEach(function(e){var s=new IntersectionObserver(function(a){if(a[0].isIntersecting){e.classList.add('seen');s.disconnect()}});s.observe(e)})}
function open(){if(started)return;started=true;pl.classList.add('done');words();setTimeout(function(){pl.remove()},1600)}
started=true;words();
/* magnetic buttons */
if(!calm&&matchMedia('(pointer: fine)').matches)document.querySelectorAll('.btn').forEach(function(b){b.addEventListener('pointermove',function(e){var r=b.getBoundingClientRect();b.style.translate=(e.clientX-r.left-r.width/2)*.18+'px '+(e.clientY-r.top-r.height/2)*.3+'px'});b.addEventListener('pointerleave',function(){b.style.translate=''})})})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var F=document.querySelectorAll('.face'),calm=matchMedia('(prefers-reduced-motion: reduce)').matches;
F.forEach(function(f){if(calm||!window.IntersectionObserver){f.classList.add('live');return}new IntersectionObserver(function(a){f.classList.toggle('live',a[0].isIntersecting)},{threshold:.2}).observe(f)});
if(!calm)addEventListener('scroll',function(){F.forEach(function(f){var r=f.getBoundingClientRect();if(r.height&&r.bottom>0&&r.top<innerHeight)f.style.setProperty('--py',Math.max(0,(r.top+r.height/2-innerHeight/2)*.04)+'px')})},{passive:true})})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{
document.getElementById('skip').onclick=function(){document.querySelector('.hero').scrollIntoView({behavior:'smooth'})}
}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var t=document.getElementById('top');addEventListener('scroll',function(){t.classList.toggle('on',scrollY>500)},{passive:true});
t.onclick=function(){scrollTo({top:0,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'})};
var d=document.getElementById('odesc');document.querySelectorAll('.sat').forEach(function(s){['pointerenter','focus'].forEach(function(n){s.addEventListener(n,function(){d.textContent=s.dataset.d})})})})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var T=document.querySelector('.term'),P=document.querySelector('.pipe'),calm=matchMedia('(prefers-reduced-motion: reduce)').matches;
function part(e){var r=e.getBoundingClientRect();return calm?1:Math.max(0,Math.min(1,(innerHeight*.85-r.top)/(innerHeight*.55)))}
function up(){if(T){var p=part(T),li=T.querySelectorAll('li');li.forEach(function(l,i){l.classList.toggle('on',p*li.length>i)});T.querySelector('.meter b').style.width=p*100+'%'}
if(P){var q=part(P),n=P.children;P.style.setProperty('--p',q);for(var i=0;i<n.length;i++)n[i].classList.toggle('on',q*n.length>i)}
}
addEventListener('scroll',up,{passive:true});addEventListener('pagechange',up);up();
document.getElementById('start').addEventListener('click',function(e){if(document.body.dataset.page!=='home')return;e.preventDefault();var c=document.getElementById('contact');scrollTo({top:c.getBoundingClientRect().top+scrollY-70,behavior:calm?'auto':'smooth'})});
/* 3D tilt and spotlight on cards */
if(!calm&&matchMedia('(pointer: fine)').matches)document.querySelectorAll('.hc,.six>div,.win,.pain').forEach(function(c){c.addEventListener('pointermove',function(e){var r=c.getBoundingClientRect(),x=(e.clientX-r.left)/r.width,y=(e.clientY-r.top)/r.height;c.style.rotate=(.5-y)+' '+(x-.5)+' 0 '+Math.hypot(x-.5,y-.5)*7+'deg';c.style.setProperty('--x',x*100+'%');c.style.setProperty('--y',y*100+'%');c.classList.add('spot')});c.addEventListener('pointerleave',function(){c.style.rotate='';c.classList.remove('spot')})})})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{
(function(){var l=document.createElement('link');l.rel='icon';l.href='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNTYgMjU2Ij48ZGVmcz48bGluZWFyR3JhZGllbnQgaWQ9ImEiIHgxPSIwIiB5MT0iMSIgeDI9IjEiIHkyPSIwIj48c3RvcCBvZmZzZXQ9IjAiIHN0b3AtY29sb3I9IiM3MzU3ZmYiLz48c3RvcCBvZmZzZXQ9IjEiIHN0b3AtY29sb3I9IiMwNmM2ZTgiLz48L2xpbmVhckdyYWRpZW50PjwvZGVmcz48cmVjdCB3aWR0aD0iMjU2IiBoZWlnaHQ9IjI1NiIgcng9IjU2IiBmaWxsPSIjMGIxMTMwIi8+PGcgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoNjEuMjU4MzI1ODMyNTgzMjYgMTUuMDM4NzAzODcwMzg3MDM5KSBzY2FsZSgwLjE4MDAxODAwMTgwMDE4MDAyKSI+PHBhdGggZmlsbD0idXJsKCNhKSIgZmlsbC1ydWxlPSJldmVub2RkIiBkPSJNOTMgNTA1TDU1MiAyMTJWNTQwTDkzIDgzNFpNMjQzIDQ2NGg0OHY0OGgtNDh6TTMwMCA1MzRoNzJ2NzJoLTcyek0yNDYgNjEwaDUwdjUwaC01MHoiLz48cGF0aCBmaWxsPSIjMDZjNmU4IiBvcGFjaXR5PSIuNzUiIGQ9Ik05MyA4MzRMMzAwIDcwMUw1NDUgODU1VjExODNMOTMgODk5WiIvPjxwYXRoIGZpbGw9IiMwNmM2ZTgiIGQ9Ik0zMTIgNzJoNzZ2NzZoLTc2ek0zMTIgMjQ1aDUydjUyaC01MnoiLz48cGF0aCBmaWxsPSIjNzM1N2ZmIiBkPSJNMjM5IDE2MGg3MnY3MmgtNzJ6TTIzOSAzMjFoNTJ2NTJoLTUyeiIvPjwvZz48L3N2Zz4=';document.head.appendChild(l)})()
}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var s=document.querySelector('.story');if(!s)return;var c=s.querySelectorAll('.chap'),f=s.querySelector('.face'),w=s.querySelector('.word'),calm=matchMedia('(prefers-reduced-motion: reduce)').matches,
Z=[1,1.55,1.2,1.05],X=[0,5,-6,0],H=['#0e8fb0','#5b3fe0','#1f5fd0','#0e8fb0'],W=['Hello','6+ years','Approach','Together'];
function up(){if(s.hidden)return;var mid=innerHeight*(innerWidth>850?.5:.75),pos=0,near=0,best=1e9;
c.forEach(function(e,i){var r=e.getBoundingClientRect(),d=r.top+r.height/2-mid;if(Math.abs(d)<best){best=Math.abs(d);near=i;pos=i-d/r.height}});
c.forEach(function(e,i){e.classList.toggle('on',i===near)});w.textContent=W[near];if(calm)return;
pos=Math.max(0,Math.min(c.length-1,pos));var a=Math.floor(pos),b=Math.min(c.length-1,a+1),t=pos-a,L=function(v){return v[a]+(v[b]-v[a])*t};
f.style.setProperty('--z',L(Z));f.querySelector('img').style.marginLeft=L(X)+'%';f.style.setProperty('background','radial-gradient(circle at 50% 38%,'+H[near]+' 0,#3b2f9e 34%,#111839 66%,#070b20 100%)','important')}
addEventListener('scroll',up,{passive:true});addEventListener('resize',up);addEventListener('pagechange',up);up()})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){var o=document.getElementById('orbit'),s=o.querySelectorAll('.sl'),b=o.querySelectorAll('.ticks button'),cn=document.getElementById('cn'),k=-1,wait=false;
if(matchMedia('(prefers-reduced-motion: reduce)').matches){o.classList.add('static');return}
o.classList.add('soft');
/* scroll only picks the service; CSS plays each change at a steady speed */
function draw(){wait=false;if(o.hidden)return;var r=o.getBoundingClientRect(),p=Math.max(0,Math.min(.999,-r.top/(r.height-innerHeight))),n=Math.floor(p*s.length);
b[n].firstChild.style.setProperty('--f',p*s.length-n);if(n===k)return;k=n;cn.textContent='0'+(n+1);
s.forEach(function(e,i){e.classList.toggle('on',i===n);e.classList.toggle('past',i<n)});
b.forEach(function(x,i){x.classList.toggle('now',i===n);if(i!==n)x.firstChild.style.setProperty('--f',i<n?1:0)})}
function ask(){if(!wait){wait=true;requestAnimationFrame(draw)}}
addEventListener('scroll',ask,{passive:true});addEventListener('resize',ask);addEventListener('pagechange',ask);draw();
b.forEach(function(x){x.onclick=function(){scrollTo({top:o.offsetTop+(o.offsetHeight-innerHeight)*((+x.dataset.i+.5)/s.length),behavior:'smooth'})}})})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{

(function(){if(!window.gsap||!window.ScrollTrigger||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
var p=document.querySelector('#say p');p.innerHTML=p.textContent.split(' ').map(function(w){return '<span>'+w+'</span>'}).join(' ');
gsap.to('#say span',{opacity:1,stagger:.1,ease:'none',scrollTrigger:{trigger:'#say',start:'top 75%',end:'bottom 70%',scrub:.4}});
var f=document.getElementById('folio'),c=f.querySelector('.cases');
gsap.matchMedia().add('(min-width:1001px) and (min-height:640px)',function(){
var pin=document.createElement('div'),bar=document.createElement('div');pin.className='hzpin';bar.className='hzbar';bar.innerHTML='<b></b>';while(f.firstChild)pin.appendChild(f.firstChild);pin.appendChild(bar);f.appendChild(pin);var sp=document.createElement('div');f.appendChild(sp);f.classList.add('hz');
function dist(){return Math.max(0,c.scrollWidth-pin.clientWidth+44)}
function size(){sp.style.height=dist()+'px'}size();ScrollTrigger.addEventListener('refreshInit',size);
var t=gsap.timeline({scrollTrigger:{trigger:f,start:'top 72px',end:'bottom bottom',scrub:.5,invalidateOnRefresh:true,refreshPriority:1}});
t.to(c,{x:function(){return -dist()},ease:'none'},0).to(bar.firstChild,{scaleX:1,ease:'none'},0);
return function(){ScrollTrigger.removeEventListener('refreshInit',size);while(pin.firstChild)f.appendChild(pin.firstChild);pin.remove();bar.remove();sp.remove();f.classList.remove('hz')}});
ScrollTrigger.sort();ScrollTrigger.refresh()})();

}catch(e){if(window.I360DEBUG)console.warn(e)};
try{var here=location.href.split('#')[0];document.querySelectorAll('#nv>a').forEach(function(a){if(a.href===here)a.setAttribute('aria-current','page')});dispatchEvent(new Event('pagechange'))}catch(e){if(window.I360DEBUG)console.warn(e)};
try{(function(){document.querySelectorAll('.face img').forEach(function(i){function fit(){var r=i.naturalWidth/i.naturalHeight,f=i.closest('.face');if(r>.9){f.classList.add('photo');f.style.setProperty('--ar',r)}else f.classList.remove('photo')}i.addEventListener('load',fit);if(i.complete&&i.naturalWidth)fit()})})();
}catch(e){}