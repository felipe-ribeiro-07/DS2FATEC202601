<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sala extends CI_Controller
{
    private $codigo;
    private $descricao;
    private $andar;
    private $capacidade;
    private $estatus;

    // --- GETTERS E SETTERS ---
    public function getCodigo()
    {
        return $this->codigo;
    }
    public function setCodigo($codigo)
    {
        $this->codigo = $codigo;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }
    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function getAndar()
    {
        return $this->andar;
    }
    public function setAndar($andar)
    {
        $this->andar = $andar;
    }

    public function getCapacidade()
    {
        return $this->capacidade;
    }
    public function setCapacidade($capacidade)
    {
        $this->capacidade = $capacidade;
    }

    public function getEstatus()
    {
        return $this->estatus;
    }
    public function setEstatus($estatus)
    {
        $this->estatus = $estatus;
    }

    // --- MÉTODOS ---
    public function inserir()
    {
        $erros = [];
        $success = false;
        $retorno = [];

        try {
            $json = file_get_contents('php://input');
            $resultado = json_decode($json);

            $lista = [
                'codigo' => '0',
                'descricao' => '0',
                'andar' => '0',
                'capacidade' => '0'
            ];

            if (verificarParams($resultado, $lista) != 1) {
                $erros[] = ['codigo' => 99, 'msg' => 'Campos inexistentes ou incorretos no front-end'];
            } else {
                $retornoCodigo = validarDadosConsulta($resultado->codigo, 'Int');
                $retornoDescricao = validarDadosConsulta($resultado->descricao, 'String');
                $retornoAndar = validarDadosConsulta($resultado->andar, 'Int');
                $retornoCapacidade = validarDadosConsulta($resultado->capacidade, 'Int');

                if ($retornoCodigo['codigoHelper'] != 0) {
                    $erros[] = ['codigo' => $retornoCodigo['codigoHelper'], 'campo' => 'Codigo', 'msg' => $retornoCodigo['msg']];
                }
                if ($retornoAndar['codigoHelper'] != 0) {
                    $erros[] = ['codigo' => $retornoAndar['codigoHelper'], 'campo' => 'Andar', 'msg' => $retornoAndar['msg']];
                }
                if ($retornoDescricao['codigoHelper'] != 0) {
                    $erros[] = ['codigo' => $retornoDescricao['codigoHelper'], 'campo' => 'Descricao', 'msg' => $retornoDescricao['msg']];
                }
                if ($retornoCapacidade['codigoHelper'] != 0) {
                    $erros[] = ['codigo' => $retornoCapacidade['codigoHelper'], 'campo' => 'Capacidade', 'msg' => $retornoCapacidade['msg']];
                }

                if (empty($erros)) {
                    $this->setCodigo($resultado->codigo);
                    $this->setDescricao($resultado->descricao);
                    $this->setAndar($resultado->andar);
                    $this->setCapacidade($resultado->capacidade);
                    

                    $this->load->model('M_sala');
                    $resBanco = $this->M_sala->inserir(
                        $this->getCodigo(),
                        $this->getDescricao(),
                        $this->getAndar(),
                        $this->getCapacidade()
                    );

                    if ($resBanco['Codigo'] == 1) {
                        $success = true;
                    } else {
                        $erros[] = ['Codigo' => $resBanco['codigo'], 'msg' => $resBanco['msg']];
                    }
                }
            }
        } catch (Exception $e) {
            $erros[] = ['Codigo' => 0, 'msg' => 'Erro inesperado', 'detalhe' => $e->getMessage()];
        }

        if ($success) {
            $retorno = ['Sucesso' => true, 'msg' => 'Sala cadastrada com sucesso'];
        } else {
            $retorno = ['Sucesso' => false, 'erros' => $erros];
        }

        echo json_encode($retorno);
    }

    private function consultarSala($codigo)
    {
        try {
            $sql = "SELECT codigo FROM tbl_sala WHERE codigo = $codigo";

            $retornoSala = $this->db->query($sql);

            if ($retornoSala->num_rows() > 0) {
                $linha = $retornoSala->row();

                if (trim($linha->estatus) == "D") {
                    $dados = array(
                        "codigo" => 9,
                        "msg" => "Sala desativada no sistema , verrifique com o administrador",
                    );
                } else {
                    $dados = array(
                        "codigo" => 10,
                        "msg" => "Sala ja cadastrada",
                    );
                }

            } else {
                $dados = array(
                    'codigo' => 10,
                    'msg' => 'Sala não cadastrada',
                );
            }
        } catch (Exception $e) {
            $dados = ['codigo' => 0, 'msg' => 'ATENÇÃO O SEGUINTE ERRO ACONTECEU' . $e->getMessage()];
        }

        return $dados;
    }
    public function alterar()
    {
        $erros = [];
        $sucesso = false;
        $retorno =[];

        try {
            $json = file_get_contents('php://input');
            $resultado = json_decode($json);
            $lista = [
                'codigo' => '0',
                'descricao' => '0',
                'andar' => '0',
                'capacidade' => '0'
            ];

            if (verificarParams($resultado, $lista) != 1) {
                $erros[] = ['codigo' => 99, 'msg' => 'Campos inexistentes ou incorretos no FrontEnd'];
            } else {
                if (trim($resultado->descricao) == '' && trim($resultado->capacidade) == '') {
                    $erros[] = ['codigo' => 12, 'msg' => 'Pelo menos um parametro precisa ser passado na atualização'];
                } else {
                    $retornoCodigo = validarDadosConsulta($resultado->codigo, 'int');
                    $retornoDescricao = validarDadosConsulta($resultado->descricao, 'String');
                    $retornoCapacidade = validarDadosConsulta($resultado->capacidade, 'int');


                }
            }
        } catch (Exception $e) {
            $erros[] = ['codigo' => 0, 'msg' => 'Erro inesperado', 'detalhe' => $e->getMessage()];
        }
    }

    public function consultar()
    {

        $erros = [];
        $sucesso = false;

        try {
            $json = file_get_contents('php://input');
            $resultado = json_decode($json);
       

            $lista = [
                "codigo" => '0',
                'descricao' => '0',
                'andar' => '0',
                'capacidade' => '0',
            ];



            if (verificarParams($resultado, $lista) != 1) {
                $erros[] = ['codigo' => 99, 'msg' => 'Campos inexistentes ou incorretos'];
            } else {
                $retornoCodigo = validarDadosConsulta($resultado->codigo, 'Int');
                $retornoDescricao = validarDadosConsulta($resultado->descricao, 'String');
                $retornoAndar = validarDadosConsulta($resultado->andar, 'Int');
                $retornoCapacidade = validarDadosConsulta($resultado->capacidade, 'Int');



                if ($retornoCodigo['codigoHelper'] != 0) {
                    $erros[] = [
                        'codigo' => $retornoCodigo['codigoHelper'],
                        'msg' => $retornoCodigo['msg'],
                        'campo' => 'codigo',
                    ];
                }

                if ($retornoAndar['codigoHelper'] != 0) {
                    $erros[] = [
                        'codigo' => $retornoAndar['codigoHelper'],
                        'msg' => $retornoAndar['msg'],
                        'campo' => 'andar',
                    ];
                }

                if ($retornoCapacidade['codigoHelper'] != 0) {
                    $erros[] = [
                        'codigo' => $retornoCapacidade['codigoHelper'],
                        'msg' => $retornoCapacidade['msg'],
                        'Campo' => 'Capacidade',
                    ];
                }

                if ($retornoDescricao['codigoHelper'] != 0) {
                    $erros[] = [
                        'codigo' => $retornoDescricao['codigoHelper'],
                        'msg' => $retornoDescricao['msg'],
                        'campo' => 'Descrição',
                    ];
                }

                if (empty($erros)) {
                    $this->setCodigo($resultado->codigo);
                    $this->setCapacidade($resultado->capacidade);
                    $this->setDescricao($resultado->descricao);
                    $this->setAndar($resultado->andar);

                    $this->load->model('M_sala');
                    $resBanco = $this->M_sala->consultar(
                        $this->getCodigo(),
                        $this->getDescricao(),
                        $this->getAndar(),
                        $this->getCapacidade()
                    );

                    if($resBanco['codigo'] == 1) {
                        $sucesso = true;
                    } else {
                        $erros[] = [
                            'codigo' => $resBanco['codigo'],
                            'msg' => $resBanco['msg']
                        ];
                    }
                }
            }
        } catch (Exception $e) {
            $erros[] = ['codigo' => 0, 'msg' => $e->getMessage()];
        }

        if ($sucesso == true) {
            $retorno = [
                'sucesso' => $sucesso,
                'codigo' => $resBanco['codigo'],
                'msg' => $resBanco['msg'],
                'dados' => $resBanco['dados'],
            ];
        } else {
            $retorno = ['sucesso' => $sucesso, 'erros' => $erros];
        }

        echo json_encode($retorno);
    }


}