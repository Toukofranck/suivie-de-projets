// app.js
function sendMessage() {
    const username = document.getElementById("username").value;
    const message = document.getElementById("message").value;
    const replyTo = document.getElementById("reply_to").value;
    if (username && message) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "sendMessage.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                document.getElementById("message").value = "";
                document.getElementById("reply_to").value = "";
                refreshMessages();
            }
        };
        xhr.send("username=" + encodeURIComponent(username) + "&message=" + encodeURIComponent(message) + "&reply_to=" + encodeURIComponent(replyTo));
    }
}

function refreshMessages() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "../php/getMessage.php", true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("chat-box").innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

function replyToMessage(id) {
    document.getElementById("reply_to").value = id;
    document.getElementById("message").focus();
}

setInterval(refreshMessages, 3000); // Rafraîchit toutes les 3 secondes
