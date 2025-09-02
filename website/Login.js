document.addEventListener('DOMContentLoaded', function() {
    const loginButton = document.querySelector('button[type="submit"]');
    const signupLink = document.querySelector('.options a:nth-child(1)');
  
    loginButton.addEventListener('click', function(event) {
      event.preventDefault();
  
      // Get the form input values
      const usernameOrEmail = document.querySelector('input[type="text"]').value;
      const password = document.querySelector('input[type="password"]').value;
      
      // Error message element
      let errorMessage = document.querySelector('.error-message');
      if (!errorMessage) {
        // Create error message element if it doesn't exist
        errorMessage = document.createElement('p');
        errorMessage.className = 'error-message';
        errorMessage.style.color = 'red';
        document.querySelector('.login-box').appendChild(errorMessage);
      }
  
      // Check which fields are empty and display specific messages
      let errorMessages = [];
      if (!usernameOrEmail) {
        errorMessages.push("Username/email missing");
      }
      if (!password) {
        errorMessages.push("Password missing");
      }
      
      if (errorMessages.length > 0) {
        // Display the concatenated error message(s)
        errorMessage.textContent = errorMessages.join('. ') + '.';
        return;
      } else {
        errorMessage.textContent = ''; // Clear any existing error message
      }
  
      // Send the POST request with the credentials
      fetch('login.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `username=${encodeURIComponent(usernameOrEmail)}&password=${encodeURIComponent(password)}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          window.location.href = 'HomePage.html';
        } else {
          errorMessage.textContent = 'Login failed: ' + data.message;
        }
      })
      .catch(error => {
        errorMessage.textContent = 'An error occurred. Please try again later.';
        console.error('Error:', error);
      });
    });
  
    signupLink.addEventListener('click', function(event) {
      event.preventDefault();
      window.location.href = 'SignUpPage.html';
    });
  });