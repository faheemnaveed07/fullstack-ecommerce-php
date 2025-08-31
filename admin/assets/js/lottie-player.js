(function(l, r) { if (!l || l.getElementById('livereloadscript')) return; r = l.createElement('script'); r.async = 1; r.src = '//' + (self.location.host || 'localhost').split(':')[0] + ':35729/livereload.js?snipver=1'; r.id = 'livereloadscript'; l.getElementsByTagName('head')[0].appendChild(r) })(self.document);
!function(t,e){"object"==typeof exports&&"undefined"!=typeof module?e(exports):"function"==typeof define&&define.amd?define(["exports"],e):e((t="undefined"!=typeof globalThis?globalThis:t||self).LottiePlayer={})}(this,(function(t){"use strict";const e=`
@keyframes dash {
  to {
    stroke-dashoffset: 0;
  }
}
@keyframes sad-mouth {
  0% {
    transform: rotate3d(1, 0, 0, 8deg) rotate3d(0, 1, 0, -10deg);
  }
  20% {
    transform: rotate3d(1, 0, 0, 2deg) rotate3d(0, 1, 0, 5deg) rotate3d(0, 0, 1, 1deg);
  }
  40% {
    transform: rotate3d(1, 0, 0, 10deg) rotate3d(0, 1, 0, -3deg);
  }
  60% {
    transform: rotate3d(1, 0, 0, 3deg) rotate3d(0, 1, 0, 8deg) rotate3d(0, 0, 1, -2deg);
  }
  80% {
    transform: rotate3d(1, 0, 0, 8deg) rotate3d(0, 1, 0, -5deg);
  }
  100% {
    transform: rotate3d(1, 0, 0, 8deg) rotate3d(0, 1, 0, -10deg);
  }
}
.error-container {
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: #f5f5f5;
  border-radius: 10px;
}
.error-container .error-face {
  transform-style: preserve-3d;
  perspective: 1000px;
}
.error-container .sad-face {
  width: 150px;
  height: 150px;
  border: 4px solid #3e435a;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
}
.error-container .sad-face:before, .error-container .sad-face:after {
  content: "";
  display: block;
  width: 15px;
  height: 15px;
  background: #3e435a;
  border-radius: 50%;
  margin: 0 30px;
}
.error-container .sad-face .sad-mouth {
  width: 60px;
  height: 20px;
  border: 4px solid #3e435a;
  border-radius: 0 0 50px 50px;
  border-top: 0;
  margin-top: 30px;
  animation: sad-mouth 3s ease-in-out infinite;
}
.error-container .success-face {
  width: 150px;
  height: 150px;
  stroke-dasharray: 520;
  stroke-dashoffset: 520;
  animation: dash 2s 1s ease-out forwards;
}
.error-container .success-face circle {
  fill: #129161;
}
.error-container .success-face polyline {
  fill: none;
  stroke: #fff;
  stroke-width: 25;
  stroke-linecap: round;
  stroke-linejoin: round;
}
`,i=e=>e.shadowRoot||e,s=(t,s)=>{t.innerHTML=`<style>${e}</style><div class="error-container"><div class="error-face"><div class="sad-face"><div class="sad-mouth"></div></div></div><p style="margin-top: 1rem;">${s}</p></div>`},r=t=>{t.innerHTML=`<style>${e}</style><div class="error-container"><svg class="success-face" xmlns="http://www.w3.org/2000/svg" viewBox="-2 -5 155 160">
    <circle cx="75" cy="75" r="75"/>
    <polyline points="35,75 65,105 115,55"/>
  </svg></div>`},o="Lottie-player failed to load animation from URL.",n=t=>`Lottie-player failed to load from URL: ${t}`,a="lottie-player{display:block;width:100%;height:100%}.main{display:flex;align-items:center;justify-content:center;width:100%;height:100%}.main.fit{overflow:hidden}.container{width:100%;height:100%;overflow:hidden;background-repeat:no-repeat}.animation{width:100%;height:100%}",h="width: 100%; height: 100%;",d="<svg "+h+' class="animation" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet"><path fill="currentColor" d="M833 167H167c-46 0-84 37-84 83v500c0 46 38 83 84 83h666c46 0 84-37 84-83V250c0-46-38-83-84-83zm0 583H167V250h666v500zM333 333h333v83H333v-83zm0 167h333v83H333v-83z"/></svg>',c="<svg "+h+' class="animation" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet"><path fill="currentColor" d="M833 167H167c-46 0-84 37-84 83v500c0 46 38 83 84 83h666c46 0 84-37 84-83V250c0-46-38-83-84-83zm0 583H167V250h666v500zM250 500l167-167 167 167-167 167-167-167z"/></svg>';function p(t,e,i){const s=t.getBoundingClientRect();if(i)return void e.setAttribute("style",`width: ${s.width}px; height: ${s.height}px;`);const r=s.width/s.height,o=e.clientWidth/e.clientHeight;if("cover"===t.mode)r>=o?(e.style.width="100%",e.style.height="auto"):(e.style.width="auto",e.style.height="100%");else if("fill"===t.mode)e.style.width="100%",e.style.height="100%";else if("contain"===t.mode)if(r>=o){const t=e.clientWidth/r;e.style.width=e.clientWidth+"px",e.style.height=t+"px"}else{const t=e.clientHeight*r;e.style.width=t+"px",e.style.height=e.clientHeight+"px"}}function u(t){const e=i(t),s=e.querySelector(".container");if(s)for(let t=s.attributes.length-1;t>=0;t--){const e=s.attributes[t];e.name&&"class"!==e.name&&s.removeAttribute(e.name)}}const m=t=>`The Lottie-player component is not designed to have child personalizable elements. Child elements will be removed, please use attributes. Erroneous child: ${t}`;let f=0;class y extends HTMLElement{constructor(){super(),this._attributes=new Map,this._animation=void 0,this._container=void 0,this._controls=void 0,this._counter=++f,this._hasFirstUpdated=!1,this._isReady=!1,this._lottie=void 0,this._prevState=void 0,this._listeners=new Map,this._observer=void 0,this._playerState=void 0,this._seeker=void 0,this._selector=void 0,this._testingSnapshot=void 0,this.attachShadow({mode:"open"}),this.fetch=window.fetch,this.Lottie=null,this.currentState="loading",this.innerHTML="You must have a `src` attribute."}static get observedAttributes(){return["autoplay","background","color","controls","count","direction","height","hover","loop","mode","renderer","src","speed","style","width"]}get animation(){return this._animation}get autoplay(){return this.hasAttribute("autoplay")}set autoplay(t){t?this.setAttribute("autoplay",""):this.removeAttribute("autoplay")}get background(){return this.getAttribute("background")||"transparent"}set background(t){this.setAttribute("background",t)}get color(){return this.getAttribute("color")||"#fff"}set color(t){this.setAttribute("color",t)}get controls(){return this.hasAttribute("controls")}set controls(t){t?this.setAttribute("controls",""):this.removeAttribute("controls")}get count(){const t=this.getAttribute("count");return t?parseInt(t,10):-1}set count(t){this.setAttribute("count",`${t}`)}get currentState(){return this._playerState}set currentState(t){this._playerState=t,this._prevState!==t&&(this.dispatchEvent(new CustomEvent("playerStateChange",{detail:{state:t}})),this._prevState=t)}get direction(){const t=this.getAttribute("direction");if(t){const e=Number(t);if(!isNaN(e))return e}return 1}set direction(t){this.setAttribute("direction",`${t}`)}get hover(){return this.hasAttribute("hover")}set hover(t){t?this.setAttribute("hover",""):this.removeAttribute("hover")}get loop(){return this.hasAttribute("loop")}set loop(t){t?this.setAttribute("loop",""):this.removeAttribute("loop")}get lottie(){return this._animation}get mode(){return this.getAttribute("mode")||"normal"}set mode(t){this.setAttribute("mode",t)}get renderer(){return this.getAttribute("renderer")||"svg"}set renderer(t){this.setAttribute("renderer",t)}get seeker(){return this._seeker?this._seeker:this.animation?this.animation.currentFrame:0}set seeker(t){this._seeker=t,this.animation&&this.animation.goToAndStop(t,!(0,this.animation.isLoaded))}get speed(){const t=this.getAttribute("speed");if(t){const e=Number(t);if(!isNaN(e))return e}return 1}set speed(t){this.setAttribute("speed",`${t}`)}get src(){return this.getAttribute("src")}set src(t){this.setAttribute("src",t)}get testingSnapshot(){return this._testingSnapshot}set testingSnapshot(t){this._testingSnapshot=t}async load(t){if(-1===t.indexOf("data:application/json")){const e=await this.fetch(t);if(!e.ok)return void(this.currentState="error");this.animation=await e.json()}else{try{this.animation=JSON.parse(t.split("data:application/json,")[1])}catch(t){this.currentState="error",console.error("Lottie-player: Malformed data-url for `src` attribute.")}}this.dispatchEvent(new CustomEvent("load"))}pause(){this.animation&&this.animation.pause(),this.currentState="paused"}play(){this.animation&&(this.animation.setDirection(this.direction),this.animation.setSpeed(this.speed),this.animation.play()),this.currentState="playing"}getVersions(){this.lottie?this.dispatchEvent(new CustomEvent("ready",{detail:{lottieVersion:this.lottie.version,playerVersion:"1.7.1"}})):console.error("Lottie is not ready yet!")}stop(){this.animation&&this.animation.stop(),this.currentState="stopped"}setViewport(t,e,i,s){this.animation&&this.animation.setSubframe(!1)}attributeChangedCallback(t,e,s){this._attributes.set(t,s),this._hasFirstUpdated&&this._attributeChanged(t,e,s)}disconnectedCallback(){this._observer&&this.shadowRoot&&this._observer.unobserve(this),this._animation&&(this._animation.destroy(),this.animation=void 0),this._listeners.forEach((t,e)=>e.removeEventListener(t.type,t.listener)),this._listeners.clear()}addEventListener(t,e,i){super.addEventListener(t,e,i)}removeEventListener(t,e,i){super.removeEventListener(t,e,i)}connectedCallback(){this._hasFirstUpdated||(this.firstUpdated(),this._hasFirstUpdated=!0)}firstUpdated(){this._init()}setLottie(t){this.Lottie=t,this._isReady=!0,this._init()}async _init(){if(this._isReady)this._attributes.forEach((t,e)=>{this._attributeChanged(e,null,t)});else if(null===this.Lottie)try{const t=(await import("https://esm.sh/lottie-web@5.12.2")).default;this.setLottie(t)}catch(t){s(this,o)}}_attributeChanged(t,e,s){if(t&&s)switch(t){case"src":this.src=s,this.currentState="loading",this._lottie?this._lottie.destroy():(this.shadowRoot.innerHTML=""),this.load(this.src).then(()=>this.render());break;case"autoplay":this.autoplay=null!==s,this.animation&&this.animation.autoplay;break;case"background":this.background=s;break;case"controls":this.controls=null!==s,this.render();break;case"count":this.count=Number(s);break;case"direction":this.direction=Number(s),this.animation&&this.animation.setDirection(this.direction);break;case"hover":this.hover=null!==s;break;case"loop":this.loop=null!==s,this.animation&&(this.animation.loop=null!==s);break;case"mode":this.mode=s,this.animation&&p(this,this._lottie.wrapper,this.shadowRoot.querySelector(".animation"));break;case"renderer":this.renderer=s;break;case"seeker":this._seeker=Number(s),this.animation&&this.animation.goToAndStop(this._seeker,!(