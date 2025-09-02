const playerId = 11;
const gameId = 11;
const
const deckDisplay = document.getElementById("deck")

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
            game_id: gameId,
            user_id: playerId,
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
                }
            }
        })
}
