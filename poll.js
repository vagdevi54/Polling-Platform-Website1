// Load polls automatically
window.onload = function() {
    fetch("polls/fetch_polls.php")
    .then(res => res.text())
    .then(data => {
        document.getElementById("pollList").innerHTML = data;
    });
};

function loadPoll(id) {
    fetch("polls/view_poll.php?id=" + id)
    .then(res => res.text())
    .then(data => {
        document.getElementById("pollView").innerHTML = data;
    });
}

function vote(optionId) {
    fetch("polls/vote.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "option_id=" + optionId
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
    });
}