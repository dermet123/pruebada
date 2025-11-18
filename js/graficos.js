// js/graficos.js
// Script para gráficos con Chart.js - MantisBT

(function() {
    'use strict';
    
    // Variables globales para instancias de gráficos
    let charts = {
        ejecucion: null,
        resultados: null,
        issuesEstado: null,
        issuesCriticidad: null,
        issuesEntidad: null
    };
    
    // Datos estáticos desde PHP (simulados aquí)
    const datosEjecucion = {
        total: 156,
        ejecutado: 150,
        porcentajeEjecutado: 96.15
    };
    
    const datosResultados = {
        total: 150,
        exitosos: 86,
        porcentajeExitoso: 57.33
    };
    
    const datosIssues = {
        abiertos: 3,
        cerrados: 1,
        critico: 1,
        truncante: 2,
        bajo: 1,
        kata: 3,
        claPti: 1
    };
    
    // Inicializar modales
    function initModals() {
        $('#modalEjecucion, #modalBugs, #datosModal, #modalGraficos').modal({
            show: false
        });
    }
    
    // Destruir todos los gráficos
    function destroyAllCharts() {
        Object.keys(charts).forEach(function(key) {
            if (charts[key]) {
                charts[key].destroy();
                charts[key] = null;
            }
        });
    }
    
    // Verificar disponibilidad de Chart.js
    function verificarChartJS() {
        if (typeof Chart === 'undefined') {
            console.error('❌ Chart.js no está disponible');
            $('#modalGraficos .modal-body').html(
                '<div class="alert alert-danger text-center">' +
                '<i class="fa fa-exclamation-triangle fa-3x"></i><br><br>' +
                '<strong>Error: Chart.js no se cargó correctamente</strong><br>' +
                'Verifica que el archivo js/chart.min.js exista.' +
                '</div>'
            );
            return false;
        }
        return true;
    }
    
    // GRÁFICO 1: Ejecución de Pruebas (Barras + Línea)
    // Función para obtener datos desde data attributes
function obtenerDatosEjecucion() {
    const contenedorDatos = document.getElementById('datosEjecucionGlobal');
    if (contenedorDatos && contenedorDatos.dataset.ejecucion) {
        try {
            return JSON.parse(contenedorDatos.dataset.ejecucion);
        } catch (e) {
            console.error('Error parsing datos ejecucion:', e);
        }
    }
    
    // Fallback: si no hay data attributes, usar variable global (si existe)
    if (typeof datosEjecucionPHP !== 'undefined') {
        return datosEjecucionPHP;
    }
    
    return [];
}

// GRÁFICO 1: Ejecución de Pruebas (Barras + Línea) - VERSIÓN SIMPLIFICADA
function crearGraficoEjecucion() {
    const ctx = document.getElementById('chartEjecucion');
    if (!ctx) return;
    
    if (charts.ejecucion) charts.ejecucion.destroy();
    
    // Obtener datos usando la nueva función
    const datosDesdePHP = obtenerDatosEjecucion();
    
    console.log('📊 Datos cargados para gráfico:', datosDesdePHP);
    
    // Preparar datos para el gráfico simplificado
    const labels = datosDesdePHP.map(item => item.estado);
    const datosTotales = datosDesdePHP.map(item => item.total_f);
    const datosEjecutados = datosDesdePHP.map(item => item.ejecutado);
    const datosPorcentajeEjecutado = datosDesdePHP.map(item => item.porcentaje_ejecutado);
    
    charts.ejecucion = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Total',
                    data: datosTotales,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)', // AZUL
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    yAxisID: 'y'
                },
                {
                    label: 'Ejecutado',
                    data: datosEjecutados,
                    backgroundColor: 'rgba(255, 206, 86, 0.7)', // AMARILLO
                    borderColor: 'rgba(255, 206, 86, 1)',
                    borderWidth: 2,
                    yAxisID: 'y'
                },
                {
                    type: 'line',
                    label: '% Ejecutado',
                    data: datosPorcentajeEjecutado,
                    borderColor: 'rgba(75, 192, 192, 1)', // VERDE
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderWidth: 3,
                    borderDash: [5, 5],
                    tension: 0,
                    yAxisID: 'y1',
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Ejecución de Pruebas por Estado',
                    font: { size: 16, weight: 'bold' }
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.dataset.label === '% Ejecutado') {
                                label += context.parsed.y.toFixed(2) + '%';
                            } else {
                                label += context.parsed.y;
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Estados de Prueba'
                    }
                },
                y: {
                    type: 'linear',
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Cantidad de Casos'
                    },
                    beginAtZero: true,
                    ticks: {
                        stepSize: 20
                    }
                },
                y1: {
                    type: 'linear',
                    position: 'right',
                    title: {
                        display: true,
                        text: '% Ejecutado'
                    },
                    min: 0,
                    max: 100,
                    grid: {
                        drawOnChartArea: false
                    },
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            }
        }
    });
}

