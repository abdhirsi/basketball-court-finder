let crowdTest=false, crowdPolling=false, crowdSaving=false;
let C=[],ME={lat:44.9778,lng:-93.265},map,layer,originMarker,zipRequest=0,zipMode=false;
const hav=(a,b,c,d)=>{const r=x=>x*Math.PI/180,k=Math.sin(r(c-a)/2)**2+Math.cos(r(a))*Math.cos(r(c))*Math.sin(r(d-b)/2)**2;return 3958.8*2*Math.asin(Math.sqrt(k))};
const esc=v=>String(v??"").replace(/[&<>"']/g,ch=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[ch]));
const dm=c=>hav(ME.lat,ME.lng,c.lat,c.lng);
function byId(id){return C.find(c=>c.id===Number(id))}
function fin(){C.forEach(c=>{c.mi=dm(c)});chips();render();fit()}
async function load(){
 $("#count").textContent="Loading courts…";
 try {
 const r=await fetch("api/courts.php",{cache:"no-store"});
 const j=await r.json();if(!r.ok||!j.success||!Array.isArray(j.courts))throw Error("API failed");
 crowdTest=Boolean(j.crowd_test_mode);
 showCrowdMode();
 C=j.courts.map(x=>({id:Number(x.court_id),n:String(x.name),h:String(x.neighborhood||x.city),city:x.city,size:x.court_size,addr:[x.address,x.zip_code].filter(Boolean).join(" "),hours:esc(x.operating_hours||"Not confirmed"),parking:x.parking,restrooms:x.restrooms,t:x.court_type==="indoor"?"Indoor":"Outdoor",f:"Free",c:({poor:1,fair:2,good:4,excellent:5})[x.court_condition]||0,hp:x.hoop_count==null?"Unknown":Number(x.hoop_count),l:Number(x.lighting)===1,lat:x.latitude==null?NaN:Number(x.latitude),lng:x.longitude==null?NaN:Number(x.longitude),cr:({empty:"Low",moderate:"Moderate",crowded:"Busy"})[x.crowd_level]||"None",ratingCount:Number(x.rating_count)||0,rating:x.average_rating!=null&&Number(x.average_rating)>=1&&Number(x.average_rating)<=5?Number(x.average_rating):null,a:["parking","restrooms"].filter(k=>Number(x[k])===1).map(k=>k[0].toUpperCase()+k.slice(1)),no:esc(x.description||"Court information not available."),t0:x.reported_epoch==null?null:Number(x.reported_epoch)*1000})).filter(c=>Number.isFinite(c.lat)&&Number.isFinite(c.lng)&&Math.abs(c.lat)<=90&&Math.abs(c.lng)<=180);
 fin();
 }catch(e){C=[];render();$("#count").textContent="Unable to load courts";$("#list").textContent="Could not load courts. Refresh to try again.";console.error(e)}
}
function ago(c){const m=Math.max(0,Math.floor((Date.now()-c.t0)/60000));if(m===0)return "just now";return m<60?m+" min ago":Math.round(m/60)+" hr ago"}
function fit(){if(C.some(c=>c.lat!=null))map.fitBounds(C.filter(c=>c.lat!=null).map(c=>[c.lat,c.lng]),{padding:[30,30],maxZoom:14})}
const F=[["Minneapolis",c=>c.city==="Minneapolis",1],["Saint Paul",c=>c.city==="Saint Paul",1],["Low crowd",c=>c.cr==="Low"],["Favorites",c=>fav.has(c.id)]];
const on=new Set(),fav=new Set();let sel=null,view="list";
try{const saved=JSON.parse(localStorage.getItem("hoops-guest-favorites")||"[]");if(Array.isArray(saved))saved.filter(Number.isInteger).forEach(id=>fav.add(id));}catch(_){}
addEventListener("error",e=>{try{toast("Error: "+e.message)}catch(_){}});
const $=s=>document.querySelector(s),R={Low:0,None:1,Moderate:2,Busy:3},IC={Low:"●",Moderate:"▲",Busy:"■",None:"○"},CL={Low:"var(--low)",Moderate:"var(--mod)",Busy:"var(--busy)",None:"#6b6b73"},CT=k=>({None:"Unknown",Low:"Not busy",Moderate:"Moderately busy",Busy:"Crowded"})[k]||"Unknown";
const CN=["Unknown","Poor","Fair","Okay","Good","Excellent"];
const tm=c=>c.lat==null?"Distance not available (address only)":`${c.mi.toFixed(1)} mi straight-line distance (approx.)`;
function toast(m){const t=$("#toast");t.textContent=m;t.classList.remove("hide");clearTimeout(toast.i);toast.i=setTimeout(()=>t.classList.add("hide"),2400)}
function res(){const q=zipMode?"":$("#q").value.trim().toLowerCase(),s=$("#sort").value;
 const nb=[...on].filter(k=>F[k][2]),ot=[...on].filter(k=>!F[k][2]);let r=C.filter(c=>advancedMatch(c)&&(c.n+" "+c.h+" "+c.city+" "+(c.addr||"")).toLowerCase().includes(q)&&ot.every(k=>F[k][1](c))&&(!nb.length||nb.some(k=>F[k][1](c))));
 r.sort((a,b)=>{
 const nearest=()=>a.mi-b.mi||a.n.localeCompare(b.n);
 switch(s){
 case "crowd": return ({Low:0,Moderate:1,Busy:2,None:3}[a.cr]??3)-({Low:0,Moderate:1,Busy:2,None:3}[b.cr]??3)||nearest();
 case "rating": return (b.rating??0)-(a.rating??0)||nearest();
 case "name": return a.n.localeCompare(b.n)||nearest();
 default: return nearest();
 }
 });return r}
const sizeText=c=>({full:"Full court",half:"Half court",both:"Full & half courts",unknown:"Size unknown"})[c.size]||"Size unknown";
const amenityText=v=>v==null?"Not confirmed":Number(v)===1?"Available":"Not available";
const ratingText=c=>c.rating==null?"Not yet rated":`★ ${c.rating.toFixed(1)}/5 (${c.ratingCount})`;
function render(){showActive();const r=res();$("#count").textContent=`${r.length} of ${C.length} courts`;
 $("#list").innerHTML=r.length?r.map((c,i)=>`<article class="card ${sel==c.id?"sel":""}" tabindex="0" data-id="${c.id}" id="c${c.id}" aria-label="${esc(c.n)}">
 <div class="num">${i+1}</div><div class="court-copy"><h3>${esc(c.n)}</h3><div class="sub">${esc(c.city)} · ${esc(c.h)} · ${c.lat==null?"Address only":c.mi.toFixed(1)+" mi (approx.)"}</div>
 <div class="tags"><span class="tag">${c.t}</span><span class="tag free-tag">${c.f}</span><span class="tag">${sizeText(c)}</span><span class="tag">${ratingText(c)}</span>${c.v?'<span class="tag">⚠ Verify</span>':""}<span class="crowd ${c.cr}">${IC[c.cr]} ${CT(c.cr)}</span></div><div class="court-link">View court details <span aria-hidden="true">›</span></div></div>
 <button class="star" data-fav="${c.id}" aria-pressed="${fav.has(c.id)}" aria-label="Favorite ${esc(c.n)}">${fav.has(c.id)?"★":"☆"}</button></article>`).join(""):
 `<div class="empty">No courts match these filters, or no courts are available.<br><button class="btn" id="clr" style="margin-top:10px">Clear filters</button></div>`;
 if(layer){layer.clearLayers();r.forEach((c,i)=>{if(c.lat==null)return;const m=L.marker([c.lat,c.lng],{title:c.n,icon:L.divIcon({className:"",iconSize:[30,30],html:`<div class="mk ${sel==c.id?"sel":""}" style="background:${CL[c.cr]}">${i+1}</div>`})});m.on("click",()=>pick(c.id,true));layer.addLayer(m)})}
 const c=byId(sel);$("#tip").innerHTML=c&&r.includes(c)?`<b>${esc(c.n)}</b> · ${c.t}, ${c.f}<br><span class="crowd ${c.cr}">${IC[c.cr]} ${CT(c.cr)}</span> · ${tm(c)} <button class="btn" data-open="${c.id}" style="min-height:36px;padding:2px 10px;margin-left:6px">Details</button>`:"Select a pin to preview a court."}
function pick(id,scroll){sel=id;render();if(map&&byId(id)&&byId(id).lat!=null)map.panTo([byId(id).lat,byId(id).lng]);if(scroll){const e=$("#c"+id);if(e)e.scrollIntoView({block:"center",behavior:"smooth"})}}
function open(id){const c=byId(id);sel=id;render();const d=$("#dlg");
 d.innerHTML=`<div class="dlg"><h2>${esc(c.n)}</h2><div class="sub">${esc(c.h)} · ${esc(c.addr)}</div>
 <div class="grid"><div class="box"><b>Type</b>${c.t}</div><div class="box"><b>Access</b>${c.f}</div><div class="box"><b>Court size</b>${sizeText(c)}</div><div class="box"><b>Hours</b>${c.hours}</div></div>
 <div id="crowd-detail"><b>${crowdTest?"Latest test crowd report":"Latest crowd report"}: <span class="crowd ${c.cr}">${IC[c.cr]} ${CT(c.cr)}</span></b><div class="meter ${c.cr}" aria-hidden="true"><span></span><span></span><span></span></div><div class="sub">${c.t0?"Last report "+ago(c):"No recent report (within 60 minutes)."}</div></div>
 <p><b>Rating:</b> ${ratingText(c)}</p><p><b>Approximate distance:</b><br>${tm(c)}</p><p><b>Parking:</b> ${amenityText(c.parking)} · <b>Restrooms:</b> ${amenityText(c.restrooms)}</p><p class="sub">Indoor open gym availability may differ from facility hours.</p><p>${c.no}</p>
 <div id="rep"><b>Report crowd level</b>${crowdTest?`<p class="sub">Testing only — not actual court conditions.</p><div class="row">${["Low","Moderate","Busy"].map(k=>`<button class="btn" data-rep="${k}">${IC[k]} ${CT(k)}</button>`).join("")}</div>`:`<p class="sub">Crowd reporting is currently available only during usability testing.</p>`}</div>
 <div class="row"><button class="btn" data-fav="${c.id}" aria-pressed="${fav.has(c.id)}">${fav.has(c.id)?"★ Saved":"☆ Save"}</button><a class="btn" style="text-decoration:none;text-align:center;color:inherit" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(c.lat+','+c.lng)}">Directions</a><button class="btn pri" data-close>Close</button></div></div>`;
 if(!d.open)d.showModal();d.dataset.id=id}
document.addEventListener("click",e=>{const t=e.target,g=s=>t.closest(s);
 if(g("[data-fav]")){e.stopPropagation();const id=+g("[data-fav]").dataset.fav;fav.has(id)?fav.delete(id):fav.add(id);try{localStorage.setItem("hoops-guest-favorites",JSON.stringify([...fav]));}catch(_){}render();if($("#dlg").open)open(id);return}
 if(g("[data-rep]")){submitCrowd(g("[data-rep]"));return}
 if(g("[data-close]")){$("#dlg").close();return}
 if(g("[data-open]")){open(+g("[data-open]").dataset.open);return}
 if(g(".card")){const id=+g(".card").dataset.id;if(sel==id||view=="list")open(id);else pick(id,false);return}
 if(g(".pin")){const id=+g(".pin").dataset.id;pick(id,true);return}
 if(g("#clr")){resetAdvanced();on.clear();$("#q").value="";clearTimeout(zipTimer);++zipRequest;zipMode=false;chips();render()}
 if(t==$("#dlg"))$("#dlg").close()});
document.addEventListener("keydown",e=>{if(e.key=="Enter"||e.key==" "){const x=e.target.closest(".card,.pin");if(x&&e.target==x){e.preventDefault();x.click()}}});
function chips(){$("#chips").innerHTML=F.map((f,i)=>`<button class="chip" aria-pressed="${on.has(i)}" data-chip="${i}">${f[0]}</button>`).join("")+(on.size?`<button class="chip" id="clr">Clear all</button>`:"")}
$("#chips").addEventListener("click",e=>{const b=e.target.closest("[data-chip]");if(!b)return;const i=+b.dataset.chip;on.has(i)?on.delete(i):on.add(i);chips();render()});
const advancedFields=[
 ["type","Court type",[["Indoor","Indoor"],["Outdoor","Outdoor"]]],
 ["size","Court size",[["full","Full court"],["half","Half court"]]],
 ["distance","Distance",[1,3,5,10].map(n=>[n,n+" miles"])],
 ["crowd","Crowd",[["Low","Low"],["Moderate","Moderate"],["Busy","Busy"],["None","Unknown"]]]
];
const panel=document.createElement("details");panel.className="filter-panel";
panel.innerHTML='<summary style="cursor:pointer;font-weight:600">More filters</summary><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-top:12px">'+advancedFields.map(([id,label,opts])=>`<label>${label}<select class="btn" style="display:block;width:100%" id="af-${id}"><option value="">Any</option>${opts.map(([v,t])=>`<option value="${v}">${t}</option>`).join("")}</select></label>`).join("")+'</div><div style="display:flex;flex-wrap:wrap;gap:14px;margin-top:12px">'+["Parking","Restrooms"].map(a=>`<label><input type="checkbox" data-amenity="${a}"> ${a}</label>`).join("")+'</div><button type="button" class="btn" id="clearAdvanced" style="margin-top:12px">Clear all filters</button>';
$("#chips").parentElement.after(panel);
const activeSummary=document.createElement("p");activeSummary.className="sub filter-summary";panel.after(activeSummary);
function av(k){return $("#af-"+k).value}
function amenities(){return [...panel.querySelectorAll("[data-amenity]:checked")].map(e=>e.dataset.amenity)}
function advancedMatch(c){return (!av("type")||c.t===av("type"))&&(!av("size")||c.size===av("size")||c.size==="both")&&(!av("distance")||c.mi<=Number(av("distance")))&&(!av("crowd")||c.cr===av("crowd"))&&amenities().every(a=>c.a.includes(a))}
function resetAdvanced(){panel.querySelectorAll("select").forEach(e=>e.value="");panel.querySelectorAll("input").forEach(e=>e.checked=false)}
function showActive(){const labels=[...on].map(i=>F[i][0]).concat(advancedFields.filter(([id])=>av(id)).map(([id,label])=>label+": "+$("#af-"+id).selectedOptions[0].textContent),amenities());activeSummary.textContent=labels.length?"Active filters: "+labels.join(" · "):"No active filters";}
panel.addEventListener("change",render);$("#clearAdvanced").onclick=()=>{resetAdvanced();on.clear();chips();render()};

const qInput=$("#q");
qInput.placeholder="Search court, city, ZIP or street address";
const addressButton=document.createElement("button");addressButton.type="button";addressButton.className="btn";addressButton.textContent="Search address";const searchRow=document.createElement("div");searchRow.className="search-row";qInput.before(searchRow);searchRow.append(qInput,addressButton);addressButton.onclick=()=>{clearTimeout(zipTimer);if(/^\d{5}$/.test(qInput.value.trim()))searchZip();else searchAddress();};
const status=document.createElement("p");status.className="sub location-status";status.setAttribute("role","status");searchRow.after(status);
status.textContent="Distances initially use downtown Minneapolis. Enter a street address with city and state, then press Enter or Search address. Address lookups are sent to OpenStreetMap Nominatim.";
function setOrigin(lat,lng,label){ME={lat,lng};C.forEach(c=>c.mi=dm(c));if(originMarker)originMarker.remove();originMarker=L.circleMarker([lat,lng],{radius:8,color:"#fff",fillColor:"#1a73e8",fillOpacity:1,weight:3}).addTo(map);$("#sort").value="mi";status.textContent="Approximate distances from "+label;render();map.fitBounds([[lat,lng],...res().map(c=>[c.lat,c.lng])],{padding:[30,30],maxZoom:14});}
async function searchZip(){const q=qInput.value.trim(),request=++zipRequest;zipMode=false;if(!/^\d{5}$/.test(q)){render();return;}status.textContent="Looking up ZIP "+q+"…";try{const response=await fetch("https://api.zippopotam.us/us/"+q);if(!response.ok)throw Error("ZIP lookup failed");const data=await response.json();const place=data.places?.[0];const lat=Number(place?.latitude),lng=Number(place?.longitude);if(!Number.isFinite(lat)||!Number.isFinite(lng))throw Error("Invalid coordinates");if(request!==zipRequest||qInput.value.trim()!==q)return;zipMode=true;setOrigin(lat,lng,"ZIP "+q+" (ZIP center)");}catch(e){if(request!==zipRequest)return;status.textContent="ZIP lookup unavailable. Showing exact ZIP matches only; distance origin unchanged.";render();}}
async function searchAddress(){
 const q=qInput.value.trim(), request=++zipRequest;
 if(!q)return;
 zipMode=false;status.textContent="Looking up address…";
 try {
  const query=q;
  const params=new URLSearchParams({q:query,format:"jsonv2",limit:"5",countrycodes:"us",viewbox:"-93.34,45.06,-92.98,44.88",bounded:"1"});
  const response=await fetch("https://nominatim.openstreetmap.org/search?"+params);
  if(!response.ok)throw Error("Address lookup unavailable");
  const results=await response.json();
  if(request!==zipRequest||qInput.value.trim()!==q)return;
  if(!results.length)throw Error("No address found. Include the city and state.");
  const place=results[0],lat=Number(place.lat),lng=Number(place.lon);
  if(!Number.isFinite(lat)||!Number.isFinite(lng))throw Error("Invalid coordinates");
  zipMode=true;setOrigin(lat,lng,place.display_name);
 }catch(e){if(request!==zipRequest)return;status.textContent=e.message+" Showing text matches; distance origin unchanged.";render();}
}
let zipTimer;qInput.oninput=()=>{clearTimeout(zipTimer);++zipRequest;zipMode=false;render();if(/^\d{5}$/.test(qInput.value.trim()))zipTimer=setTimeout(searchZip,350);};qInput.addEventListener("keydown",e=>{if(e.key==="Enter"){e.preventDefault();clearTimeout(zipTimer);if(/^\d{5}$/.test(qInput.value.trim()))searchZip();else if(/^\d+\s+/.test(qInput.value.trim()))searchAddress();else render();}});$("#sort").onchange=render;

function setView(v){view=v;setTimeout(()=>map&&map.invalidateSize(),50);$("#tl").setAttribute("aria-selected",v=="list");$("#tm").setAttribute("aria-selected",v=="map");
 $("#list").classList.toggle("hide",v=="map"&&innerWidth<860);$("#mapwrap").classList.toggle("hide",v=="list"&&innerWidth<860)}
$("#tl").onclick=()=>setView("list");$("#tm").onclick=()=>setView("map");
function lay(){if(innerWidth>=860){$("#list").classList.remove("hide");$("#mapwrap").classList.remove("hide")}else setView(view)}
addEventListener("resize",lay);
map=L.map("map");L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png",{maxZoom:19,attribution:"&copy; OpenStreetMap contributors"}).addTo(map);
layer=L.layerGroup().addTo(map);map.setView([ME.lat,ME.lng],11);
$("#loc").onclick=()=>{if(!navigator.geolocation)return toast("Location not supported");clearTimeout(zipTimer);++zipRequest;navigator.geolocation.getCurrentPosition(p=>{++zipRequest;zipMode=false;qInput.value="";setOrigin(p.coords.latitude,p.coords.longitude,"your GPS location");},()=>toast("Could not get your location"))};
lay();load();

function showCrowdMode(){
 let banner=document.getElementById("crowd-test-banner");
 if(crowdTest&&!banner){banner=document.createElement("p");banner.id="crowd-test-banner";banner.className="box";banner.textContent="Usability testing mode: all crowd levels are simulated or submitted for testing, not actual court conditions.";$("#count").closest(".meta").before(banner);}
 if(!crowdTest&&banner)banner.remove();
}
async function refreshCrowd(){
 if(crowdPolling||!C.length)return;
 crowdPolling=true;
 try{
 const r=await fetch("api/courts.php",{cache:"no-store"});const j=await r.json();if(!r.ok||!j.success)throw Error("Refresh failed");
 const modeChanged=crowdTest!==Boolean(j.crowd_test_mode);crowdTest=Boolean(j.crowd_test_mode);showCrowdMode();
 const rows=new Map(j.courts.map(x=>[Number(x.court_id),x]));let changed=modeChanged;
 C.forEach(c=>{const x=rows.get(c.id);if(!x)return;const level=({empty:"Low",moderate:"Moderate",crowded:"Busy"})[x.crowd_level]||"None", t=x.reported_epoch==null?null:Number(x.reported_epoch)*1000;if(c.cr!==level||c.t0!==t)changed=true;c.cr=level;c.t0=t;});
 if(changed)render();
 const d=$("#dlg"), c=byId(d.dataset.id), detail=$("#crowd-detail");
 if(d.open&&c&&detail){if(modeChanged){open(c.id);}else{detail.innerHTML=`<b>${crowdTest?"Latest test crowd report":"Latest crowd report"}: <span class="crowd ${c.cr}">${IC[c.cr]} ${CT(c.cr)}</span></b><div class="meter ${c.cr}" aria-hidden="true"><span></span><span></span><span></span></div><div class="sub">${c.t0?"Last report "+ago(c):"No recent report (within 60 minutes)."}</div>`;}}
 }catch(e){console.warn("Crowd refresh failed",e);}finally{crowdPolling=false;}
}
async function submitCrowd(button){
 if(!crowdTest||crowdSaving)return;const c=byId($("#dlg").dataset.id);if(!c)return;
 crowdSaving=true;button.disabled=true;
 try{const r=await fetch("api/crowd_test_report.php",{method:"POST",headers:{"Content-Type":"application/json","X-Crowd-Test":"1"},body:JSON.stringify({court_id:c.id,level:({Low:"empty",Moderate:"moderate",Busy:"crowded"})[button.dataset.rep]})});const j=await r.json();if(!r.ok||!j.success)throw Error(j.message||"Report failed");toast("Test crowd report saved.");await refreshCrowd();}catch(e){toast(e.message||"Could not save report.");}finally{crowdSaving=false;button.disabled=false;}
}
setInterval(refreshCrowd,10000);
