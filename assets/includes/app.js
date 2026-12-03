// Show/hide password
document.querySelectorAll('.eye').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var input = btn.parentElement.querySelector('input');
    input.type = input.type === 'password' ? 'text' : 'password';
  });
});

// Light client-side validation (server-side PHP validation is the real check)
var emailRx = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
document.querySelectorAll('form[data-validate]').forEach(function (form) {
  function setError(input, msg) {
    var el = input.closest('.field').querySelector('.error');
    el.textContent = msg;
    input.classList.toggle('invalid', !!msg);
    return !msg;
  }
  form.addEventListener('submit', function (ev) {
    var ok = true, f = form.elements;
    if (f.name) ok = setError(f.name, f.name.value.trim() ? '' : 'Full name is required.') && ok;
    if (f.email) {
      var v = f.email.value.trim();
      ok = setError(f.email, !v ? 'Email address is required.' : !emailRx.test(v) ? 'Please enter a valid email address.' : '') && ok;
    }
    if (f.password) {
      var p = f.password.value, isReg = !!f.confirm;
      ok = setError(f.password, !p ? 'Password is required.' : (isReg && p.length < 8) ? 'Password must be at least 8 characters.' : '') && ok;
    }
    if (f.confirm) ok = setError(f.confirm, !f.confirm.value ? 'Please confirm your password.' : f.confirm.value !== f.password.value ? 'Passwords do not match.' : '') && ok;
    if (!ok) ev.preventDefault();
  });
});
