function claimReward() {
    fetch('DLB.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);  // Alert the user if the bonus is successfully claimed
        } else {
            alert(data.message);  // Show the appropriate message if the bonus isn't claimable yet
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}