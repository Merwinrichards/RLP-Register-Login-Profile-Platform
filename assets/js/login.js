// assets/js/login.js
$(function(){
  $('#loginForm').on('submit', function(e){
    e.preventDefault();
    const payload = {
      email: $('#l_email').val().trim(),
      password: $('#l_password').val()
    };

    if (!payload.email || !payload.password) {
      alert('Enter email & password');
      return;
    }

    $.ajax({
      url: 'php/login.php',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(payload),
      success: function(res){
        if (res.token) {
          localStorage.setItem('guvi_token', res.token);
          localStorage.setItem('guvi_token_ts', Date.now());
          window.location.href = 'profile.html';
        } else {
          alert(res.error || 'Login failed');
        }
      },
      error: function(xhr){
        alert(xhr.responseJSON?.error || 'Login error');
      }
    });
  });
});
