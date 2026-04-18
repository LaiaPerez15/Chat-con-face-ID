<!DOCTYPE html>
<html>

<head>
    <title>FaceID Mac M4</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 text-white flex flex-col items-center justify-center min-h-screen">
    <h1 class="text-3xl font-bold mb-6 text-indigo-400">Mac M4 Biometric Access</h1>
    <div class="relative">
        <video id="video" width="640" height="480" autoplay class="rounded-2xl border-4 border-indigo-500 shadow-2xl"></video>
    </div>
    <button id="btn" class="mt-8 px-10 py-4 bg-indigo-600 hover:bg-indigo-500 rounded-full font-bold text-xl transition-all active:scale-95 shadow-lg">
        VERIFICAR IDENTIDAD
    </button>
    <script>
        const video = document.getElementById('video');

        // 1. Aseguramos que la cámara pida permiso correctamente
        async function startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: 640,
                        height: 480
                    }
                });
                video.srcObject = stream;
            } catch (err) {
                console.error("Error con la cámara: ", err);
                alert("¡No hay acceso a la cámara! Revisa los permisos de Safari.");
            }
        }

        startCamera();

        document.getElementById('btn').onclick = async () => {
            const btn = document.getElementById('btn');

            // 2. Verificamos que el vídeo esté enviando datos antes de capturar
            if (video.readyState !== 4) {
                alert("Espera a que la cámara cargue...");
                return;
            }

            btn.innerText = "PROCESANDO EN M4...";
            btn.disabled = true;

            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);

            // El error suele estar aquí, vamos a capturar el error del Blob
            canvas.toBlob(async (blob) => {
                if (!blob) {
                    alert("Error al capturar la imagen");
                    btn.disabled = false;
                    return;
                }

                const formData = new FormData();
                formData.append('foto_webcam', blob);

                try {
                    const resp = await fetch('/verificar-facial', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    });

                    const data = await resp.json();
                    alert(data.verified ? "✅ ACCESO CONCEDIDO" : "❌ ACCESO DENEGADO");
                } catch (e) {
                    alert("Error en el servidor o la IA");
                } finally {
                    btn.innerText = "VERIFICAR IDENTIDAD";
                    btn.disabled = false;
                }
            }, 'image/jpeg');
        };
    </script>
</body>

</html>
