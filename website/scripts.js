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
function submitBet(gameId, wagerAmount) {
    const data = {
        gameId: gameId,
        wager1: wagerAmount
    };

    fetch('checking_bet.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data),
    })
    .then(response => {
        // Check if the response is JSON; if not, log the text for debugging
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

        // Initiate a new game if no gameId exists
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: "start", wager1: betAmount })
    })
    .then(response => {
        if (!isJsonResponse(response)) {
            return response.text().then(text => {
                console.error('Expected JSON, received non-JSON response:', text);
                throw new Error('Expected JSON, received non-JSON response');
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.error) {
            alert(data.error);
            playButton.disabled = false; // Re-enable button if there's an error
        } else {
            submitBet(gameId, betAmount); // Call submitBet to update wager
        }
    })
    .catch(error => {
        console.error('Error creating game:', error);
        playButton.disabled = false; // Re-enable button if there's an error
    });
    } 
);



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

// Helper function to retrieve cookies
function getCookie(name) {
    const value = "; " + document.cookie;
    const parts = value.split("; " + name + "=");
    if (parts.length === 2) return parts.pop().split(";").shift();
}

// Retrieve gameId from cookie
let gameId = getCookie('gameId') || null;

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
