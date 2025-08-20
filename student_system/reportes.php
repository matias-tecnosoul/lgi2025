<?php
// ========================================
// ARCHIVO: reportes.php
// Descripción: Reportes y estadísticas del sistema
// ========================================
?>

<?php 
include 'datos.php';

// ========== FUNCIONES PARA REPORTES ==========

function generarReporteGeneral($estudiantes) {
    $total_estudiantes = count($estudiantes);
    $total_notas = 0;
    $suma_notas = 0;
    $estudiantes_por_carrera = [];
    $materias_unicas = [];
    $estudiantes_aprobados = 0;
    $estudiantes_desaprobados = 0;
    
    foreach ($estudiantes as $id => $estudiante) {
        // Conteo por carrera
        $carrera = $estudiante['carrera'];
        if (!isset($estudiantes_por_carrera[$carrera])) {
            $estudiantes_por_carrera[$carrera] = 0;
        }
        $estudiantes_por_carrera[$carrera]++;
        
        // Calcular promedio del estudiante
        $promedio_estudiante = calcularPromedioEstudiante($estudiante['materias']);
        
        if ($promedio_estudiante >= 6.0) {
            $estudiantes_aprobados++;
        } else {

<!-- Estilos adicionales para la página de estudiantes -->
<style>
.search-form {
    background: #f8f9ff;
    padding: 1.5rem;
    border-radius: 8px;
    border: 1px solid #e1e5e9;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #333;
}

.form-group input, .form-group select {
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 500;
    cursor: pointer;
    display: inline-block;
    text-align: center;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-outline {
    background: transparent;
    color: #667eea;
    border: 1px solid #667eea;
}

.btn-small {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.count {
    font-size: 0.9rem;
    color: #666;
    font-weight: normal;
}

.students-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.5rem;
}

.student-card {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 10px;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.student-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.student-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 0.5rem;
}

.student-header h4 {
    color: #333;
    margin: 0;
}

.student-id {
    background: #f8f9ff;
    color: #667eea;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.student-info p {
    margin: 0.5rem 0;
    color: #666;
}

.student-stats {
    display: flex;
    gap: 1rem;
    margin: 1rem 0;
    padding: 1rem;
    background: #f8f9ff;
    border-radius: 8px;
}

.stat {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.stat-label {
    font-size: 0.8rem;
    color: #666;
    margin-bottom: 0.25rem;
}

.stat-value {
    font-weight: 600;
    font-size: 1.1rem;
    color: #333;
}

.student-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

.no-results {
    text-align: center;
    padding: 3rem;
    color: #666;
}

.student-detail {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 10px;
    padding: 2rem;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 1rem;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.detail-section h5 {
    color: #667eea;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.materias-detalle h5 {
    color: #667eea;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.materia-item {
    margin-bottom: 1rem;
    padding: 1rem;
    background: #f8f9ff;
    border-radius: 8px;
    border-left: 4px solid #667eea;
}

.notas {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 0.5rem;
}

.nota {
    background: #2ecc71;
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.9rem;
    font-weight: 500;
}

.promedio-materia {
    background: #667eea;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    margin-left: 0.5rem;
}

.detail-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #f0f0f0;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .students-grid {
        grid-template-columns: 1fr;
    }
    
    .detail-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .student-stats {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .detail-actions {
        flex-direction: column;
    }
}
</style>
