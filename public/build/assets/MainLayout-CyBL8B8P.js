import{r as c,j as e,K as R,S as K,L as pe,$ as N}from"./app-CvAu5eJs.js";import{c as P}from"./index-CSbB0_77.js";import{a as fe,u as V,c as he}from"./index-BNPnGdLi.js";import{P as H}from"./index-Sudm9dg6.js";let ge={data:""},be=s=>{if(typeof window=="object"){let a=(s?s.querySelector("#_goober"):window._goober)||Object.assign(document.createElement("style"),{innerHTML:" ",id:"_goober"});return a.nonce=window.__nonce__,a.parentNode||(s||document.head).appendChild(a),a.firstChild}return s||ge},ve=/(?:([\u0080-\uFFFF\w-%@]+) *:? *([^{;]+?);|([^;}{]*?) *{)|(}\s*)/g,we=/\/\*[^]*?\*\/|  +/g,Z=/\n+/g,k=(s,a)=>{let t="",r="",o="";for(let n in s){let l=s[n];n[0]=="@"?n[1]=="i"?t=n+" "+l+";":r+=n[1]=="f"?k(l,n):n+"{"+k(l,n[1]=="k"?"":a)+"}":typeof l=="object"?r+=k(l,a?a.replace(/([^,])+/g,d=>n.replace(/([^,]*:\S+\([^)]*\))|([^,])+/g,m=>/&/.test(m)?m.replace(/&/g,d):d?d+" "+m:m)):n):l!=null&&(n=/^--/.test(n)?n:n.replace(/[A-Z]/g,"-$&").toLowerCase(),o+=k.p?k.p(n,l):n+":"+l+";")}return t+(a&&o?a+"{"+o+"}":o)+r},j={},Y=s=>{if(typeof s=="object"){let a="";for(let t in s)a+=t+Y(s[t]);return a}return s},je=(s,a,t,r,o)=>{let n=Y(s),l=j[n]||(j[n]=(m=>{let u=0,f=11;for(;u<m.length;)f=101*f+m.charCodeAt(u++)>>>0;return"go"+f})(n));if(!j[l]){let m=n!==s?s:(u=>{let f,p,h=[{}];for(;f=ve.exec(u.replace(we,""));)f[4]?h.shift():f[3]?(p=f[3].replace(Z," ").trim(),h.unshift(h[0][p]=h[0][p]||{})):h[0][f[1]]=f[2].replace(Z," ").trim();return h[0]})(s);j[l]=k(o?{["@keyframes "+l]:m}:m,t?"":"."+l)}let d=t&&j.g?j.g:null;return t&&(j.g=j[l]),((m,u,f,p)=>{p?u.data=u.data.replace(p,m):u.data.indexOf(m)===-1&&(u.data=f?m+u.data:u.data+m)})(j[l],a,r,d),l},ye=(s,a,t)=>s.reduce((r,o,n)=>{let l=a[n];if(l&&l.call){let d=l(t),m=d&&d.props&&d.props.className||/^go/.test(d)&&d;l=m?"."+m:d&&typeof d=="object"?d.props?"":k(d,""):d===!1?"":d}return r+o+(l??"")},"");function D(s){let a=this||{},t=s.call?s(a.p):s;return je(t.unshift?t.raw?ye(t,[].slice.call(arguments,1),a.p):t.reduce((r,o)=>Object.assign(r,o&&o.call?o(a.p):o),{}):t,be(a.target),a.g,a.o,a.k)}let G,T,F;D.bind({g:1});let y=D.bind({k:1});function Ne(s,a,t,r){k.p=a,G=s,T=t,F=r}function z(s,a){let t=this||{};return function(){let r=arguments;function o(n,l){let d=Object.assign({},n),m=d.className||o.className;t.p=Object.assign({theme:T&&T()},d),t.o=/ *go\d+/.test(m),d.className=D.apply(t,r)+(m?" "+m:"");let u=s;return s[0]&&(u=d.as||s,delete d.as),F&&u[0]&&F(d),G(u,d)}return a?a(o):o}}var ke=s=>typeof s=="function",I=(s,a)=>ke(s)?s(a):s,ze=(()=>{let s=0;return()=>(++s).toString()})(),Q=(()=>{let s;return()=>{if(s===void 0&&typeof window<"u"){let a=matchMedia("(prefers-reduced-motion: reduce)");s=!a||a.matches}return s}})(),Ae=20,W="default",J=(s,a)=>{let{toastLimit:t}=s.settings;switch(a.type){case 0:return{...s,toasts:[a.toast,...s.toasts].slice(0,t)};case 1:return{...s,toasts:s.toasts.map(l=>l.id===a.toast.id?{...l,...a.toast}:l)};case 2:let{toast:r}=a;return J(s,{type:s.toasts.find(l=>l.id===r.id)?1:0,toast:r});case 3:let{toastId:o}=a;return{...s,toasts:s.toasts.map(l=>l.id===o||o===void 0?{...l,dismissed:!0,visible:!1}:l)};case 4:return a.toastId===void 0?{...s,toasts:[]}:{...s,toasts:s.toasts.filter(l=>l.id!==a.toastId)};case 5:return{...s,pausedAt:a.time};case 6:let n=a.time-(s.pausedAt||0);return{...s,pausedAt:void 0,toasts:s.toasts.map(l=>({...l,pauseDuration:l.pauseDuration+n}))}}},M=[],X={toasts:[],pausedAt:void 0,settings:{toastLimit:Ae}},w={},ee=(s,a=W)=>{w[a]=J(w[a]||X,s),M.forEach(([t,r])=>{t===a&&r(w[a])})},se=s=>Object.keys(w).forEach(a=>ee(s,a)),Ce=s=>Object.keys(w).find(a=>w[a].toasts.some(t=>t.id===s)),O=(s=W)=>a=>{ee(a,s)},Le={blank:4e3,error:4e3,success:2e3,loading:1/0,custom:4e3},Ee=(s={},a=W)=>{let[t,r]=c.useState(w[a]||X),o=c.useRef(w[a]);c.useEffect(()=>(o.current!==w[a]&&r(w[a]),M.push([a,r]),()=>{let l=M.findIndex(([d])=>d===a);l>-1&&M.splice(l,1)}),[a]);let n=t.toasts.map(l=>{var d,m,u;return{...s,...s[l.type],...l,removeDelay:l.removeDelay||((d=s[l.type])==null?void 0:d.removeDelay)||(s==null?void 0:s.removeDelay),duration:l.duration||((m=s[l.type])==null?void 0:m.duration)||(s==null?void 0:s.duration)||Le[l.type],style:{...s.style,...(u=s[l.type])==null?void 0:u.style,...l.style}}});return{...t,toasts:n}},$e=(s,a="blank",t)=>({createdAt:Date.now(),visible:!0,dismissed:!1,type:a,ariaProps:{role:"status","aria-live":"polite"},message:s,pauseDuration:0,...t,id:(t==null?void 0:t.id)||ze()}),$=s=>(a,t)=>{let r=$e(a,s,t);return O(r.toasterId||Ce(r.id))({type:2,toast:r}),r.id},g=(s,a)=>$("blank")(s,a);g.error=$("error");g.success=$("success");g.loading=$("loading");g.custom=$("custom");g.dismiss=(s,a)=>{let t={type:3,toastId:s};a?O(a)(t):se(t)};g.dismissAll=s=>g.dismiss(void 0,s);g.remove=(s,a)=>{let t={type:4,toastId:s};a?O(a)(t):se(t)};g.removeAll=s=>g.remove(void 0,s);g.promise=(s,a,t)=>{let r=g.loading(a.loading,{...t,...t==null?void 0:t.loading});return typeof s=="function"&&(s=s()),s.then(o=>{let n=a.success?I(a.success,o):void 0;return n?g.success(n,{id:r,...t,...t==null?void 0:t.success}):g.dismiss(r),o}).catch(o=>{let n=a.error?I(a.error,o):void 0;n?g.error(n,{id:r,...t,...t==null?void 0:t.error}):g.dismiss(r)}),s};var _e=1e3,Se=(s,a="default")=>{let{toasts:t,pausedAt:r}=Ee(s,a),o=c.useRef(new Map).current,n=c.useCallback((p,h=_e)=>{if(o.has(p))return;let b=setTimeout(()=>{o.delete(p),l({type:4,toastId:p})},h);o.set(p,b)},[]);c.useEffect(()=>{if(r)return;let p=Date.now(),h=t.map(b=>{if(b.duration===1/0)return;let A=(b.duration||0)+b.pauseDuration-(p-b.createdAt);if(A<0){b.visible&&g.dismiss(b.id);return}return setTimeout(()=>g.dismiss(b.id,a),A)});return()=>{h.forEach(b=>b&&clearTimeout(b))}},[t,r,a]);let l=c.useCallback(O(a),[a]),d=c.useCallback(()=>{l({type:5,time:Date.now()})},[l]),m=c.useCallback((p,h)=>{l({type:1,toast:{id:p,height:h}})},[l]),u=c.useCallback(()=>{r&&l({type:6,time:Date.now()})},[r,l]),f=c.useCallback((p,h)=>{let{reverseOrder:b=!1,gutter:A=8,defaultPosition:C}=h||{},L=t.filter(x=>(x.position||C)===(p.position||C)&&x.height),_=L.findIndex(x=>x.id===p.id),E=L.filter((x,v)=>v<_&&x.visible).length;return L.filter(x=>x.visible).slice(...b?[E+1]:[0,E]).reduce((x,v)=>x+(v.height||0)+A,0)},[t]);return c.useEffect(()=>{t.forEach(p=>{if(p.dismissed)n(p.id,p.removeDelay);else{let h=o.get(p.id);h&&(clearTimeout(h),o.delete(p.id))}})},[t,n]),{toasts:t,handlers:{updateHeight:m,startPause:d,endPause:u,calculateOffset:f}}},Me=y`
from {
  transform: scale(0) rotate(45deg);
	opacity: 0;
}
to {
 transform: scale(1) rotate(45deg);
  opacity: 1;
}`,Ie=y`
from {
  transform: scale(0);
  opacity: 0;
}
to {
  transform: scale(1);
  opacity: 1;
}`,Pe=y`
from {
  transform: scale(0) rotate(90deg);
	opacity: 0;
}
to {
  transform: scale(1) rotate(90deg);
	opacity: 1;
}`,De=z("div")`
  width: 20px;
  opacity: 0;
  height: 20px;
  border-radius: 10px;
  background: ${s=>s.primary||"#ff4b4b"};
  position: relative;
  transform: rotate(45deg);

  animation: ${Me} 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275)
    forwards;
  animation-delay: 100ms;

  &:after,
  &:before {
    content: '';
    animation: ${Ie} 0.15s ease-out forwards;
    animation-delay: 150ms;
    position: absolute;
    border-radius: 3px;
    opacity: 0;
    background: ${s=>s.secondary||"#fff"};
    bottom: 9px;
    left: 4px;
    height: 2px;
    width: 12px;
  }

  &:before {
    animation: ${Pe} 0.15s ease-out forwards;
    animation-delay: 180ms;
    transform: rotate(90deg);
  }
`,Oe=y`
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
`,Re=z("div")`
  width: 12px;
  height: 12px;
  box-sizing: border-box;
  border: 2px solid;
  border-radius: 100%;
  border-color: ${s=>s.secondary||"#e0e0e0"};
  border-right-color: ${s=>s.primary||"#616161"};
  animation: ${Oe} 1s linear infinite;
`,Te=y`
from {
  transform: scale(0) rotate(45deg);
	opacity: 0;
}
to {
  transform: scale(1) rotate(45deg);
	opacity: 1;
}`,Fe=y`
0% {
	height: 0;
	width: 0;
	opacity: 0;
}
40% {
  height: 0;
	width: 6px;
	opacity: 1;
}
100% {
  opacity: 1;
  height: 10px;
}`,He=z("div")`
  width: 20px;
  opacity: 0;
  height: 20px;
  border-radius: 10px;
  background: ${s=>s.primary||"#61d345"};
  position: relative;
  transform: rotate(45deg);

  animation: ${Te} 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275)
    forwards;
  animation-delay: 100ms;
  &:after {
    content: '';
    box-sizing: border-box;
    animation: ${Fe} 0.2s ease-out forwards;
    opacity: 0;
    animation-delay: 200ms;
    position: absolute;
    border-right: 2px solid;
    border-bottom: 2px solid;
    border-color: ${s=>s.secondary||"#fff"};
    bottom: 6px;
    left: 6px;
    height: 10px;
    width: 6px;
  }
`,We=z("div")`
  position: absolute;
`,Be=z("div")`
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  min-width: 20px;
  min-height: 20px;
`,Ke=y`
from {
  transform: scale(0.6);
  opacity: 0.4;
}
to {
  transform: scale(1);
  opacity: 1;
}`,Ze=z("div")`
  position: relative;
  transform: scale(0.6);
  opacity: 0.4;
  min-width: 20px;
  animation: ${Ke} 0.3s 0.12s cubic-bezier(0.175, 0.885, 0.32, 1.275)
    forwards;
`,qe=({toast:s})=>{let{icon:a,type:t,iconTheme:r}=s;return a!==void 0?typeof a=="string"?c.createElement(Ze,null,a):a:t==="blank"?null:c.createElement(Be,null,c.createElement(Re,{...r}),t!=="loading"&&c.createElement(We,null,t==="error"?c.createElement(De,{...r}):c.createElement(He,{...r})))},Ue=s=>`
0% {transform: translate3d(0,${s*-200}%,0) scale(.6); opacity:.5;}
100% {transform: translate3d(0,0,0) scale(1); opacity:1;}
`,Ve=s=>`
0% {transform: translate3d(0,0,-1px) scale(1); opacity:1;}
100% {transform: translate3d(0,${s*-150}%,-1px) scale(.6); opacity:0;}
`,Ye="0%{opacity:0;} 100%{opacity:1;}",Ge="0%{opacity:1;} 100%{opacity:0;}",Qe=z("div")`
  display: flex;
  align-items: center;
  background: #fff;
  color: #363636;
  line-height: 1.3;
  will-change: transform;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1), 0 3px 3px rgba(0, 0, 0, 0.05);
  max-width: 350px;
  pointer-events: auto;
  padding: 8px 10px;
  border-radius: 8px;
`,Je=z("div")`
  display: flex;
  justify-content: center;
  margin: 4px 10px;
  color: inherit;
  flex: 1 1 auto;
  white-space: pre-line;
`,Xe=(s,a)=>{let t=s.includes("top")?1:-1,[r,o]=Q()?[Ye,Ge]:[Ue(t),Ve(t)];return{animation:a?`${y(r)} 0.35s cubic-bezier(.21,1.02,.73,1) forwards`:`${y(o)} 0.4s forwards cubic-bezier(.06,.71,.55,1)`}},es=c.memo(({toast:s,position:a,style:t,children:r})=>{let o=s.height?Xe(s.position||a||"top-center",s.visible):{opacity:0},n=c.createElement(qe,{toast:s}),l=c.createElement(Je,{...s.ariaProps},I(s.message,s));return c.createElement(Qe,{className:s.className,style:{...o,...t,...s.style}},typeof r=="function"?r({icon:n,message:l}):c.createElement(c.Fragment,null,n,l))});Ne(c.createElement);var ss=({id:s,className:a,style:t,onHeightUpdate:r,children:o})=>{let n=c.useCallback(l=>{if(l){let d=()=>{let m=l.getBoundingClientRect().height;r(s,m)};d(),new MutationObserver(d).observe(l,{subtree:!0,childList:!0,characterData:!0})}},[s,r]);return c.createElement("div",{ref:n,className:a,style:t},o)},as=(s,a)=>{let t=s.includes("top"),r=t?{top:0}:{bottom:0},o=s.includes("center")?{justifyContent:"center"}:s.includes("right")?{justifyContent:"flex-end"}:{};return{left:0,right:0,display:"flex",position:"absolute",transition:Q()?void 0:"all 230ms cubic-bezier(.21,1.02,.73,1)",transform:`translateY(${a*(t?1:-1)}px)`,...r,...o}},ts=D`
  z-index: 9999;
  > * {
    pointer-events: auto;
  }
`,S=16,rs=({reverseOrder:s,position:a="top-center",toastOptions:t,gutter:r,children:o,toasterId:n,containerStyle:l,containerClassName:d})=>{let{toasts:m,handlers:u}=Se(t,n);return c.createElement("div",{"data-rht-toaster":n||"",style:{position:"fixed",zIndex:9999,top:S,left:S,right:S,bottom:S,pointerEvents:"none",...l},className:d,onMouseEnter:u.startPause,onMouseLeave:u.endPause},m.map(f=>{let p=f.position||a,h=u.calculateOffset(f,{reverseOrder:s,gutter:r,defaultPosition:a}),b=as(p,h);return c.createElement(ss,{id:f.id,key:f.id,onHeightUpdate:u.updateHeight,className:f.visible?ts:"",style:b},f.type==="custom"?I(f.message,f):o?o(f):c.createElement(es,{toast:f,position:p}))}))},q=g;function i({className:s,...a}){return e.jsx("div",{className:P("animate-pulse rounded-md bg-gray-200 dark:bg-zinc-700/50",s),...a})}function ls(){const{url:s}=R();return s==="/"?e.jsxs("div",{className:"w-full pb-16",children:[e.jsx("section",{className:"relative flex w-full items-center justify-center overflow-hidden bg-gray-50 py-20 md:py-32 lg:h-[70vh] dark:bg-black",children:e.jsxs("div",{className:"relative z-10 flex w-full max-w-4xl flex-col items-center px-4 text-center",children:[e.jsx(i,{className:"mb-3 h-12 w-3/4 max-w-[600px] md:h-16 lg:h-20"}),e.jsx(i,{className:"mb-6 h-12 w-2/3 max-w-[500px] md:h-16 lg:h-20"}),e.jsx(i,{className:"mb-2 h-5 w-full max-w-[700px]"}),e.jsx(i,{className:"h-5 w-4/5 max-w-[500px]"})]})}),e.jsxs("div",{className:"mx-auto max-w-7xl px-4 lg:px-8",children:[e.jsx("div",{className:"relative z-20 -mt-6 mb-12 flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-xl md:-mt-10 md:flex-row md:items-end dark:border-zinc-800 dark:bg-zinc-900",children:[...Array(4)].map((a,t)=>e.jsxs("div",{className:"flex-1 space-y-2",children:[e.jsx(i,{className:"h-3 w-12"}),e.jsx(i,{className:"h-[42px] w-full"})]},t))}),e.jsx("div",{className:"space-y-16",children:[...Array(2)].map((a,t)=>e.jsxs("section",{className:"mb-14",children:[e.jsxs("div",{className:"mb-6 flex items-center gap-3",children:[e.jsx(i,{className:"h-6 w-1.5 rounded-full"}),e.jsx(i,{className:"h-8 w-48"})]}),e.jsx("div",{className:"grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-6 lg:grid-cols-5 xl:grid-cols-6",children:[...Array(6)].map((r,o)=>e.jsx(i,{className:"aspect-[2/3] w-full rounded-md"},o))})]},t))})]})]}):s==="/movies"?e.jsxs("div",{className:"mx-auto max-w-7xl px-4 pt-8 lg:px-8",children:[e.jsxs("div",{className:"mb-8 space-y-3",children:[e.jsx(i,{className:"h-10 w-64 md:h-12"}),e.jsx(i,{className:"h-5 w-80"})]}),e.jsx("div",{className:"mb-10 flex gap-3 overflow-hidden border-b border-zinc-800 pb-8",children:[...Array(12)].map((a,t)=>e.jsx(i,{className:"h-20 min-w-[80px] rounded-2xl"},t))}),e.jsx("div",{className:"grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-6 lg:grid-cols-5 xl:grid-cols-6",children:[...Array(12)].map((a,t)=>e.jsx(i,{className:"aspect-[2/3] w-full rounded-md"},t))})]}):s==="/history"?e.jsxs("div",{className:"mx-auto max-w-4xl px-4 pt-10 pb-16",children:[" ",e.jsxs("div",{className:"mb-12 space-y-3",children:[e.jsx(i,{className:"h-10 w-48"}),e.jsx(i,{className:"h-4 w-80"})]}),e.jsx("div",{className:"flex flex-col items-center gap-6",children:[...Array(3)].map((a,t)=>e.jsxs("div",{className:"flex w-full max-w-3xl flex-col gap-6 overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/50 p-4 md:flex-row",children:[e.jsx(i,{className:"aspect-[2/3] w-full rounded-xl md:w-[180px]"}),e.jsxs("div",{className:"flex flex-1 flex-col justify-between space-y-4 py-2",children:[e.jsxs("div",{className:"space-y-3",children:[e.jsx(i,{className:"h-4 w-32"}),e.jsx(i,{className:"h-8 w-full"})]}),e.jsx("div",{className:"grid grid-cols-2 gap-4",children:[...Array(4)].map((r,o)=>e.jsxs("div",{className:"space-y-2",children:[e.jsx(i,{className:"h-3 w-12"}),e.jsx(i,{className:"h-5 w-20"})]},o))}),e.jsx(i,{className:"h-10 w-32"})]}),e.jsxs("div",{className:"hidden w-[160px] flex-col items-center justify-center border-l border-zinc-800 pl-6 md:flex",children:[e.jsx(i,{className:"h-28 w-28 rounded-lg"}),e.jsx(i,{className:"mt-4 h-8 w-full rounded-md"})]})]},t))})]}):s.startsWith("/movies/")&&s!=="/movies"?e.jsx("div",{className:"w-full pb-16",children:e.jsx("section",{className:"bg-black py-12 md:py-16",children:e.jsx("div",{className:"mx-auto max-w-7xl px-4 lg:px-8",children:e.jsxs("div",{className:"grid grid-cols-1 gap-8 md:grid-cols-[280px,1fr] lg:gap-12",children:[e.jsx(i,{className:"mx-auto aspect-[2/3] w-[200px] rounded-xl md:w-full"}),e.jsxs("div",{className:"space-y-6 pt-4",children:[e.jsx(i,{className:"h-14 w-3/4"}),e.jsx("div",{className:"flex gap-3",children:[...Array(3)].map((a,t)=>e.jsx(i,{className:"h-6 w-20"},t))}),e.jsx(i,{className:"h-32 w-full rounded-xl"})]})]})})})}):s.startsWith("/booking/")?e.jsx("div",{className:"mx-auto max-w-7xl px-4 py-10 lg:px-8",children:e.jsxs("div",{className:"grid grid-cols-1 gap-8 lg:grid-cols-[1fr,400px]",children:[e.jsxs("div",{className:"flex flex-col items-center rounded-3xl border border-zinc-800 bg-zinc-900/20 p-8",children:[e.jsx(i,{className:"mb-4 h-6 w-40"}),e.jsx(i,{className:"mb-20 h-4 w-3/4 rounded-full"}),e.jsxs("div",{className:"grid grid-cols-10 gap-2",children:[" ",[...Array(50)].map((a,t)=>e.jsx(i,{className:"h-8 w-8 rounded-md"},t))]}),e.jsx("div",{className:"mt-12 flex gap-6",children:[...Array(3)].map((a,t)=>e.jsx(i,{className:"h-4 w-24 rounded-full"},t))})]}),e.jsxs("div",{className:"space-y-8 rounded-3xl border border-zinc-800 bg-zinc-900/50 p-6",children:[e.jsx(i,{className:"h-8 w-48"}),e.jsxs("div",{className:"space-y-4",children:[e.jsx(i,{className:"h-20 w-full"}),e.jsx(i,{className:"h-32 w-full rounded-xl"})]}),e.jsxs("div",{className:"flex items-center justify-between",children:[e.jsx(i,{className:"h-4 w-20"}),e.jsx(i,{className:"h-8 w-32"})]}),e.jsx(i,{className:"h-14 w-full rounded-2xl"})]})]})}):s==="/snacks"?e.jsxs("div",{className:"w-full pb-16",children:[e.jsx("section",{className:"relative flex w-full items-center justify-center overflow-hidden bg-gray-50 py-20 md:py-32 lg:h-[70vh] dark:bg-black",children:e.jsxs("div",{className:"relative z-10 flex w-full max-w-4xl flex-col items-center px-4 text-center",children:[e.jsx(i,{className:"mb-4 h-12 w-3/4 max-w-[500px] md:h-16 lg:h-20"}),e.jsx(i,{className:"mb-8 h-5 w-4/5 max-w-[600px]"})]})}),e.jsx("div",{className:"mx-auto max-w-7xl px-4 py-12 lg:px-8",children:[...Array(2)].map((a,t)=>e.jsxs("div",{className:"mb-16",children:[e.jsxs("div",{className:"mb-8 flex items-center gap-4",children:[e.jsx(i,{className:"h-8 w-1.5 rounded-full"}),e.jsx(i,{className:"h-8 w-48"})]}),e.jsx("div",{className:"grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5",children:[...Array(5)].map((r,o)=>e.jsxs("div",{className:"rounded-2xl border border-gray-200 p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/50",children:[e.jsx(i,{className:"mb-4 aspect-square w-full rounded-xl"}),e.jsx(i,{className:"mb-2 h-5 w-3/4"}),e.jsx(i,{className:"h-5 w-1/2"})]},o))})]},t))})]}):s==="/posts"?e.jsxs("div",{className:"w-full pb-16",children:[e.jsx("section",{className:"relative flex w-full items-center justify-center overflow-hidden bg-gray-50 py-20 md:py-32 lg:h-[70vh] dark:bg-black",children:e.jsxs("div",{className:"relative z-10 flex w-full max-w-4xl flex-col items-center px-4 text-center",children:[e.jsx(i,{className:"mb-4 h-12 w-3/4 max-w-[500px] md:h-16 lg:h-20"}),e.jsx(i,{className:"mb-8 h-5 w-4/5 max-w-[600px]"})]})}),e.jsxs("div",{className:"mx-auto max-w-7xl px-4 py-12 lg:px-8",children:[e.jsxs("div",{className:"mb-12 flex flex-col items-center justify-between gap-6 md:flex-row",children:[e.jsx("div",{className:"flex w-full gap-2 overflow-hidden sm:w-auto",children:[...Array(3)].map((a,t)=>e.jsx(i,{className:"h-10 w-24 rounded-lg"},t))}),e.jsx(i,{className:"h-12 w-full rounded-xl md:w-80"})]}),e.jsx("div",{className:"grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4",children:[...Array(8)].map((a,t)=>e.jsxs("div",{className:"flex flex-col overflow-hidden rounded-2xl border border-gray-200 dark:border-zinc-800 dark:bg-zinc-900/50",children:[e.jsx(i,{className:"aspect-video w-full rounded-none"}),e.jsxs("div",{className:"flex flex-1 flex-col p-5",children:[e.jsx(i,{className:"mb-3 h-6 w-full"}),e.jsx(i,{className:"mb-2 h-4 w-5/6"}),e.jsx(i,{className:"h-4 w-4/6"}),e.jsxs("div",{className:"mt-auto flex justify-between pt-6",children:[e.jsx(i,{className:"h-3 w-20"}),e.jsx(i,{className:"h-3 w-16"})]})]})]},t))})]})]}):s.startsWith("/posts/")&&s!=="/posts"?e.jsxs("div",{className:"mx-auto max-w-7xl px-4 pt-32 pb-20 lg:px-8",children:[e.jsxs("article",{className:"mx-auto max-w-4xl pb-12",children:[e.jsxs("div",{className:"mb-8 flex flex-col items-center text-center",children:[e.jsx(i,{className:"mb-4 h-6 w-20 rounded"}),e.jsx(i,{className:"mb-4 h-10 w-full max-w-2xl sm:h-12 md:h-14"}),e.jsx(i,{className:"h-4 w-64"})]}),e.jsx(i,{className:"mb-12 aspect-video w-full rounded-2xl"}),e.jsxs("div",{className:"space-y-4",children:[[...Array(6)].map((a,t)=>e.jsx(i,{className:`h-4 ${t%2===0?"w-full":"w-5/6"}`},t)),e.jsx("br",{}),[...Array(4)].map((a,t)=>e.jsx(i,{className:`h-4 ${t%3===0?"w-full":"w-4/5"}`},t))]}),e.jsxs("div",{className:"mt-16 flex items-center justify-between border-y border-zinc-200 py-6 dark:border-zinc-800",children:[e.jsxs("div",{className:"flex gap-4",children:[e.jsx(i,{className:"h-10 w-28 rounded-full"}),e.jsx(i,{className:"h-10 w-24 rounded-full"})]}),e.jsx(i,{className:"h-10 w-24 rounded-full"})]})]}),e.jsxs("div",{className:"grid grid-cols-1 gap-16 lg:grid-cols-12",children:[e.jsxs("div",{className:"space-y-6 lg:col-span-8",children:[e.jsx(i,{className:"mb-8 h-8 w-40"}),e.jsx(i,{className:"h-32 w-full rounded-2xl"}),[...Array(3)].map((a,t)=>e.jsxs("div",{className:"flex gap-4 border-b border-zinc-200 pb-6 dark:border-zinc-800",children:[e.jsx(i,{className:"h-10 w-10 shrink-0 rounded-full"}),e.jsxs("div",{className:"w-full space-y-3",children:[e.jsx(i,{className:"h-4 w-32"}),e.jsx(i,{className:"h-4 w-full"}),e.jsx(i,{className:"h-4 w-3/4"})]})]},t))]}),e.jsxs("div",{className:"space-y-6 lg:col-span-4",children:[e.jsx(i,{className:"mb-8 h-8 w-48"}),[...Array(3)].map((a,t)=>e.jsxs("div",{className:"flex flex-col gap-3 rounded-2xl border border-zinc-200 p-4 dark:border-zinc-800 dark:bg-zinc-900/50",children:[e.jsx(i,{className:"aspect-video w-full rounded-xl"}),e.jsx(i,{className:"h-5 w-full"}),e.jsx(i,{className:"h-4 w-2/3"})]},t))]})]})]}):e.jsxs("div",{className:"mx-auto max-w-7xl space-y-10 px-4 pt-8 pb-16 lg:px-8",children:[e.jsxs("div",{className:"space-y-3",children:[e.jsx(i,{className:"h-10 w-64"}),e.jsx(i,{className:"h-5 w-96"})]}),e.jsx(i,{className:"h-[400px] w-full rounded-2xl"})]})}var B="Avatar",[is]=he(B),[os,ae]=is(B),te=c.forwardRef((s,a)=>{const{__scopeAvatar:t,...r}=s,[o,n]=c.useState("idle");return e.jsx(os,{scope:t,imageLoadingStatus:o,onImageLoadingStatusChange:n,children:e.jsx(H.span,{...r,ref:a})})});te.displayName=B;var re="AvatarImage",le=c.forwardRef((s,a)=>{const{__scopeAvatar:t,src:r,onLoadingStatusChange:o=()=>{},...n}=s,l=ae(re,t),d=ns(r,n.referrerPolicy),m=fe(u=>{o(u),l.onImageLoadingStatusChange(u)});return V(()=>{d!=="idle"&&m(d)},[d,m]),d==="loaded"?e.jsx(H.img,{...n,ref:a,src:r}):null});le.displayName=re;var ie="AvatarFallback",oe=c.forwardRef((s,a)=>{const{__scopeAvatar:t,delayMs:r,...o}=s,n=ae(ie,t),[l,d]=c.useState(r===void 0);return c.useEffect(()=>{if(r!==void 0){const m=window.setTimeout(()=>d(!0),r);return()=>window.clearTimeout(m)}},[r]),l&&n.imageLoadingStatus!=="loaded"?e.jsx(H.span,{...o,ref:a}):null});oe.displayName=ie;function ns(s,a){const[t,r]=c.useState("idle");return V(()=>{if(!s){r("error");return}let o=!0;const n=new window.Image,l=d=>()=>{o&&r(d)};return r("loading"),n.onload=l("loaded"),n.onerror=l("error"),n.src=s,a&&(n.referrerPolicy=a),()=>{o=!1}},[s,a]),t}var ne=te,de=le,ce=oe;const me=c.forwardRef(({className:s,...a},t)=>e.jsx(ne,{ref:t,className:P("relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full",s),...a}));me.displayName=ne.displayName;const xe=c.forwardRef(({className:s,...a},t)=>e.jsx(de,{ref:t,className:P("aspect-square h-full w-full",s),...a}));xe.displayName=de.displayName;const ue=c.forwardRef(({className:s,...a},t)=>e.jsx(ce,{ref:t,className:P("flex h-full w-full items-center justify-center rounded-full bg-sidebar-primary text-sidebar-primary-foreground",s),...a}));ue.displayName=ce.displayName;const U=new Set;function us({children:s,title:a}){const{auth:t,flash:r}=R().props,{url:o}=R(),n="Cinaptic - Booking Tiket Bioskop Gak Pake Ribet",l="Platform terbaik untuk pesan tiket bioskop dan camilan tanpa antri. Dapatkan info film terbaru dan promo menarik setiap harinya!";c.useEffect(()=>{!r||U.has(r.id)||(U.add(r.id),r.message&&q.success(r.message),r.error&&q.error(r.error))},[r]);const[d,m]=c.useState(!1),[u,f]=c.useState(!1),p=c.useRef(null),[h,b]=c.useState(()=>typeof window<"u"?localStorage.getItem("theme")!=="light":!0);c.useEffect(()=>{h?(document.documentElement.classList.add("dark"),localStorage.setItem("theme","dark")):(document.documentElement.classList.remove("dark"),localStorage.setItem("theme","light"))},[h]);const[A,C]=c.useState(!1);c.useEffect(()=>{const x=K.on("start",()=>C(!0)),v=K.on("finish",()=>C(!1));return()=>{x(),v()}},[]),c.useEffect(()=>{function x(v){p.current&&!p.current.contains(v.target)&&m(!1)}return document.addEventListener("mousedown",x),()=>document.removeEventListener("mousedown",x)},[]);const L=[{title:"Profile",url:"/settings/profile"},{title:"My Favorites",url:"/favorites"},{title:"My List",url:"/my-reading-list",icon:null}],_=["Home","Movies","History","Snacks","Posts"],E=x=>{const v=x==="Home"?"/":`/${x.toLowerCase()}`;return v==="/"?o==="/":o.startsWith(v)};return e.jsxs("div",{className:"min-h-screen bg-gray-50 font-sans text-gray-900 transition-colors duration-300 selection:bg-red-600 selection:text-white dark:bg-zinc-950 dark:text-zinc-100",children:[e.jsxs(pe,{children:[e.jsx("title",{children:a?`${a} | Cinaptic`:n}),e.jsx("meta",{name:"description",content:l,"head-key":"description"})]}),e.jsx(rs,{position:"bottom-center",toastOptions:{duration:5e3,style:{borderRadius:"10px",background:"#27272a",color:"#fff"},ariaProps:{role:"status","aria-live":"polite"}}}),e.jsxs("header",{className:"sticky top-0 z-50 border-b border-gray-200 bg-white/80 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-950/80",children:[e.jsxs("nav",{className:"mx-auto flex max-w-7xl items-center justify-between p-4 lg:px-8",children:[e.jsxs("div",{className:"flex items-center gap-8",children:[e.jsx(N,{href:"/",className:"text-2xl font-extrabold tracking-tighter text-red-600 uppercase md:text-3xl",children:"Cinaptic"}),e.jsx("div",{className:"absolute left-1/2 hidden -translate-x-1/2 items-center gap-8 md:flex",children:_.map(x=>{const v=E(x);return e.jsx(N,{href:x==="Home"?"/":`/${x.toLowerCase()}`,className:`text-md transition ${v?"font-bold text-red-600":"text-gray-600 hover:text-red-600 dark:text-zinc-400 dark:hover:text-white"}`,children:x},x)})})]}),e.jsxs("div",{className:"flex items-center gap-3 md:gap-4",children:[e.jsxs("button",{onClick:()=>b(!h),className:"relative flex h-9 w-9 items-center justify-center rounded-full text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900 focus:outline-none dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white","aria-label":"Toggle Dark Mode",children:[e.jsx("svg",{xmlns:"http://www.w3.org/2000/svg",fill:"none",viewBox:"0 0 24 24",strokeWidth:1.5,stroke:"currentColor",className:`absolute h-5 w-5 transition-all duration-500 ease-in-out ${h?"scale-100 rotate-0 opacity-100":"scale-0 -rotate-90 opacity-0"}`,children:e.jsx("path",{strokeLinecap:"round",strokeLinejoin:"round",d:"M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-2.259 1.591-1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"})}),e.jsx("svg",{xmlns:"http://www.w3.org/2000/svg",fill:"none",viewBox:"0 0 24 24",strokeWidth:1.5,stroke:"currentColor",className:`absolute h-5 w-5 transition-all duration-500 ease-in-out ${h?"scale-0 rotate-90 opacity-0":"scale-100 rotate-0 opacity-100"}`,children:e.jsx("path",{strokeLinecap:"round",strokeLinejoin:"round",d:"M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"})})]}),t!=null&&t.user?e.jsxs("div",{className:"relative",ref:p,children:[e.jsx("button",{onClick:()=>m(!d),className:"relative h-8 w-8 overflow-hidden rounded-md bg-zinc-200 ring-1 ring-gray-300 transition-transform hover:scale-105 md:h-9 md:w-9 dark:bg-zinc-800 dark:ring-zinc-700",children:e.jsxs(me,{className:"h-full w-full rounded-none",children:[t.user.profile_image&&e.jsx(xe,{src:t.user.profile_image.startsWith("http")?t.user.profile_image:`/storage/${t.user.profile_image}`,alt:t.user.name,referrerPolicy:"no-referrer",className:"object-cover"}),e.jsx(ue,{className:"rounded-none bg-transparent font-bold text-gray-700 dark:text-zinc-300",children:t.user.name[0].toUpperCase()})]})}),d&&e.jsxs("div",{className:"absolute right-0 mt-3 w-56 rounded-lg border border-gray-200 bg-white shadow-xl dark:border-zinc-800 dark:bg-zinc-900",children:[e.jsx("div",{className:"border-b border-gray-100 px-4 py-3 dark:border-zinc-800",children:e.jsx("p",{className:"text-sm font-semibold text-gray-900 dark:text-white",children:t.user.name})}),e.jsx("div",{className:"py-2 text-sm",children:L.map(x=>e.jsx(N,{href:x.url,className:`block px-4 py-2 hover:bg-gray-100 dark:hover:bg-zinc-800 ${o.startsWith(x.url)?"font-bold text-red-600 dark:text-red-500":"text-gray-700 dark:text-zinc-300"}`,children:x.title},x.url))}),e.jsx("div",{className:"border-t border-gray-100 py-2 dark:border-zinc-800",children:e.jsx(N,{href:route("logout"),method:"post",as:"button",className:"block w-full px-4 py-2 text-left font-medium text-red-600 hover:bg-gray-100 dark:hover:bg-zinc-800",children:"Sign Out"})})]})]}):e.jsx(N,{href:route("login"),className:"hidden rounded bg-red-600 px-5 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700 md:block",children:"Sign In"}),e.jsx("button",{onClick:()=>f(!u),className:"p-2 text-gray-600 md:hidden dark:text-zinc-300",children:e.jsx("svg",{xmlns:"http://www.w3.org/2000/svg",fill:"none",viewBox:"0 0 24 24",strokeWidth:2,stroke:"currentColor",className:"h-6 w-6",children:e.jsx("path",{strokeLinecap:"round",strokeLinejoin:"round",d:"M3 12h18M3 6h18M3 18h18"})})})]})]}),u&&e.jsx("div",{className:"border-t border-gray-200 bg-white px-4 py-4 md:hidden dark:border-zinc-800 dark:bg-zinc-950",children:e.jsxs("div",{className:"flex flex-col gap-4",children:[_.map(x=>{const v=E(x);return e.jsx(N,{href:x==="Home"?"/":`/${x.toLowerCase()}`,className:`text-base transition-colors ${v?"font-bold text-red-600 dark:text-red-500":"font-medium text-gray-700 hover:text-red-600 dark:text-zinc-300 dark:hover:text-white"}`,onClick:()=>f(!1),children:x},x)}),!(t!=null&&t.user)&&e.jsx(N,{href:route("login"),className:"mt-2 rounded bg-red-600 px-4 py-2 text-center text-sm font-medium text-white",children:"Sign In"})]})})]}),e.jsxs("main",{className:"relative min-h-[80vh] pb-16",children:[A&&e.jsx("div",{className:"absolute inset-0 z-40 bg-gray-50 dark:bg-zinc-950",children:e.jsx(ls,{})}),e.jsx("div",{className:`transition-opacity duration-300 ${A?"opacity-0":"opacity-100"}`,children:s})]}),e.jsxs("footer",{className:"border-t border-gray-200 bg-white px-8 py-8 text-center text-sm text-gray-500 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-500",children:[e.jsxs("p",{children:["© ",new Date().getFullYear()," Cinaptic by Naufal Fathi. Part of Portfolio Project."]}),e.jsx(N,{href:"/privacy",className:"mt-2 inline-block underline hover:text-red-600",children:"Kebijakan Privasi"})]})]})}export{me as A,us as M,xe as a,ue as b,q as z};
