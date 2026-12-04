# Catalogo Turistico de El Salvador - Patron MVC en Laravel

Aplicacion web desarrollada en Laravel aplicando el patron Modelo-Vista-Controlador (MVC) y una fuente de datos JSON (storage/app/data/destinos.json) para explorar destinos turisticos de El Salvador, consultar su detalle y enviar solicitudes de informacion.

## Requisitos previos
- PHP 8.3+ (con extension zip habilitada)
- Composer
- Git

## Instalacion y ejecucion
1. Clonar el repositorio: git clone https://github.com/ile27eor-gif/turismo-sv.git
2. Entrar al proyecto: cd turismo-sv
3. Instalar dependencias: composer install
4. Configurar entorno: cp .env.example .env y php artisan key:generate
5. Iniciar servidor: php artisan serve
6. Abrir en el navegador: http://127.0.0.1:8000

## Flujo MVC
- Rutas (routes/web.php): dirigen las peticiones HTTP hacia DestinoController.
- Controlador (app/Http/Controllers/DestinoController.php): gestiona filtros por departamento, validacion del formulario y vistas.
- Modelo (app/Models/DestinoModel.php y storage/app/data/destinos.json): lee y filtra los destinos desde JSON.
- Vista (resources/views/destinos/): renderiza el catalogo, el detalle por slug y el formulario de contacto con Blade.

## Capturas de pantalla del sistema funcionando

### Listado de destinos y filtro por departamento (/)
![Listado de destinos y filtro por departamento](docs/capturas/01-listado-filtro.png)

### Detalle de destino turistico (/destinos/{slug})
![Detalle de destino turistico](docs/capturas/02-detalle-destino.png)

### Formulario de contacto y confirmacion (/contacto)
![Formulario de contacto y confirmacion](docs/capturas/03-contacto-confirmacion.png)
