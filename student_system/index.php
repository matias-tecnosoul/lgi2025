<?php 
include 'datos.php'; 

// ========== FUNCIONES PARA EL DASHBOARD ==========

function contarEstudiantes($estudiantes) {
    return count($estudiantes);
}

function calcularPromedioGeneral($estudiantes) {
    $suma_total = 0;
    $cantidad_notas = 0;
    
    foreach ($estudiantes as $estudiante) {
        foreach ($estudiante['materias'] as $materia => $notas) {
            foreach ($notas as $nota) {
                $suma_total += $nota;
                $cantidad_notas++;
            }
        }
    }
    
    return $cantidad_notas > 0 ? $suma_total / $cantidad_notas : 0;
}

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

function obtenerMejoresEstudiantes($estudiantes, $cantidad = 3) {
    $estudiantes_con_promedio = [];
    
    foreach ($estudiantes as $id => $estudiante) {
        $promedio = calcularPromedioEstudiante($estudiante['materias']);
        $estudiantes_con_promedio[] = [
            'id' => $id,
            'nombre' => $estudiante['nombre'],
            'promedio' => $promedio,
            'carrera' => $estudiante['carrera']
        ];
    }
    
    // Ordenar por promedio (mayor a menor)
    usort($estudiantes_con_promedio, function($a, $b) {
        return $b['promedio'] <=> $a['promedio'];
    });
    
    return array_slice($estudiantes_con_promedio, 0, $cantidad);
}

function contarPorCarrera($estudiantes) {
    $contador = [];
    
    foreach ($estudiantes as $estudiante) {
        $carrera = $estudiante['carrera'];
        if (isset($contador[$carrera])) {
            $contador[$carrera]++;
        } else {
            $contador[$carrera] = 1;
        }
    }
    
    return $contador;
}

function obtenerEstudiantesEnRiesgo($estudiantes, $limite = 7.0) {
    $en_riesgo = [];
    
    foreach ($estudiantes as $id => $estudiante) {
        $promedio = calcularPromedioEstudiante($estudiante['materias']);
        if ($promedio < $limite) {
            $en_riesgo[] = [
                'id' => $id,
                'nombre' => $estudiante['nombre'],
                'promedio' => $promedio,
                'carrera' => $estudiante['carrera']
            ];
        }
    }
    
    return $en_riesgo;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Estudiantes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>🎓 Sistema de Gestión de Estudiantes</h1>
    </header>
    
    <!-- Menú de Navegación Simple -->
    <nav class="menu">
        <a href="index.php" class="active">🏠 Inicio</a>
        <a href="estudiantes.php">👥 Estudiantes</a>
        <a href="notas.php">📚 Notas</a>
        <a href="reportes.php">📊 Reportes</a>
    </nav>
    
    <main class="container">
        <h2>📊 Dashboard Principal</h2>
        
        <!-- Estadísticas Generales -->
        <section class="stats-grid">
            <div class="stat-card">
                <h3><?php echo contarEstudiantes($estudiantes); ?></h3>
                <p>Total Estudiantes</p>
            </div>
            
            <div class="stat-card">
                <h3><?php echo number_format(calcularPromedioGeneral($estudiantes), 1); ?></h3>
                <p>Promedio General</p>
            </div>
            
            <div class="stat-card">
                <h3><?php echo count($carreras); ?></h3>
                <p>Carreras Disponibles</p>
            </div>
            
            <div class="stat-card">
                <h3><?php echo count(obtenerEstudiantesEnRiesgo($estudiantes)); ?></h3>
                <p>Estudiantes en Riesgo</p>
            </div>
        </section>
        
        <!-- Mejores Estudiantes -->
        <section class="section">
            <h3>🏆 Mejores Estudiantes</h3>
            <div class="list-container">
                <?php 
                $mejores = obtenerMejoresEstudiantes($estudiantes, 3);
                foreach($mejores as $estudiante): 
                ?>
                    <div class="student-item">
                        <strong><?php echo $estudiante['nombre']; ?></strong>
                        <span class="promedio">Promedio: <?php echo number_format($estudiante['promedio'], 1); ?></span>
                        <span class="carrera"><?php echo $estudiante['carrera']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- Distribución por Carrera -->
        <section class="section">
            <h3>📈 Estudiantes por Carrera</h3>
            <div class="carrera-stats">
                <?php 
                $por_carrera = contarPorCarrera($estudiantes);
                foreach($por_carrera as $carrera => $cantidad): 
                ?>
                    <div class="carrera-item">
                        <span class="carrera-nombre"><?php echo $carrera; ?></span>
                        <span class="carrera-cantidad"><?php echo $cantidad; ?> estudiante<?php echo $cantidad != 1 ? 's' : ''; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- Alertas -->
        <?php 
        $en_riesgo = obtenerEstudiantesEnRiesgo($estudiantes);
        if (count($en_riesgo) > 0): 
        ?>
        <section class="section">
            <h3>⚠️ Estudiantes en Riesgo (Promedio < 7.0)</h3>
            <div class="alert-container">
                <?php foreach($en_riesgo as $estudiante): ?>
                    <div class="alert-item">
                        <strong><?php echo $estudiante['nombre']; ?></strong>
                        <span class="promedio-bajo">Promedio: <?php echo number_format($estudiante['promedio'], 1); ?></span>
                        <span class="carrera"><?php echo $estudiante['carrera']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
        
    </main>
    
    <footer>
        <p>&copy; 2025 Sistema de Gestión de Estudiantes - Proyecto PHP</p>
    </footer>
</body>
</html>