// GRÁFICO 2: Resultados de Ejecución con porcentajes encima de los puntos
function crearGraficoResultados() {
    const ctx = document.getElementById('chartResultados');
    if (!ctx) return;
    
    if (charts.resultados) charts.resultados.destroy();
    
    // Obtener datos usando la misma función global
    const datosDesdePHP = obtenerDatosEjecucion();
    
    // Preparar datos para el gráfico de resultados
    const labels = datosDesdePHP.map(item => item.estado);
    const datosExitosos = datosDesdePHP.map(item => item.exitoso);
    const datosTotales = datosDesdePHP.map(item => item.total_f);
    const datosPorcentajeExitoso = datosDesdePHP.map(item => item.porcentaje_exitoso);
    
    charts.resultados = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels, // Estados en el eje X
            datasets: [
                {
                    label: 'Total Casos',
                    data: datosTotales,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)', // AZUL
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    yAxisID: 'y'
                },
                {
                    label: 'Exitosos',
                    data: datosExitosos,
                    backgroundColor: 'rgba(40, 167, 69, 0.7)', // VERDE
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 2,
                    yAxisID: 'y'
                },
                {
                    type: 'line',
                    label: '% Exitoso',
                    data: datosPorcentajeExitoso,
                    borderColor: 'rgba(220, 53, 69, 1)', // ROJO
                    backgroundColor: 'rgba(220, 53, 69, 0.2)',
                    borderWidth: 3,
                    pointBackgroundColor: 'rgba(220, 53, 69, 1)',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    borderDash: [5, 5],
                    tension: 0,
                    yAxisID: 'y1',
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Resultados de Ejecución por Estado',
                    font: { size: 16, weight: 'bold' }
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.dataset.label === '% Exitoso') {
                                label += context.parsed.y.toFixed(2) + '%';
                            } else {
                                label += context.parsed.y;
                            }
                            return label;
                        }
                    }
                },
                // 🔥 NUEVO: Plugin para mostrar porcentajes encima de los puntos
                datalabels: {
                    display: true,
                    align: 'top',
                    anchor: 'end',
                    color: '#dc3545',
                    font: {
                        weight: 'bold',
                        size: 11
                    },
                    formatter: function(value, context) {
                        // Solo mostrar en el dataset de la línea (% Exitoso)
                        if (context.datasetIndex === 2) {
                            return value.toFixed(1) + '%';
                        }
                        return null;
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Estados de Prueba'
                    }
                },
                y: {
                    type: 'linear',
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Cantidad de Casos'
                    },
                    beginAtZero: true
                },
                y1: {
                    type: 'linear',
                    position: 'right',
                    title: {
                        display: true,
                        text: '% Exitoso'
                    },
                    min: 0,
                    max: 100,
                    grid: {
                        drawOnChartArea: false
                    },
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            }
        }
    });
}
    

    
    // GRÁFICO 3: Issues Abiertos vs Cerrados (Dona)
    function crearGraficoIssuesEstado() {
        const filtroTipo = $('#filtroTipo').val();
        const ctx = document.getElementById('chartIssuesEstado');
        if (!ctx) return;
        
        if (charts.issuesEstado) charts.issuesEstado.destroy();
        
        let data = [datosIssues.abiertos, datosIssues.cerrados];
        let labels = ['Abiertos', 'Cerrados'];
        
        if (filtroTipo === 'abierto') {
            data = [datosIssues.abiertos];
            labels = ['Abiertos'];
        } else if (filtroTipo === 'cerrado') {
            data = [datosIssues.cerrados];
            labels = ['Cerrados'];
        }
        
        charts.issuesEstado = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: [
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(40, 167, 69, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 193, 7, 1)',
                        'rgba(40, 167, 69, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Issues: Abiertos vs Cerrados',
                        font: { size: 14, weight: 'bold' }
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    // GRÁFICO 4: Issues por Criticidad (Barras)
    function crearGraficoIssuesCriticidad() {
        const filtroCriticidad = $('#filtroCriticidad').val();
        const ctx = document.getElementById('chartIssuesCriticidad');
        if (!ctx) return;
        
        if (charts.issuesCriticidad) charts.issuesCriticidad.destroy();
        
        let data = [datosIssues.critico, datosIssues.truncante, datosIssues.bajo];
        let labels = ['Crítico', 'Truncante', 'Bajo'];
        let colors = [
            'rgba(220, 53, 69, 0.7)',
            'rgba(255, 193, 7, 0.7)',
            'rgba(23, 162, 184, 0.7)'
        ];
        
        if (filtroCriticidad !== '') {
            const index = ['critico', 'truncante', 'bajo'].indexOf(filtroCriticidad);
            data = [data[index]];
            labels = [labels[index]];
            colors = [colors[index]];
        }
        
        charts.issuesCriticidad = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cantidad',
                    data: data,
                    backgroundColor: colors,
                    borderColor: colors.map(c => c.replace('0.7', '1')),
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Issues por Criticidad',
                        font: { size: 14, weight: 'bold' }
                    },
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
    
    // GRÁFICO 5: Issues por Entidad (Barras)
    function crearGraficoIssuesEntidad() {
        const filtroTipoEnt = $('#filtroTipoEntidad').val();
        const filtroCritEnt = $('#filtroCriticidadEntidad').val();
        const ctx = document.getElementById('chartIssuesEntidad');
        if (!ctx) return;
        
        if (charts.issuesEntidad) charts.issuesEntidad.destroy();
        
        // Aquí deberías filtrar según los filtros activos
        // Por ahora mostramos totales
        let data = [datosIssues.kata, datosIssues.claPti];
        let labels = ['KATA', 'CLA-PTI'];
        
        charts.issuesEntidad = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cantidad',
                    data: data,
                    backgroundColor: [
                        'rgba(111, 66, 193, 0.7)',
                        'rgba(52, 58, 64, 0.7)'
                    ],
                    borderColor: [
                        'rgba(111, 66, 193, 1)',
                        'rgba(52, 58, 64, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Issues por Entidad',
                        font: { size: 14, weight: 'bold' }
                    },
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
    
    // Generar todos los gráficos
    function generarTodosLosGraficos() {
        if (!verificarChartJS()) return;
        
        console.log('✅ Generando todos los gráficos...');
        
        crearGraficoEjecucion();
        crearGraficoResultados();
        crearGraficoIssuesEstado();
        crearGraficoIssuesCriticidad();
        crearGraficoIssuesEntidad();
        
        console.log('✅ Todos los gráficos generados correctamente');
    }
    
    // Inicializar cuando el DOM esté listo
    $(document).ready(function() {
        console.log('🚀 Inicializando módulo de gráficos...');
        
        // Inicializar modales
        initModals();
        
        // Generar gráficos cuando se abre el modal
        $('#modalGraficos').on('shown.bs.modal', function() {
            console.log('📊 Modal de gráficos abierto');
            setTimeout(generarTodosLosGraficos, 100);
        });
        
        // Limpiar gráficos al cerrar el modal
        $('#modalGraficos').on('hidden.bs.modal', function() {
            console.log('🗑️ Limpiando gráficos');
            destroyAllCharts();
        });
        
        // Event listeners para filtros
        $('#filtroTipo').on('change', crearGraficoIssuesEstado);
        $('#filtroCriticidad').on('change', crearGraficoIssuesCriticidad);
        $('#filtroTipoEntidad, #filtroCriticidadEntidad').on('change', crearGraficoIssuesEntidad);
        
        console.log('✅ Módulo de gráficos inicializado correctamente');
    });
    
})();