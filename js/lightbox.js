// Simple lightbox implementation (no dependencies)
document.addEventListener('DOMContentLoaded', function(){
  const triggers = document.querySelectorAll('.lightbox-trigger');
  if(!triggers.length) return;

  // create modal
  const modal = document.createElement('div');
  modal.id = 'simple-lightbox';
  modal.innerHTML = '<div class="lb-backdrop"></div><div class="lb-content"><button class="lb-close">×</button><img class="lb-image" src="" alt=""><div class="lb-caption"></div></div>';
  document.body.appendChild(modal);
  const lb = document.getElementById('simple-lightbox');
  const img = lb.querySelector('.lb-image');
  const caption = lb.querySelector('.lb-caption');
  const close = lb.querySelector('.lb-close');

  function open(src, text){ img.src = src; caption.textContent = text || ''; lb.classList.add('open'); document.body.style.overflow='hidden'; }
  function closeLB(){ lb.classList.remove('open'); img.src=''; caption.textContent=''; document.body.style.overflow=''; }

  triggers.forEach(t => {
    t.addEventListener('click', function(e){
      e.preventDefault();
      open(this.href, this.dataset.caption || '');
    });
  });

  close.addEventListener('click', closeLB);
  lb.querySelector('.lb-backdrop').addEventListener('click', closeLB);
  document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeLB(); });
});
