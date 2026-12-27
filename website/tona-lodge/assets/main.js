(()=>{'use strict';const burger=document.querySelector('#burger'),menu=document.querySelector('#menu');
function closeMenu(){menu?.classList.remove('open');burger?.setAttribute('aria-expanded','false');burger?.setAttribute('aria-label','Open menu');}
burger?.addEventListener('click',()=>{const open=burger.getAttribute('aria-expanded')!=='true';menu.classList.toggle('open',open);burger.setAttribute('aria-expanded',String(open));burger.setAttribute('aria-label',open?'Close menu':'Open menu');});menu?.addEventListener('click',e=>{if(e.target.closest('a'))closeMenu();});
addEventListener('keydown',e=>{if(e.key==='Escape'){closeMenu();}});
const dialog=document.querySelector('#gallery-dialog'),image=document.querySelector('#gallery-image'),caption=document.querySelector('#gallery-caption');let last;
document.querySelectorAll('.gallery-open').forEach(button=>button.addEventListener('click',()=>{last=button;const img=button.querySelector('img');image.src=img.src;image.alt=img.alt;caption.textContent=img.alt;dialog.showModal();}));dialog?.querySelector('button').addEventListener('click',()=>dialog.close());dialog?.addEventListener('close',()=>last?.focus());dialog?.addEventListener('click',e=>{if(e.target===dialog)dialog.close();});
const arrival=document.querySelector('[name=arrival]'),departure=document.querySelector('[name=departure]');arrival?.addEventListener('change',()=>{departure.min=arrival.value;});
document.querySelector('.error-summary')?.focus();
})();
