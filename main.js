document.addEventListener('DOMContentLoaded', () => {
  // =======================
  // --- Navigation Logic ---
  // =======================
  const pageOrder = ['symptoms.php','medical_history.php','contact_emergency.php','consent.php'];
  const getPageName = () => window.location.pathname.substring(window.location.pathname.lastIndexOf('/') + 1);
  const currentPage = getPageName();
  const pageIndex = pageOrder.indexOf(currentPage);
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  const submitBtn = document.getElementById('submitBtn');
  const pageForm = document.getElementById('pageForm');

  if (pageIndex === 0) {
    if (prevBtn) prevBtn.style.display = 'none';
    if (nextBtn) nextBtn.style.display = 'inline-block';
    if (submitBtn) submitBtn.style.display = 'none';
  } else if (pageIndex === pageOrder.length - 1 && pageIndex !== -1) {
    if (prevBtn) prevBtn.style.display = 'inline-block';
    if (nextBtn) nextBtn.style.display = 'none';
    if (submitBtn) submitBtn.style.display = 'inline-block';
  } else if (pageIndex > -1) {
    if (prevBtn) prevBtn.style.display = 'inline-block';
    if (nextBtn) nextBtn.style.display = 'inline-block';
    if (submitBtn) submitBtn.style.display = 'none';
  }

  const ensureNavInput = form => {
    let nav = form.querySelector('input[name="nav"]');
    if (!nav) {
      nav = document.createElement('input');
      nav.type = 'hidden';
      nav.name = 'nav';
      form.appendChild(nav);
    }
    return nav;
  };

  const serializeBodyAreas = () => {
    const hidden = document.getElementById('body_area');
    if (hidden) {
      const areas = Array.from(document.querySelectorAll('#bodyAreas .symptom-chip.active')).map(c => c.dataset.area);
      hidden.value = areas.join(',');
    }
  };

  if (pageForm && nextBtn) nextBtn.onclick = () => { ensureNavInput(pageForm).value='next'; serializeBodyAreas(); pageForm.submit(); };
  if (pageForm && prevBtn) prevBtn.onclick = () => { ensureNavInput(pageForm).value='prev'; serializeBodyAreas(); pageForm.submit(); };
  if (pageForm && submitBtn) submitBtn.onclick = () => { ensureNavInput(pageForm).value='next'; serializeBodyAreas(); pageForm.submit(); };
  if (pageForm) pageForm.addEventListener('submit', () => serializeBodyAreas());

  // =======================
  // --- Symptom Chips -----
  // =======================
  document.querySelectorAll('#bodyAreas .symptom-chip').forEach(chip => {
    chip.addEventListener('click', () => chip.classList.toggle('active'));
  });

  // =======================
  // --- File Attachment ---
  // =======================
  const attachment = document.getElementById('attachment');
  if (attachment) {
    const fileList = document.getElementById('fileList');
    attachment.addEventListener('change', () => {
      if (fileList) {
        fileList.textContent = '';
        const f = attachment.files[0];
        if (f) fileList.textContent = `${f.name} — ${Math.round(f.size / 1024)} KB`;
      }
    });
  }

  // =======================
  // --- Geolocation ------
  // =======================
  const detectBtn = document.getElementById('detectLocation');
  if (detectBtn) {
    detectBtn.addEventListener('click', () => {
      if (!navigator.geolocation) { alert('Geolocation is not supported'); return; }
      navigator.geolocation.getCurrentPosition(pos => {
        const { latitude, longitude } = pos.coords;
        const locationInput = document.getElementById('location');
        if (locationInput) locationInput.value = `${latitude.toFixed(4)}, ${longitude.toFixed(4)}`;
      }, err => alert('Location access denied or error.'));
    });
  }

  // =======================
  // --- Password Toggle ---
  // =======================
  document.querySelectorAll('.signup-pw-eye, .login-pw-eye').forEach(icon => {
    icon.addEventListener('click', () => {
      const input = icon.parentElement.querySelector('input[type="password"], input[type="text"]');
      if (input) input.type = input.type === 'password' ? 'text' : 'password';
    });
  });

  // =======================
  // --- Modals ------------
  // =======================
  document.querySelectorAll('[data-open]').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-open');
      const m = document.getElementById(id);
      if (m) m.classList.add('active');
    });
  });
  document.querySelectorAll('[data-close]').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('.modal')?.classList.remove('active'));
  });
  document.querySelectorAll('.modal').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) m.classList.remove('active'); });
  });

  // =======================
  // --- Doctor Availability
  // =======================
  document.querySelectorAll('.doctor-day').forEach(row => {
    const chk = row.querySelector('.day-available');
    const start = row.querySelector('.day-start');
    const end = row.querySelector('.day-end');
    const sync = () => {
      if (chk.checked) { start.disabled=false; end.disabled=false; } 
      else { start.value=''; end.value=''; start.disabled=true; end.disabled=true; }
    };
    chk.addEventListener('change', sync);
    sync();
  });

  // =======================
  // --- Hour Selection & Booking
  // =======================
  function updateBookedHoursForDoctor(doctorId){
    const modal = document.getElementById(`modal-${doctorId}`);
    if(!modal) return;
  
    fetch(`get_booked_hours.php?doctor_id=${doctorId}`)
      .then(res => res.json())
      .then(bookedHours => {
        // bookedHours is an array of "YYYY-MM-DD HH:MM"
        modal.querySelectorAll('.day-hours').forEach(dayDiv => {
          dayDiv.querySelectorAll('.hour-btn').forEach(btn => {
            const hour = btn.dataset.hour;
            const date = btn.dataset.date;
            const key = `${date} ${hour}`;
            if(bookedHours.includes(key)){
              btn.classList.add('booked');
              btn.classList.remove('selected');
              btn.disabled = true;
            } else {
              // Only reset buttons that were not previously booked
              if(!btn.classList.contains('selected')) {
                btn.classList.remove('booked');
                btn.disabled = false;
              }
            }
          });
        });
      });
  }
  

  function updateBookedHours(){
    document.querySelectorAll('.doctor-card .appoint-btn').forEach(btn => {
      const doctorId = btn.dataset.doctor;
      updateBookedHoursForDoctor(doctorId);
    });
  }

  // Initial load and refresh every 10 seconds
  updateBookedHours();
  setInterval(updateBookedHours, 10000);

  // Single click listener for hour selection and booking
  document.addEventListener('click', (e) => {
    // Select hour
    if(e.target.classList.contains('hour-btn')){
      const container = e.target.closest('.hours-grid');
      container.querySelectorAll('.hour-btn').forEach(b => b.classList.remove('selected'));
      e.target.classList.add('selected');
    }

    // Book appointment
    if(e.target.classList.contains('appoint-btn')){
      const btn = e.target;
      const doctorId = btn.dataset.doctor;
      const selected = document.querySelector(`#modal-${doctorId} .hour-btn.selected`);
      if(!selected){ alert('Please select an hour first'); return; }

      const hour = selected.dataset.hour;
      const date = selected.dataset.date;
      const patientId = btn.dataset.patient;

      fetch('appoint.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ doctor_id: doctorId, patient_id: patientId, hour, date })
      })
      .then(res => res.json())
      .then(data => {
        if(data.success){
          alert(`Appointment booked at ${hour} on ${date}`);
          // Immediately mark this button as booked
          selected.classList.add('booked');
          selected.disabled = true;
          selected.classList.remove('selected');
        } else {
          alert(data.message);
        }
      })
      .catch(err => alert('Error booking appointment'));
    }
  });

}); // DOMContentLoaded

// =======================
// --- Collect All Form Data
// =======================
function collectAll() {
  const get = id => document.getElementById(id)?.value || '';
  const areas = Array.from(document.querySelectorAll('#bodyAreas .symptom-chip.active')).map(c => c.dataset.area);
  const checked = Array.from(document.querySelectorAll('#symptomOptions input:checked')).map(i => i.value);

  return {
    profile: { name: get('name'), email: get('email'), dob: get('dob'), gender: get('gender') },
    symptoms: { text: get('symptomText'), areas, checked, duration: get('duration'), severity: get('severity') },
    history: { conditions: get('conditions'), meds: get('meds'), allergies: get('allergies'), surgeries: get('surgeries') },
    contact: { phone: get('phone'), emergency: get('emergencyContact'), location: get('location') },
    consent: { store: document.getElementById('consentStore')?.checked, share: document.getElementById('consentShare')?.checked, anon: document.getElementById('consentAnon')?.checked }
  };
}
