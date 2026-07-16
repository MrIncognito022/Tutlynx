document.addEventListener('DOMContentLoaded',function(){
  const header=document.querySelector('.site-header');
  const setHeader=()=>{if(header)header.classList.toggle('is-scrolled',window.scrollY>12);};
  setHeader();window.addEventListener('scroll',setHeader,{passive:true});
  const toggle=document.querySelector('.menu-toggle');
  const nav=document.querySelector('.primary-nav');
  if(toggle&&nav){
    const close=()=>{toggle.setAttribute('aria-expanded','false');nav.classList.remove('is-open');document.body.classList.remove('menu-open');};
    toggle.addEventListener('click',()=>{const open=toggle.getAttribute('aria-expanded')==='true';toggle.setAttribute('aria-expanded',String(!open));nav.classList.toggle('is-open',!open);document.body.classList.toggle('menu-open',!open);});
    nav.addEventListener('click',e=>{if(e.target.closest('a'))close();});
    document.addEventListener('keydown',e=>{if(e.key==='Escape'){close();toggle.focus();}});
    window.addEventListener('resize',()=>{if(window.innerWidth>980)close();});
  }
  document.querySelectorAll('.accordion-item button').forEach(button=>{
    button.addEventListener('click',()=>{const expanded=button.getAttribute('aria-expanded')==='true';const panel=document.getElementById(button.getAttribute('aria-controls'));button.setAttribute('aria-expanded',String(!expanded));panel.hidden=expanded;button.querySelector('[aria-hidden]').textContent=expanded?'+':'−';});
  });
  const modal=document.getElementById('register-modal');
  if(modal){
    let lastFocus=null;
    const focusable=()=>Array.from(modal.querySelectorAll('button:not([disabled]),input:not([disabled]):not([type="hidden"]),select:not([disabled]),textarea:not([disabled])')).filter(el=>el.offsetParent!==null);
    const openModal=()=>{lastFocus=document.activeElement;modal.hidden=false;modal.setAttribute('aria-hidden','false');document.body.classList.add('modal-open');requestAnimationFrame(()=>{const first=modal.querySelector('input[name="student_name"]');if(first)first.focus();});};
    const closeModal=()=>{modal.hidden=true;modal.setAttribute('aria-hidden','true');document.body.classList.remove('modal-open');if(lastFocus)lastFocus.focus();};
    document.querySelectorAll('[data-register-open]').forEach(button=>button.addEventListener('click',openModal));
    modal.querySelectorAll('[data-register-close]').forEach(button=>button.addEventListener('click',closeModal));
    modal.addEventListener('keydown',event=>{if(event.key==='Escape'){closeModal();return;}if(event.key==='Tab'){const items=focusable();if(!items.length)return;const first=items[0],last=items[items.length-1];if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}}});
    const form=modal.querySelector('.register-form');
    const subjectGroup=modal.querySelector('.subject-choices');
    const subjectBoxes=Array.from(modal.querySelectorAll('input[name="subjects[]"]'));
    if(form&&subjectGroup&&subjectBoxes.length){
      const validateSubjects=()=>{const valid=subjectBoxes.some(box=>box.checked);subjectGroup.classList.toggle('is-invalid',!valid);return valid;};
      subjectBoxes.forEach(box=>box.addEventListener('change',validateSubjects));
      form.addEventListener('submit',event=>{const subjectsValid=validateSubjects();const fieldsValid=form.checkValidity();if(!subjectsValid||!fieldsValid){event.preventDefault();if(!fieldsValid)form.reportValidity();else subjectBoxes[0].focus();}});
    }
  }
  const toast=document.querySelector('.form-toast');
  if(toast)setTimeout(()=>toast.remove(),7000);
  const reduceMotion=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const groups=document.querySelectorAll('.subjects-grid,.feature-grid,.steps,.pricing-grid,.curricula-section ul');
  groups.forEach(group=>Array.from(group.children).forEach((item,index)=>{item.classList.add('reveal','stagger-item');item.style.setProperty('--stagger',String(index%6));}));
  document.querySelectorAll('.section-heading,.cta-panel,.international,.testimonial-placeholder,.faq-layout').forEach(item=>item.classList.add('reveal'));
  const reveals=document.querySelectorAll('.reveal');
  if(reduceMotion||!('IntersectionObserver' in window)){reveals.forEach(item=>item.classList.add('is-visible'));return;}
  const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}}),{threshold:.12,rootMargin:'0px 0px -35px'});
  reveals.forEach(item=>observer.observe(item));
});
