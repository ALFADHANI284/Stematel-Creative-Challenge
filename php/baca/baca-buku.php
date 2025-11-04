<?php
session_start();
include('../database.php');

if (!isset($_SESSION['user'])) {
    header("Location: ../php/login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit("ID buku tidak valid.");
}

$isFromPinjam = isset($_GET['from']) && $_GET['from'] === 'rak';

$stmt = $conn->prepare("SELECT id, title, pdf_path FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    http_response_code(404);
    exit("Buku tidak ditemukan.");
}

$book = $res->fetch_assoc();
$pdf_url = 'pdf-loader.php?id=' . $book['id'];

if (!$isFromPinjam) {
    $user_email = $_SESSION['user']['email'];
$update = $conn->prepare("UPDATE users SET book_id = ? WHERE email = ?");
$update->bind_param("is", $book['id'], $user_email);
$update->execute();

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca Buku - <?= htmlspecialchars($book['title']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf_viewer.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f5f5f5;
            font-family: 'Segoe UI', sans-serif;
        }

        #viewerContainer {
            max-width: 100%;
            padding: 10px;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        #pdfViewer {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        canvas {
            max-width: 95%;
            height: auto;
            margin: 10px 0;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            border-radius: 6px;
        }

        @media (max-width: 600px) {
            canvas {
                max-width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>

<div id="viewerContainer">
    <div id="pdfViewer"></div>
</div>

<div id="ss-blocker" style="
    position: fixed;
    top: 0; left: 0;
    width: 100vw;
    height: 100vh;
    z-index: 9999;
    pointer-events: none;
    background: rgba(0,0,0,0.01); /* hampiri tak terlihat */
"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
<script>
const url = "<?= $pdf_url ?>";
const pdfjsLib = window['pdfjs-dist/build/pdf'];
pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.worker.min.js';

const loadingTask = pdfjsLib.getDocument(url);
loadingTask.promise.then(pdf => {
    const viewer = document.getElementById('pdfViewer');
    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
        pdf.getPage(pageNum).then(page => {
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            const viewport = page.getViewport({ scale: 0.9 });
            canvas.height = viewport.height;
            canvas.width = viewport.width;
            page.render({ canvasContext: context, viewport: viewport });
            viewer.appendChild(canvas);
        });
    }
});

// Cegah klik kanan & shortcut download/print
document.addEventListener('contextmenu', e => e.preventDefault());
document.addEventListener('keydown', e => {
    if (
        e.ctrlKey && ['s', 'p', 'u'].includes(e.key.toLowerCase()) ||
        e.key === 'PrintScreen' || e.key === 'F12'
    ) {
        e.preventDefault();
        alert('Fungsi ini dinonaktifkan.');
    }
});

// Kurangi stok & catat baca jika bukan dari rak
<?php if (!$isFromPinjam): ?>
fetch('../baca/akses-buku.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'book_id=<?= $book["id"] ?>&action=start'
});
<?php endif; ?>

// Saat tab ditutup
window.addEventListener('beforeunload', function () {
    <?php if (!$isFromPinjam): ?>
    navigator.sendBeacon('../baca/akses-buku.php', new URLSearchParams({
        book_id: <?= $book["id"] ?>,
        action: 'end'
    }));
    <?php endif; ?>
    navigator.sendBeacon('../baca/batal-baca.php');
});
</script>
<div id="watermark" style="
    position: fixed;
    bottom: 10px;
    right: 10px;
    opacity: 0.2;
    z-index: 9999;
    font-size: 14px;
    font-weight: bold;
    color: #1B6DB2;
    font-family: 'Segoe UI', sans-serif;
    pointer-events: none;
">
     Page Station | <?= htmlspecialchars($_SESSION['user']['username']) ?>
</div>
</body>
</html>
