class MapaVenezuela {
    constructor() {
        this.currentEstado = null;
        this.estadosData = {};
        this.init();
    }

    init() {
        this.loadEstadosData();
        this.bindEvents();
        this.setupTooltips();
    }

    loadEstadosData() {
        fetch('/api/estados/all')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.estadosData = data.data;
                    this.updateMapColors();
                }
            })
            .catch(error => console.error('Error loading estados data:', error));
    }

    bindEvents() {
        // Click en estados
        document.querySelectorAll('.estado-path').forEach(path => {
            path.addEventListener('click', (e) => this.handleEstadoClick(e));
            path.addEventListener('mouseenter', (e) => this.handleEstadoHover(e, true));
            path.addEventListener('mouseleave', (e) => this.handleEstadoHover(e, false));
        });
    }

    setupTooltips() {
        this.tooltip = document.createElement('div');
        this.tooltip.className = 'tooltip hidden';
        document.getElementById('mapa-container').appendChild(this.tooltip);
    }

    handleEstadoClick(event) {
        const estadoId = event.target.id;
        const estadoNombre = event.target.dataset.nombre;
        
        this.currentEstado = estadoId;
        this.openModal(estadoId, estadoNombre);
    }

    handleEstadoHover(event, isEnter) {
        const path = event.target;
        
        if (isEnter) {
            path.classList.add('estado-hover');
            this.showTooltip(event, path.dataset.nombre);
        } else {
            path.classList.remove('estado-hover');
            this.hideTooltip();
        }
    }

    showTooltip(event, nombre) {
        this.tooltip.textContent = nombre;
        this.tooltip.classList.remove('hidden');
        
        const rect = event.target.getBoundingClientRect();
        const containerRect = document.getElementById('mapa-container').getBoundingClientRect();
        
        this.tooltip.style.left = `${event.clientX - containerRect.left + 10}px`;
        this.tooltip.style.top = `${event.clientY - containerRect.top - 30}px`;
    }

    hideTooltip() {
        this.tooltip.classList.add('hidden');
    }

    openModal(estadoId, estadoNombre) {
        document.getElementById('modalTitle').textContent = `Gestión: ${estadoNombre}`;
        document.getElementById('estado_id').value = estadoId;
        
        // Cargar datos existentes si los hay
        if (this.estadosData[estadoId]) {
            const data = this.estadosData[estadoId];
            document.getElementById('data_id').value = data.id;
            
            // Configurar estado de tareas
            if (data.tareas_status && data.tareas_status.status) {
                this.selectTareaStatus(data.tareas_status.status, true);
            }
            
            // Configurar tipo de producción
            if (data.tipo_produccion) {
                this.selectTipoProduccion(data.tipo_produccion, true);
            }
            
            // Configurar descripción
            if (data.descripcion) {
                document.getElementById('descripcion').value = data.descripcion;
            }
            
            // Mostrar botón eliminar
            document.getElementById('btnEliminar').classList.remove('hidden');
        } else {
            // Resetear formulario para nuevo estado
            this.resetForm();
            document.getElementById('btnEliminar').classList.add('hidden');
        }
        
        // Mostrar modal
        document.getElementById('estadoModal').classList.remove('hidden');
    }

    closeModal() {
        document.getElementById('estadoModal').classList.add('hidden');
        this.resetForm();
    }

    resetForm() {
        document.getElementById('estadoForm').reset();
        document.getElementById('data_id').value = '';
        
        // Resetear botones de tareas
        document.querySelectorAll('.tarea-btn').forEach(btn => {
            btn.classList.remove('bg-green-500', 'bg-yellow-500', 'bg-red-500', 'text-white');
            btn.classList.add('text-green-500', 'text-yellow-500', 'text-red-500');
        });
        
        // Resetear botones de producción
        document.querySelectorAll('.produccion-btn').forEach(btn => {
            btn.classList.remove('bg-amber-900', 'bg-blue-600', 'text-white');
            btn.classList.add('text-amber-900', 'text-blue-600');
        });
    }

    selectTareaStatus(status, fromLoad = false) {
        // Resetear todos los botones
        document.querySelectorAll('.tarea-btn').forEach(btn => {
            btn.classList.remove('bg-green-500', 'bg-yellow-500', 'bg-red-500', 'text-white');
        });
        
        // Activar el botón seleccionado
        let btnId, colorClass;
        switch (status) {
            case 'completado':
                btnId = 'btnCompletado';
                colorClass = 'bg-green-500';
                break;
            case 'medio':
                btnId = 'btnMedio';
                colorClass = 'bg-yellow-500';
                break;
            case 'pendiente':
                btnId = 'btnPendiente';
                colorClass = 'bg-red-500';
                break;
        }
        
        const btn = document.getElementById(btnId);
        btn.classList.add(colorClass, 'text-white');
        
        // Guardar valor
        document.getElementById('tareas_status').value = JSON.stringify({ status: status });
        
        if (!fromLoad && this.currentEstado) {
            this.updateEstadoColor(this.currentEstado, status);
        }
    }

    selectTipoProduccion(tipo, fromLoad = false) {
        // Resetear todos los botones
        document.querySelectorAll('.produccion-btn').forEach(btn => {
            btn.classList.remove('bg-amber-900', 'bg-blue-600', 'text-white');
        });
        
        // Activar el botón seleccionado
        let btnId, colorClass;
        if (tipo === 'ganadera') {
            btnId = 'btnGanadera';
            colorClass = 'bg-amber-900';
        } else if (tipo === 'agricultura') {
            btnId = 'btnAgricultura';
            colorClass = 'bg-blue-600';
        }
        
        const btn = document.getElementById(btnId);
        btn.classList.add(colorClass, 'text-white');
        
        // Guardar valor
        document.getElementById('tipo_produccion').value = tipo;
        
        if (!fromLoad && this.currentEstado) {
            this.updateEstadoBorde(this.currentEstado, tipo);
        }
    }

    async saveEstadoData() {
        const formData = new FormData(document.getElementById('estadoForm'));
        
        // Convertir JSON string a objeto
        const tareasStatus = formData.get('tareas_status');
        if (tareasStatus) {
            formData.set('tareas_status', JSON.parse(tareasStatus));
        }
        
        try {
            const response = await fetch('/api/estados', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Actualizar datos locales
                this.estadosData[data.data.estado_id] = data.data;
                
                // Actualizar colores del mapa
                this.updateEstadoColor(data.data.estado_id, data.data.tareas_status?.status);
                this.updateEstadoBorde(data.data.estado_id, data.data.tipo_produccion);
                
                Swal.fire({
                    icon: 'success',
                    title: '¡Guardado!',
                    text: 'Datos guardados exitosamente',
                    timer: 2000
                });
                
                this.closeModal();
            } else {
                throw new Error(data.message);
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message
            });
        }
    }

    async deleteEstadoData() {
        const dataId = document.getElementById('data_id').value;
        
        if (!dataId) return;
        
        Swal.fire({
            title: '¿Está seguro?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch(`/api/estados/${dataId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        // Eliminar de datos locales
                        delete this.estadosData[this.currentEstado];
                        
                        // Resetear colores del estado
                        this.resetEstadoStyles(this.currentEstado);
                        
                        Swal.fire({
                            icon: 'success',
                            title: '¡Eliminado!',
                            text: 'Datos eliminados exitosamente',
                            timer: 2000
                        });
                        
                        this.closeModal();
                    } else {
                        throw new Error(data.message);
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message
                    });
                }
            }
        });
    }

    updateMapColors() {
        for (const estadoId in this.estadosData) {
            const data = this.estadosData[estadoId];
            this.updateEstadoColor(estadoId, data.tareas_status?.status);
            this.updateEstadoBorde(estadoId, data.tipo_produccion);
        }
    }

    updateEstadoColor(estadoId, status) {
        const path = document.getElementById(estadoId);
        if (!path) return;
        
        // Remover clases de color anteriores
        path.classList.remove('estado-completado', 'estado-medio', 'estado-pendiente');
        
        // Añadir nueva clase
        switch (status) {
            case 'completado':
                path.classList.add('estado-completado');
                break;
            case 'medio':
                path.classList.add('estado-medio');
                break;
            case 'pendiente':
                path.classList.add('estado-pendiente');
                break;
            default:
                // Mantener color por defecto
                break;
        }
    }

    updateEstadoBorde(estadoId, tipoProduccion) {
        const path = document.getElementById(estadoId);
        if (!path) return;
        
        // Remover clases de borde anteriores
        path.classList.remove('borde-ganadera', 'borde-agricultura');
        
        // Añadir nueva clase
        if (tipoProduccion === 'ganadera') {
            path.classList.add('borde-ganadera');
        } else if (tipoProduccion === 'agricultura') {
            path.classList.add('borde-agricultura');
        }
    }

    resetEstadoStyles(estadoId) {
        const path = document.getElementById(estadoId);
        if (!path) return;
        
        // Remover todas las clases de estilo
        path.classList.remove(
            'estado-completado', 'estado-medio', 'estado-pendiente',
            'borde-ganadera', 'borde-agricultura'
        );
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.mapa = new MapaVenezuela();
    
    // Exponer funciones globales para los botones del modal
    window.selectTareaStatus = (status) => window.mapa.selectTareaStatus(status);
    window.selectTipoProduccion = (tipo) => window.mapa.selectTipoProduccion(tipo);
    window.saveEstadoData = () => window.mapa.saveEstadoData();
    window.deleteEstadoData = () => window.mapa.deleteEstadoData();
    window.closeModal = () => window.mapa.closeModal();
});