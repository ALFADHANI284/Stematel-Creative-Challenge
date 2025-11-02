// 1. Mencegah klik kanan
document.addEventListener('contextmenu', e => {
    e.preventDefault();
    alert("Klik kanan dinonaktifkan.");
});

// 2. Mencegah shortcut screenshot & dev tools
document.addEventListener('keydown', e => {
    if (
        (e.ctrlKey && (e.key === 's' || e.key === 'u')) ||
        (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === 'i') ||
        (e.key === 'F12')
    ) {
        e.preventDefault();
        alert("Akses ini dibatasi!");
        return false;
    }
});

// 3. Deteksi buffer clipboard (PrintScreen)
setInterval(() => {
    const input = document.createElement("input");
    input.setAttribute("value", "");
    input.style.position = "absolute";
    input.style.opacity = "0";
    document.body.appendChild(input);
    input.select();
    document.execCommand("copy");

    if (document.hasFocus() && navigator.clipboard && navigator.clipboard.readText) {
        navigator.clipboard.readText().then(text => {
            if (text !== "") {
                console.log("Screenshot mungkin dilakukan");
            }
        }).catch(err => {
            // silently ignore
        });
    }

    document.body.removeChild(input);
}, 3000);
