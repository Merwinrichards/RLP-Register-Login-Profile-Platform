// assets/js/register.js
$(function(){
  $('#registerForm').on('submit', function(e){
    e.preventDefault();
    const payload = {
      email: $('#r_email').val().trim(),
      password: $('#r_password').val(),
      name: $('#r_name').val().trim(),
      dob: $('#r_dob').val() || null,
      age: $('#r_age').val() ? Number($('#r_age').val()) : null,
      contact: $('#r_contact').val().trim() || null
    };

    // small client-side validation to make payload cleaner
    if (!payload.email || !payload.password || payload.password.length < 6) {
      alert('Provide a valid email and a password of at least 6 characters.');
      return;
    }

    $.ajax({
      url: 'php/register.php',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(payload),
      success: function(res){
        if (res.success) {
          alert('Registered! Please login.');
          window.location.href = 'login.html';
        } else {
          alert(res.error || 'Registration failed');
        }
      },
      error: function(xhr){
        const msg = xhr.responseJSON?.error || 'Server error';
        alert(msg);
      }
    });
  });
});
