document.addEventListener('DOMContentLoaded', function () {
  const birthdateInput = document.getElementById('birthdate');
  const ageInput = document.getElementById('age');
  const ageHint = document.getElementById('ageHint');
  const birthdateHint = document.getElementById('birthdateHint');
  const nameInput = document.getElementById('name');
  const phoneInput = document.getElementById('phone');
  const farmSizeInput = document.getElementById('farm_size');

  function calcAge(dateStr) {
    if (!dateStr) return '';
    const dob = new Date(dateStr);
    if (isNaN(dob.getTime())) return '';
    const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    return age;
  }
  function updateAge() {
    const a = calcAge(birthdateInput.value);
    if (a !== '' && a >= 0) ageInput.value = a;
    // Reset hints
    ageHint?.classList.add('hidden');
    birthdateHint?.classList.add('hidden');
    if (birthdateHint) birthdateHint.textContent = '';
    if (ageHint) ageHint.textContent = '';
    // Future date
    if (birthdateInput.value) {
      const dob = new Date(birthdateInput.value);
      const today = new Date();
      if (dob > today) {
        if (birthdateHint) birthdateHint.textContent = 'Birth date must be in the past.';
        birthdateHint?.classList.remove('hidden');
      }
    }
    // Age range hints
    if (a !== '' && (a < 0 || a < 18 || a > 100)) {
      if (a < 0 && ageHint) ageHint.textContent = 'Age is negative due to a future birth date and will not be accepted.';
      else if (a < 18 && ageHint) ageHint.textContent = 'Age must be at least 18 years old.';
      else if (a > 100 && ageHint) ageHint.textContent = 'Age cannot exceed 100 years.';
      ageHint?.classList.remove('hidden');
    }
  }
  birthdateInput?.addEventListener('change', updateAge);
  birthdateInput?.addEventListener('input', updateAge);
  updateAge();

  // Name formatter
  function formatName(v){
    v = v.replace(/[^A-Za-z ]+/g, '');
    v = v.replace(/\s+/g, ' ').trim();
    v = v.split(' ').filter(Boolean).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ');
    return v;
  }
  nameInput?.addEventListener('input', () => {
    const pos = nameInput.selectionStart;
    const formatted = formatName(nameInput.value);
    nameInput.value = formatted;
    nameInput.setSelectionRange(pos, pos);
  });

  // Phone digits only
  phoneInput?.addEventListener('input', () => {
    phoneInput.value = phoneInput.value.replace(/\D+/g, '').slice(0, 15);
  });

  // Farm size up to 2 decimals
  function sanitizeFarmSize(v){
    v = v.replace(/[^\d.]/g, '');
    const parts = v.split('.');
    if (parts.length > 2) {
      v = parts[0] + '.' + parts.slice(1).join('');
    }
    v = v.replace(/^(\d{0,6})(?:\.(\d{0,2})?)?.*$/, (m, a, b) => b !== undefined ? (a + '.' + b) : a);
    return v;
  }
  farmSizeInput?.addEventListener('input', () => {
    const sanitized = sanitizeFarmSize(farmSizeInput.value);
    farmSizeInput.value = sanitized;
  });
});
