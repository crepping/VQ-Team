document.addEventListener('click',e=>{
 const next=e.target.closest('[data-vq-next]'),prev=e.target.closest('[data-vq-prev]');
 if(next||prev){const carousel=e.target.closest('[data-vq-carousel]');const pages=[...carousel.querySelectorAll('[data-vq-page]')];let current=pages.findIndex(page=>!page.hidden);current=Math.max(0,Math.min(pages.length-1,current+(next?1:-1)));pages.forEach((page,index)=>{page.hidden=index!==current;page.setAttribute('aria-hidden',index===current?'false':'true')});carousel.querySelector('[data-vq-prev]').disabled=current===0;carousel.querySelector('[data-vq-next]').disabled=current===pages.length-1;carousel.querySelector('[data-vq-count]').textContent=(current+1)+' / '+pages.length;return;}
 const a=e.target.closest('[data-vq-photo]');if(!a||!HTMLDialogElement.prototype.showModal)return;
 e.preventDefault();let d=document.querySelector('.vq-viewer');
 if(!d){d=document.createElement('dialog');d.className='vq-viewer';d.innerHTML='<button type="button" aria-label="Cerrar">Cerrar ×</button><img alt="Foto ampliada">';document.body.append(d);d.querySelector('button').onclick=()=>d.close();d.onclick=e=>{if(e.target===d)d.close()};}
 d.querySelector('img').src=a.href;d.showModal();
});
