const form = document.getElementById('registrationForm');
if (form) {
  const phone = form.querySelector('input[name="phone"]');
  phone.addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 10);
  });
}
