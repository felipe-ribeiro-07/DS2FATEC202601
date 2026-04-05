<?php
defined('BASEPATH') or exit('No direct script access allowed');

function verificarParams($atributos, $lista) {
    $attrVars = get_object_vars($atributos);
    $estatus = 1;

    foreach ($lista as $key => $value) {
        if (array_key_exists($key, $attrVars)) {
            $estatus = 1;
        } else {
            $estatus = 0;
            break;
        }

        if (count($attrVars) != count($lista)) {
            $estatus = 0;
        }
    }
    return $estatus; // Movido para fora do loop para validar a lista inteira
}

function validarDadosConsulta($valor, $tipo) {
    if ($valor === '') {
        return array('codigoHelper' => 0, 'msg' => 'Validação correta.');
    }

    switch ($tipo) {
        case 'Int':
            if (filter_var($valor, FILTER_VALIDATE_INT) === false) {
                return array('codigoHelper' => 4, 'msg' => 'Conteúdo não inteiro.');
            }
            break;

        case 'String':
            if (!is_string($valor) || trim($valor) === '') {
                return array('codigoHelper' => 5, 'msg' => 'Conteúdo não é um texto.');
            }
            break;

        case 'date':
            if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $valor, $match)) {
                return array('codigoHelper' => 6, 'msg' => 'Data em formato inválido.');
            } else {
                $d = DateTime::createFromFormat('Y-m-d', $valor);
                if (!$d || $d->format('Y-m-d') != $valor) {
                    return array('codigoHelper' => 6, 'msg' => 'Data inválida.');
                }
            }
            break;

        case 'hora':
            if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $valor)) {
                return array('codigoHelper' => 7, 'msg' => 'Hora em formato inválido.');
            }
            break;

        default:
            return array('codigoHelper' => 97, 'msg' => 'Tipo de dado não definido.');
    }

    return array('codigoHelper' => 0, 'msg' => 'Validação correta.');
}


?>