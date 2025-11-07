<?php

use Illuminate\Validation\ValidationException;


// Esta función se debe usar solamente para casos de pruebas, ya que muestra el mensaje de error completo.
function mensajeErrorPruebas (\Exception $error) {
    return response()->json([
        "status" => "error",
        "mensaje" => "Ha ocurrido el siguiente error: " . $error->getMessage()
    ]);
}

// Esta función se encarga de devolver un mensaje de error en caso de que ocurra una excepción de validación, por ejemplo, si el formato de la cédula es incorrecto.
function mensajeErrorModelo (ValidationException $error) {
    return response()->json([
        "status" => "error",
        "mensaje" => $error->getMessage()
    ]);
}

// Esta función es la que se debe utilizar para mostrar un mensaje de error inesperado al usuario.
function mensajeErrorInesperado (\Exception $error) {
    return response()->json([
        "status" => "error",
        "mensaje" => "Ha ocurrido un error, por favor comuníquese con el administrador del sistema. Código de error: " . $error->getCode()
    ]);
}
