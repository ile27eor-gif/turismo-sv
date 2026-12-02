# Catalogo Turistico de El Salvador - Patron MVC en Laravel

Aplicacion web desarrollada en Laravel con el patron Modelo-Vista-Controlador (MVC) y una fuente de datos JSON (storage/app/data/destinos.json) para consultar destinos turisticos de El Salvador, ver su detalle y enviar consultas.

## Requisitos previos
- PHP 8.3+ (con extension zip habilitada)
- Composer
- Git

## Instalacion y ejecucion
1. Clonar el repositorio: git clone https://github.com/ile27eor-gif/turismo-sv.git
2. Entrar a la carpeta: cd turismo-sv
3. Instalar dependencias: composer install
4. Preparar entorno: cp .env.example .env y php artisan key:generate
5. Iniciar servidor: php artisan serve
6. Abrir en el navegador: http://127.0.0.1:8000

## Flujo MVC
- Rutas (routes/web.php): dirigen las peticiones HTTP hacia DestinoController.
- Controlador (app/Http/Controllers/DestinoController.php): coordina filtros, validacion de contacto y vistas.
- Modelo (app/Models/DestinoModel.php y storage/app/data/destinos.json): lee y filtra los destinos desde JSON.
- Vista (resources/views/destinos/): renderiza el catalogo, el detalle por slug y el formulario de contacto con Blade.

## Capturas de pantalla
- Listado y filtro por departamento (/)
- Detalle de destino (/destinos/{slug})
- Formulario de contacto (/contacto)
