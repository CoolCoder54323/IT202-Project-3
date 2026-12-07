<?php
require "db_config.php";
$result = mysqli_query($conn, "SELECT username FROM chat ORDER BY username");
?>
<p>Available users</p>
<ul>
<?php
if (!$result) {
    echo "<li>Could not load usernames.</li>";
} else if (mysqli_num_rows($result) === 0) {
    echo "<li>No users found.</li>";
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $name = htmlspecialchars($row["username"], ENT_QUOTES, "UTF-8");
        echo "<li>" . $name . "</li>";
    }
}
?>
</ul>

<form>
    <label for="username">Username</label><br>
    <input id="username" type="text" maxlength="50" autocomplete="username"><br>
    <label for="password">Password</label><br>
    <input id="password" type="password" autocomplete="current-password"><br>
    <label for="message">Your message</label><br>
    <textarea id="message" rows="5" cols="35" maxlength="4000"></textarea>
    <p id="warning" role="status"></p>

    <label for="listenName">Listen to</label><br>
    <input id="listenName" type="text" maxlength="50" autocomplete="off"><br>
    <label for="heardMessage">Their message</label><br>
    <textarea id="heardMessage" rows="5" cols="35" readonly></textarea>
    <p id="listenStatus" role="status"></p>
</form>

<script>
    var nameBox = document.getElementById("username");
    var passBox = document.getElementById("password");
    var messageBox = document.getElementById("message");
    var warning = document.getElementById("warning");
    var listenBox = document.getElementById("listenName");
    var heard = document.getElementById("heardMessage");
    var listenStatus = document.getElementById("listenStatus");
    var sending = false;
    var waiting = false;

    messageBox.oninput = sendChat;
    listenBox.oninput = function () {
        heard.value = "";
        listenStatus.textContent = "";
    };
    readChat();

    function sendChat() {
        var name = nameBox.value.trim();
        var pass = passBox.value;
        var message = messageBox.value;

        if (sending) {
            waiting = true;
            return;
        }
        if (name === "" || pass === "") {
            warning.textContent = "Enter your username and password.";
            return;
        }

        var data = new FormData();
        data.append("username", name);
        data.append("password", pass);
        data.append("message", message);

        var request = new XMLHttpRequest();
        request.open("POST", "update_chat.php", true);
        request.onloadend = function () {
            sending = false;
            if (request.status === 200 || request.status === 400 || request.status === 403) {
                warning.textContent = request.responseText;
            } else {
                warning.textContent = "Could not save the chat.";
            }
            if (waiting) {
                waiting = false;
                sendChat();
            }
        };
        sending = true;
        request.send(data);
    }

    function readChat() {
        var name = listenBox.value.trim();
        if (name === "") {
            setTimeout(readChat, 2000);
            return;
        }

        var request = new XMLHttpRequest();
        request.open("GET", "get_chat.php?username=" + encodeURIComponent(name), true);
        request.timeout = 10000;
        request.onloadend = function () {
            setTimeout(readChat, 2000);
            if (listenBox.value.trim() !== name) {
                return;
            }
            if (request.status === 200) {
                heard.value = request.responseText;
                listenStatus.textContent = "";
            } else {
                heard.value = "";
                if (request.status === 404) {
                    listenStatus.textContent = "User not found.";
                } else {
                    listenStatus.textContent = "Could not read the chat.";
                }
            }
        };
        request.send();
    }
</script>
