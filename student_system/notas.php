<?php
// ========================================
// ARCHIVO: notas.php
// Descripción: Gestión de notas y calificaciones
// ========================================
?>

<?php 
include 'datos.php';

// ========== FUNCIONES PARA NOTAS ==========

function obtenerNotasPorMateria($estudiantes) {
    $notas_por_materia = [];
    
    foreach ($estudiantes as $id => $estudiante) {
        foreach ($estudiante['materias'] as $materia => $notas) {
            if (!isset($notas_por_materia[$materia])) {
                $notas_por_materia[$materia] = [];
            }
            
            $notas_por_materia[$materia][] = [
                'estudiante_id' => $id,
                'estudiante_nombre' => $estudiante['nombre'],
                'carrera' => $estudiante['carrera'],
                'notas' => $notas,
                'promedio' => array_sum($notas) / count($notas)
            ];
        }
    }
    
    return $notas_por_materia;
}

function calcularEstadisticasMateria($notas_estudiantes) {
    $todas_las_notas = [];
    $todos_los_promedios = [];
    
    foreach ($notas_estudiantes as $estudiante) {
        $todas_las_notas = array_merge($todas_las_notas, $estudiante['notas']);
        $todos_los_promedios[] = $estudiante['promedio'];
    }
    
    return [
        'estudiantes_total' => count($notas_estudiantes),
        'promedio_general' => count($todos_los_promedios) > 0 ? array_sum($todos_los_promedios) / count($todos_los_promedios) : 0,
        'nota_maxima' => count($todas_las_notas) > 0 ? max($todas_las_notas) : 0,
        'nota_minima' => count($todas_las_notas) > 0 ? min($todas_las_notas) : 0,
        'aprobados' => count(array_filter($todos_los_promedios, function($p) { return $p >= 6.0; })),
        'desaprobados' => count(array_filter($todos_los_promedios, function($p) { return $p < 6.0; }))
    ];
}

