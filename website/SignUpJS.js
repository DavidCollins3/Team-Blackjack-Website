document.getElementById('signupForm').addEventListener('submit', function (e) {
    e.preventDefault(); 

    /* Example for existing username and email
    const existedUsername = ['JDoe11', 'jdoe11'];
    const existedEmail = ['jdoe11@gmail.com'];*/

    const signupformData = {
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        confirmPassword: document.getElementById('confirm-password').value
    };

    // Check if all fields are left empty
    if (!signupformData.username && !signupformData.email && !signupformData.password && !signupformData.confirmPassword) {
        alert("Fill out the following fields: Username, Email Address, Password, and Confirm Password");
        //console.log("Fill out the following fields: Username, Email Address, Password and Confirm Password");
        return; 
    }

    //check if email and passwords are left empty
    if (!signupformData.email && !signupformData.password && !signupformData.confirmPassword) {
        alert("Fill out the following fields: Email Address, Password and Confirm Password");
        //console.log("Fill out the following fields: Email Address, Password and Confirm Password");
        return; 
    }

    //check if passwords are left empty
    if (!signupformData.password && !signupformData.confirmPassword) {
        alert("Fill out the following fields: Password and Confirm Password");
        //console.log("Fill out the following fields: Password and Confirm Password");
        return; 
    }

    // Check if the email ends with @buffalo.edu
    if (!signupformData.email.endsWith('@buffalo.edu')) {
        alert("Only @buffalo.edu email addresses are allowed.");
        return;
    }

    // Check if passwords match
    if (signupformData.password !== signupformData.confirmPassword) {
        alert("Passwords didn't match. Try again");
        return; 
    }

    /* alert users of existing username and email address
    if (existedUsername.includes(signupformData.username)) {
        alert("Username has been taken. Try again OR Log In");
        return; 
    }
    if (existedEmail.includes(signupformData.email)) {
        alert("Email address has been taken. Try again OR Log in");
        return; 
    }*/

    // PHP Connection
    fetch('submitSignUpForm.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(signupformData),
    })
    .then(response => response.text()) 
    .then(text => {
        try {
            const data = JSON.parse(text);
            if (data.error) {
                alert(data.error);
                return;
            }
            console.log('POST request successful!', data);
            localStorage.setItem('register_email', signupformData.email);
            alert('Redirecting users to email confirmation page');
            window.location.href = "email_confirmation.html";
        } catch (error) {
            console.error('Unexpected response from the server:', text);
            alert('Unexpected response from the server. Please try again later.');
        }
    })
    .catch(error => {
        console.error('Error during fetch:', error);
        alert('There was an error processing your request. Please try again later.');
    });
});
