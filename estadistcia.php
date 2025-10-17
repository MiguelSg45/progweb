<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Calificaciones</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
    }
    table {
      border-collapse: collapse;
      width: 50%;
      margin-bottom: 20px;
    }
    th, td {
      border: 1px solid #333;
      padding: 8px;
      text-align: center;
    }
    th {
      background-color: #f2f2f2;
    }
    .resultados {
      width: 40%;
    }
    .alerta {
      color: red;
      font-weight: bold;
    }
  </style>
</head>

<body>

<script>
  // Nombres de los alumnos
  const nombres = ["Ana", "Berta", "Carolina", "Diana", "Elvira", "Fernanda", "Hortensia", "Liliana", "Jazmín", "Juan"];

  let calificaciones = [];
  let npAlumnos = [];

  // Pedir calificaciones
  for (let i = 0; i < nombres.length; i++) {
    let entrada = prompt("¿Calificación para " + nombres[i] + "? (Escribe NP si no presentó)");
    
    if (entrada.toUpperCase() === "NP") {
      npAlumnos.push(nombres[i]);
      calificaciones.push(null); // No se contabiliza
    } else {
      calificaciones.push(parseFloat(entrada));
    }
  }

  // Filtrar solo los alumnos que sí tienen calificación numérica
  let califValidas = calificaciones.filter(c => c !== null);

  // Calcular promedio solo de los que tienen calificación
  let suma = califValidas.reduce((a, b) => a + b, 0);
  let prom = suma / califValidas.length;

  // Calcular min y max
  let min = Math.min(...califValidas);
  let max = Math.max(...califValidas);

  // Determinar quiénes tienen la peor calificación (área de oportunidad)
  let areaOportunidad = [];
  for (let i = 0; i < calificaciones.length; i++) {
    if (calificaciones[i] === min) {
      areaOportunidad.push(nombres[i]);
    }
  }

  // Contar aprobados y reprobados (>=6 aprobado)
  let aprobados = califValidas.filter(c => c >= 6).length;
  let reprobados = califValidas.filter(c => c < 6).length;

  let totalEvaluados = califValidas.length;

  // Porcentajes
  let porcAprobados = (aprobados / totalEvaluados) * 100;
  let porcReprobados = (reprobados / totalEvaluados) * 100;

  // Aprovechamiento general (promedio en porcentaje sobre 10)
  let aprovechamiento = (prom / 10) * 100;
</script>

<h1>Mis alumnos</h1>

<table>
  <tr>
    <th>Nombre</th>
    <th>Calificación</th>
  </tr>

  <script>
    for (let i = 0; i < nombres.length; i++) {
      document.write("<tr>");
      document.write("<td>" + nombres[i] + "</td>");
      if (calificaciones[i] === null) {
        document.write("<td class='alerta'>NP</td>");
      } else {
        document.write("<td>" + calificaciones[i] + "</td>");
      }
      document.write("</tr>");
    }
  </script>
</table>

<h2>Estadísticas</h2>

<table class="resultados">
  <tr><th>Promedio general</th><td><script>document.write(prom.toFixed(2));</script></td></tr>
  <tr><th>Aprovechamiento general</th><td><script>document.write(aprovechamiento.toFixed(1) + "%");</script></td></tr>
  <tr><th>Peor calificación</th><td><script>document.write(min);</script></td></tr>
  <tr><th>Mejor calificación</th><td><script>document.write(max);</script></td></tr>
  <tr><th>% Aprobados</th><td><script>document.write(porcAprobados.toFixed(1) + "% (" + aprobados + ")");</script></td></tr>
  <tr><th>% Reprobados</th><td><script>document.write(porcReprobados.toFixed(1) + "% (" + reprobados + ")");</script></td></tr>
  <tr><th>Área de oportunidad</th><td><script>document.write(areaOportunidad.join(", "));</script></td></tr>
</table>

<h2>Notificaciones</h2>
<p>
  <script>
    if (npAlumnos.length > 0) {
      document.write("<span class='alerta'>Los siguientes alumnos tienen NP y no fueron contabilizados: " + npAlumnos.join(", ") + ".</span>");
    } else {
      document.write("Todos los alumnos presentaron calificación.");
    }
  </script>
</p>

</body>
</html>
