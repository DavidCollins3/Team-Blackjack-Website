// document.getElementById("profileContainer").onClick = location.href="ChangeProfile.html"
let username = 'username';
let profilePic = 'defaultProfile.png';
let balance = 0;

async function getUserInfo() {
    const nameElement = document.getElementById('nameOfUser');
    const picElement = document.getElementById('profilePic');
    // Communicate with server via PHP
    try {
        const response = await fetch('Profile.php');
        if (!response.ok) {
            alert(response.status);
            // return;
        }
        const json = await response.json();
        console.log('Profile information received:', json);
        const data = json;
        username = data['username'];
        profilePic = data['profilePic'];
        nameElement.innerHTML = username;
        picElement.src = profilePic;

    } catch (error) {
        console.error('Error finding profile:', error);
        alert("Error finding your profile. Please try again.");
    }
}

async function getUserBalance() {
    const balanceElement = document.getElementById('balance');
    // Communicate with server via PHP
    try {
        const response = await fetch('ProfileBalance.php');
        if (!response.ok) {
            alert(response.status);
            // return;
        }
        const json = await response.json();
        console.log('Profile information received:', json);
        const data = json;
        balance = data['ducatBalance'];
        balanceElement.innerHTML = "Balance: " + balance.toString();

    } catch (error) {
        console.error('Error finding profile:', error);
        alert("Error finding your profile. Please try again.");
    }
}

function getProfileInfo() {
    getUserInfo();
    getUserBalance();
}