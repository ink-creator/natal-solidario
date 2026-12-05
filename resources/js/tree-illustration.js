(() => {
    const treeSvg = document.getElementById('hero-tree-svg');
    if (!treeSvg) return;

    const $ = id => treeSvg.querySelector(`#${id}`);
const add=(p,h)=>p.insertAdjacentHTML("beforeend",h);
// estrela de 5 pontas
function star(cx,cy,R,r){let d="";for(let i=0;i<10;i++){const a=Math.PI*i/5-Math.PI/2,q=i%2?r:R;d+=(i?"L":"M")+(cx+q*Math.cos(a)).toFixed(1)+" "+(cy+q*Math.sin(a)).toFixed(1)}return d+"Z"}
$("star").setAttribute("d",star(190,140,17,7.6));
$("star2").setAttribute("d",star(188.5,138.5,9,3.6));
// camadas da árvore (de baixo para cima)
const X=190,T=$("tree"),tiers=[[296,376,88],[238,316,68],[190,256,48],[152,206,28]];
const edgeW=(t,b,hw,y)=>{const h=b-t;let lo=0,hi=1;for(let i=0;i<24;i++){const s=(lo+hi)/2,yy=(1-s)**2*t+2*s*(1-s)*(t+.55*h)+s*s*b;yy<y?lo=s:hi=s}return 2*lo*(1-lo)*hw*.35+lo*lo*hw};
tiers.forEach(([t,b,hw],i)=>{const h=b-t,L=X-hw,R=X+hw,m=t+.55*h;
 const sc=`Q${X-hw*.75} ${b+11} ${X-hw*.5} ${b+2}Q${X-hw*.25} ${b+11} ${X} ${b+2}Q${X+hw*.25} ${b+11} ${X+hw*.5} ${b+2}Q${X+hw*.75} ${b+11} ${R} ${b}`;
 add(T,`<path d="M${X} ${t}Q${X-hw*.35} ${m} ${L} ${b}${sc}Q${X+hw*.35} ${m} ${X} ${t}Z" fill="url(#tf)" stroke="#cdb27a" stroke-width="1.1" stroke-linejoin="round"/>`);
 add(T,`<path d="M${X} ${t}Q${X+hw*.35} ${m} ${R} ${b}Q${X+hw*.75} ${b+11} ${X+hw*.5} ${b+2}Q${X+hw*.25} ${b+11} ${X} ${b+2}Z" fill="#b8955a" opacity=".2"/>`);
 add(T,`<path d="M${X} ${t+h*.28}Q${X-hw*.3} ${t+h*.62} ${X-hw*.5} ${b+1}M${X} ${t+h*.28}Q${X+hw*.3} ${t+h*.62} ${X+hw*.5} ${b+1}M${X} ${t+h*.3}Q${X} ${t+h*.65} ${X} ${b+2}" fill="none" stroke="#c4a566" stroke-opacity=".5" stroke-width=".8"/>`);
 add(T,`<path d="M${X-1} ${t+5}Q${X-hw*.35-3} ${m} ${L+5} ${b-4}" fill="none" stroke="#fff" stroke-opacity=".75" stroke-width="1.4" stroke-linecap="round"/>`);
 const y=b-20,w=edgeW(t,b,hw,y)*.94;
 add(T,`<path d="M${X-w} ${y}Q${X} ${y+17} ${X+w} ${y}" fill="none" stroke="#7d1f2a" stroke-width="3.4" stroke-linecap="round"/><path d="M${X-w} ${y-.9}Q${X} ${y+16} ${X+w} ${y-.9}" fill="none" stroke="#b34553" stroke-width=".9" stroke-linecap="round"/>`);
 const n=[4,5,6,8][3-i];
 for(let k=1;k<=n;k++){const u=k/(n+1),px=(1-u)**2*(X-w)+2*u*(1-u)*X+u*u*(X+w),py=(1-u)**2*y+2*u*(1-u)*(y+17)+u*u*y;
  add(T,`<circle cx="${px.toFixed(1)}" cy="${(py+1).toFixed(1)}" r="4.4" fill="#fff2c8" opacity=".8" filter="url(#bl)" class="tw" style="animation-delay:${(k*.37+i*.2).toFixed(2)}s"/><circle cx="${px.toFixed(1)}" cy="${(py+1).toFixed(1)}" r="1.8" fill="#fffaf0" stroke="#d9bd7a" stroke-width=".5"/>`)}
 [[[160,336,5,"#8b2230"],[224,334,5,"#d6b46f"]],[[170,278,4.4,"#8b2230"],[210,280,4.4,"#d6b46f"]],[[203,225,3.8,"#8b2230"]],[[186,177,3.2,"#d6b46f"]]][i].forEach(([x,y,r,c])=>
  add(T,`<rect x="${x-1.6}" y="${y-r-2.2}" width="3.2" height="2.6" rx=".7" fill="#d6b46f"/><circle cx="${x}" cy="${y}" r="${r}" fill="${c}" stroke="#4a221830" stroke-width=".6"/><circle cx="${x-r*.35}" cy="${y-r*.38}" r="${r*.28}" fill="#fff" opacity=".75"/>`))});
// presentes em 3/4: face frontal, lateral e topo, com fita que contorna a caixa
const P={w:{f:"#fbf6ea",lf:"#f4ecd8",s:"#e2d6ba",t:"#fffdf6",r:"#dcbc72",rs:"#b8954f",rd:"#9c7a3a"},
g:{f:"#d9b868",lf:"#e4c780",s:"#b8944c",t:"#efdca6",r:"#8b2230",rs:"#5e1420",rd:"#4a0f19"},
b:{f:"#8d2332",lf:"#9f2c3c",s:"#5f1520",t:"#ad3848",r:"#e6cb86",rs:"#bd9d58",rd:"#9c7a3a"}};
function box(x,y,w,h,d,f,s,t){const e=d*.55;return `<g stroke="#4a2218" stroke-opacity=".3" stroke-width=".6" stroke-linejoin="round"><path d="M${x} ${y}h${w}v${h}h${-w}Z" fill="${f}"/><path d="M${x} ${y}h${w}v${h}h${-w}Z" fill="url(#sh)" stroke="none"/><path d="M${x+w} ${y}l${d} ${-e}v${h}l${-d} ${e}Z" fill="${s}"/><path d="M${x} ${y}l${d} ${-e}h${w}l${-d} ${e}Z" fill="${t}"/></g>`}
function rib(x,y,w,h,d,c,rw){const e=d*.55,cx=x+w/2,u1=.36,u2=.64,a1=x+w+u1*d,b1=y-u1*e,a2=x+w+u2*d,b2=y-u2*e;
 return `<path d="M${cx-rw/2} ${y}h${rw}v${h}h${-rw}Z" fill="${c.r}"/><path d="M${a1} ${b1}L${a2} ${b2}V${b2+h}L${a1} ${b1+h}Z" fill="${c.rs}"/><path d="M${cx-rw/2} ${y}h${rw}l${d} ${-e}h${-rw}Z" fill="${c.r}"/><path d="M${x+u1*d} ${b1}H${x+w+u1*d}L${a2} ${b2}H${x+u2*d}Z" fill="${c.r}"/><path d="M${cx-rw/2} ${y}v${h}M${cx+rw/2} ${y}v${h}" stroke="${c.rd}" stroke-opacity=".3" stroke-width=".5"/>`}
function bow(x,y,s,c){const q=`<path d="M0 2C-3 9-9 13-13 18L-6.5 16.5-4 21C-1 14 1 9 0 2Z" fill="${c.rs}" stroke="${c.rd}" stroke-width=".6" stroke-linejoin="round"/><path d="M0 0C-5-11-19-11-17-1-16 5-6 4 0 0Z" fill="${c.r}" stroke="${c.rd}" stroke-width=".7" stroke-linejoin="round"/><path d="M-2-1.5C-6-7-12-7-13-3M-4-5.5C-8-8-13-7-14-4" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width=".8" stroke-linecap="round"/><path d="M-3 .5C-8 1-12 .5-14-1.5" fill="none" stroke="${c.rd}" stroke-opacity=".45" stroke-width=".7"/>`;
 return `<g transform="translate(${x} ${y}) scale(${s})">${q}<g transform="scale(-1 1)">${q}</g><ellipse rx="3.3" ry="3" fill="${c.r}" stroke="${c.rd}" stroke-width=".7"/><ellipse cx="-.8" cy="-.8" rx="1.1" ry=".8" fill="#fff" opacity=".5"/></g>`}
function gift(x,y,w,h,d,k,o={}){const c=P[k],lh=o.lid?Math.max(6,h*.22):0,rw=Math.max(3.6,w*.17),sc=Math.max(.42,w/40);
 let s=`<ellipse cx="${x+(w+d)/2}" cy="${y+h+1}" rx="${(w+d)/2+5}" ry="3.6" fill="#7a5530" opacity=".3" filter="url(#bl)"/>`;
 s+=box(x,y+lh,w,h-lh,d,c.f,c.s,c.t);
 if(o.dots)s+=`<path d="M${x} ${y+lh}h${w}v${h-lh}h${-w}Z" fill="url(#dt)"/>`;
 s+=rib(x,y+lh,w,h-lh,d,c,rw);
 if(o.lid){const lx=x-2.5,lw=w+5,ld=d+2.5,lhh=lh+1.2;s+=box(lx,y,lw,lhh,ld,c.lf,c.s,c.t)+rib(lx,y,lw,lhh,ld,c,rw);s+=bow(lx+lw/2+ld/2,y-ld*.275,sc,c)}
 else s+=bow(x+w/2+d/2,y+lh-d*.275,sc,c);
 return s}
add($("pot"),gift(168,380,44,22,10,"b",{lid:1}));
add($("front"),gift(104,340,30,44,11,"g",{lid:1})+gift(94,374,40,28,12,"w",{lid:1})+gift(136,386,22,22,8,"b")+gift(82,392,15,14,6,"w",{dots:1})+gift(224,364,34,38,12,"b",{lid:1})+gift(214,396,14,12,5,"w",{dots:1})+gift(254,392,18,16,7,"g"));
// cidade nevada ao fundo (camadas: céu, colinas, silhueta, casas escalonadas, primeiro plano)
const C=$("city"),GY=410,LN="#a98c57",FL="#fbf5e6",LT="#f5da8f";let seed=11;const rnd=()=>(seed=seed*16807%2147483647)/2147483647;
const glow=(x,y,r)=>`<circle cx="${x}" cy="${y}" r="${r}" fill="#ffe7a1" opacity=".6" filter="url(#bl)"/>`;
const smoke=(x,y)=>`<g fill="#fffaf0" stroke="#dccb9f" stroke-width=".5" opacity=".9"><circle cx="${x+1}" cy="${y-4}" r="2.2"/><circle cx="${x+4}" cy="${y-9}" r="3.1"/><circle cx="${x+9}" cy="${y-15}" r="4"/></g>`;
add(C,`<rect x="-20" y="0" width="420" height="${GY}" fill="url(#sk)"/><circle cx="322" cy="62" r="34" fill="url(#gw)"/><circle cx="322" cy="62" r="13" fill="#fff6d8" stroke="#d3b073" stroke-width=".9"/><circle cx="318" cy="58" r="2.4" fill="#e9d6a4"/><circle cx="326" cy="67" r="1.8" fill="#e9d6a4"/><circle cx="327" cy="56" r="1.2" fill="#e9d6a4"/>
<g fill="none" stroke="#e3d3ab" stroke-width="1.1" stroke-linecap="round"><path d="M40 74h46M52 74q4-9 14-6q5-7 14-1q6-1 8 7"/><path d="M226 54h40M236 54q3-8 12-5q5-6 12 0q5 0 6 5"/></g>`);
[[60,40,.7],[110,26,.5],[220,30,.6],[262,18,.5],[24,98,.5],[352,118,.5],[170,52,.45],[290,92,.4]].forEach(([x,y,k])=>add(C,`<use href="#sp" fill="#d3b073" class="tw" style="animation-delay:${x%7*.3}s" transform="translate(${x} ${y}) scale(${k})"/>`));
add(C,`<path d="M-10 ${GY}V332Q50 304 120 328T250 320T390 324V${GY}Z" fill="#f3e8cf"/>`);
let far="",dots="",fx=-10;while(fx<390){const w=12+rnd()*20,h=38+rnd()*48,r=rnd()>.4,t=GY-h;far+=`<path d="M${fx.toFixed(1)} ${GY}V${t.toFixed(1)}${r?`l${(w/2).toFixed(1)} -10l${(w/2).toFixed(1)} 10`:`h${w.toFixed(1)}`}V${GY}Z"/>`;
 for(let k=0;k<3;k++)if(rnd()>.4)dots+=`<rect x="${(fx+2+rnd()*(w-6)).toFixed(1)}" y="${(t+8+rnd()*(h-22)).toFixed(1)}" width="2.4" height="3.2" fill="${LT}"/>`;fx+=w+rnd()*3}
add(C,`<g fill="#e7d9b8" opacity=".9">${far}</g><g opacity=".85">${dots}</g>`);
add(C,`<path d="M-10 ${GY}V358Q70 338 150 354T300 348T390 354V${GY}Z" fill="#ece0c2"/>`);
let tr="";for(let x=-4;x<384;x+=8+rnd()*6){const h=8+rnd()*9,y=348+Math.sin(x/38)*4;tr+=`<path d="M${x.toFixed(1)} ${y.toFixed(1)}l-${(h*.3).toFixed(1)} 0 ${(h*.3).toFixed(1)} -${h.toFixed(1)} ${(h*.3).toFixed(1)} ${h.toFixed(1)}z" fill="#dccb9f"/>`}
add(C,tr);
// casas escalonadas (camada intermediária)
let gx=-6,mid="";while(gx<386){const w=18+rnd()*10,h=34+rnd()*30,t=GY-h,q=w/5;
 mid+=`<path d="M${gx} ${GY}V${t+10}H${gx+q}V${t+5}H${gx+2*q}V${t}H${gx+3*q}V${t+5}H${gx+4*q}V${t+10}H${gx+w}V${GY}Z" fill="#f9f1de" stroke="#cdb987" stroke-width=".6"/><path d="M${gx} ${t+10}H${gx+q}M${gx+q} ${t+5}H${gx+2*q}M${gx+2*q} ${t}H${gx+3*q}M${gx+3*q} ${t+5}H${gx+4*q}M${gx+4*q} ${t+10}H${gx+w}" stroke="#fff" stroke-width="1.6" fill="none"/>`;
 for(let r=0;r<Math.floor((h-20)/13);r++)for(let c=0;c<2;c++)mid+=`<rect x="${(gx+w*(c?.6:.18)).toFixed(1)}" y="${t+16+r*13}" width="3.6" height="5.4" fill="${rnd()>.45?LT:"#eadfc4"}" stroke="#cdb987" stroke-width=".3"/>`;gx+=w+1.5}
add(C,`<g opacity=".8">${mid}</g>`);
function house(x,w,h,rh,o={}){const cx=x+w/2,T=GY-h;let q="";
 if(o.chim){const cxm=x+w*.72;q+=`<rect x="${cxm-3}" y="${T-rh*.55-10}" width="6" height="11" fill="${FL}"/><path d="M${cxm-4} ${T-rh*.55-10}h8" stroke="#fff" stroke-width="2"/>`+smoke(cxm,T-rh*.55-10)}
 q+=`<path d="M${x} ${GY}V${T}H${x+w}V${GY}Z" fill="${FL}"/>`;
 for(let yy=T+7;yy<GY-2;yy+=5)q+=`<path d="M${x} ${yy}H${x+w}" stroke="${LN}" stroke-opacity=".2" stroke-width=".4"/>`;
 q+=`<path d="M${x-3} ${T}L${cx} ${T-rh}L${x+w+3} ${T}Z" fill="#f1e4c6"/><path d="M${x-3} ${T}L${cx} ${T-rh}L${x+w+3} ${T}" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>`;
 if(rh>16)q+=glow(cx,T-rh*.42,5)+`<circle cx="${cx}" cy="${T-rh*.42}" r="3.2" fill="${LT}"/><path d="M${cx-3.2} ${T-rh*.42}h6.4M${cx} ${T-rh*.42-3.2}v6.4" stroke="${LN}" stroke-width=".4"/>`;
 const cols=Math.max(1,Math.floor(w/13)),rows=Math.max(1,Math.floor((h-20)/15));
 for(let r=0;r<rows;r++)for(let c=0;c<cols;c++){const wx=x+w/cols*(c+.5)-3,wy=T+5+r*15,lit=rnd()>.35;
  if(lit)q+=glow(wx+3,wy+4,7);
  q+=`<rect x="${(wx-2.4).toFixed(1)}" y="${wy+.5}" width="1.6" height="7" fill="#b9858a" stroke="none"/><rect x="${(wx+6.8).toFixed(1)}" y="${wy+.5}" width="1.6" height="7" fill="#b9858a" stroke="none"/><rect x="${wx.toFixed(1)}" y="${wy}" width="6" height="8" rx="1" fill="${lit?LT:"#e9dcc1"}"/><path d="M${(wx+3).toFixed(1)} ${wy}v8M${wx.toFixed(1)} ${wy+4}h6" stroke="${LN}" stroke-width=".4" fill="none"/><path d="M${(wx-1).toFixed(1)} ${wy+8.6}h8" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/>`}
 q+=`<path d="M${cx-3.4} ${GY}V${GY-10}a3.4 3.4 0 0 1 6.8 0V${GY}Z" fill="#8b2230"/><circle cx="${cx}" cy="${GY-9}" r="2.1" fill="none" stroke="#4f7a52" stroke-width="1"/><circle cx="${cx+1.2}" cy="${GY-10}" r=".6" fill="#c4505f"/><path d="M${cx-5} ${GY}h10" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>`;
 return `<g stroke="${LN}" stroke-width=".8" stroke-linejoin="round">${q}</g>`}
function shop(x,w,h){const T=GY-h,n=5,sw=(w-2)/n;let q=`<path d="M${x} ${GY}V${T}H${x+w}V${GY}Z" fill="${FL}"/><rect x="${x-1.5}" y="${T-3}" width="${w+3}" height="4" fill="#f1e4c6"/><path d="M${x-1.5} ${T-3.4}H${x+w+1.5}" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/><rect x="${x+3}" y="${T+2.5}" width="${w-6}" height="8" rx="1" fill="#fff6dc"/><text x="${x+w/2}" y="${T+8.6}" text-anchor="middle" font-family="Georgia,serif" font-size="5.2" font-style="italic" fill="#7d1f2a" stroke="none">Padaria</text>`;
 for(let i=0;i<n;i++){const xi=x+1+i*sw;q+=`<path d="M${xi} ${T+12}h${sw}v5q${-sw/2} 4 ${-sw} 0Z" fill="${i%2?"#fbf5e6":"#8b2230"}" stroke-width=".4"/>`}
 q+=glow(x+w*.36,GY-12,11)+`<rect x="${x+4}" y="${T+20}" width="${w*.5}" height="${h-24}" rx="1" fill="${LT}"/><path d="M${x+4} ${GY-6}h${w*.5}" stroke="${LN}" stroke-width=".5"/><ellipse cx="${x+9}" cy="${GY-9}" rx="3.2" ry="1.9" fill="#d9a85a" stroke="#a97f3e" stroke-width=".4"/><ellipse cx="${x+15}" cy="${GY-9}" rx="3.2" ry="1.9" fill="#d9a85a" stroke="#a97f3e" stroke-width=".4"/><path d="M${x+w-9} ${GY}V${T+22}H${x+w-3}V${GY}Z" fill="#8b2230"/><circle cx="${x+w-4.4}" cy="${GY-9}" r=".6" fill="#e6cb86"/>`;
 return `<g stroke="${LN}" stroke-width=".8" stroke-linejoin="round">${q}</g>`}
function fir(x,h,f,lit){let o=`<g stroke="#5b3d34" stroke-width=".7" stroke-linejoin="round"><path d="M${x} ${GY}v-4" stroke-width="1.4"/><path d="M${x-h*.24} ${GY-4}H${x+h*.24}L${x} ${GY-h*.5}ZM${x-h*.19} ${GY-h*.36}H${x+h*.19}L${x} ${GY-h*.75}ZM${x-h*.14} ${GY-h*.62}H${x+h*.14}L${x} ${GY-h}Z" fill="${f}"/><path d="M${x-2.4} ${GY-h*.5}h4.8M${x-2} ${GY-h*.75}h4" stroke="#fff" stroke-width="1.5"/></g>`;
 if(lit)[[-.1,.2],[.1,.34],[-.08,.5],[.09,.62],[0,.8]].forEach(([a,b],i)=>o+=`<circle cx="${x+a*h}" cy="${GY-h*b-3}" r="1.2" fill="${["#f5da8f","#c4505f","#fff3c9"][i%3]}"/>`);return o}
function church(x){const t=22,th=106,nx=x+t,nw=36,nh=48,cx=x+t/2,mx=nx+nw/2;let q=`<path d="M${nx} ${GY}V${GY-nh}H${nx+nw}V${GY}Z" fill="${FL}"/><path d="M${nx-3} ${GY-nh}L${mx} ${GY-nh-20}L${nx+nw+3} ${GY-nh}Z" fill="#f1e4c6"/><path d="M${nx-3} ${GY-nh}L${mx} ${GY-nh-20}L${nx+nw+3} ${GY-nh}" fill="none" stroke="#fff" stroke-width="2.6" stroke-linejoin="round" stroke-linecap="round"/>`;
 q+=`<path d="M${x} ${GY}V${GY-th}H${x+t}V${GY}Z" fill="${FL}"/><path d="M${x} ${GY-th+30}H${x+t}M${x} ${GY-th+66}H${x+t}" stroke="${LN}" stroke-opacity=".5" stroke-width=".5"/><path d="M${x-2} ${GY-th}L${cx} ${GY-th-38}L${x+t+2} ${GY-th}Z" fill="#f1e4c6"/><path d="M${x-2} ${GY-th}L${cx} ${GY-th-38}L${x+t+2} ${GY-th}" fill="none" stroke="#fff" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round"/><path d="M${cx} ${GY-th-38}v-8M${cx-3} ${GY-th-43}h6" stroke="#8b2230" stroke-width="1.2" fill="none"/>`;
 q+=`<circle cx="${cx}" cy="${GY-th+17}" r="6.4" fill="#fff6dc"/><circle cx="${cx}" cy="${GY-th+17}" r="4.8" fill="none" stroke-width=".4"/><path d="M${cx} ${GY-th+17}v-3.6M${cx} ${GY-th+17}l2.6 1.4" stroke="#5b3d34" stroke-width=".7" fill="none"/>`;
 [GY-th+42,GY-th+62].forEach(y=>q+=glow(cx,y-4,6)+`<path d="M${cx-3.5} ${y}V${y-8}a3.5 3.5 0 0 1 7 0V${y}Z" fill="${LT}"/><path d="M${cx} ${y}v-11" stroke="${LN}" stroke-width=".4"/>`);
 q+=glow(mx,GY-nh+14,9)+`<circle cx="${mx}" cy="${GY-nh+14}" r="6.4" fill="${LT}"/><path d="M${mx-6.4} ${GY-nh+14}h12.8M${mx} ${GY-nh+7.6}v12.8M${mx-4.5} ${GY-nh+9.5}l9 9M${mx+4.5} ${GY-nh+9.5}l-9 9" stroke="${LN}" stroke-width=".4"/>`;
 for(let i=0;i<2;i++)q+=glow(nx+12+i*12,GY-22,6)+`<path d="M${nx+8+i*14} ${GY-12}V${GY-28}a4 4 0 0 1 8 0V${GY-12}Z" fill="${LT}"/>`;
 q+=`<path d="M${mx-4.5} ${GY}V${GY-10}a4.5 4.5 0 0 1 9 0V${GY}Z" fill="#8b2230"/><path d="M${mx-8} ${GY}h16M${mx-6} ${GY-2}h12" stroke="#fff" stroke-width="2" stroke-linecap="round"/>`;
 return `<g stroke="${LN}" stroke-width=".8" stroke-linejoin="round">${q}</g>`}
function lamp(x){return `<path d="M${x} ${GY}V${GY-40}" stroke="#5b3d34" stroke-width="1.3"/>${glow(x,GY-44,10)}<path d="M${x-3} ${GY-40}h6l-1-9h-4Z" fill="${LT}" stroke="#5b3d34" stroke-width=".8" stroke-linejoin="round"/><path d="M${x-4} ${GY-50}l4-3 4 3Z" fill="#8b2230" stroke="#561019" stroke-width=".5"/>`}
function lights(x1,y1,x2,y2,sag,n){const my=(y1+y2)/2+sag*2,mx=(x1+x2)/2;let o=`<path d="M${x1} ${y1}Q${mx} ${my} ${x2} ${y2}" fill="none" stroke="#6b4a2f" stroke-width=".6"/>`;
 for(let i=1;i<n;i++){const u=i/n,X=(1-u)**2*x1+2*u*(1-u)*mx+u*u*x2,Y=(1-u)**2*y1+2*u*(1-u)*my+u*u*y2+1.4,c=["#f5da8f","#c4505f","#fff3c9"][i%3];o+=`<circle cx="${X.toFixed(1)}" cy="${Y.toFixed(1)}" r="2.8" fill="${c}" opacity=".6" filter="url(#bl)"/><circle cx="${X.toFixed(1)}" cy="${Y.toFixed(1)}" r="1.1" fill="${c}"/>`}return o}
add(C,house(2,26,74,22,{chim:1})+house(30,32,52,19)+lamp(63)+shop(66,28,40)+fir(302,42,"#e8d9b5",1)+lamp(313)+church(318));
add(C,lights(-1,GY-74,29,GY-52,6,6)+lights(66,GY-40,94,GY-40,5,5)+lights(337,GY-48,379,GY-48,7,8)+lights(304,GY-38,318,GY-82,4,4));
let mo="";for(let x=-8;x<96;x+=13)mo+=`M${x} ${GY+1}q6.5 -6 13 0`;for(let x=296;x<388;x+=13)mo+=`M${x} ${GY+1}q6.5 -6 13 0`;
add(C,`<path d="${mo}" fill="#fff" stroke="#dccb9f" stroke-width=".5"/><path d="M-10 ${GY-2}Q40 ${GY-9} 90 ${GY-3}T190 ${GY-4}T290 ${GY-3}T390 ${GY-5}V450H-10Z" fill="#fffaf0" stroke="#dccb9f" stroke-width=".9"/>`);
let sn="";for(let i=0;i<46;i++)sn+=`<circle cx="${(rnd()*380).toFixed(1)}" cy="${(rnd()*(GY-14)).toFixed(1)}" r="${(.6+rnd()*1.1).toFixed(2)}"/>`;
add(C,`<g fill="#fff" stroke="#e2d3ab" stroke-width=".3" opacity=".9">${sn}</g>`);
const K=$("spk");
[[108,162,.8],[122,320,.5],[270,248,.7],[260,322,.45],[138,214,.5],[246,176,.4],[284,206,.4],[150,300,.4],[232,300,.4]].forEach(([x,y,s],i)=>add(K,`<use href="#sp" fill="${i%2?'#e1c486':'#d3b073'}" class="tw" style="animation-delay:${i*.45}s" transform="translate(${x} ${y}) scale(${s})"/>`));
})();

