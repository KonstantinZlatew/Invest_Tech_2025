document.addEventListener('DOMContentLoaded',()=>{
  // NAVIGATION LOGIC (global multi-page)
  const pageOrder = [
    'register.php',
    'symptoms.php',
    'medical_history.php',
    'contact_emergency.php',
    'consent.php',
    'analysis.php',
    'appointment.php',
    'feedback.php'
  ];
  // Get filename from path
  function getPageName() {
    const path = window.location.pathname;
    return path.substring(path.lastIndexOf('/')+1);
  }
  const currentPage = getPageName();
  const pageIndex = pageOrder.indexOf(currentPage);
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  const submitBtn = document.getElementById('submitBtn');

  // Feedback page special case: only Back is visible
  if(pageIndex > -1 && pageOrder[pageIndex]==='feedback.php'){
    if(prevBtn) prevBtn.style.display = 'inline-block';
    if(nextBtn) nextBtn.style.display = 'none';
    if(submitBtn) submitBtn.style.display = 'none';
  } else if(pageIndex===0){ // first page
    if(prevBtn) prevBtn.style.display = 'none';
    if(nextBtn) nextBtn.style.display = 'inline-block';
    if(submitBtn) submitBtn.style.display = 'none';
  } else if(pageIndex === pageOrder.length-1 && pageIndex !== -1){ // last page
    if(prevBtn) prevBtn.style.display = 'inline-block';
    if(nextBtn) nextBtn.style.display = 'none';
    if(submitBtn) submitBtn.style.display = 'inline-block';
  } else if(pageIndex > -1){ // middle pages
    if(prevBtn) prevBtn.style.display = 'inline-block';
    if(nextBtn) nextBtn.style.display = 'inline-block';
    if(submitBtn) submitBtn.style.display = 'none';
  }

  // Navigation logic: go to prev/next page by URL
  if(pageIndex>-1) {
    if(prevBtn){
      prevBtn.onclick = ()=> window.location.href = pageOrder[pageIndex-1];
    }
    if(nextBtn){
      nextBtn.onclick = ()=> window.location.href = pageOrder[pageIndex+1];
    }
    if(submitBtn){
      submitBtn.onclick = (e)=>{
        e.preventDefault();
        alert('Form submitted! Implement saving logic as needed.');
      }
    }
  }

  // ----- Per-page helper logic below (symptom chip, geo, file input, etc) -----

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

  document.querySelectorAll('form').forEach(form=>{
    form.addEventListener('submit', e=>{
      e.preventDefault();
      alert('Form submitted! Implement saving logic as needed.');
    })
  });
});

function analyzeReport(){
    const text = (document.getElementById('symptomText').value || '').toLowerCase();
    const checked = Array.from(document.querySelectorAll('#symptomOptions input:checked')).map(i=>i.value);
    const severity = Number(document.getElementById('severity').value) || 0;
    const areas = Array.from(document.querySelectorAll('#bodyAreas .symptom-chip.active')).map(c=>c.dataset.area);

    let triage = 'Self-care';
    let level = 3;
    let reason = [];

    if(checked.includes('breath') || text.includes('shortness') || text.includes('δύσπνο') || areas.includes('chest')){
    level = 0; triage = 'Emergency'; reason.push('Respiratory / chest signs');
    }
    if(severity>=8){ level = Math.min(level,0); triage = 'Emergency'; reason.push('High reported pain'); }
    if(checked.includes('fever') && severity>=6){ level = Math.min(level,1); triage = 'Urgent'; reason.push('High fever'); }
    if(checked.includes('rash') && text.includes('swelling')){ level = Math.min(level,1); triage='Urgent'; reason.push('Allergic reaction'); }
    if(level===3 && checked.length>0) { level = 2; triage='See GP'; }

    const confidence = Math.max(50, Math.min(95, 50 + severity*4 + checked.length*6));

    return {triage,level,reason,confidence};
}

document.getElementById('analyzeBtn').addEventListener('click', ()=>{
    const r = analyzeReport();
    const area = document.getElementById('resultArea');
    area.classList.remove('danger');
    if(r.level===0) area.classList.add('danger');
    area.innerHTML = `
    <strong>Urgency:</strong> ${r.triage}<br>
    <strong>Reasons:</strong> ${r.reason.length? r.reason.join(', '): 'No red flags detected.'}<br>
    <strong>Confidence:</strong> ${r.confidence}%
    <div style="margin-top:10px">
        <button class="btn" onclick="alert('Call emergency services in your country')">Call emergency</button>
        <button class="btn ghost" onclick="saveSummary()">Save to profile</button>
    </div>
    `;
    // Move to results step after analysis
    showStep(5);
});

function saveSummary(){
    const data = collectAll();
    const key = 'demo_symptom_'+Date.now();
    localStorage.setItem(key, JSON.stringify(data));
    alert('Saved locally as '+key);
}

function collectAll(){
    const get = id=>document.getElementById(id)?.value || '';
    const areas = Array.from(document.querySelectorAll('#bodyAreas .symptom-chip.active')).map(c=>c.dataset.area);
    const checked = Array.from(document.querySelectorAll('#symptomOptions input:checked')).map(i=>i.value);
    return {
    profile: {name:get('name'),email:get('email'),dob:get('dob'),gender:get('gender')},
    symptoms: {text:get('symptomText'),areas,checked,duration:get('duration'),severity:get('severity')},
    history: {conditions:get('conditions'),meds:get('meds'),allergies:get('allergies'),surgeries:get('surgeries')},
    contact: {phone:get('phone'),emergency:get('emergencyContact'),location:get('location')},
    consent: {store:document.getElementById('consentStore').checked, share:document.getElementById('consentShare').checked, anon:document.getElementById('consentAnon').checked}
    };
}

document.getElementById('multiForm').addEventListener('submit', e=>{
    e.preventDefault();
    const data = collectAll();
    const blob = new Blob([JSON.stringify(data, null, 2)], {type:'application/json'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a'); a.href = url; a.download = 'symptom_report.json'; a.click();
    URL.revokeObjectURL(url);
});

document.querySelectorAll('#rating .star').forEach(s=>{
    s.addEventListener('click', ()=>{
    const v = Number(s.dataset.val);
    document.getElementById('rating').dataset.value = v;
    document.querySelectorAll('#rating .star').forEach(st=> st.textContent = Number(st.dataset.val) <= v ? '★' : '☆');
    });
});

document.getElementById('downloadSummary').addEventListener('click', ()=>{
    const data = collectAll();
    const summary = [`Summary of report - ${new Date().toLocaleString()}`,'',JSON.stringify(data, null, 2)].join('\n');
    const blob = new Blob([summary], {type:'text/plain'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a'); a.href = url; a.download = 'summary.txt'; a.click(); URL.revokeObjectURL(url);
});

prevBtn.style.display = 'none';