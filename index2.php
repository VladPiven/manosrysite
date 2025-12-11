<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<title>Перегляд Masonry</title>
<link rel="stylesheet" href="style.css">
<style>
#masonryContainer{column-count:3;column-gap:15px;width:100%;max-width:1000px;margin:20px auto}
.masonry-item{break-inside:avoid;margin-bottom:15px;background:#fff;padding:15px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);overflow:hidden}
.masonry-item img{max-width:100%;display:block;margin-top:10px;border-radius:6px}
#lastUpdate{margin-top:20px;font-style:italic}
@media(max-width:768px){#masonryContainer{column-count:1}}
</style>
</head>
<body>

<div class="block block1">Що я люблю, не дуже та й таке<div class="x">Картіночка тут</div></div>

<div class="main-content">
<div class="middle-container">

<div class="block block2">
<nav><ul>
<li><a href="index1.php">Створення Masonry</a></li>
<li><a href="index2.php">Перегляд Masonry</a></li>
<li><a href="index.html">Стандартна сторінка</a></li>
<li><a href="#" id="secret-btn">Секретна сторінка</a></li>
</ul></nav>
</div>

<div class="center-column">
<div class="block block3">Не придумав, тому хай буде так, але тут може бути ваша реклама</div>
<div class="block block5">
<h1>Masonry сітка (автооновлення кожні 5 сек)</h1>
<div id="masonryContainer">Завантаження...</div>
<p id="lastUpdate"></p>
</div>
</div>

<div class="block block4">
<h1>Чому замовити рекламу в мене?</h1>
<p>Бо я не просто рекламщик, я <span class="highlight">мемний магістр</span>!</p>
<p>Ваша реклама буде такою соковитою, що навіть котики в інтернеті лайкатимуть!</p>
<p>Мої кампанії - це як борщ: усе по рецепту, але з перчинкою креативу!</p>
<p>Таргетинг? Точно в яблучко! Бюджет? Економлю, як бабуся на базарі!</p>
<p>А ще я даю <span class="highlight">100% гарантію вау-ефекту</span> або блокую вас!</p>
<p>Звіти? Прозоріші, ніж сльоза єдинорога!</p>
<p>Тож не тягни кота за хвіст - замовляй рекламу в мене, і твій бізнес злетить до зірок!</p>
<button onclick="alert('Замовити зараз!')">Замовити зараз!</button>
</div>

</div>
<div class="block block6">Підвал з людьми(тут також може бути ваша реклама)</div>
</div>

<div class="block block7">Тут може бути ваша реклама*<div class="y">Отаковотаквот</div></div>

<video id="secret-video" src="video.mp4" preload="auto"></video>
<button id="close-video">X</button>

<script>
const btn=document.getElementById('secret-btn');
const video=document.getElementById('secret-video');
const mainContent=document.querySelector('.main-content');
const closeBtn=document.getElementById('close-video');
btn.addEventListener('click',e=>{e.preventDefault();mainContent.style.display='none';video.style.display='block';video.muted=false;video.currentTime=0;video.play();closeBtn.style.display='none';setTimeout(()=>{closeBtn.style.display='block'},5000)});
closeBtn.addEventListener('click',()=>{video.pause();video.currentTime=0;video.style.display='none';closeBtn.style.display='none';mainContent.style.display='block'});

document.addEventListener('DOMContentLoaded',()=>{const block3=document.querySelector('.block3');const block6=document.querySelector('.block6');const t=block3.innerHTML;block3.innerHTML=block6.innerHTML;block6.innerHTML=t});

const a=10,b=20,h=8;
const trapezoidArea=(a+b)*h/2;
document.addEventListener('DOMContentLoaded',()=>{const block5=document.querySelector('.block5');const p=document.createElement('p');p.style.marginTop='30px';p.style.fontWeight='bold';p.textContent=`Площа трапеції: ${trapezoidArea}`;block5.appendChild(p)});

function setCookie(n,v,d=365){const e=new Date();e.setTime(e.getTime()+d*86400000);document.cookie=`${n}=${encodeURIComponent(v)};expires=${e.toUTCString()};path=/`}
function getCookie(n){const m=document.cookie.match(new RegExp('(^| )'+n+'=([^;]+)'));return m?decodeURIComponent(m[2]):null}
function deleteCookie(n){document.cookie=`${n}=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/`}

document.addEventListener('DOMContentLoaded',()=>{const saved=getCookie('divisors');const block5=document.querySelector('.block5');if(saved){const a=confirm(`Збережені дільники: ${saved}\nЗалишити їх?`);if(!a){deleteCookie('divisors');location.reload()}}else{const f=`<div style="margin:30px 0;padding:20px;background:#f0f0f0;border-radius:10px;"><label>Введіть натуральне число: <input type="number" id="numForDivisors" min="1" value="12"></label><button type="button" id="findDivisorsBtn">Знайти дільники</button></div>`;block5.insertAdjacentHTML('beforeend',f);document.getElementById('findDivisorsBtn').addEventListener('click',()=>{const n=parseInt(document.getElementById('numForDivisors').value);if(!n||n<1)return alert('Некоректне число');const d=[];for(let i=1;i<=n;i++)if(n%i===0)d.push(i);const r=d.join(', ');alert(`Дільники числа ${n}: ${r}`);setCookie('divisors',r)})}});

document.addEventListener('DOMContentLoaded',()=>{const block4=document.querySelector('.block4');function cap(){const w=document.createTreeWalker(block4,NodeFilter.SHOW_TEXT,null);const n=[];while(w.nextNode())if(!w.currentNode.parentNode.closest('script,style'))n.push(w.currentNode);n.forEach(node=>{node.textContent=node.textContent.replace(/(^|\s)(.)/g,(m,s,l)=>s+l.toUpperCase())})}const s=localStorage.getItem('capitalizeFirst')==='true';const c=document.createElement('div');c.style.cssText='padding:20px 0;border-bottom:2px solid #ff4500;margin-bottom:20px';c.innerHTML=`<label style="margin-right:30px;font-weight:bold"><input type="radio" name="cap" value="on" ${s?'checked':''}> Великі перші літери</label><label style="font-weight:bold"><input type="radio" name="cap" value="off" ${!s?'checked':''}> Звичайний текст</label>`;block4.insertBefore(c,block4.firstChild);if(s)cap();c.addEventListener('change',e=>{if(e.target.name!=='cap')return;const on=e.target.value==='on';localStorage.setItem('capitalizeFirst',on);if(on)cap();else location.reload()})});

document.addEventListener('DOMContentLoaded',()=>{const x=document.querySelector('.x');const block4=document.querySelector('.block4');const saved=JSON.parse(localStorage.getItem('customImages')||'[]');saved.forEach(src=>addImg(src));x.style.cursor='pointer';x.addEventListener('click',()=>{if(document.getElementById('imgForm'))return;const f=`<div id="imgForm" style="margin:40px 0;padding:20px;background:#f9f9f9;border:2px dashed #aaa;border-radius:10px"><input type="url" id="imgUrl" placeholder="URL зображення"><button id="addImgBtn">Додати</button></div>`;document.querySelector('.block5').insertAdjacentHTML('beforeend',f);document.getElementById('addImgBtn').addEventListener('click',()=>{const u=document.getElementById('imgUrl').value.trim();if(!u)return alert('Введіть URL');addImg(u);let a=JSON.parse(localStorage.getItem('customImages')||'[]');a.push(u);localStorage.setItem('customImages',JSON.stringify(a));document.getElementById('imgUrl').value=''})});function addImg(src){const w=document.createElement('div');w.style.margin='20px 0';w.style.position='relative';const i=document.createElement('img');i.src=src;i.style.maxWidth='100%';i.style.borderRadius='10px';i.onerror=()=>w.remove();const b=document.createElement('button');b.textContent='Видалити';b.style.position='absolute';b.style.top='10px';b.style.right='10px';b.style.background='rgba(0,0,0,0.6)';b.style.color='white';b.style.border='none';b.style.padding='5px 10px';b.style.cursor='pointer';b.onclick=()=>{w.remove();let a=JSON.parse(localStorage.getItem('customImages')||'[]');const idx=a.indexOf(src);if(idx>-1)a.splice(idx,1);localStorage.setItem('customImages',JSON.stringify(a))};w.append(i,b);block4.append(w)}});

document.addEventListener('DOMContentLoaded',()=>{const container=document.getElementById('masonryContainer');const status=document.getElementById('lastUpdate');let last=0;function load(){fetch('load.php').then(r=>r.json()).then(res=>{if(res.success&&res.timestamp>last){last=res.timestamp;container.innerHTML='';res.data.forEach(item=>{const div=document.createElement('div');div.className='masonry-item';div.style.height=item.height+'px';let html=`<p>${item.content}</p>`;if(item.image)html+=`<img src="${item.image}" alt="">`;div.innerHTML=html;container.appendChild(div)});status.textContent='Останнє оновлення: '+new Date(res.timestamp*1000).toLocaleString()}})}load();setInterval(load,5000)});

</script>
</body>
</html>