<?php $__env->startSection('title', 'Estado Alerta'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6">Monitoreo de Intensidad Sonora</h2>

    <?php if($userStation): ?>
    <div class="mb-6 p-4 bg-blue-50 rounded-lg">
        <h3 class="font-bold text-lg">Estación Asignada:</h3>
        <p class="text-gray-700"><?php echo e($userStation->stname); ?> - <?php echo e($userStation->stalias); ?></p>
        <p class="text-sm text-gray-600">Coordenadas: <?php echo e($userStation->stxx); ?>, <?php echo e($userStation->styy); ?>, <?php echo e($userStation->stzz); ?></p>
    </div>

    <div class="bg-red-100 border border-red-400 p-4 rounded-lg mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg">Nivel de Alerta: <span id="alertLevel">NORMAL</span></h3>
                <p class="text-gray-700">Intensidad actual: <span id="currentIntensity">0</span> dB</p>
            </div>
            <div id="alertIndicator" class="w-8 h-8 bg-green-500 rounded-full"></div>
        </div>
        <div class="mt-4">
            <div class="bg-gray-200 rounded-full h-4">
                <div id="intensityBar" class="bg-green-500 h-4 rounded-full" style="width: 0%"></div>
            </div>
            <div class="flex justify-between text-sm text-gray-600 mt-1">
                <span>0 dB</span>
                <span>110 dB (Umbral)</span>
                <span>140 dB</span>
            </div>
        </div>
    </div>

    <div class="text-center">
        <button id="startMonitoring" 
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg text-lg">
            Iniciar Monitoreo
        </button>
        <button id="stopMonitoring" 
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg text-lg hidden">
            Detener Monitoreo
        </button>
    </div>

    <div id="log" class="mt-6 bg-gray-100 p-4 rounded-lg max-h-60 overflow-y-auto">
        <h4 class="font-bold mb-2">Registro de Eventos:</h4>
        <div id="logContent"></div>
    </div>
    <?php else: ?>
    <div class="bg-yellow-100 border border-yellow-400 p-4 rounded-lg">
        <h3 class="font-bold text-lg text-yellow-800">No tiene estación asignada</h3>
        <p class="text-yellow-700">Contacte al administrador para que le asigne una estación.</p>
        <a href="<?php echo e(route('stations.create')); ?>" 
           class="inline-block mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Crear Estación
        </a>
    </div>
    <?php endif; ?>
</div>

<?php $__env->startSection('scripts'); ?>
<script>
let audioContext;
let analyser;
let microphone;
let javascriptNode;
let isMonitoring = false;
const ALERT_THRESHOLD = 110;

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('startMonitoring').addEventListener('click', startMonitoring);
    document.getElementById('stopMonitoring').addEventListener('click', stopMonitoring);
});

function startMonitoring() {
    try {
        // Configurar audio context
        audioContext = new (window.AudioContext || window.webkitAudioContext)();
        analyser = audioContext.createAnalyser();
        analyser.fftSize = 2048;

        // Solicitar acceso al micrófono
        navigator.mediaDevices.getUserMedia({ audio: true })
            .then(function(stream) {
                microphone = audioContext.createMediaStreamSource(stream);
                microphone.connect(analyser);
                
                javascriptNode = audioContext.createScriptProcessor(2048, 1, 1);
                analyser.connect(javascriptNode);
                javascriptNode.connect(audioContext.destination);
                
                javascriptNode.onaudioprocess = processAudio;
                
                isMonitoring = true;
                document.getElementById('startMonitoring').classList.add('hidden');
                document.getElementById('stopMonitoring').classList.remove('hidden');
                
                addLog('Monitoreo iniciado');
            })
            .catch(function(err) {
                alert('Error al acceder al micrófono: ' + err.message);
            });
    } catch (e) {
        alert('Error inicializando el monitoreo: ' + e.message);
    }
}

function stopMonitoring() {
    if (javascriptNode) {
        javascriptNode.disconnect();
    }
    if (microphone) {
        microphone.disconnect();
    }
    if (audioContext) {
        audioContext.close();
    }
    
    isMonitoring = false;
    document.getElementById('startMonitoring').classList.remove('hidden');
    document.getElementById('stopMonitoring').classList.add('hidden');
    
    addLog('Monitoreo detenido');
}

function processAudio() {
    const array = new Uint8Array(analyser.frequencyBinCount);
    analyser.getByteFrequencyData(array);
    
    let values = 0;
    const length = array.length;
    
    for (let i = 0; i < length; i++) {
        values += array[i];
    }
    
    const average = values / length;
    // Convertir a decibeles (aproximación)
    const db = Math.round(average * 0.7);
    
    updateDisplay(db);
    
    if (db > ALERT_THRESHOLD) {
        handleAlert(db);
    }
}

function updateDisplay(db) {
    document.getElementById('currentIntensity').textContent = db;
    
    const percentage = Math.min((db / 140) * 100, 100);
    document.getElementById('intensityBar').style.width = percentage + '%';
    
    let alertLevel = 'NORMAL';
    let barColor = 'bg-green-500';
    let indicatorColor = 'bg-green-500';
    
    if (db > ALERT_THRESHOLD) {
        alertLevel = 'ALERTA';
        barColor = 'bg-red-500';
        indicatorColor = 'bg-red-500';
    } else if (db > ALERT_THRESHOLD * 0.8) {
        alertLevel = 'PRECAUCIÓN';
        barColor = 'bg-yellow-500';
        indicatorColor = 'bg-yellow-500';
    }
    
    document.getElementById('alertLevel').textContent = alertLevel;
    document.getElementById('intensityBar').className = barColor + ' h-4 rounded-full';
    document.getElementById('alertIndicator').className = `w-8 h-8 ${indicatorColor} rounded-full`;
}

function handleAlert(db) {
    const timestamp = new Date().toLocaleString();
    
    addLog(`ALERTA: ${db} dB detectados a las ${timestamp}`);
    
    // Enviar alerta al servidor
    fetch('/alerts/measurement', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            intensity: db
            // No necesitamos enviar station_id, se obtiene automáticamente del usuario
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            addLog('Registro guardado en base de datos');
        } else {
            addLog('Error: ' + (data.message || 'No se pudo guardar el registro'));
        }
    })
    .catch(error => {
        addLog('Error guardando registro: ' + error.message);
    });
}

function addLog(message) {
    const logContent = document.getElementById('logContent');
    const logEntry = document.createElement('div');
    logEntry.className = 'text-sm py-1 border-b border-gray-300';
    logEntry.textContent = '[' + new Date().toLocaleTimeString() + '] ' + message;
    logContent.appendChild(logEntry);
    logContent.scrollTop = logContent.scrollHeight;
}
</script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/rasdis/resources/views/alerts/index.blade.php ENDPATH**/ ?>