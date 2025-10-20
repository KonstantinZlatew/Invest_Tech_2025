document.addEventListener('DOMContentLoaded',()=>{
  // NAVIGATION LOGIC (global multi-page)
  const pageOrder = [
    'symptoms.php',
    'medical_history.php',
    'contact_emergency.php',
    'consent.php'
  ];
  function getPageName() {
    const path = window.location.pathname;
    return path.substring(path.lastIndexOf('/')+1);
  }
  const currentPage = getPageName();
  const pageIndex = pageOrder.indexOf(currentPage);
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  const submitBtn = document.getElementById('submitBtn');
  const pageForm = document.getElementById('pageForm');

  if(pageIndex===0){
    if(prevBtn) prevBtn.style.display = 'none';
    if(nextBtn) nextBtn.style.display = 'inline-block';
    if(submitBtn) submitBtn.style.display = 'none';
  } else if(pageIndex === pageOrder.length-1 && pageIndex !== -1){
    if(prevBtn) prevBtn.style.display = 'inline-block';
    if(nextBtn) nextBtn.style.display = 'none';
    if(submitBtn) submitBtn.style.display = 'inline-block';
  } else if(pageIndex > -1){
    if(prevBtn) prevBtn.style.display = 'inline-block';
    if(nextBtn) nextBtn.style.display = 'inline-block';
    if(submitBtn) submitBtn.style.display = 'none';
  }

  function ensureNavInput(form){
    let nav = form.querySelector('input[name="nav"]');
    if(!nav){ nav = document.createElement('input'); nav.type='hidden'; nav.name='nav'; form.appendChild(nav); }
    return nav;
  }
  function serializeBodyAreas(){
    const hidden = document.getElementById('body_area');
    if(hidden){
      const areas = Array.from(document.querySelectorAll('#bodyAreas .symptom-chip.active')).map(c=>c.dataset.area);
      hidden.value = areas.join(',');
    }
  }

  if(pageForm && nextBtn){
    nextBtn.onclick = ()=> { const nav=ensureNavInput(pageForm); nav.value='next'; serializeBodyAreas(); pageForm.submit(); };
  }
  if(pageForm && prevBtn){
    prevBtn.onclick = ()=> { const nav=ensureNavInput(pageForm); nav.value='prev'; serializeBodyAreas(); pageForm.submit(); };
  }
  if(pageForm && submitBtn){
    submitBtn.onclick = ()=> { const nav=ensureNavInput(pageForm); nav.value='next'; serializeBodyAreas(); pageForm.submit(); };
  }

  // Also handle native submits (e.g., pressing Enter)
  if(pageForm){
    pageForm.addEventListener('submit', ()=>{ serializeBodyAreas(); });
  }

  // ----- Per-page helper logic (chips, geo, attachment) -----
  document.querySelectorAll('#bodyAreas .symptom-chip').forEach(chip => {
    chip.addEventListener('click', () => chip.classList.toggle('active'));
  });

  const attachment = document.getElementById('attachment');
  if(attachment){
    const fileList = document.getElementById('fileList');
    attachment.addEventListener('change', ()=>{
      if(fileList){
        fileList.textContent = '';
        const f = attachment.files[0];
        if(f) fileList.textContent = `${f.name} — ${Math.round(f.size/1024)} KB`;
      }
    });
  }

  const detectBtn = document.getElementById('detectLocation');
  if(detectBtn){
    detectBtn.addEventListener('click', ()=>{
      if(!navigator.geolocation){ alert('Geolocation is not supported here.'); return; }
      navigator.geolocation.getCurrentPosition(pos=>{
        const {latitude, longitude} = pos.coords;
        const locationInput = document.getElementById('location');
        if(locationInput) locationInput.value = `${latitude.toFixed(4)}, ${longitude.toFixed(4)}`;
      }, err=>alert('Location access denied or error.'));
    });
  }
});

function collectAll(){
    const get = id=>document.getElementById(id)?.value || '';
    const areas = Array.from(document.querySelectorAll('#bodyAreas .symptom-chip.active')).map(c=>c.dataset.area);
    const checked = Array.from(document.querySelectorAll('#symptomOptions input:checked')).map(i=>i.value);
    return {
    profile: {name:get('name'),email:get('email'),dob:get('dob'),gender:get('gender')},
    symptoms: {text:get('symptomText'),areas,checked,duration:get('duration'),severity:get('severity')},
    history: {conditions:get('conditions'),meds:get('meds'),allergies:get('allergies'),surgeries:get('surgeries')},
    contact: {phone:get('phone'),emergency:get('emergencyContact'),location:get('location')},
    consent: {store:document.getElementById('consentStore')?.checked, share:document.getElementById('consentShare')?.checked, anon:document.getElementById('consentAnon')?.checked}
    };
}

// Password toggle (optional icons)
document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('.signup-pw-eye, .login-pw-eye').forEach(function(icon){
    icon.addEventListener('click', function(){
      var input = icon.parentElement.querySelector('input[type="password"],input[type="text"]');
      if(input){ input.type = input.type==='password' ? 'text' : 'password'; }
    });
  });
});

document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('[data-open]').forEach(btn=>{
    btn.addEventListener('click',()=>{
      const id = btn.getAttribute('data-open');
      const m = document.getElementById(id); if(m) m.classList.add('active');
    })
  })
  document.querySelectorAll('[data-close]').forEach(btn=>{
    btn.addEventListener('click',()=>{ btn.closest('.modal')?.classList.remove('active'); })
  })
  document.querySelectorAll('.modal').forEach(m=>{
    m.addEventListener('click',e=>{ if(e.target===m) m.classList.remove('active'); })
  })
});