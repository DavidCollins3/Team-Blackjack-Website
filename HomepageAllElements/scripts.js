// Retrieve CSRF token from meta tag
//const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Function to toggle dropdown visibility
function myFunction() {
    document.getElementById("myDropdown").classList.toggle("show");
}

function toggleDropdown() {
    document.getElementById("settingDDmenu").classList.toggle("show");
}

// Function to claim reward
function claimReward() {
    const claimButton = document.getElementById('claimBtn');
    claimButton.innerText = "Claimed";
    claimButton.disabled = true;
    claimButton.style.backgroundColor = "#939393";
}

// Function to submit a bet
function submitBet(wagerAmount) {
    fetch('checking_bet.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            //csrf_token: csrfToken // Include CSRF token in request body
        },
        body: JSON.stringify({ wager1: wagerAmount }),
    })
    .then(response => {
        if (!response.ok || !isJsonResponse(response)) {
            return response.text().then(text => {
                console.error('Non-JSON response from checking_bet.php:', text);
                throw new Error('Expected JSON, received non-JSON response');
            });
        }
        return response.json();
    })
    .then(responseData => {
        if (responseData.error) {
            alert(responseData.error);
        } else {
            alert("Bet placed successfully! New balance: " + responseData.newBalance + " ducats");
            window.location.href = 'gameplay.html';  // Redirect after success
        }
    })
    .catch(error => {
        console.error('Error submitting bet:', error);
    });
}

// Helper function to check if response is JSON
function isJsonResponse(response) {
    const contentType = response.headers.get("content-type");
    return contentType && contentType.includes("application/json");
}

// Event listener for the play button
document.getElementById('play-btn').addEventListener('click', function() {
    const playButton = document.getElementById('play-btn');
    playButton.disabled = true; // Disable button to prevent double-clicks

    // Start a new game with the "start" action
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            //'X-CSRF-Token': csrfToken // Include CSRF token in headers
        },
        body: JSON.stringify({ action: "start" })
    })
    .then(() => {
        // Wait a moment and then try to fetch gameId from checking_bet.php
        setTimeout(() => {
            submitBet(betAmount);
        }, 500); // Wait 500ms before calling checking_bet.php to allow session update
    })
    .catch(error => {
        console.error('Error creating game:', error);
        playButton.disabled = false;
    });
});

// Initialize betting amount
let betAmount = 0;
const increaseBtn = document.getElementById('increase-bet');
const decreaseBtn = document.getElementById('decrease-bet');
const betDisplay = document.getElementById('bet-amount');

// Event listeners for bet increase and decrease buttons
increaseBtn.addEventListener('click', function() {
    betAmount += 50;
    updateBetAmount();
});

decreaseBtn.addEventListener('click', function() {
    if (betAmount >= 50) {
        betAmount -= 50;
        updateBetAmount();
    }
});

// Function to update the displayed bet amount
function updateBetAmount() {
    betDisplay.textContent = betAmount;
}

// Initialize bet amount display
updateBetAmount();

// Close dropdowns when clicking outside
window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
};



