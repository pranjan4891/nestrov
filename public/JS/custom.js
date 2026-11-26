      
function openPopup(id) {
  document.getElementById(id).style.display = 'flex';
}

function closePopup(id) {
  document.getElementById(id).style.display = 'none';
}
      // amenities function 

  $(document).ready(function(){
      $(".amenities-carousel").owlCarousel({
        loop:true,
        margin:20,
        navText: [
          '<i class="fa fa-chevron-left"></i>',
          '<i class="fa fa-chevron-right"></i>'
        ],
        dots:false,
        responsive:{
          0:{items:1},
          768:{items:2},
          992:{items:3}
        }
      });
    });
  $(document).ready(function(){
      $(".owl-carousel").owlCarousel({
        loop:true,
        margin:20,
        dots:false,
        autoplay:true,
        autoplayTimeout:4000,
        responsive:{
          0:{ items:1 },
          600:{ items:2 },
          1000:{ items:4 }
        }
      });
    });

//  function for making active wishlist icon 

function toggleWishlist(el) {
    el.classList.toggle("active");
}

// product detail page banner slider funtion and pop for enquiry bottom 
 (function(){
      // thumbnail click -> change background
      const hero = document.querySelector('.hero');
      const thumbs = Array.from(document.querySelectorAll('.thumb'));
      const nextBtn = document.getElementById('nextBtn');
      let index = 0;

      function setActive(i, smooth=true){
        if(i < 0) i = thumbs.length - 1;
        if(i >= thumbs.length) i = 0;
        index = i;
        thumbs.forEach((t,idx)=>{
          t.classList.toggle('active', idx===i);
        });
        const src = thumbs[i].dataset.src;
        if(smooth){
          // smooth crossfade trick
          const overlay = document.createElement('div');
          overlay.style.backgroundImage = `url(${src})`;
          overlay.style.position = 'absolute';
          overlay.style.inset = '0';
          overlay.style.backgroundSize = 'cover';
          overlay.style.backgroundPosition = 'center center';
          overlay.style.zIndex = '1.05';
          overlay.style.opacity = '0';
          overlay.style.transition = 'opacity .45s ease';
          document.querySelector('.hero').appendChild(overlay);
          requestAnimationFrame(()=> overlay.style.opacity = '1');
          setTimeout(()=>{
            hero.style.backgroundImage = `url(${src})`;
            overlay.remove();
          },460);
        } else {
          hero.style.backgroundImage = `url(${src})`;
        }
      }

      thumbs.forEach((t, i)=>{
        t.addEventListener('click', ()=> setActive(i));
      });

      nextBtn.addEventListener('click', ()=> setActive(index + 1));

      // keyboard navigation: left/right
      document.addEventListener('keydown', (e) =>{
        if(e.key === 'ArrowRight') setActive(index+1);
        if(e.key === 'ArrowLeft') setActive(index-1);
      });

      // Enquiry modal
      const openBtn = document.getElementById('openEnquiry');
      const modal = document.getElementById('enquiryModal');
      const closeBtn = document.getElementById('closeModal');
      const cancelBtn = document.getElementById('cancelBtn');
      const form = document.getElementById('enquiryForm');

      function openModal(){
        modal.classList.add('open');
        modal.setAttribute('aria-hidden','false');
        // trap focus (simple)
        setTimeout(()=> modal.querySelector('input[name="name"]').focus(),80);
      }
      function closeModal(){
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden','true');
        openBtn.focus();
      }
      openBtn.addEventListener('click', openModal);
      closeBtn.addEventListener('click', closeModal);
      cancelBtn.addEventListener('click', closeModal);
      modal.addEventListener('click', (e)=>{ if(e.target === modal) closeModal(); });
      form.addEventListener('submit', (e)=>{
        e.preventDefault();
        // simulate sending
        const data = new FormData(form);
        // In a real app you'd send this via fetch to a server
        alert('Thanks, ' + (data.get('name') || 'there') + '! Your enquiry was submitted.');
        form.reset();
        closeModal();
      });

      // small touch: swipe left/right for mobile thumbs
      let startX = null;
      const g = document.querySelector('.gallery');
      g.addEventListener('touchstart', (e)=>{ startX = e.touches[0].clientX; });
      g.addEventListener('touchend', (e)=>{
        if(startX === null) return;
        const dx = e.changedTouches[0].clientX - startX;
        if(Math.abs(dx) > 30){
          setActive(index + (dx < 0 ? 1 : -1));
        }
        startX = null;
      });

      // initial
      setActive(0,false);
    })();


   