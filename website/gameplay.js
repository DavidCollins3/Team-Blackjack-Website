var flag = "Hand 1";
var split_flag = false;

function get_UID_from_cookies() {
    const cookies_string = document.cookie.replaceAll('; ', ';');
    const cookies = cookies_string.split(';');
    let UID = "Guest";
    for (const cookie of cookies) {
        const [key, val] = cookie.split('=');
        if (key === "userId") {
            UID = val;
            break;
        }
    } //get user id from cookies

    return UID
}

function get_gameID_from_cookies() {
    const cookies_string = document.cookie.replaceAll('; ', ';');
    const cookies = cookies_string.split(';');
    for (const cookie of cookies) {
        const [key, val] = cookie.split('=');
        if (key === "gameId") {
            UID = val;
            break;
        }
    } //get game id from cookies

    return UID
}

function removeSplitAndDoubleDown() {
    const splitButton = document.getElementById("split");
    const doubleDownButton = document.getElementById("double-down");
    
    if (splitButton) {
        splitButton.disabled = true;
    }
    if (doubleDownButton) {
        doubleDownButton.disabled = true;
    }
}

function removeHitAndStand(){
    const hitButton = document.getElementById("hit");
    const standButton = document.getElementById("stand");
    
    if (hitButton) {
        hitButton.remove();
    }
    if (standButton) {
        standButton.remove();
    }
}

function showResultHand1(data) {
    removeHitAndStand();
    displayHand("Dealer's Hand: ", data.dealer_hand, data.dealer_hand_value, document.getElementById("dealer-hand"));
    const result = document.querySelector('.button-container');

    let ducatsChange = data.wager;
    let ducatsColor = 'white';
    let m = "Tied!";
    if (data.player_hand_result === "loss") {
        ducatsColor = 'red';
        m = "You Lost!";
        ducatsChange = `-${ducatsChange} Ducats`;
    } else if (data.player_hand_result === "win") {
        ducatsColor = 'green';
        m = "You Won!";
        ducatsChange = `+${ducatsChange} Ducats`;
    } else {
        ducatsChange = `+0 Ducats`;
    }

    const ducatsDisplay = `<span style="color: ${ducatsColor}; font-size: 24px;">${ducatsChange}</span>`;
    result.innerHTML = `<h2>Result:<br>${m}</h2><br>${ducatsDisplay}`;

    playAgainButton()
}

function showResultSplited(data){
    removeHitAndStand();
    displayHand("Dealer's Hand: ", data.dealer_hand, data.dealer_hand_value, document.getElementById("dealer-hand"));
    const result = document.querySelector('.button-container');

    let ducats = data.wager;
    let ducatsColor1 = 'white';
    let ducatsChange = '';
    let m1 = 'Tied!';
    if (data.player_hand_result === "loss") {
        ducatsColor1 = 'red';
        m1 = "You Lost!";
        ducatsChange = `-${ducats/2} Ducats`;
    } else if (data.player_hand_result === "win") {
        ducatsColor1 = 'green';
        m1 = "You Won!";
        ducatsChange = `+${ducats/2} Ducats`;
    } else {
        ducatsChange = `+0 Ducats`;
    }

    const ducatsDisplay1 = `<span style="color: ${ducatsColor1}; font-size: 24px;">${ducatsChange}</span>`;
    result.innerHTML = `<h2>Result:<br>Hand 1: ${m1}</h2><br>${ducatsDisplay1}`;

    let ducatsColor2 = 'white';
    let m2 = 'Tied!';
    if (data.player_split_result === "loss") {
        ducatsColor2 = 'red';
        m2 = 'You Lost!';
        ducatsChange = `-${ducats/2} Ducats`;
    } else if (data.player_split_result === "win") {
        ducatsColor2 = 'green';
        m2 = 'You Won!';
        ducatsChange = `+${ducats/2} Ducats`;
    } else {
        ducatsChange = `+0 Ducats`;
    }
    const ducatsDisplay2 = `<span style="color: ${ducatsColor2}; font-size: 24px;">${ducatsChange}</span>`;
    result.innerHTML += `<h2>Result:<br>Hand 2: ${m2}</h2><br>${ducatsDisplay2}`;

    playAgainButton()
}

