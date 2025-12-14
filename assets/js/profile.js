// assets/js/profile.js
$(function(){
  const token = localStorage.getItem('guvi_token');
  if (!token) {
    window.location.href = 'login.html';
    return;
  }

  function showStatus(msg) { $('#status').text(msg || ''); }

  // load profile
  $.ajax({
    url: 'php/profile.php',
    method: 'GET',
    headers: { 'Authorization': 'Bearer ' + token },
    success: function(res){
      if (res.user) {
        $('#p_name').val(res.user.name || '');
        $('#p_dob').val(res.user.dob || '');
        $('#p_age').val(res.user.age || '');
        $('#p_contact').val(res.user.contact || '');
        showStatus('Loaded profile.');
      } else {
        alert(res.error || 'Could not load profile');
        if (res.error && res.error.toLowerCase().includes('session')) {
          localStorage.removeItem('guvi_token');
          window.location.href = 'login.html';
        }
      }
    },
    error: function(xhr){
      alert(xhr.responseJSON?.error || 'Load failed');
      localStorage.removeItem('guvi_token');
      window.location.href = 'login.html';
    }
  });

  // update
  $('#profileForm').on('submit', function(e){
    e.preventDefault();
    const payload = {
      name: $('#p_name').val().trim(),
      dob: $('#p_dob').val() || null,
      age: $('#p_age').val() ? Number($('#p_age').val()) : null,
      contact: $('#p_contact').val().trim() || null
    };

    $.ajax({
      url: 'php/profile.php',
      method: 'POST',
      headers: { 'Authorization': 'Bearer ' + token },
      contentType: 'application/json',
      data: JSON.stringify(payload),
      success: function(res){
        if (res.success) {
          showStatus('Profile updated successfully');
          setTimeout(()=> showStatus(''), 2500);
        } else {
          alert(res.error || 'Update failed');
        }
      },
      error: function(xhr){
        alert(xhr.responseJSON?.error || 'Update error');
      }
    });
  });

  // logout button
  $('#logoutBtn').on('click', function(){
    localStorage.removeItem('guvi_token');
    localStorage.removeItem('guvi_token_ts');
    window.location.href = 'login.html';
  });
});
