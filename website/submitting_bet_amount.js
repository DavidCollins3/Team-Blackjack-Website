/*function submitBet(gameId, wagerAmount) {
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
        if (response.ok) {
            return response.json();
        } else {
            throw new Error('Failed to submit the bet.');
        }
    })
    .then(responseData => {
        console.log('Bet submitted successfully:', responseData);
    })
    .catch(error => {
        console.error('Error submitting bet:', error);
    });
}*/