function checkAvailableActions(hand, hand_value){
    const splitButton = document.getElementById("split");
    const doubleDownButton = document.getElementById("double-down");

    const card1Value = hand[0].slice(0, -1);
    const card2Value = hand[1].slice(0, -1);

    const tensCards = ["10", "J", "Q", "K"];
    const ifTens = tensCards.includes(card1Value) && tensCards.includes(card2Value);

    if (card1Value !== card2Value && !ifTens) {
        splitButton.disabled = true;
    }
    if (hand_value < 9 || hand_value > 11){
        doubleDownButton.disabled = true;
    }
}

function playAgainButton(){
    const buttonContainer = document.querySelector('.button-container');

    const newButton = document.createElement('button');

    newButton.id = 'play-again';
    newButton.innerHTML = 'Play Again';
    newButton.onclick = function() {
        window.location.href = "HomePage.html";
    };

    // Append the new button to the button-container
    buttonContainer.appendChild(newButton);
}

function displayHand(message, hand, hand_value, div) {
    div.innerHTML = message;

    hand.forEach(card => {
        const cardElement = document.createElement('span');
        const suit = card.slice(-1);
        let value = card.slice(0, -1);
        let color;

        switch (suit) {
            case 'C':
                color = 'black';
                break;
            case 'S':
                color = 'purple';
                break;
            case 'D':
                color = 'blue';
                break;
            case 'H':
                color = 'red';
                break;
        }
        cardElement.style.color = color;
        if (value == 0){
            value = 10;
        }
        cardElement.textContent = value + ' '; 
        div.appendChild(cardElement);
    });
    const value = document.createElement('span');
    value.textContent = '['+ hand_value + '] '; 
    div.appendChild(value);
}

function displayHandSplit(message, hand1, hand1v, hand2, hand2v, div) {
    div.innerHTML = message;

    hand1.forEach(card => {
        const cardElement = document.createElement('span');
        const suit = card.slice(-1);
        let value = card.slice(0, -1);
        let color;

        switch (suit) {
            case 'C':
                color = 'black';
                break;
            case 'S':
                color = 'purple';
                break;
            case 'D':
                color = 'blue';
                break;
            case 'H':
                color = 'red';
                break;
        }
        cardElement.style.color = color;
        if (value == 0){
            value = 10;
        }
        cardElement.textContent = value + ' '; 
        div.appendChild(cardElement);
    });
    const value1 = document.createElement('span');
    value1.textContent = '['+ hand1v + '] '; 
    div.appendChild(value1);

    const comma = document.createElement('span');
    comma.textContent = ', '; 
    div.appendChild(comma);

    hand2.forEach(card => {
        const cardElement = document.createElement('span');
        const suit = card.slice(-1);
        let value = card.slice(0, -1);
        let color;

        switch (suit) {
            case 'C':
                color = 'black';
                break;
            case 'S':
                color = 'purple';
                break;
            case 'D':
                color = 'blue';
                break;
            case 'H':
                color = 'red';
                break;
        }
        cardElement.style.color = color;
        if (value == 0){
            value = 10;
        }
        cardElement.textContent = value + ' '; 
        div.appendChild(cardElement);
    });
    const value2 = document.createElement('span');
    value2.textContent = '['+ hand2v + '] '; 
    div.appendChild(value2);
}


function hit() {
    removeSplitAndDoubleDown()

    const UID = get_UID_from_cookies();
    const gameID = get_gameID_from_cookies();
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            game_id: gameID,
            user_id: UID,
            action: "hit",
            flag: flag
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            if (!split_flag){
                if (data.player_hand_result !== null){
                    showResultHand1(data);
                }
                displayHand("Player's Hand: ", data.player_hand, data.player_hand_value, document.getElementById("player-hand"));
            } else {
                displayHandSplit("Player's Hand: ", data.player_hand, data.player_hand_value, data.player_split, data.player_split_value, document.getElementById("player-hand"));
                if (flag == "Hand 1" && (data.player_hand_result !== null || data.player_hand_value > 21)){
                    flag = "Hand 2"
                    document.getElementById("message").innerText = flag + ":";
                }
                if (data.player_hand_result !== null && data.player_split_result !== null){
                    displayHand("Dealer's Hand: ", data.dealer_hand, data.dealer_hand_value, document.getElementById("dealer-hand"));
                    showResultSplited(data);
                }
            }
        }
    })
}

