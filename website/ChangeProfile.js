document.getElementById("submitProfileChanges").addEventListener('click', function(e) {
    e.preventDefault();

    const username = document.getElementById("changeUsername").value.trim();
    const profilePic = document.getElementById("changeProfilePic").value.trim();
    const password = document.getElementById("changePass").value.trim();
    const confirmPass = document.getElementById("confirmPass").value.trim();

    // Simple validation for passwords
    if (password !== confirmPass) {
        alert("Passwords do not match. Please try again.");
        return;
    }

    // Create a data object to send to the server
    const userData = {};
    if (username !== "") {
        userData.username = username;
    }
    if (profilePic !== "") {
        userData.profilePic = profilePic;
    }
    if (password !== "") {
        userData.password = password;
    }

    // Send data using POST to ChangeProfile.php
    fetch('ChangeProfile.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(userData),
    })
        .then(response => response.json())
        .then(json => {
            try {
                const data = JSON.stringify(json);
                if (data.error) {
                    alert(data.error);
                    return;
                }
                console.log('Profile updated successfully:', data);
                    alert('Changes confirmed!');
                    // Redirect to Profile.html after a successful update
                    window.location.href = 'Profile.html';
            } catch (error) {
                console.error('Error updating profile:', error);
                alert('Error processing your changes. Please try again.');
            }
        })
    .catch(error => {
       console.error('Error during fetch', error);
       alert('There was an error processing your request. Please try again later.')
    });
});