// Obtener parámetros
$estudiante_seleccionado = $_GET['estudiante'] ?? '';
$materia_seleccionada = $_GET['materia'] ?? '';
$notas_por_materia = obtenerNotasPorMateria($estudiantes);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notas - Sistema de Gestión</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>🎓 Sistema de Gestión de Estudiantes</h1>
    </header>
    
    <nav class="menu">
        <a href="index.php">🏠 Inicio</a>
        <a href="estudiantes.php">👥 Estudiantes</a>
        <a href="notas.php" class="active">📚 Notas</a>
        <a href="reportes.php">📊 Reportes</a>
    </nav>
    
    <main class="container">
        <h2>📚 Gestión de Notas</h2>
        
        <!-- Navegación de Notas -->
        <section class="section">
            <h3>🔍 Seleccionar Vista</h3>
            <div class="view-selector">
                <a href="notas.php" class="view-btn <?php echo empty($estudiante_seleccionado) && empty($materia_seleccionada) ? 'active' : ''; ?>">
                    📋 Vista General
                </a>
                <a href="notas.php?vista=por_materia" class="view-btn <?php echo $_GET['vista'] === 'por_materia' ? 'active' : ''; ?>">
                    📖 Por Materia
                </a>
                <a href="notas.php?vista=por_estudiante" class="view-btn <?php echo $_GET['vista'] === 'por_estudiante' ? 'active' : ''; ?>">
                    👤 Por Estudiante
                </a>
            </div>
        </section>
        
        <?php if (!empty($estudiante_seleccionado) && isset($estudiantes[$estudiante_seleccionado])): ?>
            <!-- Vista individual de estudiante -->
            <?php $estudiante = $estudiantes[$estudiante_seleccionado]; ?>
            <section class="section">
                <h3>👤 Notas de <?php echo $estudiante['nombre']; ?></h3>
                <div class="student-grades">
                    <div class="grades-header">
                        <div class="student-info-header">
                            <h4><?php echo $estudiante['nombre']; ?></h4>
                            <p>Carrera: <?php echo $estudiante['carrera']; ?></p>
                            <p>Promedio General: 
                               <span class="promedio"><?php echo number_format(calcularPromedioEstudiante($estudiante['materias']), 2); ?></span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="materias-grid">
                        <?php foreach($estudiante['materias'] as $materia => $notas): ?>
                            <div class="materia-card">
                                <h5><?php echo $materia; ?></h5>
                                <div class="notas-list">
                                    <?php foreach($notas as $index => $nota): ?>
                                        <div class="nota-item">
                                            <span class="nota-label">Evaluación <?php echo $index + 1; ?>:</span>
                                            <span class="nota-valor <?php echo $nota >= 6 ? 'aprobado' : 'desaprobado'; ?>">
                                                <?php echo $nota; ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="promedio-materia-card">
                                        <strong>Promedio: <?php echo number_format(array_sum($notas) / count($notas), 1); ?></strong>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="actions">
                        <a href="estudiantes.php?ver=<?php echo $estudiante_seleccionado; ?>" class="btn btn-secondary">Ver Perfil Completo</a>
                        <a href="notas.php" class="btn btn-primary">Volver a Notas</a>
                    </div>
                </div>
            </section>
            
        <?php elseif ($_GET['vista'] === 'por_materia'): ?>
            <!-- Vista por materia -->
            <section class="section">
                <h3>📖 Notas por Materia</h3>
                
                <?php if (!empty($materia_seleccionada) && isset($notas_por_materia[$materia_seleccionada])): ?>
                    <!-- Detalle de una materia específica -->
                    <?php 
                    $estudiantes_materia = $notas_por_materia[$materia_seleccionada];
                    $stats = calcularEstadisticasMateria($estudiantes_materia);
                    ?>
                    
                    <div class="materia-detail">
                        <h4>📖 <?php echo $materia_seleccionada; ?></h4>
                        
                        <div class="materia-stats">
                            <div class="stat-card">
                                <h5><?php echo $stats['estudiantes_total']; ?></h5>
                                <p>Estudiantes</p>
                            </div>
                            <div class="stat-card">
                                <h5><?php echo number_format($stats['promedio_general'], 1); ?></h5>
                                <p>Promedio</p>
                            </div>
                            <div class="stat-card">
                                <h5><?php echo $stats['aprobados']; ?></h5>
                                <p>Aprobados</p>
                            </div>
                            <div class="stat-card">
                                <h5><?php echo $stats['desaprobados']; ?></h5>
                                <p>Desaprobados</p>
                            </div>
                        </div>
                        
                        <div class="estudiantes-materia">
                            <?php foreach($estudiantes_materia as $estudiante_data): ?>
                                <div class="estudiante-materia-card">
                                    <div class="estudiante-info">
                                        <h6><?php echo $estudiante_data['estudiante_nombre']; ?></h6>
                                        <small><?php echo $estudiante_data['carrera']; ?></small>
                                    </div>
                                    <div class="notas-display">
                                        <?php foreach($estudiante_data['notas'] as $nota): ?>
                                            <span class="nota-badge <?php echo $nota >= 6 ? 'aprobado' : 'desaprobado'; ?>">
                                                <?php echo $nota; ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="promedio-estudiante">
                                        <span class="promedio">
                                            Promedio: <?php echo number_format($estudiante_data['promedio'], 1); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="actions">
                            <a href="notas.php?vista=por_materia" class="btn btn-secondary">Volver a Materias</a>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- Lista de materias -->
                    <div class="materias-overview">
                        <?php foreach($notas_por_materia as $materia => $estudiantes_materia): ?>
                            <?php $stats = calcularEstadisticasMateria($estudiantes_materia); ?>
                            <div class="materia-overview-card">
                                <h5><?php echo $materia; ?></h5>
                                <div class="overview-stats">
                                    <p><strong>Estudiantes:</strong> <?php echo $stats['estudiantes_total']; ?></p>
                                    <p><strong>Promedio:</strong> 
                                       <span class="promedio"><?php echo number_format($stats['promedio_general'], 1); ?></span>
                                    </p>
                                    <p><strong>Aprobados:</strong> <?php echo $stats['aprobados']; ?>/<?php echo $stats['estudiantes_total']; ?></p>
                                </div>
                                <div class="materia-actions">
                                    <a href="notas.php?vista=por_materia&materia=<?php echo urlencode($materia); ?>" 
                                       class="btn btn-small btn-primary">Ver Detalle</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            
        <?php elseif ($_GET['vista'] === 'por_estudiante'): ?>
            <!-- Vista por estudiante -->
            <section class="section">
                <h3>👤 Seleccionar Estudiante</h3>
                <div class="estudiantes-selector">
                    <?php foreach($estudiantes as $id => $estudiante): ?>
                        <div class="estudiante-selector-card">
                            <div class="estudiante-selector-info">
                                <h5><?php echo $estudiante['nombre']; ?></h5>
                                <p><?php echo $estudiante['carrera']; ?></p>
                                <p>Promedio: 
                                   <span class="promedio"><?php echo number_format(calcularPromedioEstudiante($estudiante['materias']), 1); ?></span>
                                </p>
                            </div>
                            <div class="estudiante-selector-actions">
                                <a href="notas.php?estudiante=<?php echo $id; ?>" class="btn btn-small btn-primary">
                                    Ver Notas
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            
        <?php else: ?>
            <!-- Vista general -->
            <section class="section">
                <h3>📊 Resumen General de Notas</h3>
                
                <div class="general-stats">
                    <div class="stat-card">
                        <h4><?php echo count($estudiantes); ?></h4>
                        <p>Total Estudiantes</p>
                    </div>
                    <div class="stat-card">
                        <h4><?php echo count($notas_por_materia); ?></h4>
                        <p>Materias Activas</p>
                    </div>
                    <div class="stat-card">
                        <h4><?php echo number_format(calcularPromedioGeneral($estudiantes), 1); ?></h4>
                        <p>Promedio General</p>
                    </div>
                    <div class="stat-card">
                        <h4><?php echo count(obtenerEstudiantesEnRiesgo($estudiantes, 6.0)); ?></h4>
                        <p>En Riesgo</p>
                    </div>
                </div>
                
                <div class="quick-access">
                    <h4>🚀 Accesos Rápidos</h4>
                    <div class="quick-links">
                        <a href="notas.php?vista=por_materia" class="quick-link">
                            <span class="icon">📖</span>
                            <span class="text">Ver por Materia</span>
                        </a>
                        <a href="notas.php?vista=por_estudiante" class="quick-link">
                            <span class="icon">👤</span>
                            <span class="text">Ver por Estudiante</span>
                        </a>
                        <a href="reportes.php" class="quick-link">
                            <span class="icon">📊</span>
                            <span class="text">Reportes Detallados</span>
                        </a>
                    </div>
                </div>
            </section>
        <?php endif; ?>
        
    </main>
    
    <footer>
        <p>&copy; 2025 Sistema de Gestión de Estudiantes - Proyecto PHP</p>
    </footer>
</body>
</html>