<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Mobile Signature Portal</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7f9; margin: 0; padding: 20px; display: flex; justify-content: center; }
        .card { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 450px; text-align: center; }
        h3 { margin-bottom: 5px; color: #333; }
        .instruction { font-size: 13px; color: #777; margin-bottom: 20px; }
        
        #mobile-pad { 
            border: 2px dashed #cbd5e0; 
            border-radius: 12px; 
            background: #ffffff; 
            width: 100%; 
            height: 350px; 
            touch-action: none; 
            cursor: crosshair;
        }

        .actions { margin-top: 20px; display: flex; flex-direction: column; gap: 10px; }
        .btn { padding: 14px; border: none; border-radius: 10px; font-weight: 600; font-size: 16px; cursor: pointer; transition: 0.2s; display: block; width: 100%; }
        .btn-success { background: #2ecc71; color: white; }
        .btn-ghost { background: #edf2f7; color: #4a5568; }
        
        /* New Upload Styling */
        .upload-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        #file-input { display: none; }
        .btn-outline { background: transparent; border: 2px solid #cbd5e0; color: #718096; }
    </style>
</head>
<body>

<div class="card">
    <h3>Sign Here</h3>
    <p class="instruction">Draw your signature below or upload a signature image.</p>
    
    <canvas id="mobile-pad"></canvas>
    
    <div class="actions">
        <button onclick="submitToLaptop()" class="btn btn-success">Done & Submit Signature</button>
        <button onclick="clearCanvas()" class="btn btn-ghost">Clear Drawing</button>
        
        <!-- Upload Feature -->
        <div class="upload-section">
            <input type="file" id="file-input" accept="image/*" onchange="handleUpload(this)">
            <button onclick="document.getElementById('file-input').click()" class="btn btn-outline">
                📁 Upload Signature Image
            </button>
        </div>
    </div>
</div>

<script>
    const canvas = document.getElementById('mobile-pad');
    const ctx = canvas.getContext('2d');
    let isDrawing = false;

    function initializeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        ctx.scale(ratio, ratio);
        
        ctx.strokeStyle = "#1a202c";
        ctx.lineWidth = 3;
        ctx.lineCap = "round";
        ctx.lineJoin = "round";
    }

    window.addEventListener('resize', initializeCanvas);
    initializeCanvas();

    // --- Drawing Logic ---
    function getCoordinates(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return { x: clientX - rect.left, y: clientY - rect.top };
    }

    function startPosition(e) {
        isDrawing = true;
        const pos = getCoordinates(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    function draw(e) {
        if (!isDrawing) return;
        e.preventDefault();
        const pos = getCoordinates(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }

    function finishedPosition() { isDrawing = false; }

    canvas.addEventListener('touchstart', startPosition, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    canvas.addEventListener('touchend', finishedPosition);
    canvas.addEventListener('mousedown', startPosition);
    canvas.addEventListener('mousemove', draw);
    window.addEventListener('mouseup', finishedPosition);

    function clearCanvas() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        document.getElementById('file-input').value = ""; // Clear file ref
    }

    // --- NEW: Upload Logic ---
    function handleUpload(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    clearCanvas();
                    // Calculate scaling to fit image within canvas without distortion
                    const hRatio = (canvas.width / devicePixelRatio) / img.width;
                    const vRatio = (canvas.height / devicePixelRatio) / img.height;
                    const ratio  = Math.min(hRatio, vRatio);
                    const centerShift_x = ((canvas.width / devicePixelRatio) - img.width * ratio) / 2;
                    const centerShift_y = ((canvas.height / devicePixelRatio) - img.height * ratio) / 2;  
                    
                    ctx.drawImage(img, 0, 0, img.width, img.height,
                                       centerShift_x, centerShift_y, img.width * ratio, img.height * ratio);
                }
                img.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // --- Submission Logic ---
    function submitToLaptop() {
        // 1. Check if canvas is empty (optional but recommended)
        const signatureImage = canvas.toDataURL();
        
        // 2. Extract both IDs from the URL
        const urlParams = new URLSearchParams(window.location.search);
        const sessionId = urlParams.get('id');      // The random "ID-xxxx" string
        const userId = urlParams.get('id_user');   // The numeric "6" from the URL

        // 3. Prepare the data for PHP
        const formData = new FormData();
        formData.append('id', sessionId);
        formData.append('user_id', userId); // <-- CRITICAL: This was missing
        formData.append('image', signatureImage);

        // 4. Send to save_sig.php
        fetch('save_sig.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(result => {
            // Use .trim() to ignore the "6" you were echoing earlier
            if(result.trim().includes("success")) {
                alert("Signature saved successfully! You can now close this tab.");
                // Optional: redirect to a thank you page
            } else {
                console.error("Server Response:", result);
                alert("Upload failed. Server said: " + result);
            }
        })
        .catch(err => {
            console.error("Error:", err);
            alert("Network error. Please check your connection.");
        });
    }
</script>

</body>
</html>