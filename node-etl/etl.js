// Script ETL para automatizar carga de métricas de producción

// Importamos 'fs' para leer archivos desde el sistema
const fs = require('fs');

// Importamos la librería 'csv-parser' para procesar archivos CSV fácilmente
const csv = require('csv-parser');

// -----------------------------------------------------
// CONEXIÓN A MYSQL
// -----------------------------------------------------

const mysql = require('mysql2/promise');  // Versión moderna con async/await

// Crear conexión a la base de datos
async function crearConexion() {
  const connection = await mysql.createConnection({
    host: '127.0.0.1',        // Servidor local
    user: 'root',             // Usuario de MySQL (ajusta si es distinto)
    password: 'MezaG2004',    // Tu contraseña
    database: 'prueba_dashboard' //  IMPORTANTE: La base de datos
  });

  return connection;
}


// Arreglo donde guardaremos los datos crudos del CSV
const datos = [];

// 1. Leer el archivo CSV usando un stream
fs.createReadStream('metricas.csv') // Abrimos el archivo CSV
  .pipe(csv())                     // Lo procesamos con csv-parser
  .on('data', (row) => {           // Cada fila del CSV pasa por aquí
    datos.push(row);               // Guardamos la fila en el arreglo
  })
  .on('end', async () => {               //  MUY IMPORTANTE → lo volvemos async
    console.log("CSV leído correctamente.\n");
    

    // 2. Transformación de datos
    const transformados = datos.map(d => ({
      fecha: d.fecha,
      piezas: Number(d.piezas_producidas),
      defectos: Number(d.piezas_defectuosas),
      scrap: Number(d.scrap),
      eficiencia: (1 - (d.piezas_defectuosas / d.piezas_producidas)) * 100
    }));

    console.log("Datos transformados:");
    console.log(transformados);

    // 3. Filtrar días con eficiencia menor a 95%
    const bajaEficiencia = transformados.filter(d => d.eficiencia < 95);

    console.log("\nDías con baja eficiencia:");
    console.log(bajaEficiencia);


    // -----------------------------------------------------
    //  PASO 3 — INSERTAR A MYSQL
    // -----------------------------------------------------

    console.log("\nInsertando datos en MySQL...");

    // Crear la conexión
    const connection = await crearConexion();

    // Insertar cada fila transformada
    for (const fila of transformados) {
      await connection.execute(
        `INSERT INTO metricas_produccion 
        (fecha, piezas_producidas, piezas_defectuosas, tiempo_operacion, scrap, eficiencia)
        VALUES (?, ?, ?, ?, ?, ?)`,
        [
          fila.fecha,
          fila.piezas,
          fila.defectos,
          8.0,              // Tiempo de operación provisional
          fila.scrap,
          fila.eficiencia
        ]
      );
    }

    console.log("Datos insertados correctamente en MySQL.");
  });
