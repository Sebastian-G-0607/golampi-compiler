# Manual de Usuario - Interfaz Golampi

## 1. Instalacion y Puesta en Marcha

## Paso 1. Clonar el repositorio

1. Abrir una terminal.
2. Clonar el repositorio en la rama `main`.

```bash
git clone --branch main https://github.com/Sebastian-G-0607/OLC2_1S2026_202300694.git
cd OLC2_1S2026_202300694
```

![Figura 0.1 - Clonacion del repositorio](./images/0.png)

## Paso 2. Levantar backend (API Golampi)

1. Entrar al directorio del backend.
2. Instalar dependencias PHP con Composer.
3. Levantar servidor PHP en `localhost:8080`.

```bash
cd golampi-interpreter
composer install
php -S localhost:8080 -t public public/router.php
```


## Paso 3. Levantar frontend (interfaz Monaco)

1. Abrir una segunda terminal en la raiz del repositorio.
2. Entrar al directorio `client`.
3. Instalar dependencias JavaScript.
4. Iniciar servidor de desarrollo Vite.

```bash
cd client
pnpm install
pnpm run dev
```


## Paso 4. Acceder a la aplicacion

1. Abrir el navegador en la URL que entregue Vite (por defecto `http://localhost:5173`).
2. Verificar que la interfaz cargue editor, toolbar y terminal.

![Figura 0.4 - Aplicacion cargada en navegador](./images/3.png)

---

## 2. Vista General de la Interfaz

La interfaz se divide en tres zonas operativas:

- Barra superior izquierda: acciones principales (`Load Script`, `Execute`, `Clear Editor`, `Clear terminal`, `Save Code`).
- Editor central: area de codigo basada en Monaco Editor.
- Terminal inferior: salida de ejecucion y mensajes de error.
- Barra lateral derecha: acciones de reporte/exportacion (guardar consola, ver errores, ver simbolos).

![Figura 1 - Vista general de la interfaz](./images/4.png)

---

## 3. Flujo Operativo Secuencial

## Paso 1. Cargar o escribir codigo

1. Para cargar un archivo existente, seleccionar `Load Script`.
2. Elegir un archivo de texto con codigo Golampi.
3. Verificar que el contenido aparezca en el editor Monaco.
4. Alternativamente, escribir el codigo manualmente en el editor.

![Figura 2 - Carga de script en el editor](./images/5.png)

## Paso 2. Ejecutar el programa

1. Presionar `Execute`.
2. La terminal mostrara el prefijo `>> Executing...`.
3. El frontend enviara el codigo al backend en `POST /api/parse`.
4. La salida del programa se imprimira en la terminal inferior.

![Figura 3 - Ejecucion y salida en terminal](./images/6.png)

## Paso 3. Limpiar areas de trabajo

1. Para limpiar solo el editor, usar `Clear Editor`.
2. Para limpiar solo la terminal, usar `Clear terminal`.
3. Ejecutar nuevamente cuando se requiera un ciclo limpio de prueba.

![Figura 4 - Limpieza de editor y terminal](./images/7.png)

## Paso 4. Guardar el codigo fuente

1. Presionar `Save Code`.
2. Se descargara un archivo `programa.txt` con el contenido actual del editor.

![Figura 5 - Descarga del codigo fuente](./images/8.png)

## Paso 5. Guardar salida de consola

1. En la barra lateral derecha, presionar el icono de hoja (papel).
2. Se descargara un archivo `console_output.txt` con el contenido actual de la terminal.

![Figura 6 - Descarga de salida de consola](./images/9.png)

## Paso 6. Consultar reporte de errores

1. En la barra lateral derecha, presionar el icono de advertencia (`!`).
2. Se abrira una nueva pestana con el reporte HTML de errores.
3. El reporte corresponde a la informacion disponible en `GET /api/errors`.

![Figura 7 - Reporte de errores en nueva pestana](./images/10.png)

## Paso 7. Consultar tabla de simbolos

1. En la barra lateral derecha, presionar el icono de cuadricula.
2. Se abrira una nueva pestana con la tabla HTML de simbolos.
3. La tabla corresponde a la informacion disponible en `GET /api/symbols`.

![Figura 8 - Tabla de simbolos en nueva pestana](./images/11.png)

---

## 4. Comportamiento de la Barra Lateral Derecha

- Icono hoja: exporta la consola a `console_output.txt`.
- Icono advertencia: abre reporte de errores.
- Icono cuadricula: abre tabla de simbolos.
- Iconos restantes: sin efecto funcional en la version actual.

![Figura 9 - Botones de barra lateral](./images/12.png)

---

## 5. Ajuste de Espacio de Trabajo

1. Ubicar el separador horizontal entre editor y terminal.
2. Arrastrar el separador para aumentar o reducir la altura de la terminal.
3. Soltar cuando la distribucion visual sea adecuada para el escenario de prueba.

![Figura 10 - Ajuste de altura editor/terminal](./images/13.png)

---

## 6. Resultado Esperado por Ciclo de Uso

1. Cargar/escribir codigo.
2. Ejecutar.
3. Ver salida en terminal.
4. Revisar errores y simbolos en pestanas externas.
5. Exportar codigo y salida cuando se requiera persistencia.

---

## 7. Mensajes Operativos Relevantes

- `>> Executing...`: inicio de ejecucion en frontend.
- `Error: Failed to fetch`: backend no alcanzable desde frontend.
- `Error: <detalle>`: respuesta de error devuelta por API o excepcion de red.

![Figura 12 - Ejemplo de mensajes en terminal](./images/15.png)
