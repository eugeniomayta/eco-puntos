document.addEventListener('DOMContentLoaded', () => {
    // 1. Reloj
    setInterval(() => {
        const r = document.getElementById('reloj');
        if(r) r.innerText = new Date().toLocaleString('es-PE');
    }, 1000);

    // 2. Frases Dinámicas de Reciclaje
    const frases = [
        '"Reciclar no es una obligación, es nuestra responsabilidad con Cusco."',
        '"Tus botellas de hoy son los parques de mañana."',
        '"Eco-Puntos: Premiamos tu compromiso ambiental."',
        '"Por un Huatánay más limpio, empieza a reciclar ahora."'
    ];
    let i = 0;
    setInterval(() => {
        const q = document.getElementById('quote');
        if(q) {
            i = (i + 1) % frases.length;
            q.innerText = frases[i];
        }
    }, 5000);

    // 3. Alertas por URL
    const params = new URLSearchParams(window.location.search);
    if(params.has('status')) {
        if(params.get('status') === 'registered') alert("¡Bienvenido! Te has registrado con éxito.");
        if(params.get('status') === 'success_points') alert("¡Excelente! Has ganado " + params.get('pts') + " puntos.");
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // 4. Variables para el modal de canje
    let premioSeleccionado = { id: null, nombre: '', puntos: 0 };

    // 5. Función para abrir modal
    window.abrirModalCanje = function(id, nombre, puntos) {
        premioSeleccionado = { id, nombre, puntos };
        const modal = document.getElementById('modalCanje');
        if(modal) {
            document.getElementById('modalPremioNombre').textContent = nombre;
            document.getElementById('modalPremioPuntos').textContent = puntos + ' pts';
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    };

    // 6. Función para cerrar modal
    window.cerrarModal = function() {
        const modal = document.getElementById('modalCanje');
        if(modal) {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        premioSeleccionado = { id: null, nombre: '', puntos: 0 };
    };

    // 7. Función para confirmar canje
    window.confirmarCanje = function() {
        const estacionId = document.getElementById('estacionCanje')?.value;
        
        if (!estacionId) {
            alert('⚠️ Selecciona una estación');
            return;
        }
        
        if (!premioSeleccionado.id) {
            alert('❌ Error: Premio no válido');
            cerrarModal();
            return;
        }

        fetch('procesar_canje.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id_premio: premioSeleccionado.id,
                id_estacion: parseInt(estacionId),
                puntos: premioSeleccionado.puntos
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                alert(`✅ CANJE EXITOSO\n\nCódigo: ${data.data.codigo_entrega}`);
                location.reload();
            } else {
                alert('❌ ' + data.message);
            }
        })
        .catch(() => alert('❌ Error de conexión'))
        .finally(() => cerrarModal());
    };

    // 8. Cerrar modal al hacer click fuera
    window.addEventListener('click', (e) => {
        if(e.target === document.getElementById('modalCanje')) cerrarModal();
    });

    // 9. Efecto de scroll en header
    window.addEventListener('scroll', () => {
        const header = document.querySelector('.modern-header');
        if(header) {
            header.style.background = window.scrollY > 50 
                ? 'rgba(15, 23, 42, 0.8)' 
                : 'rgba(15, 23, 42, 0.5)';
        }
    });
});