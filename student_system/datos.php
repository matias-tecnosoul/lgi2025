
<?php
// ========================================
// ARCHIVO: datos.php
// Descripción: Contiene todos los datos del sistema
// ========================================

// Array principal con todos los estudiantes
$estudiantes = [
    "est001" => [
        "nombre" => "Ana García",
        "edad" => 20,
        "carrera" => "Ingeniería en Sistemas",
        "email" => "ana.garcia@email.com",
        "telefono" => "123456789",
        "materias" => [
            "Matemática" => [8.5, 9.0, 7.5, 8.0],
            "Física" => [7.0, 8.0, 8.5],
            "Programación" => [9.5, 9.0, 8.5, 9.2]
        ]
    ],
    "est002" => [
        "nombre" => "Carlos López",
        "edad" => 22,
        "carrera" => "Medicina",
        "email" => "carlos.lopez@email.com",
        "telefono" => "987654321",
        "materias" => [
            "Anatomía" => [9.5, 8.5, 9.0, 9.2],
            "Fisiología" => [8.0, 8.5, 8.8],
            "Química" => [7.5, 8.0, 8.2, 8.0]
        ]
    ],
    "est003" => [
        "nombre" => "María Rodríguez",
        "edad" => 21,
        "carrera" => "Arte",
        "email" => "maria.rodriguez@email.com",
        "telefono" => "456789123",
        "materias" => [
            "Dibujo" => [9.0, 8.5, 9.5],
            "Historia del Arte" => [8.0, 7.5, 8.5, 8.0],
            "Escultura" => [7.5, 8.0, 8.2]
        ]
    ],
    "est004" => [
        "nombre" => "Pedro Martínez",
        "edad" => 19,
        "carrera" => "Ingeniería en Sistemas",
        "email" => "pedro.martinez@email.com",
        "telefono" => "789123456",
        "materias" => [
            "Matemática" => [6.5, 7.0, 6.8, 7.2],
            "Física" => [5.5, 6.0, 6.5],
            "Programación" => [8.0, 7.5, 8.2, 7.8]
        ]
    ],
    "est005" => [
        "nombre" => "Lucía Fernández",
        "edad" => 23,
        "carrera" => "Medicina",
        "email" => "lucia.fernandez@email.com",
        "telefono" => "321654987",
        "materias" => [
            "Anatomía" => [8.0, 8.5, 8.2],
            "Fisiología" => [9.0, 8.8, 9.2, 8.5],
            "Química" => [7.8, 8.0, 8.3]
        ]
    ]
];

// Lista de carreras disponibles
$carreras = [
    "Ingeniería en Sistemas",
    "Medicina", 
    "Arte",
    "Derecho",
    "Psicología"
];

// Lista de materias por carrera
$materias_por_carrera = [
    "Ingeniería en Sistemas" => ["Matemática", "Física", "Programación", "Algoritmos"],
    "Medicina" => ["Anatomía", "Fisiología", "Química", "Biología"],
    "Arte" => ["Dibujo", "Historia del Arte", "Escultura", "Pintura"],
    "Derecho" => ["Derecho Civil", "Derecho Penal", "Constitucional"],
    "Psicología" => ["Psicología General", "Estadística", "Neuropsicología"]
];

?>