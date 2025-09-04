<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Hola desde la pagina de inicio";
    //return view('welcome');
});

Route::get('/contacto', function () {
    return "Hola desde la pagina de contacto";
});

/*Route::match(['get', 'post'], '/contacto', function () {
    return "Hola desde la pagina de contacto usando el metodo GET o POST";
});*/

Route::get('/cursos/informacion', function () {
    return "Aqui podras encontrar toda la informacion de los cursos";
});

//Ruta con parametros 1
Route::get('/cursos/{Calidad_Software}', function ($curso) {
    return "Bienvenido al curso de: $curso";
});

Route::get('/cursos/{Calidad_Software}/{Ingenieria_Sistemas}', function ($curso, $categoria) {
    return "Bienvenido al curso de: $curso de la categoria: $categoria";
});

//Ruta con parametros 2
Route::get('/cursos/{curso}/{categoria?}', function ($curso, $categoria = null) {
    if ($categoria) {
        return "Bienvenido al curso de: $curso de la categoria: $categoria";
    } else {
        return "Bienvenido al curso de: $curso";
    }
});

//Ruta con parametros 3
Route::get('/cursos/{curso}', function ($curso) {
    return "Bienvenido al curso de: $curso";
})->whereAlpha('curso');//Valida que el parametro sea alfabetico

//Ruta con parametros 4
Route::get('/cursos/{curso}', function ($curso) {
    return "Bienvenido al curso de: $curso";
})->whereIn('curso', ['php', 'laravel', 'vue']);//Valida que el parametro sea alfabetico

//Ruta con parametros 5
Route::get('/cursos/{id}', function ($id) {
    return "Bienvenido al curso con ID: $id";
}); //esta ruta solo acepta numeros, validando el parametro ID

//Ruta con parametros 6
Route::get('/cursos/informacion', function () {
    return "Aqui podras encontrar toda la informacion de los cursos";
})->name('cursos.informacion');

//Ruta con parametros 7
Route::get('/cursos/{id}', function ($id) {
    return "Bienvenido al curso con ID: $id";
})->name('cursos.show');

//Ruta para mostrar el listado de registros
Route::get('/posts', function () {
    return "Hola desde la pagina de posts";
});

//Ruta para mostrar un formulario para crear un registro
Route::get('/posts/create', function () {
    return "Hola desde la pgina para crear posts";
});

//Ruta para guardar un registro
Route::post('/posts', function () {
    return "Aqui se procesara el formulario para guardar un post";
});

//Ruta para mostrar un registro
Route::get('/posts/{laravel}', function ($post) {
    return "Aqui se mostrara el post: $post";
});

//Ruta para mostrar un formulario para editar un registro
Route::get('/posts/{laravel}/edit', function ($post) {
    return "Aqui se mostrara el formulario para editar un post: $post";
});

//Ruta para actualizar un registro
Route::put('/posts/{laravel}', function ($post) {
    return "Aqui se procesara el formulario para actualizar el post: $post";
});

//Ruta para eliminar un registro
Route::delete('/posts/{laravel}', function ($post) {
    return "Aqui se eliminara el post: $post";
});