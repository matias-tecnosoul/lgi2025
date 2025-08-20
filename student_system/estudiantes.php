<?php
// ========================================
// ARCHIVO: estudiantes.php
// Descripción: Gestión de estudiantes
// ========================================
?>

<?php 
include 'datos.php';

// ========== FUNCIONES PARA ESTUDIANTES ==========

function calcularPromedioEstudiante($materias) {
    $suma_total = 0;
    $cantidad_notas = 0;
    
    foreach ($materias as $materia => $notas) {
        foreach ($notas as $nota) {
            $suma_total += $nota;
            $cantidad_notas++;
        }
    }
    
    return $cantidad_notas > 0 ? $suma_total / $cantidad_notas : 0;
}

function buscarEstudiantes($estudiantes, $busqueda = '') {
    if (empty($busqueda)) {
        return $estudiantes;
    }
    
    $resultados = [];
    $busqueda = strtolower($busqueda);
    
    foreach ($estudiantes as $id => $estudiante) {
        if (strpos(strtolower($estudiante['nombre']), $busqueda) !== false ||
            strpos(strtolower($estudiante['carrera']), $busqueda) !== false ||
            strpos(strtolower($estudiante['email']), $busqueda) !== false) {
            $resultados[$id] = $estudiante;
        }
    }
    
    return $resultados;
}

function filtrarPorCarrera($estudiantes, $carrera = '') {
    if (empty($carrera)) {
        return $estudiantes;
    }
    
    $resultados = [];
    foreach ($estudiantes as $id => $estudiante) {
        if ($estudiante['carrera'] === $carrera) {
            $resultados[$id] = $estudiante;
        }
    }
    
    return $resultados;
}

// Procesar búsqueda y filtros
$busqueda = $_GET['buscar'] ?? '';
$carrera_filtro = $_GET['carrera'] ?? '';
$estudiantes_filtrados = $estudiantes;

if (!empty($busqueda)) {
    $estudiantes_filtrados = buscarEstudiantes($estudiantes_filtrados, $busqueda);
}

