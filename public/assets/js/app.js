/*
 * All JS lives in this file. There is NO inline <script> / onclick in the HTML,
 * so a strict Content-Security-Policy (script-src 'self') can be added later
 * without breaking any page.
 */

// Ask for confirmation before submitting a form that has a data-confirm attribute.
// Example: <form method="post" action="delete.php" data-confirm="Delete this item?">
document.addEventListener('submit', function (event) {
    var message = event.target.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Show the selected file's name & size next to a file input.
// Example: <input type="file" data-max-bytes="10485760"> + <small data-file-info></small>
document.addEventListener('change', function (event) {
    var input = event.target;
    if (input.type !== 'file' || !input.files || !input.files[0]) return;

    var info = input.parentElement.querySelector('[data-file-info]');
    if (!info) return;

    var file = input.files[0];
    var sizeMb = (file.size / 1024 / 1024).toFixed(2);
    var max = parseInt(input.getAttribute('data-max-bytes') || '0', 10);

    info.textContent = file.name + ' (' + sizeMb + ' MB)';
    if (max && file.size > max) {
        info.textContent += ' — too large, maximum is ' + (max / 1024 / 1024) + ' MB';
    }
    // Note: this is only a UX convenience. File size & type validation
    // MUST still be done on the server (includes/upload.php).
});
