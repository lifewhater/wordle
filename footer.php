</main>
<footer>
    <p>Wordle - CSci 130 Web Programming project, Fall 2026. Based on Wordle by Josh Wardle.</p>
</footer>

<script>
// These functions are used on more than one page, so they are here in the footer.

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
        throw new Error(json.error || "Something went wrong");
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

// logs out (used by the Log out button in the header)
async function logout() {
    try {
        await callApi("api/logout.php", {});
    } catch (error) {
        // if we were already logged out there is nothing to do
    }
    location.href = "index.php";
}
</script>
<?php if (isset($script)) { ?>
<script src="<?php echo $script; ?>"></script>
<?php } ?>
</body>
</html>