function stand() {
    removeSplitAndDoubleDown();

    const UID = get_UID_from_cookies();
    const gameID = get_gameID_from_cookies();
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            game_id: gameID,
            user_id: UID,
            action: "stand",
            flag: flag
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            if (!split_flag) {
                showResultHand1(data);
            } else {
                if (flag == "Hand 1"){
                    flag = "Hand 2";
                } else{
                    flag = "Hand 1";
                }

                displayHandSplit("Player's Hand: ", data.player_hand, data.player_hand_value, data.player_split, data.player_split_value, document.getElementById("player-hand"));
                document.getElementById("message").innerText = flag + ":";
                if (data.player_hand_result !== null && data.player_split_result !== null){
                    displayHand("Dealer's Hand: ", data.dealer_hand, data.dealer_hand_value, document.getElementById("dealer-hand"));
                    showResultSplited(data);
                }
            }
        }
    })
}

function split() {
    removeSplitAndDoubleDown();
    split_flag = true;

    const UID = get_UID_from_cookies();
    const gameID = get_gameID_from_cookies();
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            game_id: gameID,
            user_id: UID,
            action: "split",
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            displayHandSplit("Player's Hand: ", data.player_hand, data.player_hand_value, data.player_split, data.player_split_value, document.getElementById("player-hand"));
            document.getElementById("message").innerText = flag + ":";
        } else {
            alert(data.error);
        }
    })
}

function doubleDown() {
    removeSplitAndDoubleDown();

    const UID = get_UID_from_cookies();
    const gameID = get_gameID_from_cookies();
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            game_id: gameID,
            user_id: UID,
            action: "double_down",
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            displayHand("Dealer's Hand: ", data.dealer_hand, data.dealer_hand_value ,document.getElementById("dealer-hand"));
            displayHand("Player's Hand: ", data.player_hand, data.player_hand_value, document.getElementById("player-hand"));
            showResultHand1(data);
        } else {
            alert(data.error);
        }
    })
}

function insurance() {
    const UID = get_UID_from_cookies();
    const gameID = get_gameID_from_cookies();
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            game_id: gameID,
            user_id: UID,
            action: "insurance",
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            //held back
        }
    })
}

function newGame() {
    flag = "Hand 1";
    split_flag = false;

    const UID = get_UID_from_cookies()
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            user_id: UID,
            action: "start",
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            checkAvailableActions(data.player_hand, data.player_hand_value);
            displayHand("Dealer's Hand: ", data.dealer_hand, data.dealer_hand_value ,document.getElementById("dealer-hand"))
            displayHand("Player's Hand: ", data.player_hand, data.player_hand_value, document.getElementById("player-hand"))
        }
    })
}

function initialize() {
    flag = "Hand 1";
    split_flag = false;

    const UID = get_UID_from_cookies()
    fetch('gameplay.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            user_id: UID,
            action: "initialize",
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            checkAvailableActions(data.player_hand, data.player_hand_value);
            displayHand("Dealer's Hand: ", data.dealer_hand, data.dealer_hand_value ,document.getElementById("dealer-hand"))
            displayHand("Player's Hand: ", data.player_hand, data.player_hand_value, document.getElementById("player-hand"))
        }
    })
}

// PHP DEBUG EXAMPLE
// function startGame() {
//     fetch('gameplay.php', {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/json',
//         },
//         body: JSON.stringify({ 
//             action: "start",
//         }),
//     })
//     .then(response => response.text())
//     .then(data => {
//         console.log('Raw data from PHP:', data);
//         if (data.status) {
//             displayHand("Dealer's Hand: ", data.dealer_hand, document.getElementById("dealer-hand"))
//             displayHand("Player's Hand: ", data.player_hand, document.getElementById("player-hand"))
//         }
//     })
//     .catch(error => {
//         console.error('Fetch Error:', error);
//     });
// }




