// Shows who is logged in on the game page.
// Asks the server (api/me.php) rather than trusting anything stored in the browser.

window.addEventListener('DOMContentLoaded', async () => {
    const status = document.getElementById('user-status');
    if (!status) return;

    try {
        const res = await fetch('api/me.php', { credentials: 'same-origin' });
        if (res.status === 401) {
            status.innerHTML = 'Playing as guest · <a href="login.html">Log in</a> to save your stats';
            return;
        }
        const data = await res.json();
        if (!res.ok) throw new Error(data.error);

        const s = data.stats;
        status.textContent = `Logged in as ${data.user.username} · Score ${s.cumulative_score}` +
            ` · Played ${s.games_played} · Won ${s.games_won} · Time ${formatDuration(s.total_time_seconds)} · `;
        const link = document.createElement('a');
        link.href = 'login.html';
        link.textContent = 'Account';
        status.appendChild(link);
    } catch {
        status.textContent = 'Could not load your account (server unavailable). You can still play as a guest.';
    }
});

/** 5025 -> "01:23:45" */
function formatDuration(totalSeconds) {
    const h = Math.floor(totalSeconds / 3600);
    const m = Math.floor((totalSeconds % 3600) / 60);
    const s = totalSeconds % 60;
    return [h, m, s].map(n => String(n).padStart(2, '0')).join(':');
}
