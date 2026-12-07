// common.js
// JavaScript used on every page: talking to the server, formatting time, and the login status in the header.
// Every page loads this file first, then its own script (game.js, login.js, leaderboard.js).

// sends a request to one of our PHP files and returns the JSON answer.
// if data is given it sends a POST with the data as JSON, otherwise a GET.
// if something goes wrong it throws an error with a message we can show to the user.
async function callApi(url, data) {
    let options = { method: "GET" };
    if (data !== undefined) {
        options = {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        };
    }

    let response;
    try {
        response = await fetch(url, options);
    } catch (error) {
        throw new Error("Can't reach the server");
    }

    let json;
    try {
        json = await response.json();
    } catch (error) {
        throw new Error("The server sent a bad response");
    }

    if (!response.ok) {
        const error = new Error(json.error || "Something went wrong");
        error.status = response.status;   // so callers can tell "not logged in" (401) from other problems
        throw error;
    }
    return json;
}

// turns a number of seconds into HH:MM:SS, for example 5075 -> 01:24:35
function formatTime(totalSeconds) {
    const h = Math.floor(totalSeconds / 3600);
    const m = Math.floor((totalSeconds % 3600) / 60);
    const s = totalSeconds % 60;
    return String(h).padStart(2, "0") + ":" + String(m).padStart(2, "0") + ":" + String(s).padStart(2, "0");
}

// logs out (used by the Log out buttons)
async function logout() {
    try {
        await callApi("api/logout.php", {});
    } catch (error) {
        // if we were already logged out there is nothing to do
    }
    location.href = "index.html";
}

// asks the server who is logged in (api/me.php) and updates the header.
// gives back the player's data ({username, stats}) or null for a guest.
async function checkLogin() {
    let user = null;
    try {
        user = await callApi("api/me.php");
    } catch (error) {
        // 401 = nobody is logged in, so we are a guest.
        // anything else means the server had a problem, so we say that instead of pretending to be a guest
        if (error.status != 401) {
            document.getElementById("user-status").textContent = "Can't check login right now (" + error.message + ")";
        }
    }

    if (user != null) {
        const status = document.getElementById("user-status");
        status.textContent = "Logged in as ";
        const name = document.createElement("b");
        name.textContent = user.username;   // textContent so a username can't add HTML to the page
        status.appendChild(name);
        const button = document.createElement("button");
        button.textContent = "Log out";
        button.onclick = logout;
        status.append(" ", button);

        document.getElementById("account-link").textContent = "Account";
    }
    return user;
}

// every page starts the check right away. Page scripts can wait for it with: currentUser.then(...)
const currentUser = checkLogin();
