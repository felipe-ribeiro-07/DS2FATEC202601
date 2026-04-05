<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_sala extends CI_Model
{
    /*
    Tabela de Retornos:
    0 - Erro de exceção
    1 - Operação realizada com sucesso
    8 - Problema de inserção/banco
    9 - Sala desativada
    10 - Sala já cadastrada
    */

    public function inserir($codigo, $descricao, $andar, $capacidade)
    {
        try {
            // 1. Verificar se a sala já está cadastrada (supondo que consultaSala existe no model)
            $retornoConsulta = $this->consultaSala($codigo);

            // Se o código for 9 (Desativada) ou 10 (Já cadastrada), não inserimos
            if ($retornoConsulta['codigo'] != 9 && $retornoConsulta['codigo'] != 10) {

                // 2. Query de inserção (Uso de query bindings para segurança contra SQL Injection)
                $sql = "INSERT INTO tbl_sala (codigo, descricao, andar, capacidade) VALUES (?, ?, ?, ?)";
                $this->db->query($sql, array($codigo, $descricao, $andar, $capacidade));
    
                // 3. Verificar se a inserção ocorreu com sucesso
                if ($this->db->affected_rows() > 0) {
                    $dados = array(
                        'Codigo' => 1, // 'C' maiúsculo para bater com o Controller
                        'msg' => 'Sala cadastrada corretamente'
                    );
                } else {
                    $dados = array(
                        'Codigo' => 8,
                        'msg' => 'Houve algum problema na inserção na tabela de salas.'
                    );
                }
            } else {
                // Retorna o erro vindo da consulta (ex: Sala já cadastrada)
                $dados = array(
                    'Codigo' => $retornoConsulta['codigo'],
                    'msg' => $retornoConsulta['msg']
                );
            }
        } catch (Exception $e) {
            $dados = array(
                'Codigo' => 0,
                'msg' => 'ATENÇÃO: O seguinte erro aconteceu: ' . $e->getMessage()
            );
        }

        return $dados;
    }

    // Método auxiliar para evitar erro se não existir
    public function consultaSala($codigo)
    {
        $query = $this->db->get_where('tbl_sala', array('codigo' => $codigo));
        if ($query->num_rows() > 0) {
            return array('codigo' => 10, 'msg' => 'Sala já cadastrada');
        }
        return array('codigo' => 0, 'msg' => 'Liberado');
    }

    public function consultar($codigo, $descricao, $andar, $capacidade)
    {
        try {
            $sql = "select * from tbl_sala where estatus = '' ";

            if (trim($codigo) != "") {
                $sql .= " and codigo = $codigo";
            }

            if (trim($descricao) != "") {
                $sql .= " and descricao = '$descricao'";
            }

            if (trim($andar) != "") {
                $sql .= " and andar = $andar";
            }

            if (trim($capacidade) != "") {
                $sql .= " and capacidade = $capacidade";
            }

            $sql = $sql . " order by codigo";
            
            $retorno = $this->db->query($sql);

            if ($retorno->num_rows() > 0) {
                $dados = array(
                    "codigo" => 1,
                    "msg" => "Consulta feita com sucesso",
                    "dados" => $retorno->result()
                );
            } else {
                $dados = array(
                    "codigo" => 11,
                    "msg" => "Sala não encontrada",
                );
            }
        } catch (Exception $e) {
            $dados = array(
                "codigo" => 00,
                "msg" => $e->getMessage()
            );
        }

        return $dados;
    }
}