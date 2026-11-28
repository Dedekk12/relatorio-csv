<?php

class CSV
{

    public static function lerArquivo($arquivo, $cabecalho = true, $delimitador = ",")
    {   
       //verifica se o arquivo existe
       if (!file_exists($arquivo))
            die("arquivo n existe");

       //dados das linhas do arquivo
       $dados =[];

       //abertura do aquivo 
       $csv = fopen($arquivo,"r");//Abre o arquivo no modo de "r" = leitura e retorna um indicador de arquivo;


       //condição para cabeçalho dos dados
       $cabecalhoDados = $cabecalho ? fgetcsv($csv,0,$delimitador) : []; //  adquire a primeira linha (cabeçalho) e pula as linhas subsequentes

       while (($linha = fgetcsv($csv,0,$delimitador)) == true) // linha adquire os registros do arquivo e caso exista executa do contrário o loop para
        {
        $dados[] = $cabecalho ? array_combine($cabecalhoDados,$linha) : $linha;//caso haja cabeçalho o array_combine transforma o cabeçalho nos índices do array $dados ;insere linha no array dados; mesmo funcionamento que array_push($dados,$linha);
       }

       
        return $dados;

        /**
         * Exemplo  
        *   arquivo-csv {
        *            nome,salario,cidade
        *            Roberto Carlos,"12500,5",foz do iguaçu - PR
        *       }
        *
        *   executando... 
        *   --verifica existencia do arquivo (true) --
        *       var_dump($csv)// resource(5) of type (stream)
        *   --abre o arquivo no modo de leitura --
        *   --verifica se há cabeçalho e salva a primeira linha em cabecalhoDados--
        *   $cabecalhoDados = [nome,salario,cidade]
        *  --loop codicional em duas etapas --
        *  1 . $linha = [Roberto Carlos, "12500,5" , "foz do iguaçu - PR"]; // verifica se linha existe
        *  2.  $dados = [
        *         "nome" => "Roberto Carlos",
        *         "salario" => "12500,5",
        *         "cidade" => "foz do iguaçu - PR"
        *   ];
        *
        *  --fim do loop --
        *  retorna $dados;
         */
    }
}

//echo  CSV::lerArquivo($dados) . "\n";
$dados =  CSV::lerArquivo(__DIR__ . "/arquivo-leitura.csv");

var_dump($dados);