if (!empty($carrera_filtro)) {
    $estudiantes_filtrados = filtrarPorCarrera($estudiantes_filtrados, $carrera_filtro);
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes - Sistema de Gestión</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>🎓 Sistema de Gestión de Estudiantes</h1>
    </header>
    
    <nav class="menu">
        <a href="index.php">🏠 Inicio</a>
        <a href="estudiantes.php" class="active">👥 Estudiantes</a>
        <a href="notas.php">📚 Notas</a>
        <a href="reportes.php">📊 Reportes</a>
    </nav>
    
    <main class="container">
        <h2>👥 Gestión de Estudiantes</h2>
        
        <!-- Filtros y Búsqueda -->
        <section class="section">
            <h3>🔍 Buscar y Filtrar</h3>
            <form method="GET" class="search-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="buscar">Buscar por nombre, carrera o email:</label>
                        <input type="text" 
                               id="buscar" 
                               name="buscar" 
                               value="<?php echo htmlspecialchars($busqueda); ?>"
                               placeholder="Ej: Ana, Medicina, @email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="carrera">Filtrar por carrera:</label>
                        <select id="carrera" name="carrera">
                            <option value="">Todas las carreras</option>
                            <?php 
                            $carreras_unicas = array_unique(array_column($estudiantes, 'carrera'));
                            foreach($carreras_unicas as $carrera): 
                            ?>
                                <option value="<?php echo $carrera; ?>" 
                                        <?php echo $carrera_filtro === $carrera ? 'selected' : ''; ?>>
                                    <?php echo $carrera; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Buscar</button>
                        <a href="estudiantes.php" class="btn btn-secondary">Limpiar</a>
                    </div>
                </div>
            </form>
        </section>
        
        <!-- Resultados -->
        <section class="section">
            <h3>📋 Lista de Estudiantes 
                <span class="count">(<?php echo count($estudiantes_filtrados); ?> encontrados)</span>
            </h3>
            
            <?php if (count($estudiantes_filtrados) > 0): ?>
                <div class="students-grid">
                    <?php foreach($estudiantes_filtrados as $id => $estudiante): ?>
                        <div class="student-card">
                            <div class="student-header">
                                <h4><?php echo $estudiante['nombre']; ?></h4>
                                <span class="student-id"><?php echo $id; ?></span>
                            </div>
                            
                            <div class="student-info">
                                <p><strong>Edad:</strong> <?php echo $estudiante['edad']; ?> años</p>
                                <p><strong>Carrera:</strong> <?php echo $estudiante['carrera']; ?></p>
                                <p><strong>Email:</strong> <?php echo $estudiante['email']; ?></p>
                                <p><strong>Teléfono:</strong> <?php echo $estudiante['telefono']; ?></p>
                            </div>
                            
                            <div class="student-stats">
                                <div class="stat">
                                    <span class="stat-label">Promedio:</span>
                                    <span class="stat-value promedio">
                                        <?php echo number_format(calcularPromedioEstudiante($estudiante['materias']), 1); ?>
                                    </span>
                                </div>
                                <div class="stat">
                                    <span class="stat-label">Materias:</span>
                                    <span class="stat-value">
                                        <?php echo count($estudiante['materias']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="student-actions">
                                <a href="notas.php?estudiante=<?php echo $id; ?>" class="btn btn-small">Ver Notas</a>
                                <a href="estudiantes.php?ver=<?php echo $id; ?>" class="btn btn-small btn-outline">Detalle</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <p>❌ No se encontraron estudiantes con los criterios de búsqueda.</p>
                    <a href="estudiantes.php" class="btn btn-primary">Ver todos los estudiantes</a>
                </div>
            <?php endif; ?>
        </section>
        
        <!-- Detalle de estudiante (si se solicita) -->
        <?php 
        $ver_estudiante = $_GET['ver'] ?? '';
        if (!empty($ver_estudiante) && isset($estudiantes[$ver_estudiante])): 
            $estudiante = $estudiantes[$ver_estudiante];
        ?>
        <section class="section">
            <h3>👤 Detalle del Estudiante</h3>
            <div class="student-detail">
                <div class="detail-header">
                    <h4><?php echo $estudiante['nombre']; ?></h4>
                    <span class="student-id"><?php echo $ver_estudiante; ?></span>
                </div>
                
                <div class="detail-grid">
                    <div class="detail-section">
                        <h5>Información Personal</h5>
                        <p><strong>Edad:</strong> <?php echo $estudiante['edad']; ?> años</p>
                        <p><strong>Email:</strong> <?php echo $estudiante['email']; ?></p>
                        <p><strong>Teléfono:</strong> <?php echo $estudiante['telefono']; ?></p>
                    </div>
                    
                    <div class="detail-section">
                        <h5>Información Académica</h5>
                        <p><strong>Carrera:</strong> <?php echo $estudiante['carrera']; ?></p>
                        <p><strong>Promedio General:</strong> 
                           <span class="promedio"><?php echo number_format(calcularPromedioEstudiante($estudiante['materias']), 2); ?></span>
                        </p>
                        <p><strong>Materias Cursando:</strong> <?php echo count($estudiante['materias']); ?></p>
                    </div>
                </div>
                
                <div class="materias-detalle">
                    <h5>Materias y Notas</h5>
                    <?php foreach($estudiante['materias'] as $materia => $notas): ?>
                        <div class="materia-item">
                            <strong><?php echo $materia; ?></strong>
                            <div class="notas">
                                <?php foreach($notas as $nota): ?>
                                    <span class="nota"><?php echo $nota; ?></span>
                                <?php endforeach; ?>
                                <span class="promedio-materia">
                                    Promedio: <?php echo number_format(array_sum($notas) / count($notas), 1); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="detail-actions">
                    <a href="notas.php?estudiante=<?php echo $ver_estudiante; ?>" class="btn btn-primary">Gestionar Notas</a>
                    <a href="estudiantes.php" class="btn btn-secondary">Volver al Listado</a>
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